<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 Dedicated AI Support Assistant Service
 * 
 * Strict Grounding & Anti-Hallucination:
 * - Operates solely on authorized AG (A&E) West Bengal project data, WBS (DCRB) 1971 rules,
 *   WB GPF guidelines, WBSR leave frameworks, official directories, and the agb_faq database.
 * - Supports structured multi-tier menu navigation:
 *   Level 1: Primary Area of Concern (Pension, GPF, Accounts, Administration)
 *   Level 2: Sub-options and official services for the selected concern
 *   Level 3: Authoritative, verified answers with continuous back-navigation & deep action links.
 * - Precision Question Matching: Employs exact phrase matching, domain-specific intent classifiers,
 *   and weighted token similarity across the 95+ official database FAQs to eliminate false matches.
 * - If an inquiry falls outside authorized project info, politely directs to official support emails.
 */
class QueryAssistantService {

    protected $CI;
    protected static $faqCache = [];
    protected static $gpfRateCache = null;

    /**
     * Fetch latest notified GPF interest rate from rate_of_interest table (fallback 7.1%).
     *
     * @return string
     */
    protected function getCurrentGpfRate() {
        if (self::$gpfRateCache !== null) {
            return self::$gpfRateCache;
        }
        $rate = '7.1';
        if (isset($this->CI->db)) {
            $row = $this->CI->db->select('intrst_rate')
                ->from('rate_of_interest')
                ->order_by('int_id', 'DESC')
                ->limit(1)
                ->get()
                ->row_array();
            if ($row && !empty($row['intrst_rate']) && is_numeric($row['intrst_rate'])) {
                $rate = rtrim(rtrim(number_format((float)$row['intrst_rate'], 2, '.', ''), '0'), '.');
            }
        }
        self::$gpfRateCache = $rate;
        return $rate;
    }

    public function __construct() {
        if (function_exists('get_instance')) {
            $this->CI = get_instance();
            if (isset($this->CI->load)) {
                $this->CI->load->database();
            }
        }
    }

