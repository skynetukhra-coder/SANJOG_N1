<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once __DIR__ . '/AiNluEngine.php';
require_once __DIR__ . '/AiKnowledgeResponder.php';

/**
 * SANJOG 2.0 Enterprise AI Help Desk & Query Assistant Service
 *
 * Architecture:
 * 1. AiNluEngine: Domain spell correction, Hinglish/Banglish semantic expansion,
 *    critical 2-letter IA&AD acronym preservation, and multi-turn context tracking.
 * 2. AiKnowledgeResponder: Grounded institutional advisories backed by live MySQL
 *    records, WBS (DCRB) Rules 1971, WB GPF Rules, CCS Leave Rules, and e-HRMS 2.0.
 * 3. Confidence-Scored Intent Matrix + Composite Query Synthesis (multi-part answers).
 * 4. High-Precision Database FAQ Matcher across 89+ trilingual official FAQs.
 * 5. Grounded RAG Search + Local Advisory Synthesis (or pluggable AWS/OpenAI LLM).
 */
class QueryAssistantService {

    protected $CI;
    protected static $faqCache = [];
    protected static $gpfRateCache = null;

    /** @var AiNluEngine */
    protected $nlu;

    public function __construct() {
        if (function_exists('get_instance')) {
            $this->CI = get_instance();
            if (isset($this->CI->load)) {
                $this->CI->load->database();
            }
        }
        $this->nlu = new AiNluEngine();
    }

    /**
     * Fetch latest notified GPF interest rate from rate_of_interest table (fallback 7.1).
     *
     * @return string
     */
    protected function getCurrentGpfRate() {
        if (self::$gpfRateCache !== null) {
            return self::$gpfRateCache;
        }
        if (!class_exists('CacheService')) {
            require_once __DIR__ . '/CacheService.php';
        }
        $cache = new CacheService();
        $rate = $cache->remember('gpf_current_rate', 600, function () {
            $fallback = '7.1';
            if (isset($this->CI->db)) {
                $row = $this->CI->db->select('intrst_rate')
                    ->from('gpf_cases_and_refs')
                    ->where('record_type', 'ROI')
                    ->order_by('COALESCE(legacy_id, id)', 'DESC', false)
                    ->limit(1)
                    ->get()
                    ->row_array();
                if ($row && !empty($row['intrst_rate']) && is_numeric($row['intrst_rate'])) {
                    return rtrim(rtrim(number_format((float)$row['intrst_rate'], 2, '.', ''), '0'), '.');
                }
            }
            return $fallback;
        });
        self::$gpfRateCache = (string)$rate;
        return self::$gpfRateCache;
    }

    /**
     * Word/phrase boundary matcher (Unicode-safe).
     */
    protected function hasWord(string $text, array $terms): bool {
        return $this->nlu->hasAny($text, $terms);
    }

    /**
     * Detect user query script/session language (1=English, 2=Hindi, 3=Bengali).
     */
    protected function detectQueryLanguage(string $text = '', ?int $explicitLang = null): int {
        if ($explicitLang !== null && in_array($explicitLang, [1, 2, 3], true)) {
            return $explicitLang;
        }
        if ($text !== '') {
            if (preg_match('/[\x{0900}-\x{097F}]/u', $text)) {
                return 2;
            }
            if (preg_match('/[\x{0980}-\x{09FF}]/u', $text)) {
                return 3;
            }
        }
        if (isset($this->CI->session) && $this->CI->session->userdata('language_id')) {
            $lid = (int)$this->CI->session->userdata('language_id');
            if (in_array($lid, [1, 2, 3], true)) {
                return $lid;
            }
        }
        return 1;
    }

    /**
     * Identify small-talk or clearly off-topic external subjects cleanly.
     */
    protected function getOutOfScopeResponse(string $q, int $langId = 1): ?array {
        $smallTalk = [
            'how are you', 'how r u', 'who are you', 'what is your name', 'your name',
            'thank you', 'thanks', 'thx', 'ok', 'okay', 'bye', 'goodbye', 'good bye',
            'nice', 'great', 'cool', 'good job', 'awesome',
            'नमस्ते', 'नमस्कार', 'धन्यवाद', 'शुक्रिया', 'आप कौन हैं', 'तुम कौन हो', 'ठीक है',
            'নমস্কার', 'ধন্যবাদ', 'কেমন আছেন', 'আপনি কে', 'হ্যালো', 'ঠিক আছে'
        ];
        $trimmedTalk = (string)preg_replace('/^[\s\?!\.,।]+|[\s\?!\.,।]+$/u', '', $q);
        if (in_array($trimmedTalk, $smallTalk, true)) {
            if ($langId === 2) {
                return [
                    'reply' => "मैं <strong>संयोग 2.0 आधिकारिक एआई सहायक</strong> हूँ (प्रधान महालेखाकार (लेखा एवं हकदारी), पश्चिम बंगाल कार्यालय)।<br/><br/>"
                        . "आप मुझसे <strong>पेंशन और पीपीओ स्थिति, जीपीएफ नियम व ब्याज दर, राज्य लेखा एवं वीएलसी, कर्मचारी पोर्टल, फॉर्म-16, आरटीआई, अधिकारी निर्देशिका या ई-एचआरएमएस 2.0</strong> के बारे में पूछ सकते हैं।",
                    'type' => 'answer',
                    'wing' => null,
                    'menu_title' => 'त्वरित श्रेणियां',
                    'menu_items' => [
                        ['title' => 'सेवा विंग चुनें', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'पेंशन, जीपीएफ, लेखा और प्रशासन विकल्प देखें']
                    ],
                    'suggestions' => ['पेंशन स्थिति', 'जीपीएफ ब्याज दर', 'अवकाश नियम', 'कार्यालय समय'],
                    'source' => 'SANJOG Assistant (Hindi)'
                ];
            }
            if ($langId === 3) {
                return [
                    'reply' => "আমি <strong>সংযোগ ২.০ অফিসিয়াল এআই সহায়ক</strong> (প্রধান মহাহিসাব নিয়ামক (এ অ্যান্ড ই), পশ্চিমবঙ্গ কার্যালয়)।<br/><br/>"
                        . "আপনি আমাকে <strong>পেনশন ও পিপিও স্ট্যাটাস, জিপিএফ নিয়ম ও সুদের হার, রাজ্য হিসাব ও ভিএলসি, কর্মচারী পোর্টাল, ফর্ম-১৬, আরটিআই, আধিকারিক তালিকা বা ই-এইচআরএমএস ২.০</strong> সম্পর্কে জিজ্ঞাসা করতে পারেন।",
                    'type' => 'answer',
                    'wing' => null,
                    'menu_title' => 'দ্রুত বিভাগসমূহ',
                    'menu_items' => [
                        ['title' => 'পরিষেবা বিভাগ নির্বাচন করুন', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'পেনশন, জিপিএফ, হিসাব ও প্রশাসন বিকল্প দেখুন']
                    ],
                    'suggestions' => ['পেনশন অবস্থা', 'জিপিএফ সুদের হার', 'ছুটির নিয়মাবলী', 'অফিসের সময়সূচি'],
                    'source' => 'SANJOG Assistant (Bengali)'
                ];
            }
            return [
                'reply' => "I am the <strong>SANJOG 2.0 Official AI Assistant</strong> for the Office of the Principal Accountant General (A&amp;E), West Bengal.<br/><br/>"
                    . "You may ask me in natural language (or in Hindi / Bengali) about <strong>Pension &amp; PPO tracking, Gratuity/Commutation, GPF accounts &amp; missing credits, State Accounts &amp; VLC, Executive Officers &amp; helplines, RTI, Form-16, Tenders/Circulars, or e-HRMS 2.0</strong>.",
                'type' => 'answer',
                'wing' => null,
                'menu_title' => null,
                'menu_items' => [],
                'suggestions' => ['Track Pension Status', 'Current GPF Interest Rate', 'Who is the Accountant General?', 'Office Working Hours'],
                'source' => 'SANJOG AI Help Desk'
            ];
        }

        if ($this->hasWord($q, ['weather', 'temperature', 'forecast', 'rain', 'humidity', 'python', 'javascript', 'java', 'html', 'css', 'sql', 'cricket', 'score', 'movie', 'song', 'recipe', 'bitcoin', 'crypto', 'stock market', 'horoscope', 'joke'])) {
            return $this->getFallbackResponse(
                "I can only answer official queries related to <strong>O/o Pr. Accountant General (A&amp;E), West Bengal</strong> — including Pension, GPF, State Accounts, Circulars/Tenders, RTI, and Employee / e-HRMS 2.0 services.",
                $langId,
                false
            );
        }
        return null;
    }

