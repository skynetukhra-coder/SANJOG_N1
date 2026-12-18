<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 Enterprise Natural Language Understanding (NLU) Engine
 *
 * Provides domain-specific typo correction, Hinglish/Banglish concept mapping,
 * critical 2-letter IA&AD acronym preservation, synonym expansion, multi-turn
 * conversation context resolution, and confidence-scored intent ranking.
 */
class AiNluEngine {

    /**
     * Critical 2-character IA&AD / Government domain tokens that must NEVER be stripped.
     */
    public const PRESERVED_SHORT_TOKENS = [
        'pf', 'cl', 'el', 'rh', 'da', 'ta', 'ac', 'dc', 'ob', 'ir', 'ag', 'wb', 'fd', 'dr', 'sc', 'st'
    ];

    /**
     * Curated IA&AD / AG (A&E) WB dictionary used for bounded fuzzy typo correction.
     */
    protected const DOMAIN_LEXICON = [
        'accountant', 'accounts', 'acknowledge', 'act', 'additional', 'address', 'administration',
        'administrative', 'admissible', 'admission', 'advance', 'advances', 'allowance', 'allowances',
        'annual', 'apar', 'application', 'apply', 'appropriation', 'archive', 'arrear', 'arrears',
        'assessment', 'authority', 'authorization', 'available', 'balance', 'bank', 'basic', 'benefit',
        'benefits', 'branch', 'cadre', 'calculate', 'calculation', 'calendar', 'cancellation', 'card',
        'casual', 'ceiling', 'certificate', 'cghs', 'change', 'charter', 'checklist', 'child', 'children',
        'circular', 'circulars', 'citizen', 'civil', 'claim', 'claimant', 'closing', 'code', 'commission',
        'commutation', 'commute', 'commuted', 'compilation', 'complaint', 'compulsory', 'computer',
        'computerization', 'contact', 'contingency', 'contingent', 'contribution', 'countersigned',
        'cpgrams', 'credit', 'credits', 'criteria', 'daughter', 'dcrg', 'dearness', 'death', 'deducted',
        'deduction', 'deductions', 'defect', 'deficiency', 'department', 'departmental', 'dependent',
        'deputy', 'designation', 'details', 'directory', 'disappearance', 'disbursing', 'disclosure',
        'divisional', 'divorced', 'document', 'documents', 'download', 'drawing', 'dual', 'duplicate',
        'earned', 'education', 'ehrms', 'eligibility', 'eligible', 'email', 'emoluments', 'employee',
        'employees', 'encashment', 'entitlement', 'entitlements', 'epabx', 'epassbook', 'eppo', 'escalation',
        'establishment', 'exam', 'examination', 'examinations', 'extension', 'facilitation', 'family',
        'feedback', 'festival', 'file', 'final', 'finance', 'fixed', 'foreign', 'form', 'forms',
        'formula', 'forward', 'fund', 'gazetted', 'general', 'government', 'gpf', 'gradation', 'gratuity',
        'grievance', 'grievances', 'guidelines', 'half', 'head', 'health', 'helpdesk', 'helpline',
        'holiday', 'holidays', 'hospital', 'hours', 'house', 'housing', 'immovable', 'incapacity',
        'income', 'indemnity', 'inspection', 'inspections', 'installment', 'interest', 'intimation',
        'jeevan', 'joining', 'judicial', 'jurisdiction', 'kolkata', 'latest', 'leave', 'leaves', 'lifetime',
        'limit', 'limits', 'list', 'loan', 'loans', 'location', 'login', 'lost', 'ltc', 'lunch',
        'mandate', 'maternity', 'maximum', 'medical', 'minimum', 'minus', 'misclassification', 'missing',
        'mobile', 'monthly', 'multiple', 'missing', 'names', 'noc', 'nomination', 'nominate', 'nominee',
        'nominees', 'nonrefundable', 'notice', 'notices', 'number', 'numbers', 'officer', 'officers',
        'official', 'office', 'online', 'opening', 'order', 'orders', 'organization', 'outstanding',
        'overpayment', 'pag', 'passbook', 'passport', 'paternity', 'pay', 'payable', 'payment',
        'payslip', 'payslips', 'pending', 'pension', 'pensioner', 'pensioners', 'peripatetic',
        'permission', 'pfms', 'phone', 'pio', 'policy', 'portal', 'posting', 'ppo', 'pramaan', 'previous',
        'principal', 'proactive', 'procedure', 'process', 'processing', 'procurement', 'property',
        'proportionate', 'provident', 'provisional', 'public', 'qualifying', 'quantum', 'quarter',
        'quarterly', 'question', 'questions', 'rate', 'rates', 'receipt', 'recent', 'recess',
        'reconciliation', 'records', 'recovery', 'rectification', 'reduced', 'refundable', 'register',
        'registered', 'registration', 'reimbursement', 'rejected', 'relief', 'remarriage', 'report',
        'reports', 'required', 'requirement', 'resignation', 'restoration', 'restored', 'restricted',
        'retire', 'retired', 'retirement', 'retiring', 'return', 'returns', 'revised', 'revision',
        'ropa', 'rti', 'rule', 'rules', 'salary', 'sanction', 'sanctioning', 'schedule', 'scheme',
        'section', 'sections', 'seniority', 'service', 'settlement', 'share', 'slip', 'slips', 'sms',
        'spouse', 'statement', 'statements', 'status', 'statutory', 'study', 'submit', 'submitted',
        'submission', 'subscriber', 'subscribers', 'subscription', 'subscriptions', 'superannuation',
        'suspense', 'tax', 'taxation', 'tds', 'telephone', 'temporary', 'tender', 'tenders', 'timings',
        'token', 'track', 'tracking', 'training', 'transfer', 'treasuries', 'treasury', 'twins',
        'unmarried', 'update', 'updated', 'verification', 'verified', 'verify', 'visa', 'vlc',
        'voluntary', 'voucher', 'vouchers', 'wbsr', 'website', 'welfare', 'west', 'widow', 'widowed',
        'wing', 'withdrawal', 'withdrawals', 'working', 'yearly'
    ];