    /**
     * Process an incoming user prompt with strict grounding and menu-wise navigation logic.
     *
     * @param string $query User question or intent or menu action
     * @param string $userType 'GUEST', 'EMPLOYEE', 'PENSIONER', 'SUBSCRIBER'
     * @return array
     */
    public function processQuery($query, $userType = 'GUEST') {
        // Strip 4-byte UTF-8 characters (e.g. emojis) to protect legacy utf8mb3 database collation
        $safeQuery = preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', (string)$query);
        $raw = trim($safeQuery);
        $q = strtolower($raw);

        // Security check: Raw HTML tags or script injection payloads
        if (preg_match('/<[^>]*>/', (string)$query) || preg_match('/(?:javascript:|onerror\s*=|onload\s*=|alert\s*\()/i', (string)$query)) {
            return $this->getFallbackResponse();
        }

        // 0. Main Menu Intent or Empty
        if (empty($q) || in_array($q, ['main_menu', 'restart', 'reset', 'menu', 'start', 'home', 'back to main categories', '« back to main categories', 'back to main menu', 'categories'])) {
            return $this->getMainMenuResponse();
        }

        // 1. Menu Selection Handlers (Level 1 -> Level 2)
        if ($q === 'menu_pension' || $q === 'pension concern' || $q === 'pension' || $q === 'selected: pension concern' || $q === '« back to pension menu' || $q === 'pension menu') {
            return $this->getPensionMenuResponse();
        }

        if ($q === 'menu_fund' || $q === 'menu_gpf' || $q === 'gpf concern' || $q === 'gpf (fund) concern' || $q === 'fund' || $q === 'gpf' || $q === 'selected: gpf (fund) concern' || $q === '« back to gpf menu' || $q === 'gpf menu') {
            return $this->getFundMenuResponse();
        }

        if ($q === 'menu_accounts' || $q === 'accounts concern' || $q === 'accounts' || $q === 'selected: accounts concern' || $q === '« back to accounts menu' || $q === 'accounts menu') {
            return $this->getAccountsMenuResponse();
        }

        if ($q === 'menu_administration' || $q === 'menu_admin' || $q === 'administrative concern' || $q === 'administration' || $q === 'admin' || $q === 'selected: administrative concern' || $q === '« back to administration menu' || $q === 'administration menu') {
            return $this->getAdminMenuResponse();
        }

        // 2. Greetings
        if (in_array($q, ['hi', 'hello', 'hey', 'namaskar', 'good morning', 'good afternoon', 'good evening', 'help', 'halo']) || preg_match('/^(?:hi|hello|hey|namaskar|greetings)\b/i', $q)) {
            $welcome = $this->getMainMenuResponse("Namaskar! I am your dedicated <strong>SANJOG AI Support Assistant</strong> for the Office of the Principal Accountant General (A&amp;E), West Bengal.<br/><br/>Please select your area of concern from the menu below to view official guidance:");
            $welcome['type'] = 'answer';
            return $welcome;
        }

        // 3. Human Escalation / Account Dispute Trigger
        if (strpos($q, 'dispute') !== false || strpos($q, 'complaint') !== false || strpos($q, 'grievance') !== false || strpos($q, 'human support') !== false || strpos($q, 'human agent') !== false || strpos($q, 'speak with a human') !== false || strpos($q, 'talk to human') !== false || strpos($q, 'not resolved') !== false || strpos($q, 'wrong deduction') !== false || strpos($q, 'escalate') !== false) {
            return [
                'reply' => "<strong>Administrative Escalation Desk:</strong><br/><br/>"
                    . "Your inquiry requires direct evaluation by an institutional officer. Please provide the following details to ensure immediate routing:<br/><br/>"
                    . "&bull; <strong>Full Name &amp; Designation</strong><br/>"
                    . "&bull; <strong>Registered Mobile Number &amp; Email ID</strong><br/>"
                    . "&bull; <strong>GPF Account Number or Pension Case / PPO ID</strong><br/>"
                    . "&bull; <strong>Detailed Summary of Issue / Discrepancy</strong><br/><br/>"
                    . "Please email these details to: <code>agaewestbengal@cag.gov.in</code> (General/Pension) or <code>edpfnd-agae-wb@nic.in</code> (Fund Discrepancies). A ticket will be logged and reviewed by the competent wing.",
                'type' => 'escalation',
                'wing' => 'administration',
                'menu_title' => 'Administrative Actions',
                'menu_items' => [
                    ['title' => 'Office Contact Directory', 'query' => 'What are the office working hours and address?', 'icon' => 'fa-phone', 'desc' => 'Helpline numbers and address'],
                    ['title' => 'Return to Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'View all portal service wings']
                ],
                'action_links' => [
                    ['title' => 'Office Directory', 'url' => base_url('agae/page/directory'), 'icon' => 'fa-phone'],
                    ['title' => 'Official Grievance Desk', 'url' => 'mailto:agaewestbengal@cag.gov.in', 'icon' => 'fa-envelope']
                ],
                'suggestions' => ['Submit Grievance Email', 'Check Office Hours', '« Back to Main Categories'],
                'source' => 'Grievance & Escalation Protocol'
            ];
        }

        // 4. Dynamic Pension Case Tracking (by numeric ID or Application/PPO pattern)
        $identifier = '';
        if (preg_match('/\b\d{5,15}\b/', $q, $numMatches)) {
            $identifier = trim($numMatches[0]);
        } elseif (preg_match('/(?:pension|ppo|case|application)\s*(?:no|number|id|status)\s*[:#\-]?\s*([a-z0-9\-\/]{4,20})/i', $q, $matches)) {
            $candidate = trim($matches[1]);
            // A genuine case or PPO identifier must contain at least one digit and not be a stopword
            if (preg_match('/\d/', $candidate) && !in_array(strtolower($candidate), ['status', 'case', 'rules', 'details', 'info', 'track', 'check', 'my', 'the', 'how', 'calculated', 'eligibility', 'benefits'])) {
                $identifier = $candidate;
            }
        }

        if (!empty($identifier)) {
            $isVerifiedPensioner = ($userType === 'PENSIONER')
                && isset($this->CI->session)
                && $this->CI->session->userdata('pension_otp_verified') === TRUE
                && (string)$this->CI->session->userdata('pension_auth') === (string)$identifier;

            if (!$isVerifiedPensioner) {
                return [
                    'reply' => "<strong>Pensioner Authentication Required:</strong><br/><br/>"
                        . "For pensioner privacy and security, individual Pension Case / PPO status details are only accessible after OTP verification on the official Pension Portal.",
                    'type' => 'answer',
                    'wing' => 'pension',
                    'menu_title' => 'Pension Navigation',
                    'menu_items' => [
                        ['title' => 'Pension Sub-Menu', 'query' => 'MENU_PENSION', 'icon' => 'fa-university', 'desc' => 'Explore all pension rules and FAQs'],
                        ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Switch to GPF, Accounts, or Admin']
                    ],
                    'action_links' => [
                        ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in']
                    ],
                    'suggestions' => ['How to download PPO copy?', '« Back to Pension Menu', '« Back to Main Categories'],
                    'source' => 'Pension Privacy Guard'
                ];
            }

            $caseResult = $this->queryPensionStatus($identifier);
            if ($caseResult) {
                return [
                    'reply' => $caseResult,
                    'type' => 'case_result',
                    'wing' => 'pension',
                    'menu_title' => 'Pension Navigation',
                    'menu_items' => [
                        ['title' => 'Pension Sub-Menu', 'query' => 'MENU_PENSION', 'icon' => 'fa-university', 'desc' => 'Explore all pension rules and FAQs'],
                        ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Switch to GPF, Accounts, or Admin']
                    ],
                    'action_links' => [
                        ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                        ['title' => 'Download PPO Copy', 'url' => base_url('pension/pensioners_copy_download'), 'icon' => 'fa-download']
                    ],
                    'suggestions' => ['Track another case', 'How to download PPO copy?', '« Back to Pension Menu', '« Back to Main Categories'],
                    'source' => 'Pension Database (agb_pension_case)'
                ];
            }
        }

        // 5. High-Frequency Dedicated Intent Handlers (Accurate & Grounded)

        // 5.1 Case Tracking Prompt Intent (when user clicks "Check pension status" or asks how to track)
        if ($q === 'check pension status' || $q === 'track pension status' || $q === 'track pension case / ppo status' || $q === 'track pension case' || $q === 'track my case' || $q === 'how to check pension status' || $q === 'how to track pension case' || $q === 'pension status check') {
            return [
                'reply' => "<strong>Track Pension Case / PPO Status:</strong><br/><br/>"
                    . "To check the real-time processing status of your pension file directly from the official database:<br/><br/>"
                    . "&bull; <strong>Quick Track in Chat:</strong> Simply type your <strong>Application Number</strong> or <strong>PPO Number</strong> (e.g. <code>1117123458</code> or <code>12345/PEN</code>) into this chat window.<br/>"
                    . "&bull; <strong>Online Pension Portal:</strong> You can also log in to the <a href='" . base_url('pension/auth') . "' target='_blank'>Pension Portal</a> to view sanction stages, objection memos, and authorization slips.<br/>"
                    . "&bull; <strong>e-PPO Download:</strong> If your case has been approved, download your digitally authorized PPO on the <a href='" . base_url('pension/pensioners_copy_download') . "' target='_blank'>Pensioner Copy Download</a> page.",
                'type' => 'answer',
                'wing' => 'pension',
                'menu_title' => 'Pension Navigation',
                'menu_items' => [
                    ['title' => 'Back to Pension Menu', 'query' => 'MENU_PENSION', 'icon' => 'fa-university', 'desc' => 'View all pension topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                    ['title' => 'Download PPO Copy', 'url' => base_url('pension/pensioners_copy_download'), 'icon' => 'fa-download']
                ],
                'suggestions' => ['Enter PPO Number', 'Commutation Rules', 'Gratuity Ceiling', '« Back to Pension Menu'],
                'source' => 'Pension Case Tracking System'
            ];
        }

        // 5.2 PPO Copy / Lost PPO / Pensioner Copy Download Intent
        if (strpos($q, 'ppo copy') !== false || strpos($q, 'download pensioner copy') !== false || strpos($q, 'pensioner copy') !== false || strpos($q, 'download ppo') !== false || strpos($q, 'get ppo') !== false || strpos($q, 'lost ppo') !== false || strpos($q, 'duplicate ppo') !== false || strpos($q, 'misplaces his/her p.p.o') !== false) {
            return [
                'reply' => "<strong>Download Pensioner's Copy / e-PPO Authorization:</strong><br/><br/>"
                    . "Pensioners under the Government of West Bengal can download their authorized electronic Pension Payment Order (e-PPO) copy directly online:<br/><br/>"
                    . "1. Visit the <a href='" . base_url('pension/pensioners_copy_download') . "' target='_blank'><strong>Pensioner Copy Download Portal</strong></a>.<br/>"
                    . "2. Enter your <strong>Application Number</strong> or <strong>PPO Number</strong>.<br/>"
                    . "3. Enter your <strong>Date of Birth (DOB)</strong> and registered Mobile Number to verify with OTP.<br/>"
                    . "4. Download your digitally signed e-PPO PDF with QR-code security verification.<br/><br/>"
                    . "<em>Note (Rule 87): If your physical P.P.O. is lost or damaged, you may apply for a duplicate copy through your Pension Disbursing Treasury accompanied by a Police General Diary (GD) entry and an Indemnity Bond.</em>",
                'type' => 'answer',
                'wing' => 'pension',
                'menu_title' => 'Pension Navigation',
                'menu_items' => [
                    ['title' => 'Back to Pension Menu', 'query' => 'MENU_PENSION', 'icon' => 'fa-university', 'desc' => 'View all pension topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'Download PPO Copy', 'url' => base_url('pension/pensioners_copy_download'), 'icon' => 'fa-download'],
                    ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in']
                ],
                'suggestions' => ['Track Pension Status', 'Commutation Rules', '« Back to Pension Menu'],
                'source' => 'Official CAG FAQ (Pension Wing - Rule 87)'
            ];
        }

        // 5.3 Commutation of Pension Intent (Formula, restoration, medical rules)
        if (strpos($q, 'commutation') !== false || strpos($q, 'commute') !== false) {
            return [
                'reply' => "<strong>Commutation of Pension (WBS DCRB Rules 1971):</strong><br/><br/>"
                    . "&bull; <strong>Permissible Quantum:</strong> A retiring employee can opt to commute up to a maximum of <code>40% of admissible basic pension</code>.<br/>"
                    . "&bull; <strong>Without Medical Examination:</strong> No medical examination is required if the application is submitted before retirement or within <code>1 year</code> from the date of retirement.<br/>"
                    . "&bull; <strong>Calculation Formula:</strong><br/>"
                    . "<code>Lump-sum Commuted Value = 40% of Basic Pension &times; 12 &times; Commutation Factor</code><br/>"
                    . "(where Commutation Factor is based on age next birthday from the prescribed actuarial table).<br/>"
                    . "&bull; <strong>Dearness Relief (DR):</strong> Dearness Relief is paid on the FULL basic pension before commutation, not on the reduced pension.<br/>"
                    . "&bull; <strong>Restoration of Commuted Portion:</strong> The commuted portion of pension is fully restored after completion of <code>15 years</code> from the date of receipt of commuted value.",
                'type' => 'answer',
                'wing' => 'pension',
                'menu_title' => 'Pension Navigation',
                'menu_items' => [
                    ['title' => 'Back to Pension Menu', 'query' => 'MENU_PENSION', 'icon' => 'fa-university', 'desc' => 'View all pension topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                    ['title' => 'Download PPO Copy', 'url' => base_url('pension/pensioners_copy_download'), 'icon' => 'fa-download']
                ],
                'suggestions' => ['« Back to Pension Menu', '« Back to Main Categories', 'Maximum Gratuity Ceiling', 'Track Pension Status'],
                'source' => 'Official CAG FAQ (Pension Wing - Rules 73-77)'
            ];
        }

        // 5.4 Gratuity & DCRG Ceiling Intent
        if (strpos($q, 'gratuity') !== false || strpos($q, 'dcrg') !== false) {
            return [
                'reply' => "<strong>Gratuity (DCRG) Rules &amp; Maximum Ceiling:</strong><br/><br/>"
                    . "&bull; <strong>Statutory Ceiling:</strong> <code>₹20,00,000/-</code> (Twenty Lakhs) as enhanced under ROPA 2019 (previously ₹6,00,000/- under earlier revisions).<br/>"
                    . "&bull; <strong>Qualifying Service:</strong> Minimum <code>5 years</code> of qualifying service is required to become eligible for Retiring Gratuity.<br/>"
                    . "&bull; <strong>Retiring Gratuity Formula:</strong> <code>1/4 of last basic pay + DA</code> for each completed 6-monthly period of qualifying service (subject to a maximum of 16.5 times emoluments or ₹20 Lakhs, whichever is less).<br/>"
                    . "&bull; <strong>Death Gratuity:</strong> In the event of death while in service, death gratuity is admissible on a progressive scale up to <code>33 times emoluments</code> (subject to the ₹20,00,000/- ceiling).<br/>"
                    . "&bull; <strong>Nomination:</strong> Every employee must execute a valid nomination in Form A or B conferring the right to receive death gratuity.",
                'type' => 'answer',
                'wing' => 'pension',
                'menu_title' => 'Pension Navigation',
                'menu_items' => [
                    ['title' => 'Back to Pension Menu', 'query' => 'MENU_PENSION', 'icon' => 'fa-university', 'desc' => 'View all pension topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in']
                ],
                'suggestions' => ['« Back to Pension Menu', 'Commutation Rules', 'Family Pension Criteria'],
                'source' => 'Official CAG FAQ (Pension Wing - Rule 70)'
            ];
        }

        // 5.5 Family Pension Intent
        if (strpos($q, 'family pension') !== false) {
            return [
                'reply' => "<strong>Family Pension Scheme (WBS DCRB Rules 1971):</strong><br/><br/>"
                    . "&bull; <strong>Admissibility:</strong> Payable to the surviving spouse (widow/widower) until death or remarriage. Upon death/remarriage of spouse, payable to eligible unmarried/widowed/divorced daughters and sons up to 25 years of age or until marriage/gainful employment.<br/>"
                    . "&bull; <strong>Normal Rate:</strong> Calculated at <code>30% of last basic pay</code> drawn by the deceased employee, subject to minimum ₹8,500/- per month.<br/>"
                    . "&bull; <strong>Enhanced Rate:</strong> In case of death in service after rendering minimum 7 years continuous service, family pension is payable at <code>50% of last pay</code> for a period of <code>10 years</code> from the date of death, after which it reverts to normal rate.<br/>"
                    . "&bull; <strong>Additional Family Pension:</strong> Elderly family pensioners receive 20% to 100% additional quantum upon reaching 80, 85, 90, 95, and 100 years of age.<br/>"
                    . "&bull; <strong>No Commutation:</strong> Family Pension cannot be commuted under any circumstances.",
                'type' => 'answer',
                'wing' => 'pension',
                'menu_title' => 'Pension Navigation',
                'menu_items' => [
                    ['title' => 'Back to Pension Menu', 'query' => 'MENU_PENSION', 'icon' => 'fa-university', 'desc' => 'View all pension topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in']
                ],
                'suggestions' => ['« Back to Pension Menu', '« Back to Main Categories', 'Gratuity Rules', 'PPO Copy Download'],
                'source' => 'Official CAG FAQ (Pension Wing - Rules 53-66)'
            ];
        }

        // 5.5.1 General Pension Calculation Intent (FAQ 39)
        if ((strpos($q, 'how is pension calculated') !== false || strpos($q, 'calculate pension') !== false || strpos($q, 'calculation of pension') !== false || $q === 'pension formula' || $q === 'how to calculate pension') && strpos($q, 'commutation') === false && strpos($q, 'family') === false) {
            return [
                'reply' => "<strong>Calculation of Pension (WBS DCRB Rules 1971):</strong><br/><br/>"
                    . "&bull; <strong>Qualifying Service:</strong> Minimum <code>10 years</code> of qualifying service is required to be eligible for pension. An employee with <code>20 years</code> of qualifying service is eligible for full pension.<br/>"
                    . "&bull; <strong>Full Pension Formula:</strong> Calculated at <code>50% of last basic pay</code> drawn (or 50% of average basic pay drawn during the last 10 months of service, whichever is more beneficial).<br/>"
                    . "&bull; <strong>Proportionate Pension:</strong> For qualifying service between 10 and 20 years, pension is calculated proportionately:<br/>"
                    . "<code>Proportionate Pension = (50% of Last Pay &times; Qualifying Service in 6-month half-years) / 40</code><br/>"
                    . "&bull; <strong>Minimum Pension:</strong> Prescribed statutory minimum is ₹8,500/- per month (as revised under ROPA 2019).<br/>"
                    . "&bull; <strong>Dearness Relief (DR):</strong> Admissible on the basic pension as revised periodically by the State Government.",
                'type' => 'answer',
                'wing' => 'pension',
                'menu_title' => 'Pension Navigation',
                'menu_items' => [
                    ['title' => 'Back to Pension Menu', 'query' => 'MENU_PENSION', 'icon' => 'fa-university', 'desc' => 'View all pension topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                    ['title' => 'Download PPO Copy', 'url' => base_url('pension/pensioners_copy_download'), 'icon' => 'fa-download']
                ],
                'suggestions' => ['« Back to Pension Menu', 'Commutation Rules', 'Maximum Gratuity Ceiling'],
                'source' => 'Official CAG FAQ (Pension Wing - Rule 39)'
            ];
        }

        // 5.6 GPF Interest Rate Intent
        if (strpos($q, 'interest rate') !== false && (strpos($q, 'gpf') !== false || strpos($q, 'fund') !== false || strpos($q, 'current') !== false || strpos($q, 'rate') !== false)) {
            $gpfRate = $this->getCurrentGpfRate();
            return [
                'reply' => "<strong>General Provident Fund (GPF) Interest Rate:</strong><br/><br/>"
                    . "&bull; <strong>Latest Recorded Rate:</strong> <code>{$gpfRate}% per annum</code> (notified quarterly by Ministry of Finance, Govt. of India and adopted by Govt. of West Bengal).<br/>"
                    . "&bull; <strong>Compounding:</strong> Compounded annually at the end of each financial year (31st March).<br/>"
                    . "&bull; <strong>Calculation Method:</strong> Interest is calculated on monthly running balances credited from monthly deductions.<br/>"
                    . "&bull; <strong>Final Payment Interest:</strong> In final retirement cases, interest is allowed up to the end of the month excluding the month in which Accounts Officer signs the Final Payment Authority (subject to maximum 6 months from retirement if papers submitted on time).<br/><br/>"
                    . "You can check historical notified rates on the <a href='" . base_url('rates_of_interest') . "' target='_blank'><strong>GPF Rates of Interest</strong></a> page.",
                'type' => 'answer',
                'wing' => 'fund',
                'menu_title' => 'GPF Navigation',
                'menu_items' => [
                    ['title' => 'Back to GPF Menu', 'query' => 'MENU_FUND', 'icon' => 'fa-line-chart', 'desc' => 'View all GPF topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'GPF Rates of Interest', 'url' => base_url('rates_of_interest'), 'icon' => 'fa-line-chart'],
                    ['title' => 'Subscriber Portal Login', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in']
                ],
                'suggestions' => ['« Back to GPF Menu', '« Back to Main Categories', 'Missing Credits Procedure', 'Subscription Limits'],
                'source' => 'Official CAG FAQ (Fund Wing - Rules 16 & statutory notifications)'
            ];
        }

        // 5.7 GPF Missing Credits Intent
        if (strpos($q, 'missing credit') !== false || strpos($q, 'missing credits') !== false) {
            return [
                'reply' => "<strong>Rectification of Missing Credits in GPF Account:</strong><br/><br/>"
                    . "If deductions shown in your salary slip do not appear in your Annual GPF Account Statement, please follow the official rectification procedure:<br/><br/>"
                    . "1. <strong>Representation through DDO:</strong> Submit a formal representation through your Drawing and Disbursing Officer (DDO).<br/>"
                    . "2. <strong>Required Deduction Schedule Details:</strong> Furnish a certified deduction schedule from your DDO containing:<br/>"
                    . "&bull; Name of the Treasury &amp; Month of Deduction<br/>"
                    . "&bull; Gross Amount &amp; Net Amount of the Salary Bill<br/>"
                    . "&bull; Treasury Token Number, Voucher Number &amp; Date<br/>"
                    . "&bull; Certified copy of the deduction schedule signed and stamped by the DDO.<br/>"
                    . "3. <strong>Submission:</strong> Email the certified schedule to the Fund Wing at <code>edpfnd-agae-wb@nic.in</code> or submit to the Fund Facilitation Counter at Treasury Buildings, Kolkata.<br/><br/>"
                    . "<em>Upon verification with the Treasury Voucher Level Computerization (VLC) record, the missing credit will be adjusted with admissible interest.</em>",
                'type' => 'answer',
                'wing' => 'fund',
                'menu_title' => 'GPF Navigation',
                'menu_items' => [
                    ['title' => 'Back to GPF Menu', 'query' => 'MENU_FUND', 'icon' => 'fa-line-chart', 'desc' => 'View all GPF topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'Subscriber Portal Login', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in'],
                    ['title' => 'Fund Discrepancy Email', 'url' => 'mailto:edpfnd-agae-wb@nic.in', 'icon' => 'fa-envelope']
                ],
                'suggestions' => ['« Back to GPF Menu', 'GPF Interest Rate', 'Final Payment Form 10A'],
                'source' => 'Official CAG FAQ (Fund Wing - Rule 14)'
            ];
        }

        // 5.8 GPF Balance / Statement / e-Passbook Intent
        if (strpos($q, 'balance') !== false || strpos($q, 'statement') !== false || strpos($q, 'download gpf slip') !== false || strpos($q, 'gpf slip') !== false || strpos($q, 'e-passbook') !== false || strpos($q, 'check gpf') !== false) {
            return [
                'reply' => "<strong>Annual GPF Account Statement &amp; Balance:</strong><br/><br/>"
                    . "Subscribers can view and download their verified Annual GPF Account Slip (Parts I to IV) directly online:<br/><br/>"
                    . "1. Visit the <a href='" . base_url('subs/login') . "' target='_blank'><strong>Subscriber Portal Login</strong></a>.<br/>"
                    . "2. Select your <strong>GPF Series</strong> (e.g. EDN, AGRI, POL, VET, MED, etc.) and enter your <strong>Account Number</strong>.<br/>"
                    . "3. Enter your password or authenticate with OTP.<br/>"
                    . "4. Go to <strong>Account Statement</strong> to view Opening Balance, Monthly Deposits, Withdrawals, Missing Credits, and Closing Balance with credited interest.<br/><br/>"
                    . "<em>Note: Statements are compiled annually by the Fund Wing of O/o PAG (A&E), West Bengal.</em>",
                'type' => 'answer',
                'wing' => 'fund',
                'menu_title' => 'GPF Navigation',
                'menu_items' => [
                    ['title' => 'Back to GPF Menu', 'query' => 'MENU_FUND', 'icon' => 'fa-line-chart', 'desc' => 'View all GPF topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'Subscriber Portal Login', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in'],
                    ['title' => 'GPF Rates of Interest', 'url' => base_url('rates_of_interest'), 'icon' => 'fa-line-chart']
                ],
                'suggestions' => ['« Back to GPF Menu', '« Back to Main Categories', 'GPF Interest Rate', 'Missing Credits Procedure'],
                'source' => 'GPF Subscriber Portal Framework'
            ];
        }

        // 5.8 GPF Advance / Loan / Part-Final Withdrawal Intent
        if (strpos($q, 'advance') !== false || strpos($q, 'loan') !== false || strpos($q, 'part-final') !== false || strpos($q, 'non-refundable') !== false) {
            return [
                'reply' => "<strong>GPF Advances &amp; Part-Final Withdrawals (WB GPF Rules):</strong><br/><br/>"
                    . "&bull; <strong>Sanctioning Authority:</strong> Temporary Advances and Part-Final (Non-Refundable) Withdrawals are sanctioned by the subscriber's <strong>Head of Office / Departmental Appointing Authority</strong> (PSA/DDO), NOT by the Accountant General office.<br/>"
                    . "&bull; <strong>AG's Institutional Role:</strong> The Accountant General office maintains subscriber accounts, records deductions/withdrawals reported by Treasuries, and authorizes <strong>Final Payment</strong> upon superannuation, voluntary retirement, resignation, or death.<br/>"
                    . "&bull; <strong>Permissible Grounds:</strong> Prolonged illness of subscriber/dependents, higher education of children, marriage ceremonies, house construction/purchase, or extraordinary legal expenses.<br/>"
                    . "&bull; <strong>Recovery:</strong> Temporary advances are recoverable in equal monthly installments (typically 12 to 24 months, max 36 months) deducted from salary.",
                'type' => 'answer',
                'wing' => 'fund',
                'menu_title' => 'GPF Navigation',
                'menu_items' => [
                    ['title' => 'Back to GPF Menu', 'query' => 'MENU_FUND', 'icon' => 'fa-line-chart', 'desc' => 'View all GPF topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'Subscriber Portal Login', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in']
                ],
                'suggestions' => ['« Back to GPF Menu', 'Final Withdrawal Form 10A', 'GPF Interest Rate'],
                'source' => 'Official CAG FAQ (Fund Wing - Rule 15)'
            ];
        }

        // 5.9 GPF Subscription Limits (Minimum & Maximum)
        if (strpos($q, 'subscription') !== false && (strpos($q, 'maximum') !== false || strpos($q, 'limit') !== false || strpos($q, 'how much') !== false || strpos($q, 'contribute') !== false)) {
            return [
                'reply' => "<strong>GPF Subscription Limits (Rule 4 &amp; 5, WB GPF Rules):</strong><br/><br/>"
                    . "&bull; <strong>Minimum Subscription:</strong> <code>6% of emoluments</code> drawn on the 31st March of the preceding financial year.<br/>"
                    . "&bull; <strong>Maximum Subscription:</strong> <code>100% of emoluments</code> drawn on the 31st March of the preceding financial year.<br/>"
                    . "&bull; <strong>Alteration of Subscription:</strong> The monthly subscription can be reduced (not below 6%) once a year and increased twice a year (not exceeding 100% of emoluments).<br/>"
                    . "&bull; <strong>Non-Deduction Occasions:</strong> Subscriptions are not deducted during periods of suspension or during the last 3 months prior to superannuation.",
                'type' => 'answer',
                'wing' => 'fund',
                'menu_title' => 'GPF Navigation',
                'menu_items' => [
                    ['title' => 'Back to GPF Menu', 'query' => 'MENU_FUND', 'icon' => 'fa-line-chart', 'desc' => 'View all GPF topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'Subscriber Portal Login', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in']
                ],
                'suggestions' => ['« Back to GPF Menu', 'GPF Interest Rate', 'Missing Credits Procedure'],
                'source' => 'Official CAG FAQ (Fund Wing - Rules 4, 5, 6)'
            ];
        }

        // 5.10 GPF Nomination Rules
        if (strpos($q, 'nominate') !== false || strpos($q, 'nomination') !== false) {
            return [
                'reply' => "<strong>GPF Nomination Guidelines (Rules 9 &amp; 10, WB GPF Rules):</strong><br/><br/>"
                    . "&bull; <strong>Multiple Nominees:</strong> Yes, a subscriber can nominate more than one person, but must clearly specify the exact percentage share payable to each nominee so as to cover 100% of the amount standing to their credit.<br/>"
                    . "&bull; <strong>Family Member Requirement:</strong> If the subscriber has a family at the time of making nomination, the nomination must be made in favor of member(s) of the family only. A nomination made in favor of any other person is invalid.<br/>"
                    . "&bull; <strong>Contingent Nominees:</strong> A subscriber may specify that in the event of a nominee predeceasing the subscriber, the share shall pass to another specified individual.<br/>"
                    . "&bull; <strong>Post-Marriage Revision:</strong> Any nomination made by a subscriber prior to marriage becomes invalid upon marriage and must be re-executed in favor of spouse/family.",
                'type' => 'answer',
                'wing' => 'fund',
                'menu_title' => 'GPF Navigation',
                'menu_items' => [
                    ['title' => 'Back to GPF Menu', 'query' => 'MENU_FUND', 'icon' => 'fa-line-chart', 'desc' => 'View all GPF topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'Subscriber Portal Login', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in']
                ],
                'suggestions' => ['« Back to GPF Menu', '« Back to Main Categories', 'Final Withdrawal of GPF'],
                'source' => 'Official CAG FAQ (Fund Wing - Rules 9 & 10)'
            ];
        }

        // 5.11 VLC (Voucher Level Computerization) Intent
        if (strpos($q, 'vlc') !== false || strpos($q, 'voucher level') !== false) {
            return [
                'reply' => "<strong>Voucher Level Computerization (VLC) System:</strong><br/><br/>"
                    . "&bull; <strong>Core Purpose:</strong> VLC is an integrated enterprise database application used by the Office of the Principal Accountant General (A&amp;E), West Bengal to capture detailed financial transactions directly from monthly treasury accounts.<br/>"
                    . "&bull; <strong>Coverage:</strong> Captures data across all 88+ West Bengal state treasuries, Public Works (PW) divisions, and Forest divisions.<br/>"
                    . "&bull; <strong>Institutional Outputs:</strong> Facilitates compilation of the Monthly Civil Accounts of the State Government, classified abstracts, and preparation of the Annual Finance Accounts and Appropriation Accounts laid before the State Legislature.<br/>"
                    . "&bull; <strong>Treasury Inspection:</strong> Supported by periodic inspection of Treasury accounts and records by dedicated AG inspection teams.",
                'type' => 'answer',
                'wing' => 'accounts',
                'menu_title' => 'Accounts Navigation',
                'menu_items' => [
                    ['title' => 'Back to Accounts Menu', 'query' => 'MENU_ACCOUNTS', 'icon' => 'fa-book', 'desc' => 'View all accounts topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'State Accounts Reports', 'url' => base_url('agae/page/annual-accounts-and-reports'), 'icon' => 'fa-bar-chart']
                ],
                'suggestions' => ['« Back to Accounts Menu', '« Back to Main Categories', 'Annual Accounts Info', 'DA Cadre Details'],
                'source' => 'Accounts Wing Operational Framework'
            ];
        }

        // 5.11b AC and DC Bills Reconciliation Intent
        if (strpos($q, 'ac and dc') !== false || strpos($q, 'ac/dc') !== false || strpos($q, 'abstract contingency') !== false || strpos($q, 'dc bill') !== false) {
            return [
                'reply' => "<strong>AC and DC Bills Reconciliation:</strong><br/><br/>"
                    . "&bull; <strong>Abstract Contingent (AC) Bills:</strong> Drawn by Drawing &amp; Disbursing Officers (DDOs) on treasury for urgent advance expenditures under West Bengal Treasury Rules.<br/>"
                    . "&bull; <strong>Detailed Countersigned (DC) Bills:</strong> DDOs are statutorily required to submit supporting Detailed Countersigned (DC) vouchers with full expenditure vouchers within prescribed statutory timelines.<br/>"
                    . "&bull; <strong>Monitoring &amp; Settlement:</strong> The Accounts Wing monitors outstanding AC advances via VLC, reconciling treasury debit schedules against submitted DC accounts to adjust pending departmental advances.",
                'type' => 'answer',
                'wing' => 'accounts',
                'menu_title' => 'Accounts Navigation',
                'menu_items' => [
                    ['title' => 'Back to Accounts Menu', 'query' => 'MENU_ACCOUNTS', 'icon' => 'fa-book', 'desc' => 'View all accounts topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'State Accounts Reports', 'url' => base_url('agae/page/annual-accounts-and-reports'), 'icon' => 'fa-bar-chart'],
                    ['title' => 'Treasury Inspection', 'url' => base_url('agae/page/treasury-inspection'), 'icon' => 'fa-building']
                ],
                'suggestions' => ['« Back to Accounts Menu', '« Back to Main Categories', 'VLC System', 'Treasury Inspection'],
                'source' => 'West Bengal Treasury Rules (WBTR) & Accounts Framework'
            ];
        }

        // 5.11c Treasury Inspection & Compilation Intent
        if (strpos($q, 'treasury inspection') !== false || (strpos($q, 'treasury') !== false && strpos($q, 'compilation') !== false) || (strpos($q, 'inspection') !== false && strpos($q, 'compilation') !== false)) {
            return [
                'reply' => "<strong>Treasury Inspection &amp; Accounts Compilation:</strong><br/><br/>"
                    . "&bull; <strong>Treasury Inspection Teams:</strong> Dedicated inspection parties from the Office of the Principal Accountant General (A&amp;E), West Bengal conduct regular on-site inspections of 88+ State Treasuries and Sub-Treasuries.<br/>"
                    . "&bull; <strong>Compilation Oversight:</strong> Ensures compliance with West Bengal Treasury Rules, verifies cash balances, strong room securities, stamp stock registers, and electronic token transaction records.<br/>"
                    . "&bull; <strong>Inspection Reports (IRs):</strong> Inspection findings are communicated directly to Treasury Officers and the Finance Department, with outstanding paras monitored until formal settlement.",
                'type' => 'answer',
                'wing' => 'accounts',
                'menu_title' => 'Accounts Navigation',
                'menu_items' => [
                    ['title' => 'Back to Accounts Menu', 'query' => 'MENU_ACCOUNTS', 'icon' => 'fa-book', 'desc' => 'View all accounts topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'Treasury Inspection Page', 'url' => base_url('agae/page/treasury-inspection'), 'icon' => 'fa-building'],
                    ['title' => 'Annual Accounts', 'url' => base_url('agae/page/annual-accounts-and-reports'), 'icon' => 'fa-file-text-o']
                ],
                'suggestions' => ['« Back to Accounts Menu', '« Back to Main Categories', 'VLC System', 'AC and DC Bills'],
                'source' => 'Treasury Inspection Manual & CAG Oversight Framework'
            ];
        }

        // 5.12 Tenders & Procurement Notices Intent
        if (strpos($q, 'tender') !== false || strpos($q, 'procurement') !== false || strpos($q, 'eoi') !== false || strpos($q, 'rfp') !== false) {
            return [
                'reply' => "<strong>Tenders &amp; Procurement Notices:</strong><br/><br/>"
                    . "All active procurement tenders, e-procurement notifications, expressions of interest (EOI), and tender corrigenda issued by the Office of the Principal Accountant General (A&amp;E), West Bengal are published on the portal.<br/><br/>"
                    . "You can view active tender documents and technical specifications directly on the <a href='" . base_url('agae/page/tenders') . "' target='_blank'><strong>Official Tenders Page</strong></a>.",
                'type' => 'answer',
                'wing' => 'administration',
                'menu_title' => 'Administration Navigation',
                'menu_items' => [
                    ['title' => 'Back to Administration Menu', 'query' => 'MENU_ADMINISTRATION', 'icon' => 'fa-building', 'desc' => 'View all admin topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'View Active Tenders', 'url' => base_url('agae/page/tenders'), 'icon' => 'fa-file-text-o']
                ],
                'suggestions' => ['« Back to Administration Menu', 'Office Working Hours', 'RTI Proactive Disclosures'],
                'source' => 'Institutional Procurement Cell'
            ];
        }

        // 5.13 Cadre Gradation List Intent
        if (strpos($q, 'gradation') !== false || strpos($q, 'cadre list') !== false || strpos($q, 'seniority') !== false) {
            return [
                'reply' => "<strong>Cadre Gradation Lists:</strong><br/><br/>"
                    . "The sanctioned cadre gradation lists for officers and staff (including Sr. Accounts Officers, AAOs, Supervisors, Assistant Supervisors, Sr. Accountants, and Stenographers) of the O/o PAG (A&amp;E), West Bengal are maintained for departmental reference.<br/><br/>"
                    . "Authorized employees can view the latest published gradation lists on the <a href='" . base_url('agae/page/gradation-list') . "' target='_blank'><strong>Gradation List Page</strong></a>.",
                'type' => 'answer',
                'wing' => 'administration',
                'menu_title' => 'Administration Navigation',
                'menu_items' => [
                    ['title' => 'Back to Administration Menu', 'query' => 'MENU_ADMINISTRATION', 'icon' => 'fa-building', 'desc' => 'View all admin topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'View Gradation List', 'url' => base_url('agae/page/gradation-list'), 'icon' => 'fa-list-ol']
                ],
                'suggestions' => ['« Back to Administration Menu', 'Employee Portal Login', 'Form-16 Download'],
                'source' => 'Administration (Cadre Management)'
            ];
        }

        // 5.14 Holiday List & Calendar Intent
        if (strpos($q, 'holiday') !== false || strpos($q, 'calendar') !== false) {
            return [
                'reply' => "<strong>Official Holiday Calendar:</strong><br/><br/>"
                    . "The Office of the Principal Accountant General (A&amp;E), West Bengal observes Gazetted Holidays, Closed Holidays, and Restricted Holidays (RH) as notified by the Central Government Employees Welfare Coordination Committee (CGEWCC), Kolkata.<br/><br/>"
                    . "&bull; <strong>Casual Leave:</strong> 14 days per calendar year.<br/>"
                    . "&bull; <strong>Restricted Holidays:</strong> 2 days per calendar year.<br/>"
                    . "&bull; View the full approved list of yearly holidays on the <a href='" . base_url('agae/page/calendar') . "' target='_blank'><strong>Official Holiday Calendar</strong></a>.",
                'type' => 'answer',
                'wing' => 'administration',
                'menu_title' => 'Administration Navigation',
                'menu_items' => [
                    ['title' => 'Back to Administration Menu', 'query' => 'MENU_ADMINISTRATION', 'icon' => 'fa-building', 'desc' => 'View all admin topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'View Holiday Calendar', 'url' => base_url('agae/page/calendar'), 'icon' => 'fa-calendar']
                ],
                'suggestions' => ['« Back to Administration Menu', 'Leave Entitlements', 'Office Working Hours'],
                'source' => 'CGEWCC / Administration Calendar'
            ];
        }

        // 5.15 Salary Slip / Pay Slip / Employee Portal Login Intent
        if (strpos($q, 'salary slip') !== false || strpos($q, 'pay slip') !== false || strpos($q, 'payslip') !== false || strpos($q, 'employee portal') !== false || strpos($q, 'login to employee') !== false) {
            return [
                'reply' => "<strong>Employee Self-Service Portal &amp; Pay Slips:</strong><br/><br/>"
                    . "Officers and employees can access their monthly pay slips, salary statements, annual PF balances, and leave accounts through the dedicated Employee Portal:<br/><br/>"
                    . "1. Visit the <a href='" . base_url('emp/login_page') . "' target='_blank'><strong>Employee Portal Login</strong></a>.<br/>"
                    . "2. Enter your <strong>Employee ID</strong> and <strong>Password</strong>.<br/>"
                    . "3. Navigate to <strong>Salary &raquo; Pay Slip</strong> to download PDF salary slips with official authentication.<br/>"
                    . "4. Download your Form-16 under <strong>Taxation &raquo; Form-16</strong>.",
                'type' => 'answer',
                'wing' => 'administration',
                'menu_title' => 'Administration Navigation',
                'menu_items' => [
                    ['title' => 'Back to Administration Menu', 'query' => 'MENU_ADMINISTRATION', 'icon' => 'fa-building', 'desc' => 'View all admin topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'Employee Portal Login', 'url' => base_url('emp/login_page'), 'icon' => 'fa-sign-in']
                ],
                'suggestions' => ['« Back to Administration Menu', 'Form-16 Download', 'Leave Entitlements'],
                'source' => 'Employee Portal Framework'
            ];
        }

        // 5.16 Contact & Phone Numbers Intent (Pension / GPF / Admin / Directory)
        if (strpos($q, 'phone number') !== false || strpos($q, 'phone') !== false || strpos($q, 'contact') !== false || strpos($q, 'email') !== false || strpos($q, 'address') !== false || strpos($q, 'working hour') !== false || strpos($q, 'office hour') !== false || strpos($q, 'location') !== false || strpos($q, 'where is the office') !== false) {
            return [
                'reply' => "<strong>Official Section Contacts &amp; Helplines:</strong><br/><br/>"
                    . "&bull; <strong>Office:</strong> Office of the Principal Accountant General (A&amp;E), West Bengal.<br/>"
                    . "&bull; <strong>Address:</strong> Treasury Buildings, 2, Government Place (West), Kolkata - 700001.<br/>"
                    . "&bull; <strong>Working Hours:</strong> 09:30 AM to 06:00 PM (Monday to Friday, closed on Gazetted Holidays).<br/>"
                    . "&bull; <strong>Main EPABX (Exchange):</strong> (033) 2213-8000 &bull; Fax: (033) 2248-7849<br/>"
                    . "&bull; <strong>Pension Facilitation Cell:</strong> (033) 2213-8182 / (033) 2213-8183<br/>"
                    . "&bull; <strong>Pension General Email:</strong> <code>agaewestbengal@cag.gov.in</code><br/>"
                    . "&bull; <strong>Fund (GPF) Facilitation Cell:</strong> (033) 2213-8145<br/>"
                    . "&bull; <strong>GPF Discrepancy Email:</strong> <code>edpfnd-agae-wb@nic.in</code><br/>"
                    . "&bull; <strong>Administration &amp; RTI Cell:</strong> (033) 2243-0235",
                'type' => 'answer',
                'wing' => 'administration',
                'menu_title' => 'Administration Navigation',
                'menu_items' => [
                    ['title' => 'Back to Administration Menu', 'query' => 'MENU_ADMINISTRATION', 'icon' => 'fa-building', 'desc' => 'View all admin topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'Office Directory', 'url' => base_url('agae/page/directory'), 'icon' => 'fa-phone']
                ],
                'suggestions' => ['« Back to Administration Menu', 'RTI Cell Details', 'Track Pension Status'],
                'source' => 'Official CAG Directory'
            ];
        }

        // 5.17 Leave Rules Intent
        if (strpos($q, 'leave') !== false || strpos($q, 'casual leave') !== false || strpos($q, 'earned leave') !== false || strpos($q, 'maternity leave') !== false || strpos($q, 'ccl') !== false || strpos($q, 'hpl') !== false) {
            return [
                'reply' => "<strong>West Bengal Service Rules (WBSR) Leave Entitlements &amp; e-HRMS 2.0 Migration:</strong><br/><br/>"
                    . "&bull; <strong>Casual Leave (CL):</strong> 14 days per calendar year (normally maximum 3 consecutive days).<br/>"
                    . "&bull; <strong>Restricted Holidays (RH):</strong> 2 days per calendar year.<br/>"
                    . "&bull; <strong>Earned Leave (EL):</strong> 30 days per year credited in two installments of 15 days on 1st Jan &amp; 1st July (Maximum accumulation: 300 days).<br/>"
                    . "&bull; <strong>Half Pay Leave (HPL):</strong> 20 days per completed year of service.<br/>"
                    . "&bull; <strong>Maternity Leave:</strong> 180 days for female employees.<br/>"
                    . "&bull; <strong>Child Care Leave (CCL):</strong> Up to 730 days during entire service for female employees with minor children.<br/><br/>"
                    . "<em><strong>Notice:</strong> Historical leave records remain available read-only on SANJOG. New leave applications, service book updates, APAR, and transfers are processed via the Central Government <a href='https://e-hrms.gov.in' target='_blank' rel='noopener'><strong>e-HRMS 2.0 Portal</strong></a>.</em>",
                'type' => 'answer',
                'wing' => 'administration',
                'menu_title' => 'Administration Navigation',
                'menu_items' => [
                    ['title' => 'Back to Administration Menu', 'query' => 'MENU_ADMINISTRATION', 'icon' => 'fa-building', 'desc' => 'View all admin topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'Open e-HRMS 2.0 Portal', 'url' => 'https://e-hrms.gov.in', 'icon' => 'fa-external-link'],
                    ['title' => 'View Historical Archive (Employee Portal)', 'url' => base_url('emp/login_page'), 'icon' => 'fa-sign-in']
                ],
                'suggestions' => ['« Back to Administration Menu', 'Form-16 Access', 'Holiday Calendar'],
                'source' => 'WBSR Leave Rules & e-HRMS 2.0 Directive'
            ];
        }

        // 5.18 Form-16 Intent
        if (strpos($q, 'form-16') !== false || strpos($q, 'form 16') !== false || strpos($q, 'income tax') !== false || strpos($q, 'tds') !== false) {
            return [
                'reply' => "<strong>Income Tax &amp; Form-16 Access:</strong><br/><br/>"
                    . "&bull; Form-16 Part A and Part B are generated annually and available for authenticated download.<br/>"
                    . "&bull; Employees can access their verified Form-16 via the <strong><a href='" . base_url('emp/login_page') . "' target='_blank'>Employee Portal &raquo; Form-16</a></strong>.<br/>"
                    . "&bull; All PDF downloads are dynamically watermarked with employee PAN and audited for data protection.",
                'type' => 'answer',
                'wing' => 'administration',
                'menu_title' => 'Administration Navigation',
                'menu_items' => [
                    ['title' => 'Back to Administration Menu', 'query' => 'MENU_ADMINISTRATION', 'icon' => 'fa-building', 'desc' => 'View all admin topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'Employee Portal Login', 'url' => base_url('emp/login_page'), 'icon' => 'fa-file-pdf-o']
                ],
                'suggestions' => ['« Back to Administration Menu', 'Leave Rules', 'Salary Slips'],
                'source' => 'Employee Accounts Cell'
            ];
        }

        // 5.19 RTI Intent
        if (strpos($q, 'rti') !== false || strpos($q, 'right to information') !== false || strpos($q, 'pio') !== false) {
            return [
                'reply' => "<strong>Right to Information Act, 2005:</strong><br/><br/>"
                    . "&bull; <strong>Public Information Officer (PIO):</strong> Sr. Deputy Accountant General (Administration), Office of the PAG (A&amp;E), West Bengal.<br/>"
                    . "&bull; <strong>Contact:</strong> Phone: (033) 2243-0235 | Fax: (033) 2248-7849 | Email: <code>janat@cag.gov.in</code>.<br/>"
                    . "&bull; <strong>Application Fee:</strong> ₹10/- payable via IPO / Bank Draft drawn in favour of 'Pay and Accounts Officer (Audit), O/o PAG (A&amp;E), West Bengal'.<br/>"
                    . "&bull; Full proactive disclosure details are available on the <a href='" . base_url('agae/page/right-to-information') . "' target='_blank'>RTI Information Page</a>.",
                'type' => 'answer',
                'wing' => 'administration',
                'menu_title' => 'Administration Navigation',
                'menu_items' => [
                    ['title' => 'Back to Administration Menu', 'query' => 'MENU_ADMINISTRATION', 'icon' => 'fa-building', 'desc' => 'View all admin topics'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories']
                ],
                'action_links' => [
                    ['title' => 'RTI Proactive Disclosures', 'url' => base_url('agae/page/right-to-information'), 'icon' => 'fa-balance-scale']
                ],
                'suggestions' => ['« Back to Administration Menu', 'First Appellate Authority', 'Contact PIO'],
                'source' => 'RTI Cell'
            ];
        }

        // 6. High-Precision Official Database FAQ Matcher (Ranked Similarity Scoring)
        $dbFaqMatch = $this->findBestDatabaseFaqMatch($q);
        if ($dbFaqMatch) {
            $wing = strtolower($dbFaqMatch['wing']);
            return [
                'reply' => "<strong>" . htmlspecialchars($dbFaqMatch['question']) . "</strong><br/><br/>" . $this->sanitizeFaqHtml($dbFaqMatch['answer']),
                'type' => 'answer',
                'wing' => $wing,
                'menu_title' => ucfirst($wing) . ' Navigation',
                'menu_items' => [
                    ['title' => 'Back to ' . ucfirst($wing) . ' Menu', 'query' => 'MENU_' . strtoupper($wing), 'icon' => 'fa-arrow-left', 'desc' => 'Return to ' . ucfirst($wing) . ' options'],
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'View all portal service wings']
                ],
                'suggestions' => ['« Back to ' . ucfirst($wing) . ' Menu', '« Back to Main Categories'],
                'source' => 'Official CAG FAQ (' . ucfirst($wing) . ' Wing)',
                'ai_mode' => 'local-faq',
            ];
        }

        // 7. Grounded Enterprise RAG Search + Pluggable AWS/OpenAI Synthesis
        $ragResponse = $this->tryRagAndLlmSynthesis($raw);
        if ($ragResponse !== null) {
            return $ragResponse;
        }

        // 8. Strict Compliance & Anti-Hallucination Fallback
        return $this->getFallbackResponse();
    }

    /**
     * Execute grounded RAG retrieval across FAQs, CMS pages, circulars, tenders, and extracted PDFs.
     * Synthesizes via configured AWS/OpenAI provider when enabled in .env, otherwise returns
     * cited official local RAG results cleanly without needing an API key.
     *
     * @param string $rawQuery
     * @return array<string, mixed>|null
     */
    protected function tryRagAndLlmSynthesis(string $rawQuery): ?array {
        $langId = 1;
        if (isset($this->CI->session) && $this->CI->session->userdata('language_id')) {
            $langId = (int)$this->CI->session->userdata('language_id');
        }

        if (!class_exists('RagSearchService')) {
            require_once __DIR__ . '/RagSearchService.php';
        }
        if (!class_exists('LlmGatewayService')) {
            require_once __DIR__ . '/LlmGatewayService.php';
        }

        $ragService = new RagSearchService($this->CI);
        $docs = $ragService->search($rawQuery, $langId, 5);

        $actionLinks = [];
        $citations = [];
        foreach (array_slice($docs, 0, 3) as $doc) {
            $url = trim((string)($doc['url'] ?? ''));
            $title = trim((string)($doc['title'] ?? 'Official Document'));
            $typeLabel = strtoupper((string)($doc['source_type'] ?? 'DOC'));
            if ($url !== '') {
                $actionLinks[] = [
                    'title' => mb_substr("[{$typeLabel}] {$title}", 0, 64, 'UTF-8'),
                    'url'   => $url,
                    'icon'  => $typeLabel === 'CIRCULAR' ? 'fa-file-pdf-o' : ($typeLabel === 'TENDER' ? 'fa-bullhorn' : 'fa-book'),
                ];
            }
            $citations[] = [
                'type'    => $doc['source_type'] ?? 'doc',
                'title'   => $title,
                'snippet' => (string)($doc['snippet'] ?? ''),
                'url'     => $url,
            ];
        }

        $gateway = new LlmGatewayService();
        if (!empty($docs) && $gateway->isRemoteConfigured()) {
            $llm = $gateway->synthesize($rawQuery, $docs, $langId);
            if (!empty($llm['ok']) && !empty($llm['html'])) {
                $topWing = !empty($docs[0]['wing']) ? strtolower((string)$docs[0]['wing']) : 'general';
                return [
                    'reply'        => $llm['html'],
                    'type'         => 'answer',
                    'wing'         => $topWing,
                    'menu_title'   => 'Portal Navigation',
                    'menu_items'   => [
                        ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories'],
                    ],
                    'action_links' => $actionLinks,
                    'suggestions'  => ['Track Pension Status', 'GPF 7.1% Interest Rate', '« Back to Main Categories'],
                    'source'       => 'SANJOG AI (' . strtoupper((string)$llm['provider']) . ' RAG)',
                    'ai_mode'      => (string)$llm['provider'],
                    'rag_sources'  => $citations,
                ];
            }
        }

        if (!empty($docs)) {
            $topWing = !empty($docs[0]['wing']) ? strtolower((string)$docs[0]['wing']) : 'general';
            $summaryLines = ["<strong>Relevant Official Records Found (" . count($docs) . "):</strong><br/>"];
            foreach (array_slice($docs, 0, 3) as $idx => $doc) {
                $num = $idx + 1;
                $t = htmlspecialchars((string)($doc['title'] ?? ''), ENT_QUOTES, 'UTF-8');
                $snip = htmlspecialchars((string)($doc['snippet'] ?? ''), ENT_QUOTES, 'UTF-8');
                $badge = htmlspecialchars(strtoupper((string)($doc['source_type'] ?? 'DOC')), ENT_QUOTES, 'UTF-8');
                $summaryLines[] = "<br/><strong>{$num}. [{$badge}] {$t}</strong><br/><span style='color:#475569;font-size:12.5px;'>{$snip}</span>";
            }
            return [
                'reply'        => implode('', $summaryLines),
                'type'         => 'answer',
                'wing'         => $topWing,
                'menu_title'   => 'Related Portal Portals',
                'menu_items'   => [
                    ['title' => 'Main Categories', 'query' => 'MAIN_MENU', 'icon' => 'fa-th-large', 'desc' => 'Return to primary categories'],
                ],
                'action_links' => $actionLinks,
                'suggestions'  => ['Track Pension Status', 'GPF 7.1% Interest Rate', 'Leave Rules', '« Back to Main Categories'],
                'source'       => 'SANJOG Grounded Search (RAG)',
                'ai_mode'      => 'local-rag',
                'rag_sources'  => $citations,
            ];
        }

        return null;
    }

    /**
     * Fallback response with strict anti-hallucination boundary & official contact options
     *
     * @return array
     */
    public function getFallbackResponse() {
        return [
            'reply' => "I'm sorry, I don't have that specific information on file.<br/><br/>"
                . "To ensure complete accuracy, let me connect you with our institutional support team, or you can email us directly at <code>agaewestbengal@cag.gov.in</code>.<br/><br/>"
                . "Please select an authorized service wing below to continue:",
            'type' => 'fallback',
            'wing' => null,
            'menu_title' => 'Select Official Service Wing',
            'menu_items' => [
                ['title' => 'Pension Concern', 'query' => 'MENU_PENSION', 'icon' => 'fa-university', 'desc' => 'Retirement, PPO tracking, Gratuity, Commutation'],
                ['title' => 'GPF (Fund) Concern', 'query' => 'MENU_FUND', 'icon' => 'fa-line-chart', 'desc' => '7.1% Interest Rate, Missing Credits, Final Payment'],
                ['title' => 'Accounts Concern', 'query' => 'MENU_ACCOUNTS', 'icon' => 'fa-book', 'desc' => 'State accounts, VLC system, Treasury inspections'],
                ['title' => 'Administrative Concern', 'query' => 'MENU_ADMINISTRATION', 'icon' => 'fa-building', 'desc' => 'Leave rules, Form-16, Helplines, RTI Act']
            ],
            'action_links' => [
                ['title' => 'Office Directory', 'url' => base_url('agae/page/directory'), 'icon' => 'fa-phone']
            ],
            'suggestions' => ['Track Pension Status', 'GPF 7.1% Interest Rate', 'Leave Rules', 'Contact Helpdesk'],
            'source' => 'Anti-Hallucination Protocol'
        ];
    }

    /**
     * Level 1: Primary Category Menu Response
     */
    public function getMainMenuResponse($customIntro = null) {
        $intro = $customIntro ?: "Namaskar! Welcome to the <strong>SANJOG AI Help Desk</strong> of the Office of the Principal Accountant General (A&amp;E), West Bengal.<br/><br/>Please select your area of concern to view verified options and official guidance:";
        return [
            'reply' => $intro,
            'type' => 'main_menu',
            'wing' => null,
            'menu_title' => 'Select Area of Concern',
            'menu_items' => [
                [
                    'id' => 'pension',
                    'title' => 'Pension Concern',
                    'query' => 'MENU_PENSION',
                    'icon' => 'fa-university',
                    'badge' => 'WBS DCRB 1971',
                    'desc' => 'Retirement, Qualifying Service, Commutation, Gratuity, PPO Tracking'
                ],
                [
                    'id' => 'fund',
                    'title' => 'GPF (Fund) Concern',
                    'query' => 'MENU_FUND',
                    'icon' => 'fa-line-chart',
                    'badge' => '7.1% Rate',
                    'desc' => 'Interest Rate, Missing Credits, Subscriptions, Final Payment'
                ],
                [
                    'id' => 'accounts',
                    'title' => 'Accounts Concern',
                    'query' => 'MENU_ACCOUNTS',
                    'icon' => 'fa-book',
                    'badge' => 'Treasury & VLC',
                    'desc' => 'State Accounts Compilation, VLC System, Annual Reports'
                ],
                [
                    'id' => 'administration',
                    'title' => 'Administrative Concern',
                    'query' => 'MENU_ADMINISTRATION',
                    'icon' => 'fa-building',
                    'badge' => 'Rules & Contacts',
                    'desc' => 'Leave Entitlements, Form-16 Tax, Office Helplines, RTI'
                ]
            ],
            'suggestions' => ['Track Pension Status', 'GPF 7.1% Interest Rate', 'Leave Rules', 'Office Timings'],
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
                . "Please select a specific question or service below, or enter your <strong>Application Number / PPO Number</strong> to track status directly:",
            'type' => 'wing_menu',
            'wing' => 'pension',
            'menu_title' => 'Pension Questions & Services',
            'menu_items' => [
                [
                    'id' => 'pns_track',
                    'title' => 'Track Pension Case / PPO Status',
                    'query' => 'Check pension status',
                    'icon' => 'fa-search',
                    'desc' => 'Live query in the official pension case database'
                ],
                [
                    'id' => 'pns_eligibility',
                    'title' => 'Who is eligible for pension & minimum service required?',
                    'query' => 'Who is eligible for pension and what is the minimum service required for granting it ?',
                    'icon' => 'fa-clock-o',
                    'desc' => '10 years qualifying service & 20 years for full 50% pension'
                ],
                [
                    'id' => 'pns_submission',
                    'title' => 'Procedure for submission of Application for Pension',
                    'query' => 'What is the procedure for submission of Application for Pension ?',
                    'icon' => 'fa-file-text-o',
                    'desc' => 'Submission of Form No. 5 to Head of Office 6 months prior'
                ],
                [
                    'id' => 'pns_commutation',
                    'title' => 'How is Commutation of Pension calculated & applied?',
                    'query' => 'How is commutation of pension calculated?',
                    'icon' => 'fa-calculator',
                    'desc' => 'Up to 40% of admissible pension without medical within 1 year'
                ],
                [
                    'id' => 'pns_gratuity',
                    'title' => 'What is the maximum Gratuity (DCRG) ceiling?',
                    'query' => 'What is the maximum gratuity ceiling?',
                    'icon' => 'fa-shield',
                    'desc' => 'Ceiling of ₹20,00,000/- after completing 5 years qualifying service'
                ],
                [
                    'id' => 'pns_family',
                    'title' => 'To whom is Family Pension payable & what are the rates?',
                    'query' => 'To whom is Family Pension Payable?',
                    'icon' => 'fa-heart',
                    'desc' => '30% normal rate, 50% enhanced rate for first 10 years'
                ],
                [
                    'id' => 'pns_docs',
                    'title' => 'Documents to be submitted by PSA with pension papers',
                    'query' => 'What are the other documents/papers to be submitted by the Pension Sanctioning Authority along with the Pension cases to the O/o. the A.G. (A&E), W.B.?',
                    'icon' => 'fa-folder-open-o',
                    'desc' => 'Service book, LPC, joint photographs, nomination forms'
                ]
            ],
            'action_links' => [
                ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                ['title' => 'Download PPO Copy', 'url' => base_url('pension/pensioners_copy_download'), 'icon' => 'fa-download']
            ],
            'suggestions' => ['« Back to Main Categories', 'Track Pension Status', 'Commutation Rules', 'Family Pension Criteria'],
            'source' => 'Official CAG FAQ (Pension Wing)'
        ];
    }

    /**
     * Level 2: GPF Sub-Menu Response
     */
    public function getFundMenuResponse() {
        return [
            'reply' => "<strong>General Provident Fund (GPF) Services:</strong><br/>"
                . "Official advisory for West Bengal state government subscribers.<br/><br/>"
                . "Please select a specific question or service below, or enter your GPF series and account number:",
            'type' => 'wing_menu',
            'wing' => 'fund',
            'menu_title' => 'GPF Questions & Services',
            'menu_items' => [
                [
                    'id' => 'gpf_interest',
                    'title' => 'What is the current GPF Interest Rate?',
                    'query' => 'What is the current GPF interest rate?',
                    'icon' => 'fa-percent',
                    'desc' => 'Current statutory interest rate of 7.1% per annum'
                ],
                [
                    'id' => 'gpf_subscription_min',
                    'title' => 'What is the minimum amount of subscription?',
                    'query' => 'What is the minimum amount of subscription ?',
                    'icon' => 'fa-money',
                    'desc' => 'Minimum 6% of basic emoluments on 31st March'
                ],
                [
                    'id' => 'gpf_subscription_max',
                    'title' => 'What is the maximum limit of GPF subscription?',
                    'query' => 'What is the maximum amount of subscription ?',
                    'icon' => 'fa-money',
                    'desc' => 'Up to 100% of basic emoluments on 31st March'
                ],
                [
                    'id' => 'gpf_missing',
                    'title' => 'How to rectify Missing Credits in GPF statement?',
                    'query' => 'How to rectify missing credits in GPF statement?',
                    'icon' => 'fa-exclamation-triangle',
                    'desc' => 'Certified DDO schedule submission to edpfnd-agae-wb@nic.in'
                ],
                [
                    'id' => 'gpf_final',
                    'title' => 'How to apply for Final Withdrawal of GPF?',
                    'query' => 'How to apply for Final Withdrawal of GPF ?',
                    'icon' => 'fa-check-circle-o',
                    'desc' => 'Form 10A for retirement/VRS or Form 10B for death in service'
                ],
                [
                    'id' => 'gpf_nomination',
                    'title' => 'Can subscriber nominate more than one person?',
                    'query' => 'Can subscriber nominate more than one person ?',
                    'icon' => 'fa-users',
                    'desc' => 'Nomination quotas, contingent nominees, and family definition'
                ],
                [
                    'id' => 'gpf_registration',
                    'title' => 'How to register/update DOB, Mobile No & Email ID?',
                    'query' => 'How can I register my Date of Birth, Mobile Number, Employee ID and e-mail ID ?',
                    'icon' => 'fa-id-card',
                    'desc' => 'Master data profile update on subscriber portal'
                ]
            ],
            'action_links' => [
                ['title' => 'Subscriber Portal Login', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in'],
                ['title' => 'GPF Rates of Interest', 'url' => base_url('rates_of_interest'), 'icon' => 'fa-line-chart']
            ],
            'suggestions' => ['« Back to Main Categories', 'GPF Interest Rate', 'Missing Credits Procedure', 'Nomination Rules'],
            'source' => 'Official CAG FAQ (Fund Wing)'
        ];
    }

    /**
     * Level 2: Accounts Sub-Menu Response
     */
    public function getAccountsMenuResponse() {
        return [
            'reply' => "<strong>Accounts Wing Operations:</strong><br/>"
                . "Compilation of State Accounts, Treasury oversight, and financial reporting.<br/><br/>"
                . "Please select an inquiry topic below:",
            'type' => 'wing_menu',
            'wing' => 'accounts',
            'menu_title' => 'Accounts Questions & Services',
            'menu_items' => [
                [
                    'id' => 'acc_prepared',
                    'title' => 'What accounts are prepared by Accountant General Office?',
                    'query' => 'What accounts are prepared by Accountant General Office?',
                    'icon' => 'fa-file-text-o',
                    'desc' => 'Monthly Accounts, Finance Accounts and Appropriation Accounts'
                ],
                [
                    'id' => 'acc_laid',
                    'title' => 'Where are the Annual Accounts laid?',
                    'query' => 'Where are the Annual Accounts laid?',
                    'icon' => 'fa-institution',
                    'desc' => 'Laid before the State Legislative Assembly under constitutional provisions'
                ],
                [
                    'id' => 'acc_cadre',
                    'title' => 'Who maintains the Divisional Accountant Cadre?',
                    'query' => 'Who maintains the Divisional Accountant Cadre?',
                    'icon' => 'fa-users',
                    'desc' => 'Cadre administration under O/o Pr. Accountant General (A&E) West Bengal'
                ],
                [
                    'id' => 'acc_vlc',
                    'title' => 'VLC System & Treasury Compilation',
                    'query' => 'What is voucher level computerization VLC?',
                    'icon' => 'fa-desktop',
                    'desc' => 'Daily voucher computerization and inspection across 88+ state treasuries'
                ]
            ],
            'action_links' => [
                ['title' => 'State Accounts Reports', 'url' => base_url('agae/page/annual-accounts-and-reports'), 'icon' => 'fa-bar-chart']
            ],
            'suggestions' => ['« Back to Main Categories', 'Annual Accounts', 'Treasury Compilation', 'VLC System'],
            'source' => 'Official CAG FAQ (Accounts Wing)'
        ];
    }

    /**
     * Level 2: Administration Sub-Menu Response
     */
    public function getAdminMenuResponse() {
        return [
            'reply' => "<strong>Administration &amp; Employee Services:</strong><br/>"
                . "Service rules, statutory disclosures, tax forms, and office protocols.<br/><br/>"
                . "Please select an inquiry topic below:",
            'type' => 'wing_menu',
            'wing' => 'administration',
            'menu_title' => 'Administration Questions & Services',
            'menu_items' => [
                [
                    'id' => 'adm_leave',
                    'title' => 'Leave Entitlements under WBSR',
                    'query' => 'What are the leave entitlements under WBSR?',
                    'icon' => 'fa-calendar-check-o',
                    'desc' => 'CL: 14d, RH: 2d, EL: 30d, HPL: 20d, Maternity: 180d, CCL: 730d'
                ],
                [
                    'id' => 'adm_form16',
                    'title' => 'How to download Form-16 & Tax Statement?',
                    'query' => 'How do I download Form-16?',
                    'icon' => 'fa-file-pdf-o',
                    'desc' => 'Authenticated download with dynamic watermark on Employee Portal'
                ],
                [
                    'id' => 'adm_hours',
                    'title' => 'Office Working Hours, Address & Helpline numbers',
                    'query' => 'What are the office working hours and address?',
                    'icon' => 'fa-clock-o',
                    'desc' => 'Treasury Buildings, Kolkata (09:30 AM - 06:00 PM, Mon-Fri)'
                ],
                [
                    'id' => 'adm_rti',
                    'title' => 'How to file an RTI Application & who is the PIO?',
                    'query' => 'How to file RTI application?',
                    'icon' => 'fa-balance-scale',
                    'desc' => 'Sr. DAG (Admn) as PIO, ₹10 application fee payable to PAO Audit'
                ],
                [
                    'id' => 'adm_tenders',
                    'title' => 'Tenders & Procurement Notices',
                    'query' => 'Tender notices',
                    'icon' => 'fa-file-text-o',
                    'desc' => 'Active procurement RFPs, e-tenders, and notifications'
                ],
                [
                    'id' => 'adm_assets',
                    'title' => 'Intimation of purchasing fixed assets',
                    'query' => 'Is it mandatory to intimate the office while purchasing of fixed assets?',
                    'icon' => 'fa-home',
                    'desc' => 'Mandatory notification requirement under CCS Conduct Rules'
                ],
                [
                    'id' => 'adm_visa',
                    'title' => 'Permission for No Objection Certificate (NOC) for VISA',
                    'query' => 'Is it mandatory to take a permission to obtain "No Objection Certificate (NOC)" for VISA?',
                    'icon' => 'fa-plane',
                    'desc' => 'Prior administrative sanction and vigilance clearance process'
                ],
                [
                    'id' => 'adm_escalate',
                    'title' => 'Escalate Issue to Human Support Agent',
                    'query' => 'I need human support assistance',
                    'icon' => 'fa-headphones',
                    'desc' => 'Direct ticket submission to competent administrative wing'
                ]
            ],
            'action_links' => [
                ['title' => 'Employee Portal Login', 'url' => base_url('emp/login_page'), 'icon' => 'fa-sign-in'],
                ['title' => 'Office Directory', 'url' => base_url('agae/page/directory'), 'icon' => 'fa-phone']
            ],
            'suggestions' => ['« Back to Main Categories', 'Leave Entitlements', 'Form-16 Access', 'Contact Directory'],
            'source' => 'Official CAG FAQ (Administration Wing)'
        ];
    }

    /**
     * Query pension case database for a specific identifier.
     *
     * @param string $id
     * @return string|false
     */
    protected function queryPensionStatus($id) {
        if (!isset($this->CI->db)) {
            return false;
        }

        $id = trim($id);
        if (strlen($id) < 4) {
            return false;
        }

        // 1. Fast indexed lookup on application_no (< 2ms across 260,000 records)
        $case = $this->CI->db->select('*')
            ->from('pension_case')
            ->where('application_no', $id)
            ->limit(1)
            ->get()
            ->row_array();

        // 2. Fast indexed lookup on ppo_no in pension_case (< 2ms)
        if (!$case) {
            $case = $this->CI->db->select('*')
                ->from('pension_case')
                ->where('ppo_no', $id)
                ->limit(1)
                ->get()
                ->row_array();
        }

        // 3. Fallback lookup via pension_to_ppo (indexed ppo_no -> apa_appln_pk = appln_pk)
        if (!$case) {
            $ppoRow = $this->CI->db->select('apa_appln_pk, ppo_no')
                ->from('pension_to_ppo')
                ->where('ppo_no', $id)
                ->limit(1)
                ->get()
                ->row_array();
            if ($ppoRow && !empty($ppoRow['apa_appln_pk'])) {
                $case = $this->CI->db->select('*')
                    ->from('pension_case')
                    ->where('appln_pk', $ppoRow['apa_appln_pk'])
                    ->limit(1)
                    ->get()
                    ->row_array();
                if ($case && empty($case['ppo_no'])) {
                    $case['ppo_no'] = $ppoRow['ppo_no'];
                }
            }
        }

        if ($case) {
            $status = !empty($case['status_des']) ? htmlspecialchars($case['status_des']) : 'In-Process';
            $pName = !empty($case['pnsr_name']) ? htmlspecialchars($case['pnsr_name']) : 'Pensioner';
            $appNo = !empty($case['application_no']) ? htmlspecialchars($case['application_no']) : $id;
            $ppoNo = !empty($case['ppo_no']) ? htmlspecialchars($case['ppo_no']) : 'Pending Authorization';
            $psa = !empty($case['psa_name']) ? htmlspecialchars($case['psa_name']) : 'Competent Authority';
            $date = !empty($case['inward_date']) ? htmlspecialchars($case['inward_date']) : 'Recorded';

            return "<strong>Pension Case Record Found:</strong><br/><br/>"
                . "&bull; <strong>Pensioner Name:</strong> {$pName}<br/>"
                . "&bull; <strong>Application No:</strong> <code>{$appNo}</code><br/>"
                . "&bull; <strong>PPO No:</strong> <code>{$ppoNo}</code><br/>"
                . "&bull; <strong>Sanctioning Authority:</strong> {$psa}<br/>"
                . "&bull; <strong>Current Status:</strong> <span class='label label-success' style='font-size:12px; background:#059669; padding:2px 8px; border-radius:4px; color:#fff;'>{$status}</span><br/>"
                . "&bull; <strong>Inward Receipt Date:</strong> {$date}<br/><br/>"
                . "<em>For official PPO authorization copy or dispatch tracking slip, please log in to the <a href='" . base_url('pension/auth') . "' target='_blank'>Pension Portal</a> or download on the <a href='" . base_url('pension/pensioners_copy_download') . "' target='_blank'>Pensioner Copy Portal</a>.</em>";
        }

        return "<strong>Pension Case Status:</strong> No active pension case record found matching identifier <code>" . htmlspecialchars($id) . "</code>.<br/><br/>Please verify your Application Number or contact the Pension Facilitation Cell at <code>033-2213-8182 / 8183</code>.";
    }

    /**
     * Load all active database FAQs into memory cache for sub-millisecond precision matching.
     *
     * @return array
     */
    protected function loadAllFaqs() {
        if (!isset($this->CI->db)) {
            return [];
        }

        $langId = 1;
        if (isset($this->CI->session) && $this->CI->session->userdata('language_id')) {
            $langId = (int)$this->CI->session->userdata('language_id');
        }

        if (isset(self::$faqCache[$langId])) {
            return self::$faqCache[$langId];
        }

        $rows = $this->CI->db->select('f.faq_id, f.wing, fd.question, fd.answer')
            ->from('faq f')
            ->join('faq_details fd', 'f.faq_id = fd.faq_id')
            ->where('f.status', 'ACTIVE')
            ->where('fd.language_id', $langId)
            ->get()
            ->result_array();

        if (empty($rows) && $langId !== 1) {
            $rows = $this->CI->db->select('f.faq_id, f.wing, fd.question, fd.answer')
                ->from('faq f')
                ->join('faq_details fd', 'f.faq_id = fd.faq_id')
                ->where('f.status', 'ACTIVE')
                ->where('fd.language_id', 1)
                ->get()
                ->result_array();
        }

        self::$faqCache[$langId] = $rows;
        return self::$faqCache[$langId];
    }

    /**
     * Ranked multi-pass FAQ Matcher across active database records.
     * Evaluates exact equality, substring match, and weighted token overlap (Unicode-safe for Hindi/Bengali).
     *
     * @param string $query
     * @return array|false
     */
    protected function findBestDatabaseFaqMatch($query) {
        $faqs = $this->loadAllFaqs();
        if (empty($faqs)) {
            return false;
        }

        $cleanQ = mb_strtolower(trim((string)preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', (string)$query)), 'UTF-8');
        $cleanQ = (string)preg_replace('/\s+/u', ' ', $cleanQ);
        $stopWords = ['what', 'when', 'where', 'which', 'who', 'whom', 'how', 'does', 'have', 'from', 'this', 'that', 'with', 'about', 'the', 'for', 'are', 'can', 'and', 'tell', 'show', 'give'];
        $qWords = array_values(array_filter(explode(' ', $cleanQ), function($w) use ($stopWords) {
            return mb_strlen($w, 'UTF-8') > 2 && !in_array($w, $stopWords, true);
        }));

        if (empty($qWords)) {
            return false;
        }

        $bestFaq = null;
        $bestScore = 0;

        foreach ($faqs as $faq) {
            $fQ = mb_strtolower(trim((string)$faq['question']), 'UTF-8');
            $cleanFq = mb_strtolower(trim((string)preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $fQ)), 'UTF-8');
            $cleanFq = (string)preg_replace('/\s+/u', ' ', $cleanFq);

            // 1. Exact match check (Highest confidence)
            if ($cleanQ === $cleanFq && $cleanFq !== '') {
                return $faq;
            }

            // 2. Substring match check
            if ($cleanFq !== '' && (mb_strpos($cleanQ, $cleanFq, 0, 'UTF-8') !== false || mb_strpos($cleanFq, $cleanQ, 0, 'UTF-8') !== false)) {
                $score = 80;
                if ($score > $bestScore) {
                    $bestScore = $score;
                    $bestFaq = $faq;
                }
            }

            // 3. Weighted Token Overlap Check
            $fqWords = array_values(array_filter(explode(' ', $cleanFq), function($w) use ($stopWords) {
                return mb_strlen($w, 'UTF-8') > 2 && !in_array($w, $stopWords, true);
            }));

            $hits = 0;
            foreach ($qWords as $qw) {
                if (in_array($qw, $fqWords, true)) {
                    $hits += 2.0; // exact word hit
                } elseif (mb_strpos($cleanFq, $qw, 0, 'UTF-8') !== false) {
                    $hits += 1.0; // root match
                }
            }

            $totalWords = max(1, count(array_unique(array_merge($qWords, $fqWords))));
            $tokenScore = ($hits / $totalWords) * 20.0;

            if ($tokenScore > $bestScore) {
                $bestScore = $tokenScore;
                $bestFaq = $faq;
            }
        }

        // Return match if confident
        if ($bestScore >= 3.5 && $bestFaq !== null) {
            return $bestFaq;
        }

        return false;
    }

    /**
     * Clean and normalize raw HTML from legacy database records.
     *
     * @param string $html
     * @return string
     */
    public function sanitizeFaqHtml($html) {
        if (empty($html)) return '';
        // Remove text-align: justify; and inline fonts/colors that break alignment
        $cleaned = preg_replace('/style=([\'"])[^\'"]*text-align\s*:\s*justify[^\'"]*\1/i', '', $html);
        $cleaned = preg_replace('/style=([\'"])[^\'"]*font-family[^\'"]*\1/i', '', $cleaned);
        $cleaned = preg_replace('/style=([\'"])[^\'"]*font-size\s*:\s*\d+px[^\'"]*\1/i', '', $cleaned);
        // Replace non-breaking spaces with normal spaces
        $cleaned = str_replace('&nbsp;', ' ', $cleaned);
        // Clean multiple whitespace
        $cleaned = preg_replace('/[ \t]+/', ' ', $cleaned);
        return trim($cleaned);
    }
}