    /**
     * Process an incoming user prompt using NLU + Context + Scored Intents + FAQ + Grounded RAG.
     *
     * @param string $query
     * @param string $userType
     * @param array  $conversationHistory
     * @return array<string, mixed>
     */
    public function processQuery($query, $userType = 'GUEST', array $conversationHistory = []) {
        $safeQuery = (string)preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', (string)$query);

        // Security check: XSS / dangerous HTML / script payloads
        if (preg_match('/<\s*\/?\s*(?:script|iframe|object|embed|svg|style|link|meta|form|img|body)\b/i', (string)$query)
            || preg_match('/(?:javascript:|data\s*:\s*text\/html|\bon[a-z]+\s*=|alert\s*\()/i', (string)$query)) {
            return $this->getFallbackResponse(null, 1, false);
        }

        $raw = trim(strip_tags($safeQuery));
        $q = mb_strtolower($raw, 'UTF-8');
        $analysis = $this->nlu->analyze($raw);
        $langId = $this->detectQueryLanguage($raw, $analysis['requested_lang'] ?? null);

        // 0. Explicit Directory / Main Menu Triggers
        if (empty($q) || in_array($q, ['main_menu', 'restart', 'reset', 'menu', 'start', 'home', 'back to main categories', '« back to main categories', 'back to main menu', 'categories', 'मुख्य मेनू', 'প্রধান মেনু'], true)) {
            return $this->getMainMenuResponse(null, $langId);
        }

        // 1. Wing Sub-Menu Browsing Triggers
        if (in_array($q, ['menu_pension', 'pension concern', 'pension', 'selected: pension concern', '« back to pension menu', 'pension menu', 'पेंशन संबंधी सहायता', 'পেনশন সংক্রান্ত সহায়তা'], true)) {
            return $this->getPensionMenuResponse();
        }
        if (in_array($q, ['menu_fund', 'menu_gpf', 'gpf concern', 'gpf (fund) concern', 'fund', 'gpf', 'selected: gpf (fund) concern', '« back to gpf menu', 'gpf menu', 'जीपीएफ (निधि) संबंधी सहायता', 'জিপিএফ (তহবিল) সহায়তা'], true)) {
            return $this->getFundMenuResponse();
        }
        if (in_array($q, ['menu_accounts', 'accounts concern', 'accounts', 'selected: accounts concern', '« back to accounts menu', 'accounts menu', 'लेखा संबंधी सहायता', 'হিসাব (অ্যাকাউন্টস) সহায়তা'], true)) {
            return $this->getAccountsMenuResponse();
        }
        if (in_array($q, ['menu_administration', 'menu_admin', 'administrative concern', 'administration', 'admin', 'selected: administrative concern', '« back to administration menu', 'administration menu', 'प्रशासनिक सहायता', 'প্রশাসনিক সহায়তা'], true)) {
            return $this->getAdminMenuResponse();
        }

        // 2. Greetings & Greeting-Prefix Stripping
        $pureGreetings = ['hi', 'hello', 'hey', 'namaskar', 'namaste', 'good morning', 'good afternoon', 'good evening', 'greetings', 'help', 'halo', 'नमस्ते', 'नमस्कार', 'सुप्रभात', 'शुभ संध्या', 'मदद', 'सहायता', 'নমস্কার', 'হ্যালো', 'হাই', 'সুপ্রভাত', 'সাহায্য'];
        $qNoPunct = trim((string)preg_replace('/[!.,?।]+$/u', '', $q));
        if (in_array($qNoPunct, $pureGreetings, true)) {
            $welcome = $this->getMainMenuResponse(null, $langId);
            $welcome['type'] = 'answer';
            return $welcome;
        }
        if (preg_match('/^(?:hi|hello|hey|namaskar|namaste|greetings|good\s+morning|good\s+afternoon|good\s+evening|halo|नमस्ते|नमस्कार|নমস্কার|হ্যালো)[\s,!.:;\-।]+(.+)$/iu', $raw, $gMatch)) {
            $raw = trim($gMatch[1]);
            $q = mb_strtolower($raw, 'UTF-8');
            $analysis = $this->nlu->analyze($raw);
            $langId = $this->detectQueryLanguage($raw, $analysis['requested_lang'] ?? null);
        }

        // 3. Out-of-Scope & Small-Talk Handling
        $outOfScope = $this->getOutOfScopeResponse($q, $langId);
        if ($outOfScope !== null) {
            return $outOfScope;
        }

        // 4. Confidential Pension Case / PPO Lookup (with non-pension numeric guardrails)
        $aug = $analysis['augmented'];
        $identifier = $this->extractPensionCaseIdentifier($raw, $aug);
        if ($identifier !== '') {
            return $this->handlePensionIdentifierLookup($identifier);
        }

        $responder = new AiKnowledgeResponder($this->CI->db ?? null, $this->getCurrentGpfRate());

        // 5. Multi-Turn Conversation Context & Follow-up Resolution
        $ctx = $this->nlu->resolveContext($analysis, $conversationHistory);
        if (!empty($ctx['wants_lang_switch']) && !empty($ctx['active_topic'])) {
            $switched = $responder->respond((string)$ctx['active_topic'], $langId);
            if ($switched !== null) {
                return $switched;
            }
        }

        // Check if query asks specifically about a formal FAQ sentence / rare exact rule first when unambiguous
        // Wait: Score institutional intents cleanly first!
        $rankedIntents = $this->scoreIntents($analysis, $ctx);
        $topIntent = $rankedIntents[0] ?? null;
        $secondIntent = $rankedIntents[1] ?? null;

        // If user asked a follow-up ("What documents or nomination does it require?", "How long does it take?"),
        // anchor to the prior turn's topic when the follow-up doesn't introduce a higher-scoring independent topic.
        if (!empty($ctx['is_followup']) && !empty($ctx['active_topic'])) {
            $aspect = $this->detectFollowupAspect($aug);
            $topScore = $topIntent['score'] ?? 0;
            $topKey = $topIntent['key'] ?? '';
            $isPureContactAnchor = ($topKey === 'contact_hours' && !$this->hasWord($aug, ['office', 'address', 'working hours', 'location', 'pincode']));
            // Keep follow-up anchored to previous domain unless user explicitly pivoted to a strong standalone topic
            if ($topScore < 72 || $isPureContactAnchor || in_array($topKey, ['gpf_nomination', 'pension_docs'], true)) {
                $anchored = $responder->respond((string)$ctx['active_topic'], $langId, $aspect);
                if ($anchored !== null) {
                    return $anchored;
                }
            }
        }

        // 6. Specific Notice / Circular / Tender Search vs General Latest Feed
        if ($topIntent && $topIntent['key'] === 'rag_specific_notice') {
            $ragSpecific = $this->tryRagAndLlmSynthesis($aug, $conversationHistory, $langId, $raw);
            if ($ragSpecific !== null) {
                return $ragSpecific;
            }
            // Fallback to most relevant live feed
            if ($this->hasWord($aug, ['tender', 'tenders', 'eoi', 'rfp', 'procurement', 'waste paper'])) {
                return $responder->respond('tenders_feed', $langId);
            }
            if ($this->hasWord($aug, ['whats new', "what's new", 'announcement', 'missing mobile', 'minus balance'])) {
                return $responder->respond('whats_new_feed', $langId);
            }
            return $responder->respond('circulars_feed', $langId);
        }

        // 7. Check whether an exact / ultra-specific DB FAQ outranks a broad rule intent
        $dbFaqMatch = $this->findBestDatabaseFaqMatch($analysis, $langId);
        if ($dbFaqMatch && ($dbFaqMatch['_match_score'] ?? 0) >= 24.0 && (!$topIntent || $topIntent['score'] < 75)) {
            return $this->formatDatabaseFaqResponse($dbFaqMatch, $langId);
        }

        // 8. Dispatch Top Confidence Intent (or Composite Multi-Intent Answer)
        if ($topIntent && $topIntent['score'] >= 50) {
            $primaryResp = $responder->respond($topIntent['key'], $langId);
            if ($primaryResp !== null) {
                if ($secondIntent && $secondIntent['score'] >= 52 && $this->areComposableIntents($topIntent['key'], $secondIntent['key'])) {
                    $secondaryResp = $responder->respond($secondIntent['key'], $langId);
                    if ($secondaryResp !== null) {
                        return $responder->composeMultiple($primaryResp, $secondaryResp);
                    }
                }
                return $primaryResp;
            }
        }

        // 9. Standard High-Precision Database FAQ Match
        if ($dbFaqMatch) {
            return $this->formatDatabaseFaqResponse($dbFaqMatch, $langId);
        }

        // 10. Grounded RAG Retrieval + Synthesized Local Advisory (or Pluggable AWS/OpenAI LLM)
        $ragResponse = $this->tryRagAndLlmSynthesis($aug, $conversationHistory, $langId, $raw);
        if ($ragResponse !== null) {
            return $ragResponse;
        }

        // 11. Graceful Clarification / Non-Robotic Fallback
        $isGibberish = $this->looksLikeGibberish($raw, $analysis['tokens']);
        return $this->getFallbackResponse(null, $langId, $isGibberish);
    }

    /**
     * Extract explicit Pension Application / PPO Number without tripping on pincodes, pay amounts, or years.
     */
    protected function extractPensionCaseIdentifier(string $raw, string $aug): string {
        $hasPensionLookupContext = $this->hasWord($aug, ['pension', 'ppo', 'gpo', 'cpo', 'fppo', 'case', 'application', 'appln', 'track', 'status', 'check']);
        $hasNonPensionNumericContext = $this->hasWord($aug, ['pincode', 'pin', 'postal', 'mobile', 'phone', 'epabx', 'fax', 'pay', 'salary', 'basic', 'gpf', 'rupees', 'rs', 'gratuity', 'ceiling', 'year', 'form']);

        if (preg_match('/^\s*(?:\d{7,15}|\d{3,10}\/[a-z]{2,8})\s*$/i', $raw)) {
            return trim($raw);
        }
        if ($hasPensionLookupContext && !$hasNonPensionNumericContext && preg_match('/\b\d{6,15}\b/', $raw, $numMatches)) {
            return trim($numMatches[0]);
        }
        if (preg_match('/(?:pension|ppo|gpo|cpo|case|application|appln)\s*(?:no\.?|number|id)?\s*[:#\-]?\s*([a-z0-9\-\/]{4,20})/i', $raw, $matches)) {
            $candidate = trim($matches[1]);
            if (preg_match('/\d/', $candidate) && !in_array(strtolower($candidate), ['status', 'case', 'rules', 'details', 'info', 'track', 'check', 'my', 'the', 'how', 'calculated', 'eligibility', 'benefits'], true)) {
                return $candidate;
            }
        }
        return '';
    }