    /**
     * Explicit shortcut typo & compound replacements run before token fuzzy checks.
     */
    protected const DIRECT_FIXES = [
        'pensoin'       => 'pension',
        'penson'        => 'pension',
        'pansion'       => 'pension',
        'pensionr'      => 'pensioner',
        'gratuty'       => 'gratuity',
        'gratuaty'      => 'gratuity',
        'gratuety'      => 'gratuity',
        'gratutiy'      => 'gratuity',
        'celing'        => 'ceiling',
        'ceilling'      => 'ceiling',
        'celling'       => 'ceiling',
        'balnce'        => 'balance',
        'balace'        => 'balance',
        'balence'       => 'balance',
        'intrest'       => 'interest',
        'interst'       => 'interest',
        'intrst'        => 'interest',
        'comutation'    => 'commutation',
        'commutaion'    => 'commutation',
        'statment'      => 'statement',
        'statemnt'      => 'statement',
        'subscribtion'  => 'subscription',
        'subcription'   => 'subscription',
        'certficate'    => 'certificate',
        'certificte'    => 'certificate',
        'nominaton'     => 'nomination',
        'nominee'       => 'nominee',
        'faciltation'   => 'facilitation',
        'facilitaion'   => 'facilitation',
        'treasry'       => 'treasury',
        'treausry'      => 'treasury',
        'employe'       => 'employee',
        'employes'      => 'employees',
        'salery'        => 'salary',
        'salry'         => 'salary',
        'helplin'       => 'helpline',
        'welfair'       => 'welfare',
        'gradaton'      => 'gradation',
        'form16'        => 'form 16',
        'form-16'       => 'form 16',
        'e-hrms'        => 'ehrms',
        'e hrms'        => 'ehrms',
        'eppo'          => 'e-ppo',
        'fppo'          => 'fppo',
        'p.p.o'         => 'ppo',
        'g.p.f'         => 'gpf',
        'd.c.r.g'       => 'dcrg',
        'a.g'           => 'ag',
        'd.a.g'         => 'dag',
        'p.a.g'         => 'pag',
        'v.l.c'         => 'vlc',
        'r.t.i'         => 'rti',
        'l.t.c'         => 'ltc',
        'p.s.a'         => 'psa',
        'd.d.o'         => 'ddo',
        'final-paymnent'=> 'final payment',
        'jeevan praman' => 'jeevan pramaan',
        'jivan pramaan' => 'jeevan pramaan',
        'jivan praman'  => 'jeevan pramaan',
        'non refundable'=> 'non-refundable',
        'part final'    => 'part-final',
        'pay slip'      => 'payslip',
        'pay-slip'      => 'payslip',
        'salary slip'   => 'payslip',
    ];

