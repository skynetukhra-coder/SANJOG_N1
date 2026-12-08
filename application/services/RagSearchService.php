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

        $keywords = $this->extractKeywords($cleanQuery);
        if (empty($keywords)) {
            return [];
        }

        $candidates = [];
        $candidates = array_merge($candidates, $this->searchFaqs($cleanQuery, $keywords, $languageId, $limit));
        $candidates = array_merge($candidates, $this->searchPages($cleanQuery, $keywords, $languageId, $limit));
        $candidates = array_merge($candidates, $this->searchCirculars($cleanQuery, $keywords, $languageId, $limit));
        $candidates = array_merge($candidates, $this->searchTenders($cleanQuery, $keywords, $languageId, $limit));
        $candidates = array_merge($candidates, $this->searchDocumentIndex($cleanQuery, $keywords, $languageId, $limit));

        // Deduplicate by URL + Title and rank highest confidence first
        $unique = [];
        foreach ($candidates as $item) {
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
                if (preg_match_all('/\(([^()\\\\]*(?:\\\\.[^()\\\\]*)*)\)\s*T[jJ]/', $target, $textOps)) {
                    foreach ($textOps[1] as $frag) {
                        $extracted[] = stripcslashes($frag);
                    }
                }
            }
        }

        $combined = trim((string)preg_replace('/\s+/u', ' ', implode(' ', $extracted)));
        $combined = (string)preg_replace('/[^\P{C}\t\n ]+/u', '', $combined);
        return mb_substr($combined, 0, $maxChars, 'UTF-8');
    }

    /**
     * Index recent circulars/orders PDFs into agb_document_index (safe for CLI cron & upload hooks).
     */
    public function indexRecentCirculars(int $limit = 100): int {
        if (!$this->CI || !isset($this->CI->db)) {
            return 0;
        }
        $db = $this->CI->db;
        if (!$db->table_exists('agb_document_index')) {
            return 0;
        }

        $rows = $db->select('cor_id, office, wing, description, pdf_name, url_link')
            ->from('agb_circular_office_order')
            ->order_by('cor_id', 'DESC')
            ->limit($limit)
            ->get()
            ->result_array();

        $indexed = 0;
        foreach ($rows as $r) {
            $office = strtoupper((string)($r['office'] ?? 'AGAE'));
            $folder = $this->officeToFilesDir($office);
            $routePrefix = $this->officeToRoutePrefix($office);
            $pdf = trim((string)($r['pdf_name'] ?? ''));
            $title = trim(strip_tags((string)($r['description'] ?? 'Circular Order #' . $r['cor_id'])));
            $url = $pdf !== '' ? $this->siteUrl('files/' . $folder . '/' . rawurlencode($pdf)) : $this->siteUrl($routePrefix . '/circular_office_order');
            $pdfText = '';
            if ($pdf !== '' && defined('FCPATH')) {
                $pdfPath = FCPATH . 'files' . DIRECTORY_SEPARATOR . $folder . DIRECTORY_SEPARATOR . $pdf;
                $pdfText = $this->extractPdfText($pdfPath);
            }
            $body = trim($title . ($pdfText !== '' ? "\n" . $pdfText : ''));
            $hash = hash('sha256', $title . '|' . $body);

            $existing = $db->select('id, content_hash')
                ->from('agb_document_index')
                ->where('source_type', 'circular')
                ->where('source_id', (int)$r['cor_id'])
                ->where('language_id', 1)
                ->get()
                ->row_array();

            if ($existing && ($existing['content_hash'] ?? '') === $hash) {
                continue;
            }

            $payload = [
                'source_type'    => 'circular',
                'source_id'      => (int)$r['cor_id'],
                'office_code'    => $office,
                'language_id'    => 1,
                'title'          => mb_substr($title, 0, 480, 'UTF-8'),
                'url'            => $url,
                'extracted_text' => $body,
                'content_hash'   => $hash,
                'indexed_at'     => date('Y-m-d H:i:s'),
            ];

            if ($existing) {
                $db->where('id', (int)$existing['id'])->update('agb_document_index', $payload);
            } else {
                $db->insert('agb_document_index', $payload);
            }
            $indexed++;
        }

        return $indexed;
    }

    protected function searchFaqs(string $cleanQuery, array $keywords, int $languageId, int $limit): array {
        $db = $this->CI->db;
        $results = [];

        if ($this->hasFulltext($db->dbprefix('faq_details'), 'ft_faq_details')) {
            $sql = "SELECT f.faq_id, f.wing, fd.question, fd.answer,
                           MATCH(fd.question, fd.answer) AGAINST (? IN NATURAL LANGUAGE MODE) AS rel_score
                    FROM {$db->dbprefix('faq')} f
                    INNER JOIN {$db->dbprefix('faq_details')} fd ON f.faq_id = fd.faq_id
                    WHERE f.status = 'ACTIVE' AND fd.language_id IN (?, 1)
                      AND MATCH(fd.question, fd.answer) AGAINST (? IN NATURAL LANGUAGE MODE)
                    ORDER BY (fd.language_id = ?) DESC, rel_score DESC
                    LIMIT ?";
            $rows = $db->query($sql, [$cleanQuery, $languageId, $cleanQuery, $languageId, $limit])->result_array();
        } else {
            $db->select('f.faq_id, f.wing, fd.question, fd.answer, 1.0 AS rel_score')
                ->from('faq f')
                ->join('faq_details fd', 'f.faq_id = fd.faq_id')
                ->where('f.status', 'ACTIVE')
                ->where_in('fd.language_id', [$languageId, 1])
                ->group_start();
            foreach (array_slice($keywords, 0, 4) as $idx => $kw) {
                if ($idx === 0) {
                    $db->like('fd.question', $kw)->or_like('fd.answer', $kw);
                } else {
                    $db->or_like('fd.question', $kw)->or_like('fd.answer', $kw);
                }
            }
            $db->group_end()->limit($limit);
            $rows = $db->get()->result_array();
        }

        foreach ($rows as $r) {
            $plainAns = $this->cleanText((string)($r['answer'] ?? ''));
            $results[] = [
                'source_type' => 'faq',
                'wing'        => strtolower((string)($r['wing'] ?? 'general')),
                'title'       => $this->cleanText((string)($r['question'] ?? '')),
                'snippet'     => mb_substr($plainAns, 0, 320, 'UTF-8'),
                'url'         => $this->siteUrl('faq'),
                'score'       => ((float)($r['rel_score'] ?? 1.0)) * 2.5,
            ];
        }
        return $results;
    }

    protected function searchPages(string $cleanQuery, array $keywords, int $languageId, int $limit): array {
        $db = $this->CI->db;
        $results = [];

        if ($this->hasFulltext($db->dbprefix('page_details'), 'ft_page_details')) {
            $sql = "SELECT p.page_id, p.page_url, p.page_office_code, p.wing, pd.page_title, pd.page_desc,
                           MATCH(pd.page_title, pd.page_desc) AGAINST (? IN NATURAL LANGUAGE MODE) AS rel_score
                    FROM {$db->dbprefix('page')} p
                    INNER JOIN {$db->dbprefix('page_details')} pd ON p.page_id = pd.page_id
                    WHERE p.status = 'ACTIVE' AND pd.language_id IN (?, 1)
                      AND MATCH(pd.page_title, pd.page_desc) AGAINST (? IN NATURAL LANGUAGE MODE)
                    ORDER BY (pd.language_id = ?) DESC, rel_score DESC
                    LIMIT ?";
            $rows = $db->query($sql, [$cleanQuery, $languageId, $cleanQuery, $languageId, $limit])->result_array();
        } else {
            $db->select('p.page_id, p.page_url, p.page_office_code, p.wing, pd.page_title, pd.page_desc, 1.0 AS rel_score')
                ->from('page p')
                ->join('page_details pd', 'p.page_id = pd.page_id')
                ->where('p.status', 'ACTIVE')
                ->where_in('pd.language_id', [$languageId, 1])
                ->group_start();
            foreach (array_slice($keywords, 0, 3) as $idx => $kw) {
                if ($idx === 0) {
                    $db->like('pd.page_title', $kw)->or_like('pd.page_desc', $kw);
                } else {
                    $db->or_like('pd.page_title', $kw)->or_like('pd.page_desc', $kw);
                }
            }
            $db->group_end()->limit($limit);
            $rows = $db->get()->result_array();
        }

        foreach ($rows as $r) {
            $prefix = $this->officeToRoutePrefix((string)($r['page_office_code'] ?? 'AGAE'));
            $slug = trim((string)($r['page_url'] ?? ''));
            if ($slug === '') continue;
            $plain = $this->cleanText((string)($r['page_desc'] ?? ''));
            $results[] = [
                'source_type' => 'cms_page',
                'wing'        => strtolower((string)($r['wing'] ?? 'general')),
                'title'       => $this->cleanText((string)($r['page_title'] ?? $slug)),
                'snippet'     => mb_substr($plain, 0, 320, 'UTF-8'),
                'url'         => $this->siteUrl($prefix . '/page/' . $slug),
                'score'       => ((float)($r['rel_score'] ?? 1.0)) * 2.0,
            ];
        }
        return $results;
    }

    protected function searchCirculars(string $cleanQuery, array $keywords, int $languageId, int $limit): array {
        $db = $this->CI->db;
        $results = [];

        if ($this->hasFulltext($db->dbprefix('circular_office_order'), 'ft_circulars')) {
            $sql = "SELECT cor_id, office, wing, date, description, description_hindi, description_bengali, pdf_name, url_link,
                           MATCH(description, description_hindi, description_bengali) AGAINST (? IN NATURAL LANGUAGE MODE) AS rel_score
                    FROM {$db->dbprefix('circular_office_order')}
                    WHERE MATCH(description, description_hindi, description_bengali) AGAINST (? IN NATURAL LANGUAGE MODE)
                    ORDER BY rel_score DESC, cor_id DESC
                    LIMIT ?";
            $rows = $db->query($sql, [$cleanQuery, $cleanQuery, $limit])->result_array();
        } else {
            $db->select('cor_id, office, wing, date, description, description_hindi, description_bengali, pdf_name, url_link, 1.0 AS rel_score')
                ->from('circular_office_order')
                ->group_start();
            foreach (array_slice($keywords, 0, 3) as $idx => $kw) {
                if ($idx === 0) {
                    $db->like('description', $kw);
                } else {
                    $db->or_like('description', $kw);
                }
            }
            $db->group_end()->order_by('cor_id', 'DESC')->limit($limit);
            $rows = $db->get()->result_array();
        }

        foreach ($rows as $r) {
            $title = $this->pickLocalized($r, 'description', $languageId);
            if ($title === '') continue;
            $office = (string)($r['office'] ?? 'AGAE');
            $folder = $this->officeToFilesDir($office);
            $prefix = $this->officeToRoutePrefix($office);
            $pdf = trim((string)($r['pdf_name'] ?? ''));
            $url = $pdf !== '' ? $this->siteUrl('files/' . $folder . '/' . rawurlencode($pdf)) : $this->siteUrl($prefix . '/circular_office_order');
            $results[] = [
                'source_type' => 'circular',
                'wing'        => strtolower((string)($r['wing'] ?? 'administration')),
                'title'       => mb_substr($title, 0, 140, 'UTF-8'),
                'snippet'     => mb_substr($title, 0, 280, 'UTF-8'),
                'url'         => $url,
                'score'       => ((float)($r['rel_score'] ?? 1.0)) * 1.8,
            ];
        }
        return $results;
    }

    protected function searchTenders(string $cleanQuery, array $keywords, int $languageId, int $limit): array {
        $db = $this->CI->db;
        $results = [];

        if ($this->hasFulltext($db->dbprefix('tender_notice'), 'ft_tenders')) {
            $sql = "SELECT tender_id, office, wing, closing_date, description, description_hindi, description_bengali, pdf_name, url_link,
                           MATCH(description, description_hindi, description_bengali) AGAINST (? IN NATURAL LANGUAGE MODE) AS rel_score
                    FROM {$db->dbprefix('tender_notice')}
                    WHERE MATCH(description, description_hindi, description_bengali) AGAINST (? IN NATURAL LANGUAGE MODE)
                    ORDER BY rel_score DESC, tender_id DESC
                    LIMIT ?";
            $rows = $db->query($sql, [$cleanQuery, $cleanQuery, $limit])->result_array();
        } else {
            $db->select('tender_id, office, wing, closing_date, description, description_hindi, description_bengali, pdf_name, url_link, 1.0 AS rel_score')
                ->from('tender_notice')
                ->group_start();
            foreach (array_slice($keywords, 0, 3) as $idx => $kw) {
                if ($idx === 0) {
                    $db->like('description', $kw);
                } else {
                    $db->or_like('description', $kw);
                }
            }
            $db->group_end()->order_by('tender_id', 'DESC')->limit($limit);
            $rows = $db->get()->result_array();
        }

        foreach ($rows as $r) {
            $title = $this->pickLocalized($r, 'description', $languageId);
            if ($title === '') continue;
            $office = (string)($r['office'] ?? 'AGAE');
            $folder = $this->officeToFilesDir($office);
            $prefix = $this->officeToRoutePrefix($office);
            $pdf = trim((string)($r['pdf_name'] ?? ''));
            $url = $pdf !== '' ? $this->siteUrl('files/' . $folder . '/' . rawurlencode($pdf)) : $this->siteUrl($prefix . '/tender_notice');
            $results[] = [
                'source_type' => 'tender',
                'wing'        => strtolower((string)($r['wing'] ?? 'administration')),
                'title'       => mb_substr($title, 0, 140, 'UTF-8'),
                'snippet'     => mb_substr($title . (!empty($r['closing_date']) ? ' (Closing: ' . $r['closing_date'] . ')' : ''), 0, 280, 'UTF-8'),
                'url'         => $url,
                'score'       => ((float)($r['rel_score'] ?? 1.0)) * 1.6,
            ];
        }
        return $results;
    }

    protected function searchDocumentIndex(string $cleanQuery, array $keywords, int $languageId, int $limit): array {
        $db = $this->CI->db;
        $table = $db->dbprefix('document_index');
        if (!$db->table_exists('document_index')) {
            return [];
        }
        $results = [];
        if ($this->hasFulltext($table, 'ft_doc_index')) {
            $sql = "SELECT source_type, office_code, title, url, extracted_text,
                           MATCH(title, extracted_text) AGAINST (? IN NATURAL LANGUAGE MODE) AS rel_score
                    FROM {$table}
                    WHERE language_id IN (?, 1)
                      AND MATCH(title, extracted_text) AGAINST (? IN NATURAL LANGUAGE MODE)
                    ORDER BY rel_score DESC
                    LIMIT ?";
            $rows = $db->query($sql, [$cleanQuery, $languageId, $cleanQuery, $limit])->result_array();
        } else {
            return [];
        }

        foreach ($rows as $r) {
            $results[] = [
                'source_type' => (string)($r['source_type'] ?? 'document'),
                'wing'        => 'general',
                'title'       => $this->cleanText((string)($r['title'] ?? '')),
                'snippet'     => mb_substr($this->cleanText((string)($r['extracted_text'] ?? '')), 0, 320, 'UTF-8'),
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
        $stripped = preg_replace('/[^\p{L}\p{N}\s\-]+/u', ' ', $query);
        return trim((string)preg_replace('/\s+/u', ' ', (string)$stripped));
    }

    /**
     * @return array<int, string>
     */
    protected function extractKeywords(string $cleanQuery): array {
        $stop = ['what', 'when', 'where', 'which', 'who', 'whom', 'how', 'does', 'have', 'from', 'this', 'that', 'with', 'about', 'the', 'for', 'are', 'can', 'and', 'tell', 'show', 'give', 'please', 'find', 'search', 'details', 'information'];
        $parts = explode(' ', mb_strtolower($cleanQuery, 'UTF-8'));
        return array_values(array_filter($parts, static function (string $w) use ($stop): bool {
            return mb_strlen($w, 'UTF-8') > 2 && !in_array($w, $stop, true);
        }));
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
        foreach (['/usr/bin/pdftotext', '/usr/local/bin/pdftotext'] as $bin) {
            if (is_file($bin) && is_executable($bin)) {
                return $bin;
            }
        }
        return null;
    }
}