    /**
     * Serve authenticated Pension Case status or enforce OTP privacy wall cleanly.
     *
     * @return array<string, mixed>
     */
    protected function handlePensionIdentifierLookup(string $identifier): array {
        $pensionSessionApp = isset($this->CI->session) ? (string)$this->CI->session->userdata('pension_auth') : '';
        $isOtpOk = isset($this->CI->session) && $this->CI->session->userdata('pension_otp_verified') === TRUE && $pensionSessionApp !== '';
        $isVerifiedPensioner = $isOtpOk && (strcasecmp($pensionSessionApp, $identifier) === 0 || $this->isIdentifierOwnedByVerifiedPensioner($pensionSessionApp, $identifier));

        if (!$isVerifiedPensioner) {
            return [
                'reply' => "<strong>Pensioner Authentication Required:</strong><br/><br/>"
                    . "For pensioner privacy and data protection, individual Pension Case / PPO status details for <code>" . htmlspecialchars($identifier, ENT_QUOTES, 'UTF-8') . "</code> are accessible only after OTP verification on the official Pension Portal.",
                'type' => 'answer',
                'wing' => 'pension',
                'menu_title' => null,
                'menu_items' => [],
                'action_links' => [
                    ['title' => 'Pension Portal Login (OTP)', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                    ['title' => 'Public Case Tracker', 'url' => base_url('pension/final_payment_cases'), 'icon' => 'fa-search'],
                ],
                'suggestions' => ['How to download e-PPO copy?', 'Required pension documents', 'Pension Facilitation Cell helpline'],
                'source' => 'Pension Privacy Guard'
            ];
        }

        $caseResult = $this->queryPensionStatus($identifier);
        return [
            'reply' => $caseResult ?: "No active record found for identifier <code>" . htmlspecialchars($identifier, ENT_QUOTES, 'UTF-8') . "</code>.",
            'type' => 'case_result',
            'wing' => 'pension',
            'menu_title' => null,
            'menu_items' => [],
            'action_links' => [
                ['title' => 'Download e-PPO Copy', 'url' => base_url('pension/pensioners_copy_download'), 'icon' => 'fa-download'],
                ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
            ],
            'suggestions' => ['How to download e-PPO copy?', 'Commutation rules', 'Pension Facilitation Cell contact'],
            'source' => 'Pension Database (agb_pension_master)'
        ];
    }

    protected function detectFollowupAspect(string $aug): ?string {
        if ($this->hasWord($aug, ['nomination', 'nominate', 'nominee', 'form a', 'form b'])) {
            return 'nomination';
        }
        if ($this->hasWord($aug, ['document', 'documents', 'checklist', 'paper', 'papers', 'required', 'require'])) {
            return 'documents';
        }
        return null;
    }

    /**
     * Confidence-scored Intent Matrix replacing brittle sequential if/else ordering.
     * Evaluates all domain signals + negative guards so specific multi-term queries never get hijacked.
     *
     * @param array<string, mixed> $analysis
     * @param array<string, mixed> $ctx
     * @return array<int, array{key:string, score:int}>
     */
    protected function scoreIntents(array $analysis, array $ctx): array {
        $q = $analysis['augmented'];
        $rawLower = $analysis['lower'];
        $scores = [];

        $add = static function (string $key, int $pts) use (&$scores): void {
            if ($pts <= 0) return;
            $scores[$key] = ($scores[$key] ?? 0) + $pts;
        };
        $pen = static function (string $key, int $pts) use (&$scores): void {
            if (isset($scores[$key])) {
                $scores[$key] = max(0, $scores[$key] - $pts);
            }
        };

        // --- SPECIFIC LIVE NOTICES / CIRCULARS / TENDERS (RAG-FIRST vs LATEST FEED) ---
        if ($this->hasWord($q, ['whats new', "what's new", 'announcement', 'announcements']) && !$this->hasWord($q, ['missing', 'minus', 'ais', 'ssa', 'tender', 'circular'])) {
            $add('whats_new_feed', 85);
        }
        if ($this->hasWord($q, ['circular', 'circulars', 'office order', 'office orders']) && $this->hasWord($q, ['all', 'latest', 'recent', 'list', 'show']) && count($analysis['keywords']) <= 4) {
            $add('circulars_feed', 85);
        } elseif ($this->hasWord($q, ['circular', 'circulars', 'office order', 'office orders', 'dearness relief', 'missing mobile', 'minus balance'])
            || ($this->hasWord($q, ['notice', 'notices', 'notification']) && $this->hasWord($q, ['gpf', 'mobile', 'minus balance', 'dearness', 'judicial', 'aicte', 'ssa', 'waste paper']))) {
            $add('rag_specific_notice', 78);
            if ($this->hasWord($q, ['judicial', 'dearness relief', 'haryana', 'maharashtra', 'puducherry', 'aicte', 'missing mobile', 'minus balance', 'ais', 'waste paper', 'air conditioner', 'photocopier', 'pre-printed'])) {
                $add('rag_specific_notice', 35);
            }
        }
        if ($this->hasWord($q, ['tender', 'tenders', 'procurement', 'eoi', 'rfp', 'quotation']) && strpos($q, 'legal tender') === false) {
            if ($this->hasWord($q, ['waste paper', 'air conditioner', 'amc', 'photocopier', 'printed', 'specific'])) {
                $add('rag_specific_notice', 84);
            } else {
                $add('tenders_feed', 78);
            }
        }

        // --- FORMS REPOSITORY & MULTI-OFFICE ARCHITECTURE ---
        if ($this->hasWord($q, ['download form', 'download forms', 'list of forms', 'form 102', 'form 103', 'form 32', 'form 33', 'form 25a', 'form 25c', 'med-97', 'med 97', 'application form'])
            || ($this->hasWord($q, ['forms', 'form']) && $this->hasWord($q, ['download', 'earned leave', 'gpf', 'ltc', 'medical']))) {
            $add('download_forms', 94);
        }
        if ($this->hasWord($q, ['gssa', 'aggssa', 'ersa', 'agersa', 'audit office', 'audit offices', 'audit-i', 'audit-ii'])) {
            $add('audit_offices', 90);
        }

        // --- HUMAN ESCALATION / GRIEVANCE ---
        if ($this->hasWord($q, ['dispute', 'complaint', 'grievance', 'human support', 'human agent', 'speak with a human', 'talk to human', 'not resolved', 'wrong deduction', 'escalate', 'cpgrams'])) {
            $add('grievance', 82);
        }

        // --- EXECUTIVE DIRECTORY / WELFARE OFFICER / PFC ---
        if ($this->hasWord($q, ['welfare officer', 'welfare'])) {
            $add('welfare_officer', 88);
        }
        if ($this->hasWord($q, ['facilitation cell', 'pfc', 'pension cell'])) {
            $add('pfc_helpline', 90);
        }
        if ($this->hasWord($q, ['accountant general', 'principal accountant general', 'pag', 'deputy accountant general', 'dag', 'group officer', 'branch officer', 'branch officers', 'head of office'])) {
            if ($this->hasWord($q, ['who', 'current', 'name', 'head', 'phone', 'email', 'contact', 'directory', 'charge', 'fund', 'pension', 'admin', 'accounts'])) {
                $add('officers_directory', 88);
            }
        }

        // --- PENSION WING ---
        if ($this->hasWord($q, ['disappear', 'disappears', 'disappearance', 'untraceable', 'missing employee', 'missing person'])) {
            $add('pension_disappear', 84);
        }
        if ($this->hasWord($q, ['life certificate', 'jeevan pramaan', 'digital life certificate'])) {
            $add('pension_life_cert', 92);
        }
        if ($this->hasWord($q, ['ppo copy', 'download pensioner copy', 'pensioner copy', 'download ppo', 'get ppo', 'lost ppo', 'duplicate ppo', 'e-ppo', 'misplaces'])
            || ($this->hasWord($q, ['lost', 'duplicate', 'misplaced', 'misplace']) && $this->hasWord($q, ['ppo', 'fppo', 'pension payment order']))) {
            $add('ppo_download', 88);
        }
        if ($this->hasWord($q, ['transfer']) && $this->hasWord($q, ['pension', 'treasury', 'bank', 'ppo', 'ssa', 'other state', 'district', 'kolkata', 'murshidabad'])) {
            $add('pension_transfer', 90);
        }
        if ($this->hasWord($q, ['check pension status', 'track pension', 'pension status', 'ppo status', 'case status'])
            || ($this->hasWord($q, ['track', 'check', 'status']) && $this->hasWord($q, ['pension', 'ppo', 'case']) && !$this->hasWord($q, ['copy', 'download', 'duplicate', 'lost', 'gpf']))) {
            $add('pension_status', 84);
        }
        if ($this->hasWord($q, ['commutation', 'commuted', 'commute']) && $this->hasWord($q, ['pension', 'rules', 'calculate', 'calculated', 'maximum', 'restoration', 'medical', '40%', 'formula', 'dr', 'dearness']) && strpos($q, 'family pension') === false) {
            $add('pension_commutation', 86);
        }
        if ($this->hasWord($q, ['gratuity', 'dcrg'])
            && ($this->hasWord($q, ['ceiling', 'maximum', 'max', 'limit', 'formula', 'rules', 'retiring', 'calculate', 'amount']) || count($analysis['keywords']) <= 3)
            && !$this->hasWord($q, ['minor', 'debts', 'court', 'lapses'])) {
            $add('pension_gratuity', 85);
            if ($this->hasWord($q, ['nomination', 'nominee', 'documents'])) {
                $add('pension_gratuity', 10);
            }
        }
        if (strpos($q, 'family pension') !== false
            && !$this->hasWord($q, ['commuted', 'commute', 'daughter', 'divorced', 'widowed', 'twins', 'remarriage', 'second', 'military', 'parents', 'income', 'disappear', 'disappears'])) {
            $add('pension_family', 82);
        }
        if ($this->hasWord($q, ['how is pension calculated', 'calculate pension', 'calculation of pension', 'pension formula', 'qualifying service'])
            && strpos($q, 'commutation') === false && strpos($q, 'family') === false) {
            if ($this->hasWord($q, ['calculate', 'formula', 'how'])) {
                $add('pension_calc', 80);
            }
        }
        if ($this->hasWord($q, ['pension']) && $this->hasWord($q, ['documents', 'document', 'checklist', 'papers', 'required']) && !$this->hasWord($q, ['transfer', 'additional', 'family'])) {
            $add('pension_docs', 82);
        }
        if ($this->hasWord($q, ['medical allowance']) && !$this->hasWord($q, ['two pensions', 'both', 'service pension and family pension'])) {
            $add('pension_medical', 78);
        }

        // --- GPF (FUND) WING ---
        if ($this->hasWord($q, ['missing credit', 'missing credits', 'unposted'])
            || ($this->hasWord($q, ['missing', 'discrepancy', 'not credited', 'not appearing', 'not reflected']) && $this->hasWord($q, ['gpf', 'pf', 'subscription', 'deduction', 'statement', 'amount']))) {
            $add('gpf_missing_credit', 94);
            if ($this->hasWord($q, ['missing mobile', 'mobile number', 'minus balance'])) {
                $pen('gpf_missing_credit', 65);
            }
        }
        if ($this->hasWord($q, ['interest rate', 'interest rates', 'gpf rate', 'rate of interest'])
            || ($this->hasWord($q, ['interest', 'rate']) && $this->hasWord($q, ['gpf', 'pf', 'provident fund']))) {
            if (!$this->hasWord($q, ['hba', 'house building loan', 'car loan', 'personal loan', 'fd', 'fixed deposit'])) {
                $add('gpf_interest', 84);
            }
        }
        if ($this->hasWord($q, ['final withdrawal', 'final payment', '10a', '10b']) && $this->hasWord($q, ['gpf', 'pf', 'provident fund', 'fund', 'retirement', 'form'])) {
            $add('gpf_final_payment', 90);
        }
        if ($this->hasWord($q, ['part-final', 'non-refundable', 'gpf advance', 'gpf loan', 'temporary advance', 'refundable advance'])
            || ($this->hasWord($q, ['advance', 'withdrawal']) && $this->hasWord($q, ['gpf', 'pf', 'provident fund']))) {
            $add('gpf_advance', 96);
        }
        if ($this->hasWord($q, ['gpf balance', 'gpf statement', 'account statement', 'download gpf slip', 'gpf slip', 'epassbook', 'passbook', 'check gpf', 'gpf account'])
            || ($this->hasWord($q, ['balance', 'statement']) && $this->hasWord($q, ['gpf', 'pf', 'provident fund', 'subscriber', 'annual', 'closing']))) {
            if (!$this->hasWord($q, ['leave', 'casual', 'earned', 'hpl', 'property', 'asset', 'income tax', 'bank', 'cash', 'missing mobile', 'minus balance'])) {
                $add('gpf_balance', 72);
            }
        }
        if ($this->hasWord($q, ['subscription']) && $this->hasWord($q, ['minimum', 'maximum', 'limit', 'how much', 'contribute', 'alter', 'reduce', 'increase', 'gpf'])) {
            if (!$this->hasWord($q, ['missing', 'not credited'])) {
                $add('gpf_subscription', 78);
            }
        }
        if ($this->hasWord($q, ['nominate', 'nomination']) && $this->hasWord($q, ['gpf', 'pf', 'provident fund', 'subscriber']) && !$this->hasWord($q, ['lta', 'arrear', 'gratuity', 'dcrg'])) {
            $add('gpf_nomination', 76);
        }

        // --- ADMINISTRATION, EMPLOYEE PORTAL & e-HRMS 2.0 ---
        if ($this->hasWord($q, ['house building', 'hba', 'festival advance', 'computer advance', 'vehicle advance', 'motorcar', 'scooter advance', 'employee loan', 'loan application'])) {
            $add('emp_loans', 72);
            if ($this->hasWord($q, ['gpf', 'pf', 'provident fund', 'non-refundable', 'part-final'])) {
                $pen('emp_loans', 55); // User asked about GPF withdrawal for house building, NOT departmental HBA loan!
            }
        }
        if ($this->hasWord($q, ['ehrms', 'service book', 'apar', 'encashment', 'ltc', 'joining report', 'reimbursement', 'passport', 'foreign visit', 'property statement', 'property return', 'immovable property'])
            || ($this->hasWord($q, ['transfer']) && !$this->hasWord($q, ['pension', 'treasury', 'bank', 'ppo', 'ssa', 'file transfer', 'fund transfer']))) {
            if (!$this->hasWord($q, ['mandatory', 'fixed assets', 'visa'])) {
                $add('ehrms_portal', 80);
            }
        }
        if ($this->hasWord($q, ['payslip', 'payslips', 'pfms', 'employee portal', 'login to employee', 'salary', 'salary slip', 'pay slip'])) {
            if ($this->hasWord($q, ['how', 'where', 'download', 'check', 'get', 'portal', 'pfms', 'ehrms', 'payslip', 'salary'])) {
                $add('payslip_dual', 82);
            }
        }
        if ($this->hasWord($q, ['leave', 'casual leave', 'earned leave', 'maternity leave', 'ccl', 'hpl', 'ccs leave'])) {
            if ($this->hasWord($q, ['leave', 'cl', 'el', 'hpl', 'ccl', 'ccs', 'entitlement', 'entitlements', 'rules', 'how much', 'days', 'how many']) && !$this->hasWord($q, ['encashment'])) {
                $add('leave_rules', 80);
            }
        }
        if ($this->hasWord($q, ['form 16', 'form-16']) || ($this->hasWord($q, ['income tax', 'tds']) && strpos($q, 'pension') === false)) {
            $add('form16', 82);
        }
        if ($this->hasWord($q, ['phone', 'contact', 'email', 'address', 'working hours', 'office hours', 'timings', 'recess', 'lunch', 'location', 'pincode', 'epabx'])
            || strpos($rawLower, 'where is the office') !== false
            || ($this->hasWord($q, ['opening', 'open', 'when', 'hours']) && $this->hasWord($q, ['office', 'kolkata']))) {
            if (!$this->hasWord($q, ['welfare officer', 'facilitation cell', 'accountant general', 'deputy accountant general', 'dag', 'rti', 'pio'])) {
                $add('contact_hours', 76);
            }
        }
        if ($this->hasWord($q, ['holiday', 'holidays', 'calendar']) && !$this->hasWord($q, ['google', 'outlook', 'bank holiday'])) {
            $add('holiday_list', 74);
        }
        if ($this->hasWord($q, ['rti', 'right to information', 'pio', 'public information officer', 'first appellate'])) {
            $add('rti_act', 86);
        }
        if ($this->hasWord($q, ['gradation', 'cadre list', 'seniority'])) {
            $add('gradation', 78);
        }

        // --- ACCOUNTS WING ---
        if ($this->hasWord($q, ['vlc', 'voucher level computerization', 'voucher level computerisation', 'monthly civil accounts'])) {
            $add('accounts_vlc', 82);
        }
        if (strpos($q, 'ac and dc') !== false || strpos($q, 'ac/dc') !== false || strpos($q, 'abstract contingency') !== false || $this->hasWord($q, ['dc bill', 'dc bills', 'ac bill', 'ac bills'])) {
            $add('ac_dc_bills', 86);
        }
        if (strpos($q, 'treasury inspection') !== false || ($this->hasWord($q, ['treasury']) && $this->hasWord($q, ['compilation', 'inspection']))) {
            $add('treasury_inspection', 84);
        }
        if ($this->hasWord($q, ['divisional accountant', 'da cadre', 'dage', 'cadre']) && $this->hasWord($q, ['training', 'exam', 'examination', 'examinations', 'work', 'how', 'result', 'results'])) {
            $add('da_cadre', 84);
        }

        // --- HINDI / BENGALI NATIVE SCRIPT BOOSTS ---
        if (preg_match('/[\x{0900}-\x{097F}\x{0980}-\x{09FF}]/u', $rawLower)) {
            if ($this->hasWord($rawLower, ['समय', 'कार्यालय', 'पता', 'हेल्पलाइन', 'संपर्क', 'फोन', 'সময়', 'সময়সূচি', 'কার্যালয়', 'অফিস', 'যোগাযোগ', 'ঠিকানা', 'ফোন'])) {
                $add('contact_hours', 86);
            }
            if ($this->hasWord($rawLower, ['अवकाश', 'छुट्टी', 'छुटियां', 'सीएल', 'ईएल', 'ছুটি', 'ছুটির'])) {
                $add('leave_rules', 86);
            }
            if ($this->hasWord($rawLower, ['जीपीएफ', 'ब्याज', 'निधि', 'पासबुक', 'प्रोविडेंट', 'জিপিএফ', 'সুদ', 'সুদের', 'তহবিল', 'পাসবুক', 'ব্যালেন্স'])) {
                $add($this->hasWord($rawLower, ['ब्याज', 'दर', 'সুদ', 'সুদের', 'হার']) ? 'gpf_interest' : 'gpf_balance', 88);
            }
            if ($this->hasWord($rawLower, ['पेंशन', 'पीपीओ', 'পেনশন', 'পিপিও', 'অবসর'])) {
                if ($this->hasWord($rawLower, ['कम्यूटेशन', 'কমিউটেশন'])) {
                    $add('pension_commutation', 88);
                } elseif ($this->hasWord($rawLower, ['ग्रेच्युटी', 'গ্র্যাচুইটি'])) {
                    $add('pension_gratuity', 88);
                } else {
                    $add('pension_status', 85);
                }
            }
            if ($this->hasWord($rawLower, ['वेतन', 'पर्ची', 'सैलरी', 'বেতন', 'স্লিপ'])) {
                $add('payslip_dual', 86);
            }
            if ($this->hasWord($rawLower, ['आरटीआई', 'सूचना', 'অধিকার', 'আরটিআই', 'তথ্যের'])) {
                $add('rti_act', 86);
            }
        }

        $ranked = [];
        foreach ($scores as $k => $v) {
            if ($v > 0) {
                $ranked[] = ['key' => $k, 'score' => $v];
            }
        }
        usort($ranked, static function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });
        return $ranked;
    }