    /**
     * Romanized Hindi (Hinglish) & Bengali (Banglish) -> canonical English semantic markers.
     */
    protected const INDIC_ROMAN_MAP = [
        'kab'       => 'when hours',
        'khulta'    => 'opening hours',
        'kholta'    => 'opening hours',
        'khulega'   => 'opening hours',
        'khule'     => 'opening hours',
        'khole'     => 'opening hours',
        'band'      => 'closed holiday',
        'bandh'     => 'closed holiday',
        'samay'     => 'hours timings',
        'somoy'     => 'hours timings',
        'chutti'    => 'leave holiday',
        'chhuti'    => 'leave holiday',
        'chuti'     => 'leave holiday',
        'vetan'     => 'salary payslip',
        'betan'     => 'salary payslip',
        'beton'     => 'salary payslip',
        'tankhwa'   => 'salary payslip',
        'byaj'      => 'interest rate',
        'byaaj'     => 'interest rate',
        'sudh'      => 'interest rate',
        'sud'       => 'interest rate',
        'kaise'     => 'how procedure',
        'kivabe'    => 'how procedure',
        'kibhabe'   => 'how procedure',
        'kemne'     => 'how procedure',
        'kahan'     => 'where location',
        'kaha'      => 'where location',
        'kothay'    => 'where location',
        'kothai'    => 'where location',
        'kaun'      => 'who',
        'kon'       => 'who',
        'kitna'     => 'how much maximum',
        'kitni'     => 'how much maximum',
        'koto'      => 'how much maximum',
        'milega'    => 'eligible entitlement',
        'milti'     => 'eligible entitlement',
        'milta'     => 'eligible entitlement',
        'pabo'      => 'eligible get',
        'pawa'      => 'eligible get',
        'shikayat'  => 'complaint grievance',
        'ovijog'    => 'complaint grievance',
        'obhijog'   => 'complaint grievance',
        'khobor'    => 'news updates',
        'notun'     => 'latest new',
        'naya'      => 'latest new',
        'nai'       => 'new',
        'parivar'   => 'family',
        'poribar'   => 'family',
        'harie'     => 'lost',
        'hariye'    => 'lost',
        'kho'       => 'lost',
        'gaya'      => 'lost',
        'chhoot'    => 'missing',
        'baki'      => 'pending missing',
        'kagaz'     => 'documents',
        'kagoj'     => 'documents',
        'dastavez'  => 'documents',
        'abhi'      => 'current latest',
        'ekhon'     => 'current latest',
        'hindi'     => 'hindi',
        'bengali'   => 'bengali',
        'bangla'    => 'bengali',
        'english'   => 'english',
    ];

    /**
     * Domain synonyms for query/FAQ/RAG expansion.
     */
    protected const SYNONYMS = [
        'dcrg'       => ['gratuity', 'retiring gratuity', 'death gratuity'],
        'gratuity'   => ['dcrg'],
        'pf'         => ['gpf', 'provident fund'],
        'provident'  => ['gpf'],
        'gpf'        => ['fund', 'provident fund'],
        'payslip'    => ['salary slip', 'pay slip', 'pfms', 'ehrms'],
        'pramaan'    => ['life certificate'],
        'jeevan'     => ['life certificate'],
        'life'       => ['jeevan pramaan'],
        'ppo'        => ['pension payment order', 'eppo'],
        'eppo'       => ['ppo', 'pensioner copy'],
        'ehrms'      => ['e-hrms', 'hrms'],
        'dag'        => ['deputy accountant general'],
        'pag'        => ['principal accountant general'],
        'ag'         => ['accountant general'],
        'cl'         => ['casual leave'],
        'el'         => ['earned leave'],
        'hpl'        => ['half pay leave'],
        'rh'         => ['restricted holiday'],
        'ccl'        => ['child care leave'],
        'da'         => ['divisional accountant', 'dearness allowance'],
        'dr'         => ['dearness relief'],
        'lta'        => ['life time arrear', 'lifetime arrear'],
        'psa'        => ['pension sanctioning authority'],
        'ddo'        => ['drawing disbursing officer'],
        'pio'        => ['public information officer', 'rti'],
        'vlc'        => ['voucher level computerization'],
        'ob'         => ['objection book', 'suspense'],
        'missing'    => ['unposted', 'omitted', 'not credited', 'discrepancy'],
        'disappear'  => ['missing person', 'disappeared', 'whereabouts'],
        'ceiling'    => ['maximum limit', 'cap', 'upper limit'],
        'timings'    => ['working hours', 'office hours', 'recess'],
        'hours'      => ['timings', 'working hours', 'office hours'],
    ];

