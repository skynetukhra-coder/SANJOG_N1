<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 Grounded Retrieval-Augmented Generation (RAG) Search Service
 *
 * Indexes and searches authorized institutional content (CMS pages, FAQs,
 * official circulars, tender notices, What's New items, and extracted PDF text)
 * using MySQL 8.0 FULLTEXT matching with token/LIKE fallback.
 */
class RagSearchService {

    /** @var object|null */
    protected $CI;

    /** @var array<string, bool> */
    protected static $fulltextAvailability = [];

    public function __construct($ci = null) {
        if ($ci !== null) {
            $this->CI = $ci;
        } elseif (function_exists('get_instance')) {
            $this->CI = get_instance();
            if (isset($this->CI->load)) {
                $this->CI->load->database();
            }
        }
    }

    /**
     * Retrieve ranked official documents and FAQ passages relevant to a query.
     *
     * @param string $query
     * @param int    $languageId 1=English, 2=Hindi, 3=Bengali
     * @param int    $limit
     * @return array<int, array<string, mixed>>
     */
    public function search(string $query, int $languageId = 1, int $limit = 5): array {
        if (!$this->CI || !isset($this->CI->db)) {
            return [];
        }

        $cleanQuery = $this->normalizeQuery($query);
        if ($cleanQuery === '') {
            return [];
        }

        if (!class_exists('AiNluEngine')) {
            require_once __DIR__ . '/AiNluEngine.php';
        }
        $nlu = new AiNluEngine();
        $analysis = $nlu->analyze($query);
        $cleanQuery = $analysis['corrected'] !== '' ? $analysis['corrected'] : $cleanQuery;

        $keywords = $this->extractKeywords($cleanQuery);
        if (empty($keywords)) {
            return [];
        }
        $metaNoise = ['notice', 'notices', 'circular', 'circulars', 'order', 'orders', 'tender', 'tenders', 'announcement', 'announcements', 'recent', 'latest', 'record', 'records'];
        $contentKeywords = array_values(array_diff($keywords, $metaNoise));
        if (empty($contentKeywords)) {
            $contentKeywords = $keywords;
        }
        $expandedKeywords = array_values(array_unique(array_merge($contentKeywords, $nlu->expandSynonyms($contentKeywords))));

        $preferCircular = $nlu->hasAny($cleanQuery, ['circular', 'circulars', 'office order', 'office orders', 'order']);
        $preferTender   = $nlu->hasAny($cleanQuery, ['tender', 'tenders', 'procurement', 'eoi', 'rfp', 'quotation']);
        $preferWhatsNew = $nlu->hasAny($cleanQuery, ['notice', 'notices', 'announcement', 'whats new', 'missing mobile', 'minus balance']);

        $candidates = [];
        $candidates = array_merge($candidates, $this->searchFaqs($cleanQuery, $expandedKeywords, $languageId, $limit));
        $candidates = array_merge($candidates, $this->searchPages($cleanQuery, $expandedKeywords, $languageId, $limit));
        $candidates = array_merge($candidates, $this->searchCirculars($cleanQuery, $expandedKeywords, $languageId, $limit));
        $candidates = array_merge($candidates, $this->searchTenders($cleanQuery, $expandedKeywords, $languageId, $limit));
        $candidates = array_merge($candidates, $this->searchWhatsNew($cleanQuery, $expandedKeywords, $languageId, $limit));
        $candidates = array_merge($candidates, $this->searchDocumentIndex($cleanQuery, $expandedKeywords, $languageId, $limit));

        // Hybrid rerank: combine DB FULLTEXT/LIKE score with Unicode-safe keyword & source-type boost
        $unique = [];
        $cleanQueryLc = mb_strtolower($cleanQuery, 'UTF-8');
        foreach ($candidates as $item) {
            $titleClean = $this->cleanText((string)($item['title'] ?? ''));
            $plainFull  = $this->cleanText((string)($item['plain_body'] ?? $item['snippet'] ?? ''));
            $titleLc = mb_strtolower($titleClean, 'UTF-8');
            $bodyLc  = mb_strtolower($plainFull, 'UTF-8');
            $titleHits = 0;
            $bodyHits = 0;
            $overlap = 0.0;
            foreach ($contentKeywords as $kw) {
                $pat = '/(?<![\p{L}\p{N}\p{M}_])' . preg_quote($kw, '/') . '/iu';
                if (preg_match($pat, $titleLc)) {
                    $titleHits++;
                    $overlap += 2.6;
                } elseif (preg_match($pat, $bodyLc)) {
                    $bodyHits++;
                    $overlap += 1.0;
                }
            }
            $synHits = 0;
            foreach ($expandedKeywords as $ekw) {
                if (in_array($ekw, $contentKeywords, true)) {
                    continue;
                }
                $pat = '/(?<![\p{L}\p{N}\p{M}_])' . preg_quote($ekw, '/') . '/iu';
                if (preg_match($pat, $titleLc)) {
                    $synHits++;
                    $overlap += 1.4;
                } elseif (preg_match($pat, $bodyLc)) {
                    $synHits++;
                    $overlap += 0.6;
                }
            }
            if ($titleHits === 0 && $bodyHits === 0 && $synHits < 2) {
                continue;
            }
            if (count($contentKeywords) >= 2 && ($titleHits + $bodyHits + $synHits) < 2 && $titleHits === 0) {
                continue;
            }
            if (mb_strlen($cleanQueryLc, 'UTF-8') >= 6 && mb_strpos($titleLc, $cleanQueryLc, 0, 'UTF-8') !== false) {
                $overlap += 3.0;
            }
            $srcType = strtolower((string)($item['source_type'] ?? ''));
            if ($preferCircular && $srcType === 'circular') {
                $overlap += 25.0;
            }
            if ($preferTender && $srcType === 'tender') {
                $overlap += 25.0;
            }
            if ($preferWhatsNew && $srcType === 'whats_new') {
                $overlap += 25.0;
            }
            $snippet = $this->extractRelevantExcerpt($plainFull !== '' ? $plainFull : $titleClean, $expandedKeywords, 320);
            $item['title'] = $titleClean;
            $item['snippet'] = $snippet;
            unset($item['plain_body']);
            $baseScore = min(10.0, (float)($item['score'] ?? 1.0));
            $item['score'] = $baseScore + $overlap;
            if ($item['score'] < 2.8) {
                continue;
            }
            $key = md5(($item['source_type'] ?? '') . '|' . ($item['title'] ?? '') . '|' . ($item['url'] ?? ''));
            if (!isset($unique[$key]) || $item['score'] > $unique[$key]['score']) {
                $unique[$key] = $item;
            }
        }

        $results = array_values($unique);
        usort($results, static function (array $a, array $b): int {
            return ($b['score'] <=> $a['score']);
        });

        return array_slice($results, 0, max(1, $limit));
    }

    /**
     * Format retrieved passages into a strict grounded prompt block for an LLM.
     *
     * @param array<int, array<string, mixed>> $docs
     */
    public static function buildContextPrompt(array $docs): string {
        if (empty($docs)) {
            return "No directly matching SANJOG portal documents were found.";
        }
        $lines = ["Official SANJOG 2.0 Portal Sources (cite exact source numbers like [1], [2]):"];
        foreach ($docs as $idx => $doc) {
            $num = $idx + 1;
            $title = trim((string)($doc['title'] ?? 'Official Document'));
            $type = strtoupper((string)($doc['source_type'] ?? 'DOCUMENT'));
            $snippet = trim((string)($doc['snippet'] ?? ''));
            $url = trim((string)($doc['url'] ?? ''));
            $lines[] = "[{$num}] ({$type}) {$title}\nExcerpt: {$snippet}" . ($url !== '' ? "\nURL: {$url}" : '');
        }
        return implode("\n\n", $lines);
    }

    /**
     * Extract plain text from a local PDF file (pdftotext if available, with pure-PHP fallback).
     */
    public function extractPdfText(string $pdfPath, int $maxChars = 12000): string {
        if (!is_file($pdfPath) || !is_readable($pdfPath)) {
            return '';
        }

        // Prefer pdftotext binary when installed (common on Linux/AWS containers)
        $pdftotext = $this->findPdfToTextBinary();
        if ($pdftotext !== null) {
            $cmd = escapeshellarg($pdftotext) . ' -enc UTF-8 -nopgbrk ' . escapeshellarg($pdfPath) . ' - 2>&1';
            $out = [];
            $rc = 0;
            @exec($cmd, $out, $rc);
            if ($rc === 0 && !empty($out)) {
                $txt = trim((string)preg_replace('/\s+/u', ' ', implode(' ', $out)));
                if ($txt !== '') {
                    return mb_substr($txt, 0, $maxChars, 'UTF-8');
                }
            }
        }

        // Lightweight pure-PHP FlateDecode stream text extractor for basic PDFs
        $raw = @file_get_contents($pdfPath);
        if ($raw === false || $raw === '') {
            return '';
        }

        $extracted = [];
        if (preg_match_all('/stream\r?\n(.*?)\r?\nendstream/s', $raw, $streams)) {
            foreach ($streams[1] as $stream) {
                $decoded = @gzuncompress($stream);
                if ($decoded === false) {
                    $decoded = @gzinflate(substr($stream, 2));
                }
                $target = ($decoded !== false) ? $decoded : $stream;
                if (preg_match_all('/\[(.*?)\]\s*TJ/s', $target, $arrOps)) {
                    foreach ($arrOps[1] as $arrContent) {
                        if (preg_match_all('/\(([^()\\\\]*(?:\\\\.[^()\\\\]*)*)\)/', $arrContent, $innerParts)) {
                            foreach ($innerParts[1] as $frag) {
                                $extracted[] = stripcslashes($frag);
                            }
                        }
                    }
                }
                if (preg_match_all('/\(([^()\\\\]*(?:\\\\.[^()\\\\]*)*)\)\s*Tj/', $target, $textOps)) {
                    foreach ($textOps[1] as $frag) {
                        $extracted[] = stripcslashes($frag);
                    }
                }
            }
        }

        $combined = implode(' ', $extracted);
        if (function_exists('iconv')) {
            $iconvOut = @iconv('UTF-8', 'UTF-8//IGNORE', $combined);
            if ($iconvOut !== false) {
                $combined = $iconvOut;
            }
        }
        $combined = (string)(preg_replace('/\s+/u', ' ', $combined) ?? $combined);
        $combined = trim((string)(preg_replace('/[^\P{C}\t\n ]+/u', '', $combined) ?? $combined));
        if (mb_strlen($combined, 'UTF-8') < 40 && strtolower((string)(getenv('AWS_TEXTRACT_ENABLED') ?: 'false')) === 'true') {
            $ocrText = $this->extractPdfWithAwsTextract($raw, $maxChars);
            if ($ocrText !== '') {
                return $ocrText;
            }
        }
        return mb_substr($combined, 0, $maxChars, 'UTF-8');
    }

    /**
     * Scanned-PDF OCR fallback via AWS Textract DetectDocumentText (SigV4 signed).
     */
    protected function extractPdfWithAwsTextract(string $pdfBinary, int $maxChars = 12000): string {
        $accessKey = trim((string)(getenv('AWS_ACCESS_KEY_ID') ?: ''));
        $secretKey = trim((string)(getenv('AWS_SECRET_ACCESS_KEY') ?: ''));
        $region    = trim((string)(getenv('AWS_REGION') ?: 'ap-south-1')) ?: 'ap-south-1';
        if ($accessKey === '' || $secretKey === '' || $pdfBinary === '' || strlen($pdfBinary) > 4500000) {
            return '';
        }
        if (!class_exists('LlmGatewayService')) {
            require_once __DIR__ . '/LlmGatewayService.php';
        }
        $gw = new LlmGatewayService();
        $host = "textract.{$region}.amazonaws.com";
        $payload = (string)json_encode(['Document' => ['Bytes' => base64_encode($pdfBinary)]]);
        $headers = $gw->buildAwsSigV4Headers('POST', $host, '/', $payload, $region, 'textract', $accessKey, $secretKey, (string)(getenv('AWS_SESSION_TOKEN') ?: ''));
        $headers[] = 'X-Amz-Target: Textract.DetectDocumentText';
        $headers[] = 'Content-Type: application/x-amz-json-1.1';
        $ch = curl_init("https://{$host}/");
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $body = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($code < 200 || $code >= 300 || !is_string($body)) {
            return '';
        }
        $decoded = json_decode($body, true);
        $lines = [];
        foreach (($decoded['Blocks'] ?? []) as $blk) {
            if (($blk['BlockType'] ?? '') === 'LINE' && !empty($blk['Text'])) {
                $lines[] = trim((string)$blk['Text']);
            }
        }
        return mb_substr(implode(' ', $lines), 0, $maxChars, 'UTF-8');
    }

    /**
     * Resolve relative PDF path on disk across wing subdirectories safely.
     */
    protected function resolveLocalPdfFile(string $office, string $kind, string $filename): ?string {
        if ($filename === '' || !defined('FCPATH')) {
            return null;
        }
        $office = strtoupper($office);
        $dirs = [];
        if ($office === 'AGGSSA') {
            $dirs[] = 'files/gssa';
        } elseif ($office === 'AGERSA') {
            $dirs[] = 'files/ersa';
        } else {
            $dirs[] = ($kind === 'tender') ? 'files/agae/tender_whatsnew' : 'files/agae/circular_order';
            $dirs[] = 'files/agae/office_order';
            $dirs[] = 'files/agae/documents';
            $dirs[] = 'files/agae';
        }
        foreach ($dirs as $d) {
            $candidate = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $d) . DIRECTORY_SEPARATOR . $filename;
            if (is_file($candidate) && is_readable($candidate)) {
                return $candidate;
            }
        }
        return null;
    }

    /**
     * Index circulars, tenders, CMS pages, FAQs, and What's New into agb_document_index.
     */
    public function indexInstitutionalCorpus(int $limitPerSource = 250): array {
        $counts = [
            'circulars' => $this->indexRecentCirculars($limitPerSource),
            'cms_pages' => 0,
            'faqs'      => 0,
            'tenders'   => 0,
            'whats_new' => 0,
        ];
        if (!$this->CI || !isset($this->CI->db) || !$this->CI->db->table_exists('notices_bulletins_faq')) {
            return $counts;
        }
        $db = $this->CI->db;

        // Index CMS pages (skip admin-protected pages that return 404 to public users)
        $pages = $db->select('page_id, page_url, page_office_code, title_en, title_hi, title_bn, desc_en, desc_hi, desc_bn')
            ->from('cms_content_nav')
            ->where('item_kind', 'PAGE')
            ->where('status', 'ACTIVE')
            ->where_not_in('page_url', ['accounts-departmental-files', 'treasury-inspection'])
            ->limit($limitPerSource)->get()->result_array();
        foreach ($pages as $p) {
            $counts['cms_pages'] += $this->indexPageTranslations($p);
        }

        // Index FAQs
        $faqs = $db->select('COALESCE(legacy_id, id) AS faq_id, title, title_hindi, title_bengali, faq_answer_en, faq_answer_hi, faq_answer_bn', false)
            ->from('notices_bulletins_faq')
            ->where('item_type', 'FAQ')
            ->where('status', 'ACTIVE')->limit($limitPerSource)->get()->result_array();
        foreach ($faqs as $f) {
            $counts['faqs'] += $this->indexFaqTranslations($f);
        }

        // Index Tenders (English + Hindi + Bengali localized titles)
        $tenders = $db->select('COALESCE(legacy_id, id) AS tender_id, office, description, description_hindi, description_bengali, pdf_name', false)
            ->from('notices_bulletins_faq')->where('item_type', 'TENDER')->order_by('id', 'DESC')->limit($limitPerSource)->get()->result_array();
        foreach ($tenders as $t) {
            $counts['tenders'] += $this->indexTenderRow($t);
        }

        // Index What's New (English + Hindi + Bengali localized titles)
        $wn = $db->select('COALESCE(legacy_id, id) AS whtn_id, office, title, title_hindi, title_bengali, link_file, url_link, display', false)
            ->from('notices_bulletins_faq')->where('item_type', 'WHATS_NEW')->order_by('id', 'DESC')->limit($limitPerSource)->get()->result_array();
        foreach ($wn as $w) {
            $counts['whats_new'] += $this->indexWhatsNewRow($w);
        }

        $this->pruneInactiveDocuments();
        return $counts;
    }

    /**
     * Incrementally sync or remove a single circular by cor_id across active languages.
     */
    public function syncCircularById(int $corId): int {
        if ($corId <= 0 || !$this->CI || !isset($this->CI->db) || !$this->CI->db->table_exists('notices_bulletins_faq')) {
            return 0;
        }
        $row = $this->CI->db->select('COALESCE(legacy_id, id) AS cor_id, office, wing, description, description_hindi, description_bengali, pdf_name, url_link', false)
            ->from('notices_bulletins_faq')->where('item_type', 'CIRCULAR')->where('COALESCE(legacy_id, id) =', $corId, false)->get()->row_array();
        if (!$row) {
            $this->deleteDocumentIndex('circular', $corId);
            return 0;
        }
        return $this->indexCircularRow($row);
    }

    /**
     * Incrementally sync or remove a single tender notice by tender_id across active languages.
     */
    public function syncTenderById(int $tenderId): int {
        if ($tenderId <= 0 || !$this->CI || !isset($this->CI->db) || !$this->CI->db->table_exists('notices_bulletins_faq')) {
            return 0;
        }
        $row = $this->CI->db->select('COALESCE(legacy_id, id) AS tender_id, office, description, description_hindi, description_bengali, pdf_name', false)
            ->from('notices_bulletins_faq')->where('item_type', 'TENDER')->where('COALESCE(legacy_id, id) =', $tenderId, false)->get()->row_array();
        if (!$row) {
            $this->deleteDocumentIndex('tender', $tenderId);
            return 0;
        }
        return $this->indexTenderRow($row);
    }

    /**
     * Incrementally sync or remove a single What's New notice by whtn_id across active languages.
     */
    public function syncWhatsNewById(int $whtnId): int {
        if ($whtnId <= 0 || !$this->CI || !isset($this->CI->db) || !$this->CI->db->table_exists('notices_bulletins_faq')) {
            return 0;
        }
        $row = $this->CI->db->select('COALESCE(legacy_id, id) AS whtn_id, office, title, title_hindi, title_bengali, link_file, url_link, display', false)
            ->from('notices_bulletins_faq')->where('item_type', 'WHATS_NEW')->where('COALESCE(legacy_id, id) =', $whtnId, false)->get()->row_array();
        if (!$row || strtolower((string)($row['display'] ?? 'yes')) === 'no') {
            $this->deleteDocumentIndex('whats_new', $whtnId);
            return 0;
        }
        return $this->indexWhatsNewRow($row);
    }

    /**
     * Incrementally sync or remove a CMS page across all its translations by page_id.
     */
    public function syncPageById(int $pageId): int {
        if ($pageId <= 0 || !$this->CI || !isset($this->CI->db) || !$this->CI->db->table_exists('notices_bulletins_faq')) {
            return 0;
        }
        $row = $this->CI->db->select('page_id, page_url, page_office_code, status, title_en, title_hi, title_bn, desc_en, desc_hi, desc_bn')
            ->from('cms_content_nav')->where('item_kind', 'PAGE')->where('page_id', $pageId)->get()->row_array();
        if (!$row || strtoupper((string)($row['status'] ?? '')) !== 'ACTIVE'
            || in_array(trim((string)($row['page_url'] ?? '')), ['accounts-departmental-files', 'treasury-inspection'], true)) {
            $this->deleteDocumentIndex('cms_page', $pageId);
            return 0;
        }
        return $this->indexPageTranslations($row);
    }

    /**
     * Incrementally sync or remove an FAQ across all its translations by faq_id.
     */
    public function syncFaqById(int $faqId): int {
        if ($faqId <= 0 || !$this->CI || !isset($this->CI->db) || !$this->CI->db->table_exists('notices_bulletins_faq')) {
            return 0;
        }
        $row = $this->CI->db->select('COALESCE(legacy_id, id) AS faq_id, status, title, title_hindi, title_bengali, faq_answer_en, faq_answer_hi, faq_answer_bn', false)
            ->from('notices_bulletins_faq')->where('item_type', 'FAQ')->where('COALESCE(legacy_id, id) =', $faqId, false)->get()->row_array();
        if (!$row || strtoupper((string)($row['status'] ?? '')) !== 'ACTIVE') {
            $this->deleteDocumentIndex('faq', $faqId);
            return 0;
        }
        return $this->indexFaqTranslations($row);
    }

    /**
     * Delete all indexed language entries for a removed or deactivated source item.
     */
    public function deleteDocumentIndex(string $sourceType, int $sourceId): void {
        if ($sourceId <= 0 || !$this->CI || !isset($this->CI->db) || !$this->CI->db->table_exists('notices_bulletins_faq')) {
            return;
        }
        $this->CI->db->where('item_type', 'RAG_INDEX')->where('source_type', $sourceType)->where('source_id', $sourceId)->delete('notices_bulletins_faq');
    }

    /**
     * Remove orphaned or deactivated records from RAG_INDEX entries in agb_notices_bulletins_faq.
     *
     * @return array<string, int>
     */
    public function pruneInactiveDocuments(): array {
        $pruned = ['circular' => 0, 'tender' => 0, 'cms_page' => 0, 'faq' => 0, 'whats_new' => 0];
        if (!$this->CI || !isset($this->CI->db) || !$this->CI->db->table_exists('notices_bulletins_faq')) {
            return $pruned;
        }
        $db = $this->CI->db;
        $tblNotice = $db->dbprefix('notices_bulletins_faq');
        $tblCms = $db->dbprefix('cms_content_nav');

        $liveMap = [
            'circular'  => "SELECT COALESCE(legacy_id, id) FROM `{$tblNotice}` WHERE item_type = 'CIRCULAR'",
            'tender'    => "SELECT COALESCE(legacy_id, id) FROM `{$tblNotice}` WHERE item_type = 'TENDER'",
            'faq'       => "SELECT COALESCE(legacy_id, id) FROM `{$tblNotice}` WHERE item_type = 'FAQ' AND status = 'ACTIVE'",
            'whats_new' => "SELECT COALESCE(legacy_id, id) FROM `{$tblNotice}` WHERE item_type = 'WHATS_NEW' AND (display IS NULL OR display <> 'no')",
        ];
        foreach ($liveMap as $type => $srcSql) {
            $liveIds = array_column($db->query($srcSql)->result_array(), 'COALESCE(legacy_id, id)');
            $db->where('item_type', 'RAG_INDEX')->where('source_type', $type);
            if (!empty($liveIds)) {
                $db->where_not_in('source_id', array_map('intval', $liveIds));
            }
            $db->delete('notices_bulletins_faq');
            $pruned[$type] = (int)$db->affected_rows();
        }
        $db->query("DELETE di FROM `{$tblNotice}` di LEFT JOIN `{$tblCms}` s ON s.item_kind = 'PAGE' AND s.page_id = di.source_id WHERE di.item_type = 'RAG_INDEX' AND di.source_type = 'cms_page' AND (s.page_id IS NULL OR s.status <> 'ACTIVE')");
        $pruned['cms_page'] = (int)$db->affected_rows();
        return $pruned;
    }

    protected function indexPageTranslations(array $p): int {
        $office = strtoupper((string)($p['page_office_code'] ?? 'AGAE'));
        $url = $this->siteUrl($this->officeToRoutePrefix($office) . '/page/' . trim((string)$p['page_url']));
        $count = 0;
        $langs = [1 => ['title_en', 'desc_en'], 2 => ['title_hi', 'desc_hi'], 3 => ['title_bn', 'desc_bn']];
        foreach ($langs as $langId => [$tCol, $dCol]) {
            $title = $this->cleanText((string)($p[$tCol] ?? ''));
            $body  = $this->cleanText((string)($p[$dCol] ?? ''));
            if ($title === '' && $body === '') continue;
            if ($this->upsertDocumentIndex('cms_page', (int)$p['page_id'], $langId, $office, $title, $url, $body)) {
                $count++;
            }
        }
        return $count;
    }

    protected function indexFaqTranslations(array $f): int {
        $count = 0;
        $langs = [1 => ['title', 'faq_answer_en'], 2 => ['title_hindi', 'faq_answer_hi'], 3 => ['title_bengali', 'faq_answer_bn']];
        foreach ($langs as $langId => [$qCol, $aCol]) {
            $title = $this->cleanText((string)($f[$qCol] ?? ''));
            $body  = $this->cleanText((string)($f[$aCol] ?? ''));
            if ($title === '') continue;
            if ($this->upsertDocumentIndex('faq', (int)$f['faq_id'], $langId, 'AGAE', $title, $this->siteUrl('faq'), $body)) {
                $count++;
            }
        }
        return $count;
    }

    protected function indexCircularRow(array $r): int {
        $office = strtoupper((string)($r['office'] ?? 'AGAE'));
        $routePrefix = $this->officeToRoutePrefix($office);
        $pdf = trim((string)($r['pdf_name'] ?? ''));
        $extUrl = trim((string)($r['url_link'] ?? ''));
        $localPdf = $this->resolveLocalPdfFile($office, 'circular', $pdf);
        $url = $this->resolvePublicFileUrl($office, 'circular', $pdf, $extUrl, $routePrefix . '/circular_office_order');
        $pdfText = $localPdf !== null ? $this->extractPdfText($localPdf) : '';
        $langs = [1 => 'description', 2 => 'description_hindi', 3 => 'description_bengali'];
        $count = 0;
        foreach ($langs as $langId => $col) {
            $title = trim(strip_tags((string)($r[$col] ?? '')));
            if ($title === '' && $langId === 1) {
                $title = 'Circular Order #' . $r['cor_id'];
            }
            if ($title === '') {
                continue;
            }
            $body = trim($title . ($pdfText !== '' ? "\n" . $pdfText : ''));
            if ($this->upsertDocumentIndex('circular', (int)$r['cor_id'], $langId, $office, $title, $url, $body)) {
                $count++;
            }
        }
        return $count;
    }

    protected function indexTenderRow(array $t): int {
        $office = strtoupper((string)($t['office'] ?? 'AGAE'));
        $pdf = trim((string)($t['pdf_name'] ?? ''));
        $local = $this->resolveLocalPdfFile($office, 'tender', $pdf);
        $pdfText = $local ? $this->extractPdfText($local) : '';
        $dir = ($office === 'AGGSSA') ? 'files/gssa' : (($office === 'AGERSA') ? 'files/ersa' : 'files/agae/tender_whatsnew');
        $url = $pdf !== '' ? $this->siteUrl($dir . '/' . rawurlencode($pdf)) : $this->siteUrl($this->officeToRoutePrefix($office) . '/tender_notice');
        $langs = [1 => 'description', 2 => 'description_hindi', 3 => 'description_bengali'];
        $count = 0;
        foreach ($langs as $langId => $col) {
            $title = $this->cleanText((string)($t[$col] ?? ''));
            if ($title === '') {
                continue;
            }
            if ($this->upsertDocumentIndex('tender', (int)$t['tender_id'], $langId, $office, $title, $url, trim($title . "\n" . $pdfText))) {
                $count++;
            }
        }
        return $count;
    }

    protected function indexWhatsNewRow(array $w): int {
        if (strtolower((string)($w['display'] ?? 'yes')) === 'no') {
            return 0;
        }
        $office = strtoupper((string)($w['office'] ?? 'AGAE'));
        $file = trim((string)($w['link_file'] ?? ''));
        $extUrl = trim((string)($w['url_link'] ?? ''));
        $wnDir = ($office === 'AGGSSA' || $office === 'AGERSA') ? 'files/' : 'files/agae/tender_whatsnew/';
        $url = $file !== '' ? $this->siteUrl($wnDir . rawurlencode(ltrim($file, '/'))) : ($extUrl !== '' ? $extUrl : $this->siteUrl('home'));
        $langs = [1 => 'title', 2 => 'title_hindi', 3 => 'title_bengali'];
        $count = 0;
        foreach ($langs as $langId => $col) {
            $title = $this->cleanText((string)($w[$col] ?? ''));
            if ($title === '') {
                continue;
            }
            if ($this->upsertDocumentIndex('whats_new', (int)$w['whtn_id'], $langId, $office, $title, $url, $title)) {
                $count++;
            }
        }
        return $count;
    }

    protected function upsertDocumentIndex(string $sourceType, int $sourceId, int $languageId, string $office, string $title, string $url, string $body): bool {
        $db = $this->CI->db;
        $hash = hash('sha256', $title . '|' . $url . '|' . $body);
        $existing = $db->select('id, content_hash')->from('notices_bulletins_faq')
            ->where('item_type', 'RAG_INDEX')->where('source_type', $sourceType)->where('source_id', $sourceId)->where('language_id', $languageId)->get()->row_array();
        if ($existing && ($existing['content_hash'] ?? '') === $hash) {
            return false;
        }
        $payload = [
            'item_type'      => 'RAG_INDEX',
            'source_type'    => $sourceType,
            'source_id'      => $sourceId,
            'office_code'    => $office,
            'language_id'    => $languageId,
            'title'          => mb_substr($title, 0, 480, 'UTF-8'),
            'url'            => $url,
            'extracted_text' => $body,
            'content_hash'   => $hash,
            'indexed_at'     => date('Y-m-d H:i:s'),
        ];
        if ($existing) {
            $db->where('id', (int)$existing['id'])->update('notices_bulletins_faq', $payload);
        } else {
            $db->insert('notices_bulletins_faq', $payload);
        }
        return true;
    }

    /**
     * Index recent circulars/orders PDFs into agb_notices_bulletins_faq (item_type=RAG_INDEX).
     */
    public function indexRecentCirculars(int $limit = 100): int {
        if (!$this->CI || !isset($this->CI->db)) {
            return 0;
        }
        $db = $this->CI->db;
        if (!$db->table_exists('notices_bulletins_faq')) {
            return 0;
        }

        $rows = $db->select('COALESCE(legacy_id, id) AS cor_id, office, wing, description, description_hindi, description_bengali, pdf_name, url_link', false)
            ->from('notices_bulletins_faq')
            ->where('item_type', 'CIRCULAR')
            ->order_by('id', 'DESC')
            ->limit($limit)
            ->get()
            ->result_array();

        $indexed = 0;
        foreach ($rows as $r) {
            $indexed += $this->indexCircularRow($r);
        }

        return $indexed;
    }

    protected function searchFaqs(string $cleanQuery, array $keywords, int $languageId, int $limit): array {
        $db = $this->CI->db;
        $results = [];
        $qCol = $languageId === 2 ? "COALESCE(NULLIF(title_hindi, ''), title)" : ($languageId === 3 ? "COALESCE(NULLIF(title_bengali, ''), title)" : "title");
        $aCol = $languageId === 2 ? "COALESCE(NULLIF(faq_answer_hi, ''), faq_answer_en)" : ($languageId === 3 ? "COALESCE(NULLIF(faq_answer_bn, ''), faq_answer_en)" : "faq_answer_en");

        $db->select("COALESCE(legacy_id, id) AS faq_id, wing, {$qCol} AS question, {$aCol} AS answer", false)
            ->from('notices_bulletins_faq')
            ->where('item_type', 'FAQ')
            ->where('status', 'ACTIVE')
            ->group_start();
        foreach (array_slice($keywords, 0, 4) as $idx => $kw) {
            if ($idx === 0) {
                $db->like('title', $kw)->or_like('title_hindi', $kw)->or_like('title_bengali', $kw)->or_like('faq_answer_en', $kw);
            } else {
                $db->or_like('title', $kw)->or_like('title_hindi', $kw)->or_like('title_bengali', $kw)->or_like('faq_answer_en', $kw);
            }
        }
        $rows = $db->group_end()->limit($limit)->get()->result_array();

        foreach ($rows as $r) {
            $plainAns = $this->cleanText((string)($r['answer'] ?? ''));
            $results[] = [
                'source_type' => 'faq',
                'wing'        => strtolower((string)($r['wing'] ?? 'general')),
                'title'       => $this->cleanText((string)($r['question'] ?? '')),
                'snippet'     => mb_substr($plainAns, 0, 320, 'UTF-8'),
                'plain_body'  => $plainAns,
                'url'         => $this->siteUrl('faq'),
                'score'       => 2.5,
            ];
        }
        return $results;
    }

    protected function searchPages(string $cleanQuery, array $keywords, int $languageId, int $limit): array {
        $db = $this->CI->db;
        $results = [];
        $tCol = $languageId === 2 ? "COALESCE(NULLIF(title_hi, ''), title_en)" : ($languageId === 3 ? "COALESCE(NULLIF(title_bn, ''), title_en)" : "title_en");
        $dCol = $languageId === 2 ? "COALESCE(NULLIF(desc_hi, ''), desc_en)" : ($languageId === 3 ? "COALESCE(NULLIF(desc_bn, ''), desc_en)" : "desc_en");

        $db->select("page_id, page_url, page_office_code, wing, {$tCol} AS page_title, {$dCol} AS page_desc", false)
            ->from('cms_content_nav')
            ->where('item_kind', 'PAGE')
            ->where('status', 'ACTIVE')
            ->where_not_in('page_url', ['accounts-departmental-files', 'treasury-inspection'])
            ->group_start();
        foreach (array_slice($keywords, 0, 3) as $idx => $kw) {
            if ($idx === 0) {
                $db->like('title_en', $kw)->or_like('desc_en', $kw)->or_like('title_hi', $kw)->or_like('title_bn', $kw);
            } else {
                $db->or_like('title_en', $kw)->or_like('desc_en', $kw)->or_like('title_hi', $kw)->or_like('title_bn', $kw);
            }
        }
        $rows = $db->group_end()->limit($limit)->get()->result_array();

        foreach ($rows as $r) {
            $prefix = $this->officeToRoutePrefix((string)($r['page_office_code'] ?? 'AGAE'));
            $slug = trim((string)($r['page_url'] ?? ''));
            if ($slug === '' || in_array($slug, ['accounts-departmental-files', 'treasury-inspection'], true)) continue;
            $plain = $this->cleanText((string)($r['page_desc'] ?? ''));
            $results[] = [
                'source_type' => 'cms_page',
                'wing'        => strtolower((string)($r['wing'] ?? 'general')),
                'title'       => $this->cleanText((string)($r['page_title'] ?? $slug)),
                'snippet'     => mb_substr($plain, 0, 320, 'UTF-8'),
                'plain_body'  => $plain,
                'url'         => $this->siteUrl($prefix . '/page/' . $slug),
                'score'       => 1.4,
            ];
        }
        return $results;
    }

    protected function searchCirculars(string $cleanQuery, array $keywords, int $languageId, int $limit): array {
        $db = $this->CI->db;
        $results = [];

        if ($this->hasFulltext($db->dbprefix('notices_bulletins_faq'), 'ft_rag_notice')) {
            $sql = "SELECT COALESCE(legacy_id, id) AS cor_id, office, wing, date, description, description_hindi, description_bengali, pdf_name, url_link,
                           MATCH(title, description, extracted_text) AGAINST (? IN NATURAL LANGUAGE MODE) AS rel_score
                    FROM {$db->dbprefix('notices_bulletins_faq')}
                    WHERE item_type = 'CIRCULAR'
                      AND MATCH(title, description, extracted_text) AGAINST (? IN NATURAL LANGUAGE MODE)
                    ORDER BY rel_score DESC, id DESC
                    LIMIT ?";
            $rows = $db->query($sql, [$cleanQuery, $cleanQuery, $limit])->result_array();
        } else {
            $db->select('COALESCE(legacy_id, id) AS cor_id, office, wing, date, description, description_hindi, description_bengali, pdf_name, url_link', false)
                ->from('notices_bulletins_faq')
                ->where('item_type', 'CIRCULAR')
                ->group_start();
            foreach (array_slice($keywords, 0, 3) as $idx => $kw) {
                if ($idx === 0) {
                    $db->like('description', $kw)->or_like('description_hindi', $kw)->or_like('description_bengali', $kw);
                } else {
                    $db->or_like('description', $kw)->or_like('description_hindi', $kw)->or_like('description_bengali', $kw);
                }
            }
            $db->group_end()->order_by('id', 'DESC')->limit($limit);
            $rows = $db->get()->result_array();
        }

        foreach ($rows as $r) {
            $title = $this->pickLocalized($r, 'description', $languageId);
            if ($title === '') continue;
            $office = strtoupper((string)($r['office'] ?? 'AGAE'));
            $prefix = $this->officeToRoutePrefix($office);
            $pdf = trim((string)($r['pdf_name'] ?? ''));
            $extUrl = trim((string)($r['url_link'] ?? ''));
            $url = $this->resolvePublicFileUrl($office, 'circular', $pdf, $extUrl, $prefix . '/circular_office_order');
            $results[] = [
                'source_type' => 'circular',
                'wing'        => strtolower((string)($r['wing'] ?? 'administration')),
                'title'       => mb_substr($title, 0, 140, 'UTF-8'),
                'snippet'     => mb_substr($title, 0, 280, 'UTF-8'),
                'plain_body'  => $title,
                'url'         => $url,
                'score'       => ((float)($r['rel_score'] ?? 1.0)) * 1.8,
            ];
        }
        return $results;
    }

    protected function searchTenders(string $cleanQuery, array $keywords, int $languageId, int $limit): array {
        $db = $this->CI->db;
        $results = [];

        if ($this->hasFulltext($db->dbprefix('notices_bulletins_faq'), 'ft_rag_notice')) {
            $sql = "SELECT COALESCE(legacy_id, id) AS tender_id, office, wing, closing_date, description, description_hindi, description_bengali, pdf_name, url_link,
                           MATCH(title, description, extracted_text) AGAINST (? IN NATURAL LANGUAGE MODE) AS rel_score
                    FROM {$db->dbprefix('notices_bulletins_faq')}
                    WHERE item_type = 'TENDER'
                      AND MATCH(title, description, extracted_text) AGAINST (? IN NATURAL LANGUAGE MODE)
                    ORDER BY rel_score DESC, id DESC
                    LIMIT ?";
            $rows = $db->query($sql, [$cleanQuery, $cleanQuery, $limit])->result_array();
        } else {
            $db->select('COALESCE(legacy_id, id) AS tender_id, office, wing, closing_date, description, description_hindi, description_bengali, pdf_name, url_link', false)
                ->from('notices_bulletins_faq')
                ->where('item_type', 'TENDER')
                ->group_start();
            foreach (array_slice($keywords, 0, 3) as $idx => $kw) {
                if ($idx === 0) {
                    $db->like('description', $kw)->or_like('description_hindi', $kw)->or_like('description_bengali', $kw);
                } else {
                    $db->or_like('description', $kw)->or_like('description_hindi', $kw)->or_like('description_bengali', $kw);
                }
            }
            $db->group_end()->order_by('id', 'DESC')->limit($limit);
            $rows = $db->get()->result_array();
        }

        foreach ($rows as $r) {
            $title = $this->pickLocalized($r, 'description', $languageId);
            if ($title === '') continue;
            $office = strtoupper((string)($r['office'] ?? 'AGAE'));
            $prefix = $this->officeToRoutePrefix($office);
            $pdf = trim((string)($r['pdf_name'] ?? ''));
            $extUrl = trim((string)($r['url_link'] ?? ''));
            $url = $this->resolvePublicFileUrl($office, 'tender', $pdf, $extUrl, $prefix . '/tender_notice');
            $results[] = [
                'source_type' => 'tender',
                'wing'        => strtolower((string)($r['wing'] ?? 'administration')),
                'title'       => mb_substr($title, 0, 140, 'UTF-8'),
                'snippet'     => mb_substr($title . (!empty($r['closing_date']) ? ' (Closing: ' . $r['closing_date'] . ')' : ''), 0, 280, 'UTF-8'),
                'plain_body'  => $title,
                'url'         => $url,
                'score'       => ((float)($r['rel_score'] ?? 1.0)) * 1.6,
            ];
        }
        return $results;
    }

    protected function searchWhatsNew(string $cleanQuery, array $keywords, int $languageId, int $limit): array {
        $db = $this->CI->db;
        if (!$db->table_exists('notices_bulletins_faq')) {
            return [];
        }
        $db->select('COALESCE(legacy_id, id) AS whtn_id, office, title, title_hindi, title_bengali, link_file, url_link', false)
            ->from('notices_bulletins_faq')->where('item_type', 'WHATS_NEW')->where('display', 'yes')->group_start();
        foreach (array_slice($keywords, 0, 8) as $idx => $kw) {
            if ($idx === 0) {
                $db->like('title', $kw)->or_like('title_hindi', $kw)->or_like('title_bengali', $kw);
            } else {
                $db->or_like('title', $kw)->or_like('title_hindi', $kw)->or_like('title_bengali', $kw);
            }
        }
        $rows = $db->group_end()->order_by('id', 'DESC')->limit($limit)->get()->result_array();
        $results = [];
        foreach ($rows as $r) {
            $title = $this->pickLocalized($r, 'title', $languageId);
            if ($title === '') continue;
            $file = trim((string)($r['link_file'] ?? ''));
            $extUrl = trim((string)($r['url_link'] ?? ''));
            $office = strtoupper((string)($r['office'] ?? 'AGAE'));
            $wnDir = ($office === 'AGGSSA' || $office === 'AGERSA') ? 'files/' : 'files/agae/tender_whatsnew/';
            $url = $file !== '' ? $this->siteUrl($wnDir . rawurlencode(ltrim($file, '/'))) : ($extUrl !== '' ? $extUrl : $this->siteUrl('home'));
            $results[] = [
                'source_type' => 'whats_new',
                'wing'        => 'administration',
                'title'       => mb_substr($title, 0, 140, 'UTF-8'),
                'snippet'     => mb_substr($title, 0, 280, 'UTF-8'),
                'plain_body'  => $title,
                'url'         => $url,
                'score'       => 2.6,
            ];
        }
        return $results;
    }

    protected function searchDocumentIndex(string $cleanQuery, array $keywords, int $languageId, int $limit): array {
        $db = $this->CI->db;
        $table = $db->dbprefix('notices_bulletins_faq');
        if (!$db->table_exists('notices_bulletins_faq')) {
            return [];
        }
        $results = [];
        if ($this->hasFulltext($table, 'ft_rag_notice')) {
            $sql = "SELECT source_type, office_code, title, url, extracted_text,
                           MATCH(title, description, extracted_text) AGAINST (? IN NATURAL LANGUAGE MODE) AS rel_score
                    FROM {$table}
                    WHERE item_type = 'RAG_INDEX' AND language_id IN (?, 1)
                      AND MATCH(title, description, extracted_text) AGAINST (? IN NATURAL LANGUAGE MODE)
                    ORDER BY rel_score DESC
                    LIMIT ?";
            $rows = $db->query($sql, [$cleanQuery, $languageId, $cleanQuery, $limit])->result_array();
        } else {
            return [];
        }

        foreach ($rows as $r) {
            $plainText = $this->cleanText((string)($r['extracted_text'] ?? ''));
            $results[] = [
                'source_type' => (string)($r['source_type'] ?? 'document'),
                'wing'        => 'general',
                'title'       => $this->cleanText((string)($r['title'] ?? '')),
                'snippet'     => $this->extractRelevantExcerpt($plainText, $keywords, 320),
                'plain_body'  => $plainText,
                'url'         => (string)($r['url'] ?? ''),
                'score'       => ((float)($r['rel_score'] ?? 1.0)) * 2.1,
            ];
        }
        return $results;
    }

    protected function hasFulltext(string $table, string $indexName): bool {
        $key = $table . '.' . $indexName;
        if (isset(self::$fulltextAvailability[$key])) {
            return self::$fulltextAvailability[$key];
        }
        try {
            $row = $this->CI->db->query(
                "SELECT COUNT(*) AS cnt FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = ? AND index_name = ? AND index_type = 'FULLTEXT'",
                [$table, $indexName]
            )->row_array();
            self::$fulltextAvailability[$key] = (!empty($row['cnt']) && (int)$row['cnt'] > 0);
        } catch (\Throwable $e) {
            self::$fulltextAvailability[$key] = false;
        }
        return self::$fulltextAvailability[$key];
    }

    protected function normalizeQuery(string $query): string {
        $stripped = preg_replace('/[^\p{L}\p{N}\p{M}\s\-]+/u', ' ', $query);
        return trim((string)preg_replace('/\s+/u', ' ', (string)$stripped));
    }

    /**
     * Fetch recent official items (circulars, tenders, or whats_new) directly from DB
     * for queries asking for latest notices/circulars/tenders without specific subject keywords.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getRecentOfficialItems(string $kind, int $languageId = 1, int $limit = 4, ?string $wingFilter = null): array {
        if (!$this->CI || !isset($this->CI->db)) {
            return [];
        }
        $db = $this->CI->db;
        $out = [];
        if ($kind === 'circular' && $db->table_exists('notices_bulletins_faq')) {
            $db->select('COALESCE(legacy_id, id) AS cor_id, office, wing, date, description, description_hindi, description_bengali, pdf_name, url_link', false)
                ->from('notices_bulletins_faq')
                ->where('item_type', 'CIRCULAR');
            if ($wingFilter !== null && $wingFilter !== '') {
                $db->where('LOWER(wing)', strtolower($wingFilter));
            }
            $rows = $db->order_by('id', 'DESC')->limit($limit)->get()->result_array();
            foreach ($rows as $r) {
                $office = strtoupper((string)($r['office'] ?? 'AGAE'));
                $prefix = $this->officeToRoutePrefix($office);
                $title = $this->pickLocalized($r, 'description', $languageId);
                if ($title === '') continue;
                $url = $this->resolvePublicFileUrl($office, 'circular', trim((string)($r['pdf_name'] ?? '')), trim((string)($r['url_link'] ?? '')), $prefix . '/circular_office_order');
                $out[] = ['source_type' => 'circular', 'wing' => strtolower((string)($r['wing'] ?? 'general')), 'date' => (string)($r['date'] ?? ''), 'title' => mb_substr($title, 0, 180, 'UTF-8'), 'url' => $url];
            }
        } elseif ($kind === 'tender' && $db->table_exists('notices_bulletins_faq')) {
            $rows = $db->select('COALESCE(legacy_id, id) AS tender_id, office, wing, date, closing_date, description, description_hindi, description_bengali, pdf_name, url_link', false)
                ->from('notices_bulletins_faq')->where('item_type', 'TENDER')->order_by('id', 'DESC')->limit($limit)->get()->result_array();
            foreach ($rows as $r) {
                $office = strtoupper((string)($r['office'] ?? 'AGAE'));
                $prefix = $this->officeToRoutePrefix($office);
                $title = $this->pickLocalized($r, 'description', $languageId);
                if ($title === '') continue;
                $url = $this->resolvePublicFileUrl($office, 'tender', trim((string)($r['pdf_name'] ?? '')), trim((string)($r['url_link'] ?? '')), $prefix . '/tender_notice');
                $out[] = ['source_type' => 'tender', 'wing' => strtolower((string)($r['wing'] ?? 'administration')), 'closing_date' => (string)($r['closing_date'] ?? ''), 'title' => mb_substr($title, 0, 180, 'UTF-8'), 'url' => $url];
            }
        } elseif ($kind === 'whats_new' && $db->table_exists('notices_bulletins_faq')) {
            $rows = $db->select('COALESCE(legacy_id, id) AS whtn_id, office, title, title_hindi, title_bengali, link_file, url_link, create_dt', false)
                ->from('notices_bulletins_faq')->where('item_type', 'WHATS_NEW')->where('display', 'yes')->order_by('id', 'DESC')->limit($limit)->get()->result_array();
            foreach ($rows as $r) {
                $office = strtoupper((string)($r['office'] ?? 'AGAE'));
                $title = $this->pickLocalized($r, 'title', $languageId);
                if ($title === '') continue;
                $file = trim((string)($r['link_file'] ?? ''));
                $extUrl = trim((string)($r['url_link'] ?? ''));
                $wnDir = ($office === 'AGGSSA' || $office === 'AGERSA') ? 'files/' : 'files/agae/tender_whatsnew/';
                $url = $file !== '' ? $this->siteUrl($wnDir . rawurlencode(ltrim($file, '/'))) : ($extUrl !== '' ? $extUrl : $this->siteUrl('home'));
                $out[] = ['source_type' => 'whats_new', 'wing' => 'administration', 'date' => (string)($r['create_dt'] ?? ''), 'title' => mb_substr($title, 0, 180, 'UTF-8'), 'url' => $url];
            }
        }
        return $out;
    }

    /**
     * @return array<int, string>
     */
    protected function extractKeywords(string $cleanQuery): array {
        $stop = [
            'what', 'when', 'where', 'which', 'who', 'whom', 'whose', 'how', 'why', 'does', 'have', 'has', 'had',
            'from', 'this', 'that', 'these', 'those', 'with', 'about', 'into', 'onto', 'upon', 'the', 'for', 'are',
            'can', 'could', 'would', 'should', 'will', 'shall', 'and', 'tell', 'show', 'give', 'please', 'find',
            'search', 'details', 'information', 'apply', 'west', 'bengal', 'system',
            'government', 'general', 'portal', 'page', 'online', 'your', 'you',
            'get', 'all', 'not', 'one', 'kolkata', 'india', 'need', 'want', 'know', 'check',
            'क्या', 'कब', 'कहाँ', 'कैसे', 'कौन', 'किस', 'और', 'के', 'का', 'की', 'को', 'में', 'से', 'पर', 'है', 'हैं', 'कृपया', 'बताएं',
            'কি', 'কী', 'কখন', 'কোথায়', 'কিভাবে', 'কে', 'এবং', 'এর', 'তে', 'থেকে', 'জন্য', 'হয়', 'আছে', 'দয়া', 'বলুন'
        ];
        if (!class_exists('AiNluEngine')) {
            require_once __DIR__ . '/AiNluEngine.php';
        }
        $preserved = array_flip(AiNluEngine::PRESERVED_SHORT_TOKENS);
        $parts = preg_split('/\s+/u', mb_strtolower($cleanQuery, 'UTF-8')) ?: [];
        return array_values(array_unique(array_filter($parts, static function (string $w) use ($stop, $preserved): bool {
            return !in_array($w, $stop, true) && (mb_strlen($w, 'UTF-8') > 2 || isset($preserved[$w]));
        })));
    }

    protected function extractRelevantExcerpt(string $text, array $keywords, int $maxLen = 300): string {
        $text = trim($text);
        if ($text === '') {
            return '';
        }
        $lower = mb_strtolower($text, 'UTF-8');
        $bestPos = 0;
        foreach ($keywords as $kw) {
            $pos = mb_strpos($lower, $kw, 0, 'UTF-8');
            if ($pos !== false) {
                $bestPos = max(0, $pos - 60);
                break;
            }
        }
        $slice = mb_substr($text, $bestPos, $maxLen, 'UTF-8');
        if ($bestPos > 0) {
            $slice = '...' . ltrim($slice);
        }
        if ($bestPos + $maxLen < mb_strlen($text, 'UTF-8')) {
            $slice = rtrim($slice) . '...';
        }
        return $slice;
    }

    protected function resolvePublicFileUrl(string $office, string $kind, string $pdf, string $extUrl, string $fallbackRoute): string {
        if ($pdf !== '') {
            $local = $this->resolveLocalPdfFile($office, $kind, $pdf);
            if ($local !== null && defined('FCPATH')) {
                $normLocal = str_replace('\\', '/', $local);
                $normRoot = rtrim(str_replace('\\', '/', FCPATH), '/') . '/';
                $rel = (stripos($normLocal, $normRoot) === 0)
                    ? substr($normLocal, strlen($normRoot))
                    : str_ireplace($normRoot, '', $normLocal);
                $rel = ltrim($rel, '/');
                $parts = array_map('rawurlencode', explode('/', $rel));
                return $this->siteUrl(implode('/', $parts));
            }
            $defaultDir = ($office === 'AGGSSA') ? 'files/gssa' : (($office === 'AGERSA') ? 'files/ersa' : ($kind === 'tender' ? 'files/agae/tender_whatsnew' : 'files/agae/circular_order'));
            return $this->siteUrl($defaultDir . '/' . rawurlencode($pdf));
        }
        if ($extUrl !== '' && preg_match('#^(https?://|/)#i', $extUrl)) {
            return $extUrl;
        }
        return $this->siteUrl($fallbackRoute);
    }

    protected function pickLocalized(array $row, string $baseCol, int $languageId): string {
        if ($languageId === 2 && !empty($row[$baseCol . '_hindi'])) {
            return $this->cleanText((string)$row[$baseCol . '_hindi']);
        }
        if ($languageId === 3 && !empty($row[$baseCol . '_bengali'])) {
            return $this->cleanText((string)$row[$baseCol . '_bengali']);
        }
        return $this->cleanText((string)($row[$baseCol] ?? ''));
    }

    protected function cleanText(string $html): string {
        $txt = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim((string)preg_replace('/\s+/u', ' ', $txt));
    }

    protected function officeToRoutePrefix(string $office): string {
        $o = strtoupper($office);
        if ($o === 'AGGSSA') return 'gssa';
        if ($o === 'AGERSA') return 'ersa';
        return 'agae';
    }

    protected function officeToFilesDir(string $office): string {
        $o = strtoupper($office);
        if ($o === 'AGGSSA') return 'gssa';
        if ($o === 'AGERSA') return 'ersa';
        return 'agae';
    }

    protected function siteUrl(string $path): string {
        if (function_exists('base_url')) {
            return base_url($path);
        }
        return '/' . ltrim($path, '/');
    }

    protected function findPdfToTextBinary(): ?string {
        foreach (['/usr/bin/pdftotext', '/usr/local/bin/pdftotext', 'C:\\Program Files\\poppler\\bin\\pdftotext.exe', 'C:\\xampp\\bin\\pdftotext.exe'] as $bin) {
            if (is_file($bin)) {
                return $bin;
            }
        }
        return null;
    }
}