    /**
     * Prevent merging closely redundant intents (e.g. contact_hours + holiday_list)
     * while allowing true multi-part questions (e.g. payslip + contact_hours, ppo + disappearance).
     */
    protected function areComposableIntents(string $k1, string $k2): bool {
        if ($k1 === $k2) return false;
        $redundantGroups = [
            ['pension_status', 'ppo_download', 'pension_docs'],
            ['gpf_balance', 'gpf_interest'],
            ['contact_hours', 'holiday_list'],
            ['ehrms_portal', 'leave_rules', 'payslip_dual'],
        ];
        foreach ($redundantGroups as $grp) {
            if (in_array($k1, $grp, true) && in_array($k2, $grp, true)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Format a DB FAQ match with safe HTML sanitization & up-to-date statutory notes if needed.
     *
     * @param array<string, mixed> $dbFaqMatch
     * @return array<string, mixed>
     */
    protected function formatDatabaseFaqResponse(array $dbFaqMatch, int $langId): array {
        $wing = strtolower((string)($dbFaqMatch['wing'] ?? 'general'));
        $ansHtml = $this->sanitizeFaqHtml((string)($dbFaqMatch['answer'] ?? ''));

        // Guard against outdated legacy DB figures
        if (strpos($ansHtml, '6,00,000') !== false || strpos($ansHtml, '600000') !== false) {
            $ansHtml .= "<br/><br/><em><strong>Updated Statutory Note:</strong> Under ROPA 2019, the maximum Gratuity (DCRG) ceiling was subsequently enhanced to <strong>₹20,00,000/-</strong>.</em>";
        }
        if (strpos($ansHtml, '300/-') !== false && stripos((string)($dbFaqMatch['question'] ?? ''), 'medical') !== false) {
            $ansHtml .= "<br/><br/><em><strong>Updated Notice:</strong> Please verify current revised Fixed Medical Allowance rates on the <a href='" . base_url('agae/page/latest-medical-allowances') . "' target='_blank' rel='noopener noreferrer'>Latest Medical Allowances</a> page.</em>";
        }

        $sugs = $wing === 'pension'
            ? ['Track Pension Case status', 'Commutation rules', 'Gratuity (DCRG) ceiling']
            : ($wing === 'fund'
                ? ['Current GPF interest rate', 'Missing GPF credits procedure', 'GPF Final Payment Form 10A']
                : ['Office working hours & contacts', 'e-HRMS 2.0 Portal', 'RTI Public Information Officer']);

        return [
            'reply' => "<strong>" . htmlspecialchars((string)$dbFaqMatch['question'], ENT_QUOTES, 'UTF-8') . "</strong><br/><br/>" . $ansHtml,
            'type' => 'answer',
            'wing' => $wing,
            'menu_title' => null,
            'menu_items' => [],
            'action_links' => $wing === 'pension'
                ? [['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in']]
                : ($wing === 'fund'
                    ? [['title' => 'GPF Subscriber Login', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in']]
                    : []),
            'suggestions' => $sugs,
            'source' => 'Official CAG FAQ (' . ucfirst($wing) . ' Wing)',
            'ai_mode' => 'local-faq',
        ];
    }

    /**
     * Grounded RAG Search + Official Institutional Local Advisory Synthesizer (or Remote AWS/OpenAI LLM).
     *
     * @return array<string, mixed>|null
     */
    protected function tryRagAndLlmSynthesis(string $searchQuery, array $conversationHistory = [], ?int $forcedLangId = null, ?string $displayRawQuery = null): ?array {
        $langId = $forcedLangId ?: $this->detectQueryLanguage($searchQuery);
        $rate = $this->getCurrentGpfRate();
        $rawForLlm = $displayRawQuery ?: $searchQuery;

        if (!class_exists('RagSearchService')) {
            require_once __DIR__ . '/RagSearchService.php';
        }
        if (!class_exists('LlmGatewayService')) {
            require_once __DIR__ . '/LlmGatewayService.php';
        }

        $ragService = new RagSearchService($this->CI);
        $docs = $ragService->search($searchQuery, $langId, 5);
        if (empty($docs) && $langId !== 1) {
            $docs = $ragService->search($searchQuery, 1, 5);
        }
        if (empty($docs)) {
            return null;
        }

        $typeHumanMap = [
            'circular'  => 'Circular / Office Order',
            'tender'    => 'Tender Notice',
            'whats_new' => "Official Notice (What's New)",
            'cms_page'  => 'Official Portal Guideline',
            'faq'       => 'Official CAG FAQ',
        ];

        $actionLinks = [];
        $citations = [];
        foreach (array_slice($docs, 0, 3) as $doc) {
            $url = trim((string)($doc['url'] ?? ''));
            $title = trim((string)($doc['title'] ?? 'Official Document'));
            $srcType = strtolower((string)($doc['source_type'] ?? 'doc'));
            $humanLabel = $typeHumanMap[$srcType] ?? 'Official Record';
            if ($url !== '') {
                $actionLinks[] = [
                    'title' => mb_substr($title, 0, 56, 'UTF-8') . " ({$humanLabel})",
                    'url'   => $url,
                    'icon'  => $srcType === 'circular' ? 'fa-file-pdf-o' : ($srcType === 'tender' ? 'fa-bullhorn' : 'fa-book'),
                ];
            }
            $citations[] = [
                'type'    => $srcType,
                'title'   => $title,
                'snippet' => (string)($doc['snippet'] ?? ''),
                'url'     => $url,
            ];
        }

        $gateway = new LlmGatewayService();
        if ($gateway->isRemoteConfigured()) {
            $llm = $gateway->synthesize($rawForLlm, $docs, $langId, $conversationHistory);
            if (!empty($llm['ok']) && !empty($llm['html'])) {
                $topWing = !empty($docs[0]['wing']) ? strtolower((string)$docs[0]['wing']) : 'general';
                return [
                    'reply'        => $llm['html'],
                    'type'         => 'answer',
                    'wing'         => $topWing,
                    'menu_title'   => null,
                    'menu_items'   => [],
                    'action_links' => $actionLinks,
                    'suggestions'  => ['Track Pension Status', "GPF {$rate}% Interest Rate", 'Office Working Hours'],
                    'source'       => 'SANJOG AI (' . strtoupper((string)$llm['provider']) . ')',
                    'ai_mode'      => (string)$llm['provider'],
                    'rag_sources'  => $citations,
                ];
            }
        }

        // Synthesize cohesive formal Indian Government advisory prose in Local RAG Mode
        $topWing = !empty($docs[0]['wing']) ? strtolower((string)$docs[0]['wing']) : 'general';
        $leadTitle = htmlspecialchars((string)($docs[0]['title'] ?? ''), ENT_QUOTES, 'UTF-8');
        $leadType = $typeHumanMap[strtolower((string)($docs[0]['source_type'] ?? ''))] ?? 'Official Record';

        if ($langId === 2) {
            $intro = "<strong>आधिकारिक अभिलेखों के आधार पर सूचना:</strong><br/>कार्यालय पोर्टल पर आपके प्रश्न से संबंधित निम्नलिखित प्रामाणिक {$leadType} उपलब्ध हैं:<br/>";
        } elseif ($langId === 3) {
            $intro = "<strong>সরকারি নথির ভিত্তিতে প্রাপ্ত তথ্য:</strong><br/>কার্যালয়ের পোর্টালে আপনার প্রশ্নের সাথে সম্পর্কিত নিচের প্রামাণ্য {$leadType}-সমূহ পাওয়া গেছে:<br/>";
        } else {
            $intro = "<strong>Official Institutional Reference — {$leadType}:</strong><br/>"
                . "Based on the verified records of the Office of the Principal Accountant General (A&amp;E), West Bengal, the most relevant official publication(s) matching your query are summarized below:<br/>";
        }

        $lines = [$intro];
        foreach (array_slice($docs, 0, 3) as $idx => $doc) {
            $num = $idx + 1;
            $t = htmlspecialchars((string)($doc['title'] ?? ''), ENT_QUOTES, 'UTF-8');
            $snip = trim((string)($doc['snippet'] ?? ''));
            $srcType = strtolower((string)($doc['source_type'] ?? 'doc'));
            $humanBadge = htmlspecialchars($typeHumanMap[$srcType] ?? 'Document', ENT_QUOTES, 'UTF-8');
            $u = trim((string)($doc['url'] ?? ''));

            // Avoid printing duplicate snippet text when snippet merely repeats title verbatim
            $cleanSnipCompare = mb_strtolower((string)preg_replace('/\s+/', ' ', $snip), 'UTF-8');
            $cleanTitleCompare = mb_strtolower((string)preg_replace('/\s+/', ' ', (string)($doc['title'] ?? '')), 'UTF-8');
            $extraBody = '';
            if ($cleanSnipCompare !== '' && $cleanSnipCompare !== $cleanTitleCompare && mb_strlen($cleanSnipCompare, 'UTF-8') > mb_strlen($cleanTitleCompare, 'UTF-8') + 12) {
                $extraBody = "<br/><span style='color:#475569; font-size:12.5px;'>" . htmlspecialchars($snip, ENT_QUOTES, 'UTF-8') . "</span>";
            }

            $titleLink = $u !== ''
                ? "<a href='" . htmlspecialchars($u, ENT_QUOTES, 'UTF-8') . "' target='_blank' rel='noopener noreferrer'><strong>{$t}</strong></a>"
                : "<strong>{$t}</strong>";

            $lines[] = "<br/><strong>{$num}. {$titleLink}</strong> <small style='color:#0f766e; font-weight:600;'>&middot; {$humanBadge}</small>{$extraBody}";
        }

        $sugs = $langId === 2
            ? ['पेंशन स्थिति', 'जीपीएफ ब्याज दर', 'अवकाश नियम', 'कार्यालय संपर्क']
            : ($langId === 3
                ? ['পেনশন অবস্থা', 'জিপিএফ সুদের হার', 'ছুটির নিয়মাবলী', 'অফিসের যোগাযোগ']
                : ['Track Pension Status', "GPF {$rate}% Interest Rate", 'Recent Circulars', 'Contact Helpdesk']);

        return [
            'reply'        => implode('', $lines),
            'type'         => 'answer',
            'wing'         => $topWing,
            'menu_title'   => null,
            'menu_items'   => [],
            'action_links' => $actionLinks,
            'suggestions'  => $sugs,
            'source'       => 'SANJOG Grounded Portal Records',
            'ai_mode'      => 'local-rag',
            'rag_sources'  => $citations,
        ];
    }

    /**
     * High-Precision Database FAQ Matcher across all active DB FAQs.
     * Eliminates 1-word stopword false positives and boosts expanded domain synonyms.
     *
     * @param array<string, mixed> $analysis
     * @return array<string, mixed>|false
     */
    protected function findBestDatabaseFaqMatch(array $analysis, ?int $forcedLangId = null) {
        $faqs = $this->loadAllFaqs($forcedLangId);
        if (empty($faqs)) {
            return false;
        }

        $cleanQ = $analysis['corrected'] !== '' ? $analysis['corrected'] : $analysis['lower'];
        $cleanQ = mb_strtolower(trim((string)preg_replace('/[^\p{L}\p{N}\p{M}\s]+/u', ' ', $cleanQ)), 'UTF-8');
        $cleanQ = (string)preg_replace('/\s+/u', ' ', $cleanQ);

        // Extended stopword list specifically excluding filler that previously caused false FAQ matches
        static $extraStops = [
            'there', 'here', 'any', 'some', 'much', 'many', 'circular', 'circulars', 'notice', 'notices',
            'tender', 'tenders', 'regarding', 'recent', 'latest', 'document', 'documents', 'details',
            'please', 'tell', 'know', 'possible', 'available', 'required', 'office', 'west', 'bengal',
            'employee', 'pensioner', 'government', 'general', 'account', 'service', 'portal', 'check',
            'rules', 'rule', 'process', 'procedure', 'order', 'orders'
        ];
        $qWords = array_values(array_diff($analysis['keywords'], $extraStops));
        $expanded = array_values(array_diff($analysis['expanded'], $extraStops));

        if (empty($qWords)) {
            return false;
        }

        $bestFaq = null;
        $bestScore = 0.0;

        foreach ($faqs as $faq) {
            $fQ = mb_strtolower(trim((string)$faq['question']), 'UTF-8');
            $cleanFq = mb_strtolower(trim((string)preg_replace('/[^\p{L}\p{N}\p{M}\s]+/u', ' ', $fQ)), 'UTF-8');
            $cleanFq = (string)preg_replace('/\s+/u', ' ', $cleanFq);

            $fAnsClean = html_entity_decode(strip_tags((string)($faq['answer'] ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $cleanFa = mb_strtolower(trim((string)preg_replace('/[^\p{L}\p{N}\p{M}\s]+/u', ' ', $fAnsClean)), 'UTF-8');

            // 1. Exact question equality
            if ($cleanQ === $cleanFq && $cleanFq !== '') {
                $faq['_match_score'] = 100.0;
                return $faq;
            }

            // 2. Whole-phrase boundary match
            if ($cleanFq !== '' && count($qWords) >= 2 && (
                preg_match('/(?<![\p{L}\p{N}\p{M}_])' . preg_quote($cleanFq, '/') . '(?![\p{L}\p{N}\p{M}_])/iu', $cleanQ)
                || preg_match('/(?<![\p{L}\p{N}\p{M}_])' . preg_quote($cleanQ, '/') . '(?![\p{L}\p{N}\p{M}_])/iu', $cleanFq)
            )) {
                $score = 60.0;
                if ($score > $bestScore) {
                    $bestScore = $score;
                    $bestFaq = $faq;
                }
            }

            // 3. Weighted Token + Synonym Overlap across Question & Answer
            $fqTokens = array_values(array_diff($this->nlu->extractDomainKeywords($cleanFq), $extraStops));
            $hits = 0.0;
            $distinctPrimaryHits = 0;

            foreach ($qWords as $qw) {
                if (in_array($qw, $fqTokens, true)) {
                    $hits += 3.0;
                    $distinctPrimaryHits++;
                } elseif (mb_strlen($qw, 'UTF-8') >= 5 && preg_match('/(?<![\p{L}\p{N}\p{M}_])' . preg_quote($qw, '/') . '/iu', $cleanFq)) {
                    $hits += 1.6;
                    $distinctPrimaryHits++;
                } elseif (preg_match('/(?<![\p{L}\p{N}\p{M}_])' . preg_quote($qw, '/') . '(?![\p{L}\p{N}\p{M}_])/iu', $cleanFa)) {
                    $hits += 1.1;
                    $distinctPrimaryHits++;
                }
            }

            foreach ($expanded as $ew) {
                if (in_array($ew, $qWords, true)) continue;
                if (in_array($ew, $fqTokens, true)) {
                    $hits += 1.5;
                } elseif (preg_match('/(?<![\p{L}\p{N}\p{M}_])' . preg_quote($ew, '/') . '(?![\p{L}\p{N}\p{M}_])/iu', $cleanFa)) {
                    $hits += 0.6;
                }
            }

            // Strict precision gate: require at least 2 distinct domain hits (or single exact ultra-specific 7+ char token in a short question)
            if ($distinctPrimaryHits < 2 && !(count($qWords) === 1 && $distinctPrimaryHits === 1 && mb_strlen($qWords[0], 'UTF-8') >= 7)) {
                continue;
            }

            $denom = max(3, count(array_unique(array_merge($qWords, $fqTokens))));
            $score = ($hits / $denom) * 20.0;
            if ($score > $bestScore) {
                $bestScore = $score;
                $bestFaq = $faq;
            }
        }

        if ($bestScore >= 8.5 && $bestFaq !== null) {
            $bestFaq['_match_score'] = $bestScore;
            return $bestFaq;
        }
        return false;
    }

    /**
     * Detect random character sequences / gibberish that lack recognizable language tokens.
     *
     * @param array<int, string> $tokens
     */
    protected function looksLikeGibberish(string $raw, array $tokens): bool {
        if (empty($tokens)) return true;
        if (preg_match('/^[asdfghjklqwertyuiopzxcvbnm\s]{5,}$/i', $raw)) {
            $hasVowelWord = false;
            foreach ($tokens as $t) {
                if (preg_match('/[aeiou]/i', $t) && strlen($t) <= 12) {
                    $hasVowelWord = true;
                    break;
                }
            }
            if (!$hasVowelWord) return true;
        }
        return false;
    }

    /**
     * Clean, natural Indian Government clarification / anti-hallucination fallback.
     */
    public function getFallbackResponse($customMsg = null, ?int $forcedLangId = null, bool $isUnrecognized = false) {
        $langId = $forcedLangId ?: $this->detectQueryLanguage((string)$customMsg);
        $rate = $this->getCurrentGpfRate();

        if ($langId === 2) {
            $msg = $customMsg ?: ($isUnrecognized
                ? "क्षमा करें, आपका प्रश्न स्पष्ट रूप से समझा नहीं जा सका। कृपया पेंशन, जीपीएफ, राज्य लेखा, आरटीआई, या कार्यालय संपर्क से जुड़ा प्रश्न लिखें।"
                : "क्षमा करें, इस विशिष्ट प्रश्न का सत्यापित उत्तर वर्तमान पोर्टल अभिलेखों में उपलब्ध नहीं है।");
            return [
                'reply' => $msg . "<br/><br/>"
                    . "आधिकारिक सहायता के लिए आप नीचे दिए गए विकल्प चुन सकते हैं या हमारे हेल्पडेस्क पर ईमेल कर सकते हैं: पेंशन हेतु <code>edppen-agae-wb@nic.in</code>, जीपीएफ हेतु <code>edpfnd-agae-wb@nic.in</code>, या सामान्य पूछताछ हेतु <code>agaewestbengal@cag.gov.in</code>।",
                'type' => 'fallback',
                'wing' => null,
                'menu_title' => 'आधिकारिक सेवा विंग',
                'menu_items' => [
                    ['title' => 'पेंशन सेवाएं', 'query' => 'MENU_PENSION', 'icon' => 'fa-university', 'desc' => 'पीपीओ ट्रैकिंग, कम्यूटेशन, ग्रेच्युटी'],
                    ['title' => 'जीपीएफ (निधि)', 'query' => 'MENU_FUND', 'icon' => 'fa-line-chart', 'desc' => "{$rate}% ब्याज दर, छूटे क्रेडिट, अंतिम भुगतान"],
                    ['title' => 'लेखा व प्रशासन', 'query' => 'MENU_ADMINISTRATION', 'icon' => 'fa-building', 'desc' => 'अवकाश, फॉर्म-16, संपर्क व आरटीआई'],
                ],
                'action_links' => [['title' => 'संपर्क एवं हेल्पलाइन', 'url' => base_url('agae/page/agae-contact-us'), 'icon' => 'fa-phone']],
                'suggestions' => ['पेंशन स्थिति', 'जीपीएफ ब्याज दर', 'अवकाश नियम', 'कार्यालय समय'],
                'source' => 'SANJOG Official Helpdesk (Hindi)'
            ];
        }

        if ($langId === 3) {
            $msg = $customMsg ?: ($isUnrecognized
                ? "দুঃখিত, আপনার প্রশ্নটি স্পষ্টভাবে বোঝা যায়নি। অনুগ্রহ করে পেনশন, জিপিএফ, রাজ্য হিসাব, আরটিআই বা অফিসের যোগাযোগ সংক্রান্ত স্পষ্ট প্রশ্ন লিখুন।"
                : "দুঃখিত, এই নির্দিষ্ট প্রশ্নের প্রামাণ্য তথ্য বর্তমানে পোর্টাল নথিতে পাওয়া যায়নি।");
            return [
                'reply' => $msg . "<br/><br/>"
                    . "সঠিক সহায়তার জন্য অনুগ্রহ করে নিচের বিষয় বেছে নিন বা ইমেইল করুন: পেনশন — <code>edppen-agae-wb@nic.in</code>, জিপিএফ — <code>edpfnd-agae-wb@nic.in</code>, সাধারণ — <code>agaewestbengal@cag.gov.in</code>।",
                'type' => 'fallback',
                'wing' => null,
                'menu_title' => 'অফিসিয়াল পরিষেবা বিভাগ',
                'menu_items' => [
                    ['title' => 'পেনশন পরিষেবা', 'query' => 'MENU_PENSION', 'icon' => 'fa-university', 'desc' => 'পিপিও ট্র্যাকিং, কমিউটেশন, গ্র্যাচুইটি'],
                    ['title' => 'জিপিএফ (তহবিল)', 'query' => 'MENU_FUND', 'icon' => 'fa-line-chart', 'desc' => "{$rate}% সুদের হার, মিসিং ক্রেডিট"],
                    ['title' => 'হিসাব ও প্রশাসন', 'query' => 'MENU_ADMINISTRATION', 'icon' => 'fa-building', 'desc' => 'ছুটি, ফর্ম-১৬, হেল্পলাইন, আরটিআই'],
                ],
                'action_links' => [['title' => 'যোগাযোগ ও হেল্পলাইন', 'url' => base_url('agae/page/agae-contact-us'), 'icon' => 'fa-phone']],
                'suggestions' => ['পেনশন অবস্থা', 'জিপিএফ সুদের হার', 'ছুটির নিয়মাবলী', 'অফিসের সময়সূচি'],
                'source' => 'SANJOG Official Helpdesk (Bengali)'
            ];
        }

        $msg = $customMsg ?: ($isUnrecognized
            ? "I couldn't quite identify an official question from that message. Could you please rephrase using clear keywords (such as <strong>Pension status, Gratuity ceiling, GPF missing credits, Executive Officers, Working Hours, or Circulars</strong>)?"
            : "I could not locate an exact verified record for that specific query in the SANJOG portal knowledge base.");

        return [
            'reply' => $msg . "<br/><br/>"
                . "For authoritative assistance from the concerned Wing, please email <code>edppen-agae-wb@nic.in</code> (Pension), <code>edpfnd-agae-wb@nic.in</code> (GPF), or <code>agaewestbengal@cag.gov.in</code> (General), or try one of the quick topics below:",
            'type' => 'fallback',
            'wing' => null,
            'menu_title' => $isUnrecognized ? null : 'Browse Assistance Wings',
            'menu_items' => $isUnrecognized ? [] : [
                ['title' => 'Pension Concern', 'query' => 'MENU_PENSION', 'icon' => 'fa-university', 'desc' => 'PPO tracking, Gratuity, Commutation, Family Pension'],
                ['title' => 'GPF (Fund) Concern', 'query' => 'MENU_FUND', 'icon' => 'fa-line-chart', 'desc' => "{$rate}% Interest Rate, Missing Credits, Final Payment"],
                ['title' => 'Accounts Concern', 'query' => 'MENU_ACCOUNTS', 'icon' => 'fa-book', 'desc' => 'VLC system, State Accounts, DA Cadre, Treasuries'],
                ['title' => 'Administrative Concern', 'query' => 'MENU_ADMINISTRATION', 'icon' => 'fa-building', 'desc' => 'Working Hours, CCS Leave, Form-16, RTI, Officers'],
            ],
            'action_links' => [
                ['title' => 'Contact Us & Helplines', 'url' => base_url('agae/page/agae-contact-us'), 'icon' => 'fa-phone']
            ],
            'suggestions' => ['Track Pension Status', 'Maximum Gratuity Ceiling', "GPF {$rate}% Interest Rate", 'Office Working Hours'],
            'source' => 'SANJOG Official Helpdesk'
        ];
    }

    /**
     * Level 1: Primary Category Menu Response
     */
    public function getMainMenuResponse($customIntro = null, ?int $forcedLangId = null) {
        $langId = $forcedLangId ?: $this->detectQueryLanguage((string)$customIntro);
        $rate = $this->getCurrentGpfRate();
        if ($langId === 2) {
            $intro = $customIntro ?: "नमस्कार! प्रधान महालेखाकार (लेखा एवं हकदारी), पश्चिम बंगाल कार्यालय के <strong>संयोग एआई सहायता डेस्क</strong> में आपका स्वागत है।<br/><br/>आप अपना प्रश्न सीधे लिख सकते हैं या नीचे से विषय चुन सकते हैं:";
            return [
                'reply' => $intro,
                'type' => 'main_menu',
                'wing' => null,
                'menu_title' => 'सेवा क्षेत्र चुनें',
                'menu_items' => [
                    ['id' => 'pension', 'title' => 'पेंशन संबंधी सहायता', 'query' => 'MENU_PENSION', 'icon' => 'fa-university', 'badge' => 'WBS DCRB 1971', 'desc' => 'सेवानिवृत्ति, अर्हक सेवा, कम्यूटेशन, ग्रेच्युटी, पीपीओ ट्रैकिंग'],
                    ['id' => 'fund', 'title' => 'जीपीएफ (निधि) संबंधी सहायता', 'query' => 'MENU_FUND', 'icon' => 'fa-line-chart', 'badge' => $rate . '% दर', 'desc' => 'ब्याज दर, छूटे हुए क्रेडिट, अंशदान, अंतिम भुगतान'],
                    ['id' => 'accounts', 'title' => 'लेखा संबंधी सहायता', 'query' => 'MENU_ACCOUNTS', 'icon' => 'fa-book', 'badge' => 'Treasury & VLC', 'desc' => 'राज्य लेखा संकलन, वीएलसी प्रणाली, वार्षिक रिपोर्ट'],
                    ['id' => 'administration', 'title' => 'प्रशासनिक सहायता', 'query' => 'MENU_ADMINISTRATION', 'icon' => 'fa-building', 'badge' => 'नियम व संपर्क', 'desc' => 'अवकाश नियम, फॉर्म-16 कर, कार्यालय हेल्पलाइन, आरटीआई']
                ],
                'suggestions' => ['पेंशन स्थिति', 'जीपीएफ ब्याज दर', 'अवकाश नियम', 'कार्यालय समय'],
                'source' => 'SANJOG Menu Directory (Hindi)'
            ];
        }
        if ($langId === 3) {
            $intro = $customIntro ?: "নমস্কার! প্রধান মহাহিসাব নিয়ামক (এ অ্যান্ড ই), পশ্চিমবঙ্গ কার্যালয়ের <strong>সংযোগ এআই হেল্প ডেস্ক</strong>-এ আপনাকে স্বাগতম।<br/><br/>আপনার প্রশ্ন সরাসরি লিখুন অথবা নিচের বিষয় নির্বাচন করুন:";
            return [
                'reply' => $intro,
                'type' => 'main_menu',
                'wing' => null,
                'menu_title' => 'পরিষেবা ক্ষেত্র নির্বাচন করুন',
                'menu_items' => [
                    ['id' => 'pension', 'title' => 'পেনশন সংক্রান্ত সহায়তা', 'query' => 'MENU_PENSION', 'icon' => 'fa-university', 'badge' => 'WBS DCRB 1971', 'desc' => 'অবসর, যোগ্যতা চাকরিকাল, কমিউটেশন, গ্র্যাচুইটি, পিপিও ট্র্যাকিং'],
                    ['id' => 'fund', 'title' => 'জিপিএফ (তহবিল) সহায়তা', 'query' => 'MENU_FUND', 'icon' => 'fa-line-chart', 'badge' => $rate . '% হার', 'desc' => 'সুদের হার, অনুপস্থিত ক্রেডিট, চাঁদা, চূড়ান্ত নিষ্পত্তি'],
                    ['id' => 'accounts', 'title' => 'হিসাব (অ্যাকাউন্টস) সহায়তা', 'query' => 'MENU_ACCOUNTS', 'icon' => 'fa-book', 'badge' => 'Treasury & VLC', 'desc' => 'রাজ্য হিসাব সংকলন, ভিএলসি ব্যবস্থা, বার্ষিক প্রতিবেদন'],
                    ['id' => 'administration', 'title' => 'প্রশাসনিক সহায়তা', 'query' => 'MENU_ADMINISTRATION', 'icon' => 'fa-building', 'badge' => 'নিয়ম ও যোগাযোগ', 'desc' => 'ছুটির নিয়মাবলী, ফর্ম-১৬ কর, অফিস হেল্পলাইন, আরটিআই']
                ],
                'suggestions' => ['পেনশন অবস্থা', 'জিপিএফ সুদের হার', 'ছুটির নিয়মাবলী', 'অফিসের সময়সূচি'],
                'source' => 'SANJOG Menu Directory (Bengali)'
            ];
        }
        $intro = $customIntro ?: "Namaskar! Welcome to the <strong>SANJOG AI Help Desk</strong> of the Office of the Principal Accountant General (A&amp;E), West Bengal.<br/><br/>Ask your question naturally (or type in Hindi / Bengali), or select an assistance wing below:";
        return [
            'reply' => $intro,
            'type' => 'main_menu',
            'wing' => null,
            'menu_title' => 'Official Service Wings',
            'menu_items' => [
                ['id' => 'pension', 'title' => 'Pension Concern', 'query' => 'MENU_PENSION', 'icon' => 'fa-university', 'badge' => 'WBS DCRB 1971', 'desc' => 'Retirement, Commutation, Gratuity, PPO Tracking, Life Certificate'],
                ['id' => 'fund', 'title' => 'GPF (Fund) Concern', 'query' => 'MENU_FUND', 'icon' => 'fa-line-chart', 'badge' => $rate . '% Rate', 'desc' => 'Interest Rate, Missing Credits, Advances, Final Payment'],
                ['id' => 'accounts', 'title' => 'Accounts Concern', 'query' => 'MENU_ACCOUNTS', 'icon' => 'fa-book', 'badge' => 'Treasury & VLC', 'desc' => 'State Accounts Compilation, VLC, DA Cadre, AC/DC Bills'],
                ['id' => 'administration', 'title' => 'Administrative Concern', 'query' => 'MENU_ADMINISTRATION', 'icon' => 'fa-building', 'badge' => 'Rules & Contacts', 'desc' => 'Officers Directory, Working Hours, Leave, Form-16, RTI']
            ],
            'suggestions' => ['Track Pension Status', "GPF {$rate}% Interest Rate", 'Who is the Accountant General?', 'Office Working Hours'],
            'source' => 'SANJOG Menu Directory'
        ];
    }

    /**
     * Level 2: Pension Sub-Menu Response
     */
    public function getPensionMenuResponse() {
        return [
            'reply' => "<strong>Pension Advisory &amp; Retiral Services:</strong><br/>"
                . "Governed by the West Bengal Services (Death-cum-Retirement Benefit) Rules, 1971.<br/><br/>"
                . "Select a common topic below or ask your question directly:",
            'type' => 'wing_menu',
            'wing' => 'pension',
            'menu_title' => 'Pension Questions & Services',
            'menu_items' => [
                ['id' => 'pns_track', 'title' => 'Track Pension Case / PPO Status', 'query' => 'Check pension status', 'icon' => 'fa-search', 'desc' => 'Public Case Tracker & OTP Pensioner Portal'],
                ['id' => 'pns_epo', 'title' => 'Download e-PPO Copy / Duplicate PPO', 'query' => 'How to download PPO copy or lost PPO?', 'icon' => 'fa-download', 'desc' => 'QR-verified e-PPO download & Rule 87 duplicate procedure'],
                ['id' => 'pns_commutation', 'title' => 'Commutation of Pension (40% Limit & Formula)', 'query' => 'How is commutation of pension calculated?', 'icon' => 'fa-calculator', 'desc' => '1-year medical exemption & 15-year restoration'],
                ['id' => 'pns_gratuity', 'title' => 'Gratuity (DCRG) Rules & ₹20 Lakh Ceiling', 'query' => 'What is the maximum gratuity ceiling?', 'icon' => 'fa-shield', 'desc' => 'Retiring vs Death Gratuity formula & Form A/B nomination'],
                ['id' => 'pns_family', 'title' => 'Family Pension Eligibility & Rates', 'query' => 'To whom is Family Pension Payable?', 'icon' => 'fa-heart', 'desc' => '30% normal rate, 50% enhanced rate for first 10 years'],
                ['id' => 'pns_jeevan', 'title' => 'Jeevan Pramaan / Life Certificate Submission', 'query' => 'Where do I submit life certificate?', 'icon' => 'fa-certificate', 'desc' => 'Annual November submission to Disbursing Treasury/Bank'],
                ['id' => 'pns_docs', 'title' => 'Documents Required for Pension Processing', 'query' => 'What are the documents required for pension processing?', 'icon' => 'fa-folder-open-o', 'desc' => 'Form 5, Service Book, LPC, photographs & bank mandate']
            ],
            'action_links' => [
                ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                ['title' => 'Download e-PPO Copy', 'url' => base_url('pension/pensioners_copy_download'), 'icon' => 'fa-download']
            ],
            'suggestions' => ['Pension Facilitation Cell contact', 'Pension transfer between treasuries', 'Fixed Medical Allowance'],
            'source' => 'Official CAG FAQ (Pension Wing)'
        ];
    }

    /**
     * Level 2: GPF Sub-Menu Response
     */
    public function getFundMenuResponse() {
        $rate = $this->getCurrentGpfRate();
        return [
            'reply' => "<strong>General Provident Fund (GPF) Services:</strong><br/>"
                . "Official subscriber guidance under WB GPF Rules (current statutory rate: <code>{$rate}% p.a.</code>).<br/><br/>"
                . "Select a topic or type your query directly:",
            'type' => 'wing_menu',
            'wing' => 'fund',
            'menu_title' => 'GPF Questions & Services',
            'menu_items' => [
                ['id' => 'gpf_interest', 'title' => 'Current GPF Interest Rate & Accrual Rules', 'query' => 'What is the current GPF interest rate?', 'icon' => 'fa-percent', 'desc' => "Current {$rate}% p.a. & final payment interest rule"],
                ['id' => 'gpf_missing', 'title' => 'Rectify Missing Credits / Discrepancies', 'query' => 'How to rectify missing credits in GPF statement?', 'icon' => 'fa-exclamation-triangle', 'desc' => 'Certified DDO deduction schedule via edpfnd-agae-wb@nic.in'],
                ['id' => 'gpf_final', 'title' => 'Final Withdrawal of GPF (Form 10A / 10B)', 'query' => 'How to apply for Final Withdrawal of GPF ?', 'icon' => 'fa-check-circle-o', 'desc' => 'Retirement, VRS, or Death-in-Service closure'],
                ['id' => 'gpf_adv', 'title' => 'Temporary Advance & Part-Final Withdrawal', 'query' => 'How does GPF non-refundable part-final withdrawal work?', 'icon' => 'fa-money', 'desc' => 'Sanctioned by Head of Office / PSA (Form 102/103)'],
                ['id' => 'gpf_sub', 'title' => 'Minimum & Maximum GPF Subscription Limits', 'query' => 'What are the GPF subscription limits?', 'icon' => 'fa-sliders', 'desc' => '6% minimum to 100% maximum of basic emoluments'],
                ['id' => 'gpf_nom', 'title' => 'GPF Nomination Rules & Multiple Nominees', 'query' => 'Can subscriber nominate more than one person for GPF?', 'icon' => 'fa-users', 'desc' => 'Share percentage & post-marriage revision']
            ],
            'action_links' => [
                ['title' => 'Subscriber Portal Login', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in'],
                ['title' => 'GPF Rates of Interest', 'url' => base_url('rates_of_interest'), 'icon' => 'fa-line-chart']
            ],
            'suggestions' => ['How to check annual GPF statement?', 'GPF missing mobile / minus balance notices'],
            'source' => 'Official CAG FAQ (Fund Wing)'
        ];
    }

    /**
     * Level 2: Accounts Sub-Menu Response
     */
    public function getAccountsMenuResponse() {
        return [
            'reply' => "<strong>Accounts Wing Operations:</strong><br/>"
                . "State Government accounts compilation, Treasury oversight across 88+ treasuries, and DA Cadre control.<br/><br/>"
                . "Select a topic below:",
            'type' => 'wing_menu',
            'wing' => 'accounts',
            'menu_title' => 'Accounts Questions & Services',
            'menu_items' => [
                ['id' => 'acc_vlc', 'title' => 'VLC System & Monthly Civil / Annual Accounts', 'query' => 'What is voucher level computerization VLC?', 'icon' => 'fa-desktop', 'desc' => 'Monthly accounts, Finance & Appropriation Accounts'],
                ['id' => 'acc_acdc', 'title' => 'AC & DC Bills Reconciliation', 'query' => 'How are AC and DC bills reconciled?', 'icon' => 'fa-balance-scale', 'desc' => 'Abstract vs Detailed Countersigned Contingent Bills'],
                ['id' => 'acc_insp', 'title' => 'Treasury Inspection & Compilation Oversight', 'query' => 'Tell me about treasury inspection', 'icon' => 'fa-building', 'desc' => 'WBTR audits and Inspection Reports (IRs)'],
                ['id' => 'acc_cadre', 'title' => 'Divisional Accountant (DA) Cadre & Exams', 'query' => 'How does Divisional Accountant cadre training and exam work?', 'icon' => 'fa-users', 'desc' => 'Cadre administration & DAGE exam details']
            ],
            'action_links' => [
                ['title' => 'State Accounts Reports', 'url' => base_url('agae/page/annual-accounts-and-reports'), 'icon' => 'fa-bar-chart']
            ],
            'suggestions' => ['Where are Annual Accounts laid?', 'DDO Portal Login'],
            'source' => 'Official CAG FAQ (Accounts Wing)'
        ];
    }

    /**
     * Level 2: Administration Sub-Menu Response
     */
    public function getAdminMenuResponse() {
        return [
            'reply' => "<strong>Administration, Executive Directory &amp; Employee Self-Service:</strong><br/>"
                . "Service rules, statutory RTI disclosures, Form-16 certificates, and official contacts.<br/><br/>"
                . "Select a topic below:",
            'type' => 'wing_menu',
            'wing' => 'administration',
            'menu_title' => 'Administration Questions & Services',
            'menu_items' => [
                ['id' => 'adm_officers', 'title' => 'Executive Leadership (PAG, DAGs & Welfare Officer)', 'query' => 'Who is the current Accountant General and DAGs?', 'icon' => 'fa-users', 'desc' => 'Pr. AG, DAGs, Branch Officers & Welfare Officer contacts'],
                ['id' => 'adm_hours', 'title' => 'Office Working Hours, Address & Helplines', 'query' => 'What are the office working hours and address?', 'icon' => 'fa-clock-o', 'desc' => 'Treasury Buildings, Kolkata (10:00 AM - 06:30 PM, Mon-Fri)'],
                ['id' => 'adm_payslip', 'title' => 'Monthly Pay Slips (PFMS / e-HRMS 2.0) & Form-16', 'query' => 'Where can I get my monthly payslip and Form-16?', 'icon' => 'fa-file-pdf-o', 'desc' => 'PFMS & e-HRMS 2.0 options plus SANJOG Form-16 download'],
                ['id' => 'adm_leave', 'title' => 'CCS Leave Rules & e-HRMS 2.0 Applications', 'query' => 'What are the leave entitlements under CCS Rules?', 'icon' => 'fa-calendar-check-o', 'desc' => 'CL: 8d, RH: 2d, EL: 30d, HPL: 20d, CCL: 730d'],
                ['id' => 'adm_rti', 'title' => 'Right to Information (RTI Act, 2005) & PIO', 'query' => 'How to file RTI application?', 'icon' => 'fa-balance-scale', 'desc' => 'Sr. DAG (Admn) PIO contact & ₹10 application fee'],
                ['id' => 'adm_tenders', 'title' => 'Latest Tenders & Official Circulars', 'query' => 'Show recent tenders and procurement notices', 'icon' => 'fa-file-text-o', 'desc' => 'Active e-procurement notices, orders, and circulars']
            ],
            'action_links' => [
                ['title' => 'Open e-HRMS 2.0 Portal', 'url' => 'https://e-hrms.gov.in', 'icon' => 'fa-external-link'],
                ['title' => 'Employee Portal Login', 'url' => base_url('emp/login'), 'icon' => 'fa-sign-in'],
                ['title' => 'Contact Us & Directory', 'url' => base_url('agae/page/agae-contact-us'), 'icon' => 'fa-phone']
            ],
            'suggestions' => ['Official Holiday Calendar', 'Cadre Gradation Lists', 'Register Grievance'],
            'source' => 'Official CAG FAQ (Administration Wing)'
        ];
    }

    protected function isIdentifierOwnedByVerifiedPensioner(string $sessionAppNo, string $identifier): bool {
        if (!isset($this->CI->db) || $sessionAppNo === '' || $identifier === '') {
            return false;
        }
        $case = $this->CI->db->select('application_no, ppo_no')
            ->from('pension_master')
            ->where('application_no', $sessionAppNo)
            ->limit(1)
            ->get()
            ->row_array();
        if (!$case) {
            return false;
        }
        return strcasecmp((string)($case['application_no'] ?? ''), $identifier) === 0
            || (!empty($case['ppo_no']) && strcasecmp((string)$case['ppo_no'], $identifier) === 0);
    }

    /**
     * Query pension case database for a verified pensioner identifier.
     *
     * @param string $id
     * @return string|false
     */
    protected function queryPensionStatus($id) {
        if (!isset($this->CI->db)) {
            return false;
        }
        $id = trim((string)$id);
        if (strlen($id) < 4) {
            return false;
        }

        $case = $this->CI->db->select('*')->from('pension_master')->where('application_no', $id)->limit(1)->get()->row_array();
        if (!$case) {
            $case = $this->CI->db->select('*')->from('pension_master')->where('ppo_no', $id)->limit(1)->get()->row_array();
        }
        if (!$case) {
            $ppoRow = $this->CI->db->select('apa_appln_pk, ppo_no')->from('pension_activity')->where('activity_type', 'PPO_LINK')->where('ppo_no', $id)->limit(1)->get()->row_array();
            if ($ppoRow && !empty($ppoRow['apa_appln_pk'])) {
                $case = $this->CI->db->select('*')->from('pension_master')->where('appln_pk', $ppoRow['apa_appln_pk'])->limit(1)->get()->row_array();
                if ($case && empty($case['ppo_no'])) {
                    $case['ppo_no'] = $ppoRow['ppo_no'];
                }
            }
        }

        if ($case) {
            $status = !empty($case['status_des']) ? htmlspecialchars((string)$case['status_des']) : 'In-Process';
            $pName = !empty($case['pnsr_name']) ? htmlspecialchars((string)$case['pnsr_name']) : 'Pensioner';
            $appNo = !empty($case['application_no']) ? htmlspecialchars((string)$case['application_no']) : htmlspecialchars($id);
            $ppoNo = !empty($case['ppo_no']) ? htmlspecialchars((string)$case['ppo_no']) : 'Pending Authorization';
            $psa = !empty($case['psa_name']) ? htmlspecialchars((string)$case['psa_name']) : 'Competent Authority';
            $date = !empty($case['inward_date']) ? htmlspecialchars((string)$case['inward_date']) : 'Recorded';

            return "<strong>Pension Case Record Found:</strong><br/><br/>"
                . "&bull; <strong>Pensioner Name:</strong> {$pName}<br/>"
                . "&bull; <strong>Application No:</strong> <code>{$appNo}</code><br/>"
                . "&bull; <strong>PPO No:</strong> <code>{$ppoNo}</code><br/>"
                . "&bull; <strong>Sanctioning Authority:</strong> {$psa}<br/>"
                . "&bull; <strong>Current Status:</strong> <span class='label label-success' style='font-size:12px; background:#059669; padding:2px 8px; border-radius:4px; color:#fff;'>{$status}</span><br/>"
                . "&bull; <strong>Inward Receipt Date:</strong> {$date}<br/><br/>"
                . "<em>Download your e-PPO copy from the <a href='" . base_url('pension/pensioners_copy_download') . "' target='_blank' rel='noopener noreferrer'>Pensioner Copy Portal</a>.</em>";
        }

        return "<strong>Pension Case Status:</strong> No active pension case record found matching identifier <code>" . htmlspecialchars($id) . "</code>.<br/><br/>Please verify your Application Number or contact the Pension Facilitation Cell at <code>(033) 2213-8160</code>.";
    }

    protected function loadAllFaqs(?int $forcedLangId = null) {
        if (!isset($this->CI->db)) {
            return [];
        }
        $langId = $forcedLangId ?: 1;
        if (!$forcedLangId && isset($this->CI->session) && $this->CI->session->userdata('language_id')) {
            $langId = (int)$this->CI->session->userdata('language_id');
        }
        if (isset(self::$faqCache[$langId])) {
            return self::$faqCache[$langId];
        }
        $qCol = $langId === 2 ? "COALESCE(NULLIF(title_hindi, ''), title)" : ($langId === 3 ? "COALESCE(NULLIF(title_bengali, ''), title)" : "title");
        $aCol = $langId === 2 ? "COALESCE(NULLIF(faq_answer_hi, ''), faq_answer_en)" : ($langId === 3 ? "COALESCE(NULLIF(faq_answer_bn, ''), faq_answer_en)" : "faq_answer_en");
        $rows = $this->CI->db->select("COALESCE(legacy_id, id) AS faq_id, wing, {$qCol} AS question, {$aCol} AS answer", false)
            ->from('notices_bulletins_faq')
            ->where('item_type', 'FAQ')
            ->where('status', 'ACTIVE')
            ->get()
            ->result_array();
        self::$faqCache[$langId] = $rows;
        return self::$faqCache[$langId];
    }

    /**
     * Sanitize legacy HTML safely while neutralizing script/event vectors.
     */
    public function sanitizeFaqHtml($html) {
        if (empty($html)) return '';
        $cleaned = (string)$html;
        $cleaned = preg_replace('/<\s*(?:script|iframe|object|embed|svg|style|form)\b[^>]*>.*?<\s*\/\s*(?:script|iframe|object|embed|svg|style|form)\s*>/is', '', $cleaned);
        $cleaned = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/is', '', $cleaned);
        $cleaned = preg_replace_callback('/\b(href|src)\s*=\s*(?:([\'"])(.*?)\2|([^\s>]+))/is', static function ($m) {
            $attr = strtolower($m[1]);
            $val = isset($m[3]) && $m[2] !== '' ? $m[3] : ($m[4] ?? '');
            $decoded = html_entity_decode(preg_replace('/[\x00-\x20]+/', '', $val), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (preg_match('/^(?:javascript|vbscript|data\s*:\s*(?:text\/html|image\/svg\+xml)):?/i', ltrim($decoded))) {
                return $attr . '="#"';
            }
            return $attr . '="' . htmlspecialchars($val, ENT_QUOTES, 'UTF-8') . '"';
        }, $cleaned);
        $cleaned = strip_tags($cleaned, '<p><br><strong><b><em><i><u><ul><ol><li><a><table><thead><tbody><tr><th><td><code><span><div><h1><h2><h3><h4><h5><h6><blockquote><hr>');
        $cleaned = preg_replace('/style=([\'"])[^\'"]*text-align\s*:\s*justify[^\'"]*\1/i', '', $cleaned);
        $cleaned = preg_replace('/style=([\'"])[^\'"]*font-family[^\'"]*\1/i', '', $cleaned);
        $cleaned = preg_replace('/style=([\'"])[^\'"]*font-size\s*:\s*\d+px[^\'"]*\1/i', '', $cleaned);
        $cleaned = str_replace('&nbsp;', ' ', $cleaned);
        $cleaned = preg_replace('/[ \t]+/', ' ', $cleaned);
        return trim((string)$cleaned);
    }
}