    /**
     * Analyze a raw user query into normalized text, typo fixes, script language,
     * expanded keywords, and Hinglish/Banglish markers.
     *
     * @param string $rawQuery
     * @return array<string, mixed>
     */
    public function analyze(string $rawQuery): array {
        $raw = trim($rawQuery);
        $lower = mb_strtolower($raw, 'UTF-8');

        // Explicit language switch requests ("explain in Hindi", "বাংলায় বলুন")
        $explicitLang = null;
        if (preg_match('/\b(?:in\s+hindi|hindi\s+(?:mein|me|me\s+batao)|explain\s+in\s+hindi)\b|हिंदी\s*में/iu', $raw)) {
            $explicitLang = 2;
        } elseif (preg_match('/\b(?:in\s+bengali|in\s+bangla|bangla(?:y|te)?|bengali\s+te)\b|বাংলা(?:য়|তে)/iu', $raw)) {
            $explicitLang = 3;
        } elseif (preg_match('/\b(?:in\s+english|english\s+(?:mein|me|te))\b/iu', $raw)) {
            $explicitLang = 1;
        }

        // Script detection
        $scriptLang = null;
        if (preg_match('/[\x{0900}-\x{097F}]/u', $raw)) {
            $scriptLang = 2;
        } elseif (preg_match('/[\x{0980}-\x{09FF}]/u', $raw)) {
            $scriptLang = 3;
        }

        $working = $lower;
        // Direct multi-word & common typo normalization first
        foreach (self::DIRECT_FIXES as $bad => $good) {
            $working = preg_replace('/(?<![\p{L}\p{N}_])' . preg_quote($bad, '/') . '(?![\p{L}\p{N}_])/u', $good, $working);
        }
        $working = trim((string)preg_replace('/\s+/u', ' ', (string)$working));

        // Clean punctuation (keep letters, digits, combining marks, hyphens inside tokens)
        $cleanStr = trim((string)preg_replace('/[^\p{L}\p{N}\p{M}\s\-\/]+/u', ' ', $working));
        $rawTokens = preg_split('/\s+/u', $cleanStr, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $corrections = [];
        $correctedTokens = [];
        $indicHits = 0;
        $semanticExtras = [];

        foreach ($rawTokens as $tok) {
            $plain = trim($tok, '-/');
            if ($plain === '') {
                continue;
            }
            if (isset(self::INDIC_ROMAN_MAP[$plain])) {
                $indicHits++;
                $mapped = explode(' ', self::INDIC_ROMAN_MAP[$plain]);
                foreach ($mapped as $mTok) {
                    $semanticExtras[] = $mTok;
                }
                $correctedTokens[] = $plain;
                continue;
            }

            $fixed = $this->fuzzyFixToken($plain);
            if ($fixed !== $plain) {
                $corrections[$plain] = $fixed;
            }
            $correctedTokens[] = $fixed;
        }

        $correctedQuery = trim(implode(' ', $correctedTokens));
        if (!empty($semanticExtras)) {
            $augmented = trim($correctedQuery . ' ' . implode(' ', array_unique($semanticExtras)));
        } else {
            $augmented = $correctedQuery;
        }

        $keywords = $this->extractDomainKeywords($augmented);
        $expanded = $this->expandSynonyms($keywords);

        return [
            'raw'             => $raw,
            'lower'           => $lower,
            'corrected'       => $correctedQuery,
            'augmented'       => $augmented,
            'tokens'          => $correctedTokens,
            'keywords'        => $keywords,
            'expanded'        => $expanded,
            'corrections'     => $corrections,
            'script_lang'     => $scriptLang,
            'requested_lang'  => $explicitLang,
            'is_roman_indic'  => $indicHits >= 1,
        ];
    }

    /**
     * Bounded fuzzy typo correction against DOMAIN_LEXICON.
     * Skips short words (<5 chars), numbers, acronyms, and already-valid words.
     */
    protected function fuzzyFixToken(string $token): string {
        if (strlen($token) < 5 || !preg_match('/^[a-z]+$/', $token)) {
            return $token;
        }
        static $lexSet = null;
        if ($lexSet === null) {
            $lexSet = array_flip(self::DOMAIN_LEXICON);
        }
        if (isset($lexSet[$token])) {
            return $token;
        }
        static $stopSkip = [
            'about' => 1, 'above' => 1, 'after' => 1, 'again' => 1, 'their' => 1, 'there' => 1,
            'these' => 1, 'those' => 1, 'which' => 1, 'where' => 1, 'while' => 1, 'whose' => 1,
            'would' => 1, 'could' => 1, 'should' => 1, 'shall' => 1, 'every' => 1, 'other' => 1,
            'under' => 1, 'within' => 1, 'without' => 1, 'during' => 1, 'before' => 1, 'please' => 1,
            'hello' => 1, 'thanks' => 1, 'thank' => 1, 'today' => 1, 'yesterday' => 1, 'tomorrow' => 1,
            'weather' => 1, 'cricket' => 1, 'python' => 1, 'error' => 1, 'apartment' => 1, 'birthplace' => 1,
            'murshidabad' => 1, 'howrah' => 1, 'siliguri' => 1, 'durgapur' => 1, 'asansol' => 1,
            'kalyani' => 1, 'hooghly' => 1, 'burdwan' => 1, 'nadia' => 1, 'bankura' => 1,
        ];
        if (isset($stopSkip[$token])) {
            return $token;
        }

        $len = strlen($token);
        $maxDist = $len >= 7 ? 2 : 1;
        $bestWord = $token;
        $bestDist = $maxDist + 1;

        foreach (self::DOMAIN_LEXICON as $cand) {
            if (abs(strlen($cand) - $len) > $maxDist) {
                continue;
            }
            // First character must match OR adjacent transposition match (fast pre-filter)
            if ($cand[0] !== $token[0] && ($len < 2 || $cand[0] !== $token[1])) {
                continue;
            }
            $d = levenshtein($token, $cand);
            if ($d <= $maxDist && $d < $bestDist) {
                $bestDist = $d;
                $bestWord = $cand;
                if ($d === 1) {
                    break;
                }
            }
        }
        return $bestWord;
    }

    /**
     * Extract meaningful keywords while keeping preserved 2-char IA&AD acronyms.
     *
     * @return array<int, string>
     */
    public function extractDomainKeywords(string $text): array {
        static $stop = [
            'the', 'and', 'for', 'are', 'but', 'not', 'you', 'all', 'can', 'had', 'her', 'was', 'one',
            'our', 'out', 'day', 'get', 'has', 'him', 'his', 'how', 'its', 'may', 'now', 'see', 'two',
            'way', 'who', 'did', 'let', 'put', 'say', 'she', 'too', 'use', 'with', 'from', 'have', 'this',
            'that', 'they', 'what', 'when', 'where', 'which', 'will', 'your', 'some', 'want', 'need',
            'about', 'tell', 'give', 'show', 'please', 'could', 'would', 'should', 'does', 'much', 'many',
            'there', 'here', 'into', 'than', 'then', 'them', 'been', 'being', 'were', 'also', 'only',
            'क्या', 'कब', 'कहाँ', 'कैसे', 'कौन', 'किस', 'और', 'के', 'का', 'की', 'को', 'में', 'से', 'पर', 'है', 'हैं', 'कृपया', 'बताएं',
            'কি', 'কী', 'কখন', 'কোথায়', 'কিভাবে', 'কে', 'এবং', 'এর', 'তে', 'থেকে', 'জন্য', 'হয়', 'আছে', 'দয়া', 'বলুন'
        ];
        static $preservedSet = null;
        if ($preservedSet === null) {
            $preservedSet = array_flip(self::PRESERVED_SHORT_TOKENS);
        }

        $parts = preg_split('/[\s\/]+/u', mb_strtolower($text, 'UTF-8'), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $out = [];
        foreach ($parts as $w) {
            $w = trim($w, '-');
            if ($w === '' || in_array($w, $stop, true)) {
                continue;
            }
            $len = mb_strlen($w, 'UTF-8');
            if ($len >= 3 || isset($preservedSet[$w]) || is_numeric($w)) {
                $out[] = $w;
            }
        }
        return array_values(array_unique($out));
    }

    /**
     * Expand tokens with domain synonyms + basic morphological roots.
     *
     * @param array<int, string> $keywords
     * @return array<int, string>
     */
    public function expandSynonyms(array $keywords): array {
        $expanded = $keywords;
        foreach ($keywords as $kw) {
            if (isset(self::SYNONYMS[$kw])) {
                foreach (self::SYNONYMS[$kw] as $syn) {
                    foreach (explode(' ', $syn) as $part) {
                        $expanded[] = $part;
                    }
                }
            }
            // Simple morphological roots
            if (preg_match('/^([a-z]{4,})(?:ing|tion|ment|ness|ed|es|s)$/', $kw, $m)) {
                $expanded[] = $m[1];
            }
        }
        return array_values(array_unique($expanded));
    }

    /**
     * Inspect conversationHistory (oldest->newest) to determine the active topic,
     * wing, language, and whether the current query is a contextual follow-up.
     *
     * @param array<string, mixed>            $analysis Output from analyze()
     * @param array<int, array<string,mixed>> $history
     * @return array<string, mixed>
     */
    public function resolveContext(array $analysis, array $history): array {
        $activeTopic = null;
        $activeWing = null;
        $lastUserQuery = '';
        $lastBotText = '';
        $prevLangId = null;

        if (!empty($history)) {
            $recent = array_slice($history, -6);
            foreach ($recent as $turn) {
                if (!is_array($turn)) {
                    continue;
                }
                $role = strtolower((string)($turn['role'] ?? ''));
                $content = trim((string)($turn['content'] ?? ''));
                if ($content === '') {
                    continue;
                }
                if ($role === 'user') {
                    $lastUserQuery = $content;
                    $tTopic = $this->inferTopicFromText($content);
                    if ($tTopic !== null) {
                        $activeTopic = $tTopic['topic'];
                        $activeWing = $tTopic['wing'];
                    }
                    if (preg_match('/[\x{0900}-\x{097F}]/u', $content)) {
                        $prevLangId = 2;
                    } elseif (preg_match('/[\x{0980}-\x{09FF}]/u', $content)) {
                        $prevLangId = 3;
                    }
                } elseif ($role === 'assistant') {
                    $lastBotText = $content;
                    $tTopic = $this->inferTopicFromText($content);
                    if ($tTopic !== null) {
                        $activeTopic = $tTopic['topic'];
                        $activeWing = $tTopic['wing'];
                    }
                }
            }
        }

        $q = $analysis['augmented'];
        $kwCount = count($analysis['keywords']);

        $hasExplicitEntity = $this->hasAny($q, [
            'pension', 'ppo', 'fppo', 'gpf', 'provident fund', 'gratuity', 'dcrg', 'commutation',
            'commute', 'family pension', 'ehrms', 'pfms', 'payslip', 'form 16', 'casual leave',
            'earned leave', 'leave rules', 'rti', 'vlc', 'treasury inspection', 'ac and dc',
            'divisional accountant', 'accountant general', 'deputy accountant', 'welfare officer',
            'facilitation cell', 'working hours', 'holiday', 'tender', 'circular', 'grievance', 'cpgrams'
        ]);

        $hasAnaphora = (bool)preg_match(
            '/\b(?:it|its|this|that|there|same|those|these|document|documents|doc|docs|nomination|nominee|form|forms|apply|process|procedure|limit|ceiling|maximum|minimum|eligible|eligibility|qualifying|service|status|helpline|phone|email|contact|link|portal|how long|how many|when|required|needed|what about|and what)\b/iu',
            $q
        );

        $wantsLangSwitch = ($analysis['requested_lang'] !== null) && $kwCount <= 4;
        $isFollowup = ($activeTopic !== null) && (
            $wantsLangSwitch || (!$hasExplicitEntity && ($hasAnaphora || $kwCount <= 4))
        );

        return [
            'active_topic'     => $activeTopic,
            'active_wing'      => $activeWing,
            'previous_user'    => $lastUserQuery,
            'previous_bot'     => $lastBotText,
            'previous_lang_id' => $prevLangId,
            'is_followup'      => $isFollowup,
            'wants_lang_switch'=> $wantsLangSwitch,
        ];
    }

    /**
     * Map text snippets (from user history or assistant bot headers) to an active domain topic.
     *
     * @return array{topic:string, wing:string}|null
     */
    protected function inferTopicFromText(string $text): ?array {
        $l = mb_strtolower($text, 'UTF-8');
        $map = [
            ['terms' => ['gratuity', 'dcrg'], 'topic' => 'pension_gratuity', 'wing' => 'pension'],
            ['terms' => ['commutation', 'commuted pension'], 'topic' => 'pension_commutation', 'wing' => 'pension'],
            ['terms' => ['family pension'], 'topic' => 'pension_family', 'wing' => 'pension'],
            ['terms' => ['missing credit', 'missing credits'], 'topic' => 'gpf_missing_credit', 'wing' => 'fund'],
            ['terms' => ['final payment', 'final withdrawal', '10a', '10b'], 'topic' => 'gpf_final_payment', 'wing' => 'fund'],
            ['terms' => ['part-final', 'gpf advance', 'temporary advance'], 'topic' => 'gpf_advance', 'wing' => 'fund'],
            ['terms' => ['gpf interest', 'general provident fund'], 'topic' => 'gpf_interest', 'wing' => 'fund'],
            ['terms' => ['gpf statement', 'e-passbook', 'gpf balance', 'account slip'], 'topic' => 'gpf_balance', 'wing' => 'fund'],
            ['terms' => ['gpf nomination'], 'topic' => 'gpf_nomination', 'wing' => 'fund'],
            ['terms' => ['e-hrms', 'ehrms'], 'topic' => 'ehrms_portal', 'wing' => 'administration'],
            ['terms' => ['payslip', 'pfms', 'pay slip'], 'topic' => 'payslip_dual', 'wing' => 'administration'],
            ['terms' => ['form-16', 'form 16'], 'topic' => 'form16', 'wing' => 'administration'],
            ['terms' => ['ccs', 'casual leave', 'earned leave', 'leave entitlements'], 'topic' => 'leave_rules', 'wing' => 'administration'],
            ['terms' => ['calculation of pension', 'calculate pension', 'qualifying service'], 'topic' => 'pension_calc', 'wing' => 'pension'],
            ['terms' => ['track pension', 'ppo status', 'pension case'], 'topic' => 'pension_status', 'wing' => 'pension'],
            ['terms' => ['download pensioner', 'e-ppo', 'lost ppo', 'duplicate ppo'], 'topic' => 'ppo_download', 'wing' => 'pension'],
            ['terms' => ['jeevan pramaan', 'life certificate'], 'topic' => 'pension_life_cert', 'wing' => 'pension'],
            ['terms' => ['transfer of pension', 'treasury to another'], 'topic' => 'pension_transfer', 'wing' => 'pension'],
            ['terms' => ['medical allowance'], 'topic' => 'pension_medical', 'wing' => 'pension'],
            ['terms' => ['voucher level computerization', 'vlc'], 'topic' => 'accounts_vlc', 'wing' => 'accounts'],
            ['terms' => ['divisional accountant', 'da cadre'], 'topic' => 'da_cadre', 'wing' => 'accounts'],
            ['terms' => ['right to information', 'rti act'], 'topic' => 'rti_act', 'wing' => 'administration'],
            ['terms' => ['welfare officer'], 'topic' => 'welfare_officer', 'wing' => 'administration'],
            ['terms' => ['facilitation cell'], 'topic' => 'pfc_helpline', 'wing' => 'pension'],
            ['terms' => ['principal accountant general', 'deputy accountant general', 'branch officers'], 'topic' => 'officers_directory', 'wing' => 'administration'],
            ['terms' => ['working hours', '10:00 am'], 'topic' => 'contact_hours', 'wing' => 'administration'],
        ];
        foreach ($map as $entry) {
            foreach ($entry['terms'] as $t) {
                if (mb_strpos($l, $t, 0, 'UTF-8') !== false) {
                    return ['topic' => $entry['topic'], 'wing' => $entry['wing']];
                }
            }
        }
        return null;
    }

    /**
     * Exact boundary phrase/word match helper.
     */
    public function hasAny(string $text, array $terms): bool {
        if ($text === '' || empty($terms)) {
            return false;
        }
        $quoted = array_map(static function ($t) {
            return preg_quote((string)$t, '/');
        }, $terms);
        return (bool)preg_match('/(?<![\p{L}\p{N}\p{M}_])(?:' . implode('|', $quoted) . ')(?![\p{L}\p{N}\p{M}_])/iu', $text);
    }
}
