<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 Official IA&AD Institutional Knowledge Responder
 *
 * Generates grounded, formal Government of India / CAG advisory responses
 * backed by live MySQL records (rate_of_interest, page_details, circular_office_order,
 * tender_notice, whats_new), WBS (DCRB) Rules 1971, WB GPF Rules, and CCS Leave Rules.
 */
class AiKnowledgeResponder {

    /** @var object|null */
    protected $db;

    /** @var string */
    protected $gpfRate;

    public function __construct($db = null, string $gpfRate = '7.1') {
        $this->db = $db;
        $this->gpfRate = $gpfRate;
    }

    /**
     * Format a unified enterprise response array cleanly without repetitive IVR clutter.
     *
     * @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    public function makeResponse(string $replyHtml, string $wing, string $source, array $overrides = []): array {
        return array_merge([
            'reply'        => $replyHtml,
            'type'         => 'answer',
            'wing'         => $wing,
            'menu_title'   => null,
            'menu_items'   => [],
            'action_links' => [],
            'suggestions'  => [],
            'rag_sources'  => [],
            'ai_mode'      => 'local-nlu',
            'source'       => $source,
        ], $overrides);
    }

    /**
     * Resolve a specific intent key (and optional follow-up aspect) into an official response.
     */
    public function respond(string $intentKey, int $langId = 1, ?string $followupAspect = null): ?array {
        $rate = $this->gpfRate;

        switch ($intentKey) {
            case 'pension_status':
                return $this->respondPensionStatus($langId);
            case 'ppo_download':
                return $this->respondPpoDownload($langId, $followupAspect);
            case 'pension_commutation':
                return $this->respondCommutation($langId);
            case 'pension_gratuity':
                return $this->respondGratuity($langId, $followupAspect);
            case 'pension_family':
                return $this->respondFamilyPension($langId, $followupAspect);
            case 'pension_calc':
                return $this->respondPensionCalc($langId);
            case 'pension_life_cert':
                return $this->respondLifeCertificate($langId);
            case 'pension_transfer':
                return $this->respondPensionTransfer($langId);
            case 'pension_docs':
                return $this->respondPensionDocuments($langId);
            case 'pension_medical':
                return $this->respondMedicalAllowance($langId);
            case 'pension_disappear':
                return $this->respondDisappearancePension($langId);
            case 'gpf_interest':
                return $this->respondGpfInterest($langId, $rate);
            case 'gpf_missing_credit':
                return $this->respondGpfMissingCredit($langId, $followupAspect);
            case 'gpf_final_payment':
                return $this->respondGpfFinalPayment($langId);
            case 'gpf_balance':
                return $this->respondGpfBalance($langId);
            case 'gpf_advance':
                return $this->respondGpfAdvance($langId);
            case 'gpf_subscription':
                return $this->respondGpfSubscription($langId);
            case 'gpf_nomination':
                return $this->respondGpfNomination($langId);
            case 'emp_loans':
                return $this->respondEmployeeLoans($langId);
            case 'ehrms_portal':
                return $this->respondEhrmsPortal($langId);
            case 'payslip_dual':
                return $this->respondPayslipDual($langId);
            case 'leave_rules':
                return $this->respondLeaveRules($langId);
            case 'form16':
                return $this->respondForm16($langId);
            case 'officers_directory':
                return $this->respondOfficersDirectory($langId);
            case 'welfare_officer':
                return $this->respondWelfareOfficer($langId);
            case 'pfc_helpline':
                return $this->respondPfcHelpline($langId);
            case 'contact_hours':
                return $this->respondContactHours($langId);
            case 'holiday_list':
                return $this->respondHolidays($langId);
            case 'rti_act':
                return $this->respondRti($langId);
            case 'accounts_vlc':
                return $this->respondVlcAccounts($langId);
            case 'ac_dc_bills':
                return $this->respondAcDcBills($langId);
            case 'treasury_inspection':
                return $this->respondTreasuryInspection($langId);
            case 'da_cadre':
                return $this->respondDaCadre($langId);
            case 'gradation':
                return $this->respondGradation($langId);
            case 'tenders_feed':
                return $this->respondLiveFeed('tender', $langId);
            case 'circulars_feed':
                return $this->respondLiveFeed('circular', $langId);
            case 'whats_new_feed':
                return $this->respondLiveFeed('whats_new', $langId);
            case 'download_forms':
                return $this->respondDownloadForms($langId);
            case 'audit_offices':
                return $this->respondAuditOffices($langId);
            case 'grievance':
                return $this->respondGrievance($langId);
            default:
                return null;
        }
    }

    /**
     * Compose two distinct answers seamlessly for genuine composite questions
     * (e.g. "payslip and office hours", "duplicate PPO or family pension if employee disappears").
     */
    public function composeMultiple(array $primary, array $secondary): array {
        $combinedHtml = $primary['reply']
            . "<hr style='margin:12px 0; border:0; border-top:1px solid #cbd5e1;'/>"
            . $secondary['reply'];

        $links = [];
        $seenUrls = [];
        foreach (array_merge($primary['action_links'] ?? [], $secondary['action_links'] ?? []) as $lnk) {
            $u = (string)($lnk['url'] ?? '');
            if ($u !== '' && !isset($seenUrls[$u])) {
                $seenUrls[$u] = true;
                $links[] = $lnk;
            }
        }
        $sugs = array_values(array_unique(array_slice(array_merge($primary['suggestions'] ?? [], $secondary['suggestions'] ?? []), 0, 4)));

        return $this->makeResponse(
            $combinedHtml,
            (string)($primary['wing'] ?? 'general'),
            trim((string)($primary['source'] ?? 'SANJOG Advisory') . ' & ' . (string)($secondary['source'] ?? '')),
            [
                'action_links' => array_slice($links, 0, 4),
                'suggestions'  => $sugs,
            ]
        );
    }

    protected function respondPensionStatus(int $langId): array {
        if ($langId === 2) {
            return $this->makeResponse(
                "<strong>पेंशन केस एवं पीपीओ स्थिति ट्रैकिंग:</strong><br/><br/>"
                . "अपने पेंशन प्रकरण की वर्तमान स्थिति देखने के लिए नीचे दिए गए माध्यम अपनाएँ:<br/>"
                . "&bull; <strong>सीधे चैट में जांचें:</strong> पेंशन पोर्टल पर OTP सत्यापन के बाद अपना <code>Application No.</code> या <code>PPO No.</code> यहाँ लिखें।<br/>"
                . "&bull; <strong>सार्वजनिक केस ट्रैकर:</strong> <a href='" . base_url('pension/final_payment_cases') . "' target='_blank' rel='noopener noreferrer'><strong>पेंशन केस स्थिति ट्रैकर</strong></a> पर आवेदन संख्या या नाम से खोजें।<br/>"
                . "&bull; <strong>ऑनलाइन पेंशन पोर्टल:</strong> <a href='" . base_url('pension/auth') . "' target='_blank' rel='noopener noreferrer'><strong>पेंशन पोर्टल (OTP लॉगिन)</strong></a> पर डैशबोर्ड एवं ई-पीपीओ देखें।",
                'pension', 'Pension Case Tracking System',
                [
                    'action_links' => [
                        ['title' => 'पेंशन केस ट्रैकर', 'url' => base_url('pension/final_payment_cases'), 'icon' => 'fa-search'],
                        ['title' => 'पेंशन पोर्टल लॉगिन', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                    ],
                    'suggestions' => ['ई-पीपीओ डाउनलोड कैसे करें?', 'पेंशन गणना नियम', 'पेंशन हेल्पलाइन नंबर']
                ]
            );
        }
        if ($langId === 3) {
            return $this->makeResponse(
                "<strong>পেনশন কেস ও পিপিও স্ট্যাটাস ট্র্যাকিং:</strong><br/><br/>"
                . "&bull; <strong>সরাসরি চ্যাটে দেখুন:</strong> পেনশন পোর্টালে OTP যাচাইয়ের পর আপনার <code>Application No.</code> বা <code>PPO No.</code> এখানে লিখুন।<br/>"
                . "&bull; <strong>পাবলিক কেস ট্র্যাকার:</strong> <a href='" . base_url('pension/final_payment_cases') . "' target='_blank' rel='noopener noreferrer'><strong>পেনশন কেস স্ট্যাটাস ট্র্যাকার</strong></a>-এ আবেদন নম্বর দিয়ে খুঁজুন।<br/>"
                . "&bull; <strong>পেনশন পোর্টাল:</strong> <a href='" . base_url('pension/auth') . "' target='_blank' rel='noopener noreferrer'><strong>পেনশন পোর্টাল (OTP লগইন)</strong></a>-এ সম্পূর্ণ বিবরণ ও ই-পিপিও দেখুন।",
                'pension', 'Pension Case Tracking System',
                [
                    'action_links' => [
                        ['title' => 'কেস স্ট্যাটাস ট্র্যাকার', 'url' => base_url('pension/final_payment_cases'), 'icon' => 'fa-search'],
                        ['title' => 'পেনশন পোর্টাল লগইন', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                    ],
                    'suggestions' => ['ই-পিপিও ডাউনলোড পদ্ধতি', 'পেনশন হিসাব নিয়ম', 'পেনশন হেল্পলাইন নম্বর']
                ]
            );
        }
        return $this->makeResponse(
            "<strong>Track Pension Case / PPO Status:</strong><br/><br/>"
            . "You can check the real-time processing stage of your pension authorization file via any of the following official channels:<br/><br/>"
            . "&bull; <strong>Public Case Tracker:</strong> Search by Application Number, Registered Mobile, or Name on the <a href='" . base_url('pension/final_payment_cases') . "' target='_blank' rel='noopener noreferrer'><strong>Pension Case Status Tracker</strong></a>.<br/>"
            . "&bull; <strong>Online Pensioner Portal:</strong> Log in via OTP on the <a href='" . base_url('pension/auth') . "' target='_blank' rel='noopener noreferrer'><strong>Pension Portal</strong></a> to inspect inward dates, objection/return memos, and e-PPO download.<br/>"
            . "&bull; <strong>Pension Facilitation Cell:</strong> Call <code>(033) 2213-8160</code> or email <code>edppen-agae-wb@nic.in</code> with your Application/PSA details.",
            'pension', 'Pension Case Tracking System',
            [
                'action_links' => [
                    ['title' => 'Track Pension Case', 'url' => base_url('pension/final_payment_cases'), 'icon' => 'fa-search'],
                    ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                    ['title' => 'Download e-PPO Copy', 'url' => base_url('pension/pensioners_copy_download'), 'icon' => 'fa-download'],
                ],
                'suggestions' => ['How to download e-PPO copy?', 'Required pension documents', 'Pension Facilitation Cell contact']
            ]
        );
    }

    protected function respondPpoDownload(int $langId, ?string $aspect): array {
        if ($langId === 2) {
            return $this->makeResponse(
                "<strong>पेंशनभोगी प्रति (e-PPO) डाउनलोड एवं खोए हुए PPO की प्रक्रिया (नियम 87):</strong><br/><br/>"
                . "1. <a href='" . base_url('pension/pensioners_copy_download') . "' target='_blank' rel='noopener noreferrer'><strong>e-PPO डाउनलोड पोर्टल</strong></a> पर जाएँ और अपना Application/PPO नंबर, जन्मतिथि व पंजीकृत मोबाइल OTP दर्ज कर डिजिटल हस्ताक्षरित पीपीओ डाउनलोड करें।<br/>"
                . "2. <strong>मूल PPO गुम/नष्ट होने पर:</strong> अपने पेंशन वितरण कोषागार/बैंक के माध्यम से पुलिस जनरल डायरी (GD) की प्रति और क्षतिपूर्ति बंधपत्र (Indemnity Bond) सहित डुप्लीकेट पीपीओ हेतु आवेदन करें।",
                'pension', 'Official CAG FAQ (Pension Wing - Rule 87)',
                [
                    'action_links' => [
                        ['title' => 'e-PPO कॉपी डाउनलोड', 'url' => base_url('pension/pensioners_copy_download'), 'icon' => 'fa-download'],
                        ['title' => 'पेंशन पोर्टल लॉगिन', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                    ],
                    'suggestions' => ['पेंशन केस स्थिति कैसे जांचें?', 'पारिवारिक पेंशन नियम']
                ]
            );
        }
        if ($langId === 3) {
            return $this->makeResponse(
                "<strong>পেনশনার কপি (e-PPO) ডাউনলোড ও হারানো পিপিও-র নিয়ম (বিধি ৮৭):</strong><br/><br/>"
                . "১. <a href='" . base_url('pension/pensioners_copy_download') . "' target='_blank' rel='noopener noreferrer'><strong>e-PPO ডাউনলোড পোর্টাল</strong></a>-এ অ্যাপ্লিকেশন/পিপিও নম্বর, জন্মতারিখ ও মোবাইল OTP দিয়ে ডিজিটাল স্বাক্ষরযুক্ত পিপিও ডাউনলোড করুন।<br/>"
                . "২. <strong>পিপিও হারিয়ে গেলে:</strong> আপনার ট্রেজারি বা ব্যাংকের মাধ্যমে পুলিশ জেনারেল ডায়েরি (GD) এবং ইনডেমনিটি বন্ড সহ ডুপ্লিকেট পিপিও-র জন্য আবেদন করুন।",
                'pension', 'Official CAG FAQ (Pension Wing - Rule 87)',
                [
                    'action_links' => [
                        ['title' => 'e-PPO কপি ডাউনলোড', 'url' => base_url('pension/pensioners_copy_download'), 'icon' => 'fa-download'],
                        ['title' => 'পেনশন পোর্টাল লগইন', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                    ],
                    'suggestions' => ['পেনশন কেস স্ট্যাটাস', 'পারিবারিক পেনশনের নিয়ম']
                ]
            );
        }
        return $this->makeResponse(
            "<strong>Download e-PPO Copy &amp; Duplicate PPO Procedure (Rule 87):</strong><br/><br/>"
            . "&bull; <strong>Instant Online e-PPO Download:</strong> Visit the <a href='" . base_url('pension/pensioners_copy_download') . "' target='_blank' rel='noopener noreferrer'><strong>Pensioner Copy Download Portal</strong></a>, enter your <strong>Application / PPO Number</strong>, Date of Birth, and verify with OTP to download your QR-verified digital e-PPO.<br/>"
            . "&bull; <strong>If Physical PPO/FPPO Is Lost or Misplaced:</strong> Report the loss immediately and apply for a <strong>Duplicate PPO</strong> through your Pension Disbursing Authority (Treasury / Bank) along with a <strong>Police General Diary (GD) entry</strong>, a duly executed <strong>Indemnity Bond</strong>, and specimen signatures.",
            'pension', 'Official CAG FAQ (Pension Wing - Rule 87)',
            [
                'action_links' => [
                    ['title' => 'Download e-PPO Copy', 'url' => base_url('pension/pensioners_copy_download'), 'icon' => 'fa-download'],
                    ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                ],
                'suggestions' => ['How to track pension case status?', 'Pension transfer procedure', 'Family pension guidelines']
            ]
        );
    }

    protected function respondCommutation(int $langId): array {
        if ($langId === 2) {
            return $this->makeResponse(
                "<strong>पेंशन कम्यूटेशन नियम (WBS DCRB नियम 1971):</strong><br/><br/>"
                . "&bull; <strong>अधिकतम सीमा:</strong> सेवानिवृत्त कर्मचारी स्वीकार्य मूल पेंशन का अधिकतम <code>40%</code> तक कम्यूट कर सकते हैं।<br/>"
                . "&bull; <strong>चिकित्सा परीक्षण:</strong> सेवानिवृत्ति के <code>1 वर्ष</code> के भीतर आवेदन करने पर मेडिकल जांच आवश्यक नहीं है।<br/>"
                . "&bull; <strong>गणना सूत्र:</strong> <code>एकमुश्त राशि = मूल पेंशन का 40% &times; 12 &times; कम्यूटेशन फैक्टर</code>।<br/>"
                . "&bull; <strong>महंगाई राहत (DR):</strong> कम्यूटेशन के बाद भी महंगाई राहत <strong>पूर्ण मूल पेंशन</strong> पर ही देय होती है।<br/>"
                . "&bull; <strong>पुनर्बहाली:</strong> कम्यूट किया गया भाग भुगतान तिथि से <code>15 वर्ष</code> पूर्ण होने पर स्वतः बहाल हो जाता है।",
                'pension', 'Official CAG FAQ (Pension Wing - Rules 73-77)',
                [
                    'action_links' => [['title' => 'पेंशन पोर्टल लॉगिन', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in']],
                    'suggestions' => ['ग्रेच्युटी (DCRG) की अधिकतम सीमा', 'पेंशन गणना सूत्र', 'पारिवारिक पेंशन नियम']
                ]
            );
        }
        return $this->makeResponse(
            "<strong>Commutation of Pension (WBS DCRB Rules 1971):</strong><br/><br/>"
            . "&bull; <strong>Maximum Limit:</strong> Up to <code>40% of admissible basic pension</code> may be commuted.<br/>"
            . "&bull; <strong>Medical Examination Exemption:</strong> Not required if applied before retirement or within <code>1 year</code> of retirement (for superannuation/retiring pension).<br/>"
            . "&bull; <strong>Calculation Formula:</strong> <code>Lump-sum = Commuted Pension &times; 12 &times; Commutation Factor</code> (based on age next birthday).<br/>"
            . "&bull; <strong>Dearness Relief (DR):</strong> DR continues to be paid on the <strong>full basic pension</strong> prior to commutation, NOT on the reduced pension.<br/>"
            . "&bull; <strong>Restoration:</strong> The commuted portion is restored after <code>15 years</code> from the date of receipt of commuted value.<br/>"
            . "&bull; <strong>Restriction:</strong> Family Pension cannot be commuted.",
            'pension', 'Official CAG FAQ (Pension Wing - Rules 73-77)',
            [
                'action_links' => [
                    ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                    ['title' => 'Download e-PPO Copy', 'url' => base_url('pension/pensioners_copy_download'), 'icon' => 'fa-download'],
                ],
                'suggestions' => ['Maximum Gratuity ceiling', 'How is pension calculated?', 'Required documents for pension']
            ]
        );
    }

    protected function respondGratuity(int $langId, ?string $followupAspect): array {
        if ($followupAspect === 'documents' || $followupAspect === 'nomination') {
            return $this->makeResponse(
                "<strong>DCRG (Gratuity) Nomination &amp; Required Documentation (Rules 59, 68, 69 &amp; 71):</strong><br/><br/>"
                . "&bull; <strong>Mandatory Nomination Form:</strong> Every Government servant must execute a valid Death-cum-Retirement Gratuity (DCRG) nomination in prescribed <strong>Form A</strong> (when having a family) or <strong>Form B</strong> (when having no family) and keep it recorded in the Service Book.<br/>"
                . "&bull; <strong>If Employee Has a Family:</strong> Nomination must be strictly in favour of one or more defined family members (spouse, sons, unmarried/widowed daughters, parents, etc.).<br/>"
                . "&bull; <strong>If No Nomination / Invalid Nomination (Death Case):</strong> Gratuity is shared equally among eligible surviving family members. If no family or nomination exists, payment requires a valid <strong>Succession Certificate</strong> issued by a competent Court of Law.<br/>"
                . "&bull; <strong>Minor Nominee:</strong> Payment is disbursed to the natural/legal guardian or through an indemnity/guardianship certificate as prescribed under Rule 71.<br/>"
                . "&bull; <strong>Submission Checklist:</strong> Along with Form 5 / Pension Sanction Memo, PSA forwards the verified Service Book, DCRG Nomination copy, and Non-Demand/No-Event certificates to O/o PAG (A&amp;E), WB.",
                'pension', 'Official CAG FAQ (Pension Wing - Rules 59, 68, 69, 71)',
                [
                    'action_links' => [
                        ['title' => 'Pension Documents Checklist', 'url' => base_url('agae/page/documents-for-pension-processing'), 'icon' => 'fa-list-alt'],
                        ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                    ],
                    'suggestions' => ['Maximum Gratuity ceiling', 'How is retiring gratuity calculated?', 'Family pension criteria']
                ]
            );
        }

        if ($langId === 2) {
            return $this->makeResponse(
                "<strong>ग्रेच्युटी (DCRG) नियम एवं अधिकतम सीमा:</strong><br/><br/>"
                . "&bull; <strong>अधिकतम वैधानिक सीमा:</strong> ROPA 2019 के अंतर्गत रिटायरिंग/डेथ ग्रेच्युटी की अधिकतम सीमा <code>₹20,00,000/- (बीस लाख रुपये)</code> है।<br/>"
                . "&bull; <strong>न्यूनतम अर्हक सेवा:</strong> रिटायरिंग ग्रेच्युटी के लिए न्यूनतम <code>5 वर्ष</code> की सेवा आवश्यक है (मृत्यु ग्रेच्युटी में कोई न्यूनतम सेवा बाध्यता नहीं)।<br/>"
                . "&bull; <strong>रिटायरिंग ग्रेच्युटी सूत्र:</strong> प्रत्येक पूर्ण 6-माह की सेवा अवधि के लिए <code>अंतिम मूल वेतन + डीए का 1/4 भाग</code> (अधिकतम 16.5 गुना या ₹20 लाख)।<br/>"
                . "&bull; <strong>नामांकन (Nomination):</strong> मृत्यु ग्रेच्युटी हेतु प्रपत्र A या B में वैध नामांकन अनिवार्य है।",
                'pension', 'Official CAG FAQ (Pension Wing - Rule 70 / ROPA 2019)',
                [
                    'action_links' => [['title' => 'पेंशन पोर्टल लॉगिन', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in']],
                    'suggestions' => ['ग्रेच्युटी नामांकन एवं दस्तावेज़', 'पेंशन कम्यूटेशन नियम']
                ]
            );
        }

        return $this->makeResponse(
            "<strong>Gratuity (DCRG) Rules &amp; Maximum Ceiling:</strong><br/><br/>"
            . "&bull; <strong>Statutory Ceiling:</strong> <code>₹20,00,000/-</code> (Twenty Lakhs) as revised under ROPA 2019 (enhanced from the earlier ₹6,00,000/- ceiling).<br/>"
            . "&bull; <strong>Qualifying Service:</strong> Minimum <code>5 years</code> of qualifying service for Retiring Gratuity; <strong>no minimum service requirement</strong> for Death Gratuity while in service.<br/>"
            . "&bull; <strong>Retiring Gratuity Formula:</strong> <code>1/4 &times; (Last Basic Pay + DA)</code> for each completed 6-monthly period of qualifying service (capped at 16.5 times emoluments or ₹20,00,000/-, whichever is less).<br/>"
            . "&bull; <strong>Death Gratuity Scale:</strong> Progressive scale from <code>2 times</code> to <code>33 times emoluments</code> based on completed years of service (subject to ₹20,00,000/- ceiling).<br/>"
            . "&bull; <strong>Nomination:</strong> Employees must file Form A / Form B nomination in the Service Book.",
            'pension', 'Official CAG FAQ (Pension Wing - Rule 70 & ROPA 2019)',
            [
                'action_links' => [
                    ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                    ['title' => 'Pension Documents Checklist', 'url' => base_url('agae/page/documents-for-pension-processing'), 'icon' => 'fa-list-alt'],
                ],
                'suggestions' => ['What documents or nomination does gratuity require?', 'Commutation of pension rules', 'How is pension calculated?']
            ]
        );
    }

    protected function respondFamilyPension(int $langId, ?string $followupAspect): array {
        if ($followupAspect === 'documents') {
            return $this->makeResponse(
                "<strong>Family Pension Application Documents Checklist:</strong><br/><br/>"
                . "&bull; <strong>Death in Service (Rule 53):</strong> Pension Sanctioning Authority (PSA) prepares Form 14/Application together with the Death Certificate, Service Book, Legal Heir/Family list, specimen signatures, photographs, and bank mandate.<br/>"
                . "&bull; <strong>Death of Pensioner (Rule 54):</strong> Surviving spouse submits Death Certificate + Pensioner's half of PPO directly to the Pension Disbursing Authority (Treasury / Bank) for immediate commencement if authorized in the joint PPO.<br/>"
                . "&bull; <strong>Unmarried / Widowed / Divorced Daughter (Rules 57-58):</strong> Must submit Income Certificate from competent authority (District Magistrate / BDO / Executive Magistrate), dependency affidavit, divorce decree or spouse death certificate, and birth/non-marriage proof.",
                'pension', 'Official CAG FAQ (Pension Wing - Rules 53-58)',
                [
                    'action_links' => [
                        ['title' => 'Pension Documents Checklist', 'url' => base_url('agae/page/documents-for-pension-processing'), 'icon' => 'fa-list-alt'],
                        ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                    ],
                    'suggestions' => ['Family pension rates & eligibility', 'Pension in case of disappearance']
                ]
            );
        }
        return $this->makeResponse(
            "<strong>Family Pension Scheme (WBS DCRB Rules 1971):</strong><br/><br/>"
            . "&bull; <strong>Primary Eligibility:</strong> Payable to surviving spouse (widow/widower) until death or remarriage; thereafter to eligible unmarried/widowed/divorced daughters and eligible sons up to 25 years of age (or until marriage/earning livelihood).<br/>"
            . "&bull; <strong>Normal Rate:</strong> <code>30% of last basic pay</code> drawn (minimum ₹8,500/- per month under ROPA 2019).<br/>"
            . "&bull; <strong>Enhanced Rate:</strong> On death in service after minimum 7 years continuous service, payable at <code>50% of last basic pay</code> for <code>10 years</code> from date of death before reverting to normal rate.<br/>"
            . "&bull; <strong>Elderly Additional Quantum:</strong> 20% to 100% additional family pension upon attaining ages 80, 85, 90, 95, and 100 years.<br/>"
            . "&bull; <strong>Commutation Restriction:</strong> Family Pension cannot be commuted under any circumstances.",
            'pension', 'Official CAG FAQ (Pension Wing - Rules 53-66)',
            [
                'action_links' => [
                    ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                    ['title' => 'Documents Checklist', 'url' => base_url('agae/page/documents-for-pension-processing'), 'icon' => 'fa-list-alt'],
                ],
                'suggestions' => ['Documents required for family pension', 'Family pension if employee disappears', 'Gratuity (DCRG) ceiling']
            ]
        );
    }

    protected function respondDisappearancePension(int $langId): array {
        return $this->makeResponse(
            "<strong>Family Pension &amp; Benefits When Employee / Pensioner Disappears (Rule 67):</strong><br/><br/>"
            . "When a Government servant or pensioner disappears leaving their family behind, family pension and arrears of dues are authorized after following mandatory safeguards:<br/><br/>"
            . "1. <strong>Police FIR &amp; Untraceable Report:</strong> Lodge an FIR with the local Police Station immediately and obtain an official police report certifying that the person has not been traced after all efforts.<br/>"
            . "2. <strong>Waiting Period &amp; Indemnity Bond:</strong> Eligible family members submit an application through the PSA/Treasury after <strong>6 months</strong> (for salary/GPF/dues) / prescribed period with a legally executed <strong>Indemnity Bond</strong> undertaking to refund amounts if the employee reappears.<br/>"
            . "3. <strong>Submission to AG (A&amp;E), WB:</strong> The Pension Sanctioning Authority forwards the verified claim, FIR, police final report, and Indemnity Bond to O/o PAG (A&amp;E), West Bengal for sanctioning Family Pension and Death-cum-Retirement Gratuity.",
            'pension', 'Official CAG FAQ (Pension Wing - Rule 67)',
            [
                'action_links' => [
                    ['title' => 'Pension Facilitation Cell', 'url' => base_url('agae/page/pension-facilitation-cell'), 'icon' => 'fa-phone'],
                    ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                ],
                'suggestions' => ['Family pension eligibility & rates', 'How to apply for duplicate PPO?']
            ]
        );
    }

    protected function respondPensionCalc(int $langId): array {
        return $this->makeResponse(
            "<strong>Calculation of Service Pension (WBS DCRB Rules 1971):</strong><br/><br/>"
            . "&bull; <strong>Minimum Service for Eligibility:</strong> <code>10 years</code> of qualifying service.<br/>"
            . "&bull; <strong>Minimum Service for Full Pension:</strong> <code>20 years</code> of qualifying service.<br/>"
            . "&bull; <strong>Full Pension Formula:</strong> <code>50% of Last Basic Pay drawn</code> (or 50% of 10-month average emoluments, whichever is more beneficial).<br/>"
            . "&bull; <strong>Proportionate Pension (10–20 Years):</strong> <code>(50% of Last Pay &times; Qualifying Half-Years) / 40</code>.<br/>"
            . "&bull; <strong>Minimum / Maximum Floor:</strong> Minimum pension ₹8,500/- per month under ROPA 2019, plus periodic Dearness Relief (DR).",
            'pension', 'Official CAG FAQ (Pension Wing - Rules 23, 37, 39)',
            [
                'action_links' => [
                    ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                    ['title' => 'Download e-PPO Copy', 'url' => base_url('pension/pensioners_copy_download'), 'icon' => 'fa-download'],
                ],
                'suggestions' => ['Commutation formula & 40% limit', 'Gratuity (DCRG) calculation & ceiling', 'Required pension documents']
            ]
        );
    }

    protected function respondLifeCertificate(int $langId): array {
        return $this->makeResponse(
            "<strong>Annual Life Certificate &amp; Jeevan Pramaan Submission:</strong><br/><br/>"
            . "Pensioners and Family Pensioners must submit their annual Life Certificate every year in <strong>November</strong> to ensure uninterrupted pension disbursement:<br/><br/>"
            . "&bull; <strong>Digital Life Certificate (Jeevan Pramaan):</strong> Authenticate biometrically via Aadhaar-linked Jeevan Pramaan Face/Fingerprint app, Common Service Centres (CSCs), or your Pension Disbursing Bank branch.<br/>"
            . "&bull; <strong>Where to Submit:</strong> Life Certificates are submitted to your <strong>Pension Disbursing Authority (Treasury or Public Sector Bank)</strong> — NOT directly to O/o PAG (A&amp;E), West Bengal.<br/>"
            . "&bull; <strong>Exemption from Personal Appearance (Rule 85):</strong> Pensioners who are seriously ill/incapacitated, over 80 years (where applicable), or exempted female pensioners may submit a Life Certificate signed by a Gazetted Officer, Magistrate, or Registered Medical Practitioner without attending Treasury/Bank personally.<br/>"
            . "&bull; <strong>Know Your Authorities:</strong> Refer to <a href='" . base_url('agae/page/authorities-concerned-with-pension-processing') . "' target='_blank' rel='noopener noreferrer'><strong>Authorities Concerned With Pension Processing</strong></a>.",
            'pension', 'Pension Disbursing Guidelines & Rule 85',
            [
                'action_links' => [
                    ['title' => 'Authorities & Disbursing Info', 'url' => base_url('agae/page/authorities-concerned-with-pension-processing'), 'icon' => 'fa-bank'],
                    ['title' => 'Pension Facilitation Cell', 'url' => base_url('agae/page/pension-facilitation-cell'), 'icon' => 'fa-phone'],
                ],
                'suggestions' => ['How to transfer pension to another Treasury/Bank?', 'Pensioner Copy (e-PPO) Download', 'Fixed Medical Allowance']
            ]
        );
    }

    protected function respondPensionTransfer(int $langId): array {
        return $this->makeResponse(
            "<strong>Transfer of Pension Payment (Treasury / Bank / Other State - Rules 80–83):</strong><br/><br/>"
            . "To transfer pension disbursement from one Treasury/Bank in West Bengal to another Treasury, Bank branch, or another State:<br/><br/>"
            . "&bull; <strong>Intra-State (Treasury &rarr; Treasury or Kolkata Bank):</strong> Apply directly in writing to your <strong>existing Pension Disbursing Treasury</strong> enclosing your Pensioner's Half of PPO and new Treasury/Bank mandate details. The existing Treasury forwards both halves of PPO directly to the new Treasury / Link Bank (or via O/o PAG (A&amp;E), WB where Special Seal Authority is required for inter-state transfer).<br/>"
            . "&bull; <strong>Inter-State Transfer (Rule 27 / 81 / 83):</strong> Submit application to your current Disbursing Authority; O/o PAG (A&amp;E), West Bengal issues a <strong>Special Seal Authority (SSA)</strong> to the Accountant General of the destination State.<br/>"
            . "&bull; <strong>Same Bank Branch Shift (Kolkata KMC Area):</strong> Request directly through the Paying Bank Link Branch under RBI/State Bank scheme rules.",
            'pension', 'Official CAG FAQ (Pension Wing - Rules 27, 80-83)',
            [
                'action_links' => [
                    ['title' => 'Pension Portal Login', 'url' => base_url('pension/auth'), 'icon' => 'fa-sign-in'],
                    ['title' => 'Pension Facilitation Cell', 'url' => base_url('agae/page/pension-facilitation-cell'), 'icon' => 'fa-phone'],
                ],
                'suggestions' => ['Lost PPO duplicate procedure', 'Life Certificate submission', 'Track Pension Case status']
            ]
        );
    }

    protected function respondPensionDocuments(int $langId): array {
        return $this->makeResponse(
            "<strong>Required Documents / Checklist for Pension Processing (Rules 24, 25 &amp; 28):</strong><br/><br/>"
            . "Pension cases should be submitted by the <strong>Pension Sanctioning Authority (PSA)</strong> to O/o PAG (A&amp;E), West Bengal at least <strong>6 months prior to superannuation</strong> (or at least 1 year before in advance verification) with:<br/><br/>"
            . "1. <strong>Formal Application for Pension</strong> (in prescribed Form) &amp; Sanction Order from PSA with valid <strong>PSA Code</strong>.<br/>"
            . "2. <strong>Original Service Book</strong> duly verified up to date of retirement.<br/>"
            . "3. <strong>Pay Fixation &amp; Last Pay Certificate (LPC)</strong> / Statement.<br/>"
            . "4. <strong>DCRG Nomination (Form A / B)</strong> &amp; Family Details declaration.<br/>"
            . "5. <strong>Joint Passport Photographs</strong> (with spouse), Specimen Signatures, Left-Thumb Impressions, and Descriptive Roll.<br/>"
            . "6. <strong>No-Demand / No-Departmental Proceeding Certificate</strong> &amp; Bank / Treasury Mandate.",
            'pension', 'Official CAG FAQ (Pension Wing - Rules 24-28 & CMS)',
            [
                'action_links' => [
                    ['title' => 'Full Pension Checklist Page', 'url' => base_url('agae/page/documents-for-pension-processing'), 'icon' => 'fa-list-alt'],
                    ['title' => 'Track Pension Case', 'url' => base_url('pension/final_payment_cases'), 'icon' => 'fa-search'],
                ],
                'suggestions' => ['How is pension calculated?', 'Who is the Pension Sanctioning Authority?', 'Download e-PPO copy']
            ]
        );
    }

    protected function respondMedicalAllowance(int $langId): array {
        $liveNote = '';
        $cms = $this->getCmsPageText('latest-medical-allowances', 'AGAE', $langId);
        if ($cms !== '') {
            $liveNote = "<br/>&bull; <strong>Latest Portal Notice Summary:</strong> " . htmlspecialchars(mb_substr($cms, 0, 260, 'UTF-8'), ENT_QUOTES, 'UTF-8');
        }
        return $this->makeResponse(
            "<strong>Fixed Medical Allowance for Pensioners (FAQ #45 &amp; #46):</strong><br/><br/>"
            . "&bull; <strong>Eligibility:</strong> Pensioners and Family Pensioners who have <strong>not opted for the West Bengal Health Scheme (WBHS)</strong> after retirement are entitled to monthly Fixed Medical Allowance.<br/>"
            . "&bull; <strong>Dual Pension Rule:</strong> Where a pensioner draws both Service Pension and Family Pension, Medical Allowance is admissible on <strong>only one pension</strong> (not both).<br/>"
            . "&bull; <strong>Revised Rates Notice:</strong> Note that older baseline FAQs record Rs. 300/- p.m. w.e.f. 01/04/2009; subsequently enhanced to Rs. 500/- p.m. under subsequent State Finance notifications — always verify the current rate table on <a href='" . base_url('agae/page/latest-medical-allowances') . "' target='_blank' rel='noopener noreferrer'><strong>Latest Medical Allowances</strong></a>."
            . $liveNote,
            'pension', 'Official CAG FAQ (Rules 45-46) & Latest Medical Allowances',
            [
                'action_links' => [
                    ['title' => 'Latest Medical Allowances', 'url' => base_url('agae/page/latest-medical-allowances'), 'icon' => 'fa-medkit'],
                    ['title' => 'Pension Dearness Relief Rates', 'url' => base_url('agae/page/pension-dearness-of-states'), 'icon' => 'fa-percent'],
                ],
                'suggestions' => ['Rates of Dearness Relief', 'Family Pension eligibility', 'Life Certificate submission']
            ]
        );
    }

    protected function respondGpfInterest(int $langId, string $rate): array {
        if ($langId === 2) {
            return $this->makeResponse(
                "<strong>सामान्य भविष्य निधि (जीपीएफ / GPF) ब्याज दर एवं नियम:</strong><br/><br/>"
                . "&bull; <strong>वर्तमान अधिसूचित ब्याज दर:</strong> <code>{$rate}% प्रति वर्ष</code> (वित्त मंत्रालय, भारत सरकार द्वारा त्रैमासिक अधिसूचित एवं पश्चिम बंगाल सरकार द्वारा अंगीकृत)।<br/>"
                . "&bull; <strong>गणना विधि:</strong> प्रत्येक माह की मासिक शेष राशि (running monthly balances) पर गणना की जाती है और प्रत्येक वित्तीय वर्ष के अंत (31 मार्च) में वार्षिक रूप से चक्रवृद्धि ब्याज जोड़ा जाता है।<br/>"
                . "&bull; <strong>अंतिम भुगतान में ब्याज:</strong> समय पर आवेदन प्रस्तुत करने पर सेवानिवृत्ति के पश्चात लेखा अधिकारी द्वारा प्राधिकार पत्र हस्ताक्षरित करने से पूर्व के माह तक (अधिकतम 6 माह तक) ब्याज देय होता है।",
                'fund', 'Official CAG FAQ (Fund Wing - Rule 16 & Rate Table)',
                [
                    'action_links' => [
                        ['title' => 'जीपीएफ ब्याज दर तालिका', 'url' => base_url('rates_of_interest'), 'icon' => 'fa-line-chart'],
                        ['title' => 'सब्सक्राइबर पोर्टल लॉगिन', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in'],
                    ],
                    'suggestions' => ['वार्षिक जीपीएफ स्टेटमेंट कैसे देखें?', 'छूटे हुए क्रेडिट (Missing Credits) कैसे सुधरवाएं?']
                ]
            );
        }
        if ($langId === 3) {
            return $this->makeResponse(
                "<strong>সাধারণ ভবিষ্য তহবিল (জিপিএফ / GPF) সুদের হার ও নিয়মাবলী:</strong><br/><br/>"
                . "&bull; <strong>বর্তমান বিজ্ঞপ্তিকৃত সুদের হার:</strong> বার্ষিক <code>{$rate}%</code> (ভারত সরকারের অর্থ মন্ত্রক কর্তৃক ঘোষিত)।<br/>"
                . "&bull; <strong>হিসাব পদ্ধতি:</strong> প্রতি মাসের চলমান ব্যালেন্সের ওপর সুদ হিসাব করা হয় এবং আর্থিক বছরের শেষে (৩১ মার্চ) চক্রবৃদ্ধি হারে যুক্ত হয়।<br/>"
                . "&bull; <strong>চূড়ান্ত নিষ্পত্তির সুদ:</strong> সঠিক সময়ে আবেদন করলে চূড়ান্ত অর্থপ্রদান অনুমোদনের আগের মাস পর্যন্ত (সর্বোচ্চ ৬ মাস) সুদ প্রদেয় হয়।",
                'fund', 'Official CAG FAQ (Fund Wing - Rule 16 & Rate Table)',
                [
                    'action_links' => [
                        ['title' => 'সুদের হারের তালিকা', 'url' => base_url('rates_of_interest'), 'icon' => 'fa-line-chart'],
                        ['title' => 'সাবস্ক্রাইবার পোর্টাল লগইন', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in'],
                    ],
                    'suggestions' => ['বার্ষিক জিপিএফ ব্যালেন্স কিভাবে দেখব?', 'মিসিং ক্রেডিট সংশোধনের নিয়ম']
                ]
            );
        }
        return $this->makeResponse(
            "<strong>General Provident Fund (GPF) Interest Rate &amp; Accrual Rules:</strong><br/><br/>"
            . "&bull; <strong>Current Recorded Rate:</strong> <code>{$rate}% per annum</code> (notified quarterly by Ministry of Finance, Govt. of India and adopted by Govt. of West Bengal).<br/>"
            . "&bull; <strong>Compounding Method:</strong> Calculated on monthly running balances and compounded annually on 31st March.<br/>"
            . "&bull; <strong>Final Payment Interest (Rule 16):</strong> Allowed up to the end of the month preceding the month in which Final Payment Authority is signed (up to 6 months beyond retirement when final papers are submitted timely).<br/><br/>"
            . "View historical quarterly rate notifications on the <a href='" . base_url('rates_of_interest') . "' target='_blank' rel='noopener noreferrer'><strong>GPF Rates of Interest</strong></a> page.",
            'fund', 'Official CAG FAQ (Fund Wing - Rule 16 & Statutory Rate Table)',
            [
                'action_links' => [
                    ['title' => 'GPF Rates of Interest', 'url' => base_url('rates_of_interest'), 'icon' => 'fa-line-chart'],
                    ['title' => 'Subscriber Portal Login', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in'],
                ],
                'suggestions' => ['How to check annual GPF statement?', 'Missing credits rectification process', 'GPF final payment Form 10A']
            ]
        );
    }

    protected function respondGpfMissingCredit(int $langId, ?string $followupAspect): array {
        if ($langId === 2) {
            return $this->makeResponse(
                "<strong>जीपीएफ खाते में छूटे हुए क्रेडिट (Missing Credits) के सुधार की प्रक्रिया (नियम 14):</strong><br/><br/>"
                . "यदि आपके वेतन से की गई GPF कटौती वार्षिक खाता विवरण में नहीं दिख रही है:<br/>"
                . "1. अपने <strong>आहरण एवं संवितरण अधिकारी (DDO)</strong> के माध्यम से आवेदन प्रस्तुत करें।<br/>"
                . "2. <strong>आवश्यक विवरण (प्रमाणित कटौती अनुसूची):</strong> कोषागार (Treasury) का नाम, कटौती माह, वेतन बिल की सकल व शुद्ध राशि, <strong>Treasury Token No., Voucher No. व दिनांक</strong> तथा DDO द्वारा हस्ताक्षरित अनुसूची।<br/>"
                . "3. इसे Fund Wing को <code>edpfnd-agae-wb@nic.in</code> पर ईमेल करें या ट्रेज़री बिल्डिंग्स स्थित फंड फैसिलिटेशन काउंटर पर जमा करें।",
                'fund', 'Official CAG FAQ (Fund Wing - Rule 14)',
                [
                    'action_links' => [
                        ['title' => 'फंड विंग ईमेल', 'url' => 'mailto:edpfnd-agae-wb@nic.in', 'icon' => 'fa-envelope'],
                        ['title' => 'सब्सक्राइबर पोर्टल लॉगिन', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in'],
                    ],
                    'suggestions' => ['वर्तमान जीपीएफ ब्याज दर क्या है?', 'GPF अंतिम भुगतान (Form 10A)']
                ]
            );
        }
        return $this->makeResponse(
            "<strong>Rectification of Missing Credits / Debits in GPF Account (Rule 14):</strong><br/><br/>"
            . "When salary deductions or arrears are missing from your Annual GPF Statement, follow this official procedure:<br/><br/>"
            . "1. <strong>Submit Through DDO:</strong> Route your discrepancy application through your Drawing and Disbursing Officer (DDO).<br/>"
            . "2. <strong>Certified Deduction Schedule Required:</strong> Attach a DDO-certified schedule clearly mentioning:<br/>"
            . "&bull; Name of the <strong>Treasury</strong> &amp; Month of Encashment<br/>"
            . "&bull; <strong>Treasury Token Number, Voucher Number &amp; Date</strong><br/>"
            . "&bull; Gross Amount, Net Amount &amp; Exact GPF Subscription/Refund Recovered<br/>"
            . "3. <strong>Submission Channel:</strong> Email scanned certified documents to <code>edpfnd-agae-wb@nic.in</code> or submit at the Fund Facilitation Counter, Treasury Buildings, Kolkata.<br/><br/>"
            . "<em>Once reconciled against Treasury VLC vouchers, missing credits are posted with full admissible back-dated interest.</em>",
            'fund', 'Official CAG FAQ (Fund Wing - Rule 14)',
            [
                'action_links' => [
                    ['title' => 'Missing Credits Guide', 'url' => base_url('agae/page/fund-missing-credit-and-missing-debits'), 'icon' => 'fa-exclamation-circle'],
                    ['title' => 'Subscriber Portal Login', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in'],
                    ['title' => 'Email Fund Discrepancy Desk', 'url' => 'mailto:edpfnd-agae-wb@nic.in', 'icon' => 'fa-envelope'],
                ],
                'suggestions' => ['Current GPF interest rate', 'How to apply for GPF final payment?', 'How to update mobile number for GPF SMS?']
            ]
        );
    }

    protected function respondGpfFinalPayment(int $langId): array {
        return $this->makeResponse(
            "<strong>Final Withdrawal / Closure of GPF Account (Rule 11):</strong><br/><br/>"
            . "&bull; <strong>Prescribed Application Forms:</strong> Submit <strong>Form 10A</strong> for Superannuation / Voluntary Retirement / Resignation, and <strong>Form 10B</strong> for Death-in-Service claims.<br/>"
            . "&bull; <strong>Submission Routing:</strong> Application duly signed by the subscriber/claimant(s) must be forwarded by the Head of Office / PSA to O/o PAG (A&amp;E), West Bengal along with Last GPF Deduction Statement (last 12 months treasury schedule details), Non-Drawal Certificate, and Bank Mandate.<br/>"
            . "&bull; <strong>Deduction Stoppage Rule:</strong> GPF subscriptions are compulsorily discontinued during the <strong>last 3 months prior to superannuation</strong>.<br/>"
            . "&bull; <strong>Interest Accrual:</strong> Admissible up to the month prior to Final Payment Authority signature (subject to max 6 months post-retirement if submitted on time).",
            'fund', 'Official CAG FAQ (Fund Wing - Rule 11)',
            [
                'action_links' => [
                    ['title' => 'Final Payment Rules Page', 'url' => base_url('agae/page/final-paymnent'), 'icon' => 'fa-file-text-o'],
                    ['title' => 'Subscriber Portal Login', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in'],
                ],
                'suggestions' => ['Up to which date is GPF interest allowed?', 'Missing credits procedure', 'GPF nomination rules']
            ]
        );
    }

    protected function respondGpfBalance(int $langId): array {
        if ($langId === 2) {
            return $this->makeResponse(
                "<strong>वार्षिक जीपीएफ खाता विवरण (e-Statement / Balance):</strong><br/><br/>"
                . "1. <a href='" . base_url('subs/login') . "' target='_blank' rel='noopener noreferrer'><strong>GPF सब्सक्राइबर पोर्टल</strong></a> पर जाएँ।<br/>"
                . "2. अपनी <strong>GPF सीरीज</strong> (जैसे EDN, AGRI, POL, VET आदि), <strong>खाता संख्या</strong> व <strong>जन्मतिथि</strong> दर्ज कर लॉगिन करें।<br/>"
                . "3. <strong>Account Statements</strong> से प्रारंभिक शेष, मासिक जमा, निकासी, ब्याज एवं अंतिम शेष डाउनलोड करें।<br/>"
                . "&bull; <em>वर्तमान ब्याज दर: <code>{$this->gpfRate}%</code> वार्षिक।</em>",
                'fund', 'GPF Subscriber Portal Framework',
                [
                    'action_links' => [
                        ['title' => 'सब्सक्राइबर पोर्टल लॉगिन', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in'],
                        ['title' => 'GPF ब्याज दर', 'url' => base_url('rates_of_interest'), 'icon' => 'fa-line-chart'],
                    ],
                    'suggestions' => ['छूटे हुए क्रेडिट (Missing Credits) कैसे सुधरवाएं?', 'GPF अंतिम भुगतान नियम']
                ]
            );
        }
        if ($langId === 3) {
            return $this->makeResponse(
                "<strong>বার্ষিক জিপিএফ অ্যাকাউন্ট স্টেটমেন্ট ও ব্যালেন্স:</strong><br/><br/>"
                . "১. <a href='" . base_url('subs/login') . "' target='_blank' rel='noopener noreferrer'><strong>GPF সাবস্ক্রাইবার পোর্টাল</strong></a>-এ লগইন করুন (সিরিজ, অ্যাকাউন্ট নম্বর ও জন্মতারিখ দিয়ে)।<br/>"
                . "২. <strong>Account Statements</strong> বিভাগ থেকে আপনার বার্ষিক ওপেনিং ব্যালেন্স, মাসিক জমা, সুদ ও ক্লোজিং ব্যালেন্স স্লিপ ডাউনলোড করুন।<br/>"
                . "&bull; <em>বর্তমান জিপিএফ সুদের হার: <code>{$this->gpfRate}%</code> বার্ষিক।</em>",
                'fund', 'GPF Subscriber Portal Framework',
                [
                    'action_links' => [
                        ['title' => 'সাবস্ক্রাইবার পোর্টাল লগইন', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in'],
                        ['title' => 'GPF সুদের হার', 'url' => base_url('rates_of_interest'), 'icon' => 'fa-line-chart'],
                    ],
                    'suggestions' => ['মিসিং ক্রেডিট হলে কী করণীয়?', 'জিপিএফ চূড়ান্ত নিষ্পত্তি নিয়ম']
                ]
            );
        }
        return $this->makeResponse(
            "<strong>Annual GPF Account Statement &amp; Balance:</strong><br/><br/>"
            . "Subscribers can view and download their verified Annual GPF Account Slip directly online:<br/><br/>"
            . "1. Visit the <a href='" . base_url('subs/login') . "' target='_blank' rel='noopener noreferrer'><strong>GPF Subscriber Portal Login</strong></a>.<br/>"
            . "2. Select your <strong>GPF Series</strong> (e.g. EDN, AGRI, POL, VET, MED), enter your <strong>Account Number</strong>, Date of Birth, and Password.<br/>"
            . "3. Open <strong>Account Statements</strong> to view Opening Balance, Monthly Subscriptions/Recoveries, Withdrawals, Interest Credited (<code>{$this->gpfRate}% p.a.</code>), and Closing Balance.<br/><br/>"
            . "<em>If any deduction is missing or you notice a minus balance, follow the <a href='" . base_url('agae/page/fund-missing-credit-and-missing-debits') . "' target='_blank' rel='noopener noreferrer'>Missing Credits procedure</a> or check DDO-wise notices.</em>",
            'fund', 'GPF Subscriber Portal Framework',
            [
                'action_links' => [
                    ['title' => 'Subscriber Portal Login', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in'],
                    ['title' => 'About e-GPF & Statement Guide', 'url' => base_url('agae/page/gpf-account-statement'), 'icon' => 'fa-file-text-o'],
                    ['title' => 'GPF Interest Rates', 'url' => base_url('rates_of_interest'), 'icon' => 'fa-line-chart'],
                ],
                'suggestions' => ['Missing credits rectification', 'Current GPF interest rate', 'GPF SMS / mobile registration']
            ]
        );
    }

    protected function respondGpfAdvance(int $langId): array {
        return $this->makeResponse(
            "<strong>GPF Temporary Advance &amp; Part-Final (Non-Refundable) Withdrawal (WB GPF Rules - FAQ #15):</strong><br/><br/>"
            . "&bull; <strong>Competent Sanctioning Authority:</strong> Temporary Advances and Part-Final (Non-Refundable) Withdrawals from GPF (including for <strong>House Building / Purchase</strong>, children's higher education, marriage, or medical treatment) are sanctioned by the subscriber's <strong>Head of Office / Appointing Authority (PSA / DDO)</strong> — NOT by the Accountant General office.<br/>"
            . "&bull; <strong>Forms:</strong> Apply via your department/DDO using prescribed GPF application forms (Form 102 for Refundable Advance / Form 103 for Non-Refundable Part-Final Withdrawal).<br/>"
            . "&bull; <strong>AG (A&amp;E)'s Role:</strong> O/o PAG (A&amp;E), WB maintains subscriber ledger balances, records authorized withdrawals, and settles <strong>Final Payment</strong> upon retirement/resignation/death.<br/><br/>"
            . "<em>Note: Separate from GPF, departmental employee advances (HBA / Computer / Festival) are processed on <a href='https://e-hrms.gov.in' target='_blank' rel='noopener noreferrer'><strong>e-HRMS 2.0</strong></a>.</em>",
            'fund', 'Official CAG FAQ (Fund Wing - Rule 15)',
            [
                'action_links' => [
                    ['title' => 'GPF Withdrawal Guidelines', 'url' => base_url('agae/page/fund-withdrawal'), 'icon' => 'fa-money'],
                    ['title' => 'Download Application Forms', 'url' => base_url('agae/page/list-of-forms'), 'icon' => 'fa-download'],
                    ['title' => 'Subscriber Portal Login', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in'],
                ],
                'suggestions' => ['How to apply for GPF final payment?', 'GPF subscription minimum & maximum limits', 'Missing credits in GPF']
            ]
        );
    }

    protected function respondGpfSubscription(int $langId): array {
        return $this->makeResponse(
            "<strong>GPF Subscription Rules &amp; Limits (FAQ #4–8):</strong><br/><br/>"
            . "&bull; <strong>Minimum Subscription:</strong> <code>6% of emoluments</code> drawn on 31st March of the preceding year.<br/>"
            . "&bull; <strong>Maximum Subscription:</strong> <code>100% of emoluments</code>.<br/>"
            . "&bull; <strong>Alteration Frequency:</strong> Subscription rate may be <strong>reduced once a year</strong> (not below 6%) and <strong>enhanced twice a year</strong> during a financial year.<br/>"
            . "&bull; <strong>Non-Deduction Periods:</strong> Not deducted during suspension or during the <strong>last 3 months prior to superannuation</strong>.",
            'fund', 'Official CAG FAQ (Fund Wing - Rules 4-8)',
            [
                'action_links' => [
                    ['title' => 'GPF Subscription Rules', 'url' => base_url('agae/page/fund-subscription'), 'icon' => 'fa-sliders'],
                    ['title' => 'Subscriber Portal Login', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in'],
                ],
                'suggestions' => ['Current GPF interest rate', 'GPF nomination rules', 'Final withdrawal Form 10A']
            ]
        );
    }

    protected function respondGpfNomination(int $langId): array {
        return $this->makeResponse(
            "<strong>GPF Nomination Rules (FAQ #9 &amp; #10):</strong><br/><br/>"
            . "&bull; <strong>Multiple Nominees:</strong> Permitted; the subscriber must clearly specify each nominee's exact share totalling 100%.<br/>"
            . "&bull; <strong>Family Requirement:</strong> If the subscriber has a family, nomination MUST be made strictly in favour of eligible family member(s) only.<br/>"
            . "&bull; <strong>Post-Marriage Review:</strong> Any nomination executed prior to marriage becomes void upon marriage and must be freshly submitted.",
            'fund', 'Official CAG FAQ (Fund Wing - Rules 9 & 10)',
            [
                'action_links' => [
                    ['title' => 'GPF Nomination Guidelines', 'url' => base_url('agae/page/fund-nomination'), 'icon' => 'fa-users'],
                    ['title' => 'Subscriber Portal Login', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in'],
                ],
                'suggestions' => ['GPF final payment Form 10A/10B', 'Current GPF interest rate']
            ]
        );
    }

    protected function respondEmployeeLoans(int $langId): array {
        return $this->makeResponse(
            "<strong>Employee Departmental Loans &amp; Advances (e-HRMS 2.0 + Archive):</strong><br/><br/>"
            . "&bull; <strong>New Applications (HBA / Computer / Festival / Conveyance):</strong> Processed exclusively through the Central Government <strong><a href='https://e-hrms.gov.in' target='_blank' rel='noopener noreferrer'>e-HRMS 2.0 Portal</a></strong>.<br/>"
            . "&bull; <strong>Legacy SANJOG Records (Read-Only):</strong> Historical sanctioned loan registers and recovery status statements remain preserved under <strong>Employee Portal &raquo; Loan Archive</strong>.<br/>"
            . "&bull; <em>Looking for GPF Advance / Part-Final Withdrawal? GPF withdrawals are sanctioned by your Head of Office / PSA under WB GPF Rules.</em>",
            'administration', 'e-HRMS 2.0 Migration & Employee Archive',
            [
                'action_links' => [
                    ['title' => 'Apply on e-HRMS 2.0 Portal', 'url' => 'https://e-hrms.gov.in', 'icon' => 'fa-external-link'],
                    ['title' => 'Employee Portal Archive', 'url' => base_url('emp/login'), 'icon' => 'fa-archive'],
                ],
                'suggestions' => ['GPF Non-Refundable Withdrawal rules', 'CCS Leave rules', 'Payslip options (PFMS / e-HRMS 2.0)']
            ]
        );
    }

    protected function respondEhrmsPortal(int $langId): array {
        return $this->makeResponse(
            "<strong>e-HRMS 2.0 Portal &amp; SANJOG Read-Only HR Archives:</strong><br/><br/>"
            . "&bull; <strong>New HR Requests via e-HRMS 2.0:</strong> All fresh applications for <em>Leave, Leave Encashment, LTC/Reimbursement Bills, Transfer &amp; Joining Reports, Service Book updates, APAR, Family Details, Property Returns, and NOC (Passport/Foreign Visits)</em> are handled exclusively on <strong><a href='https://e-hrms.gov.in' target='_blank' rel='noopener noreferrer'>e-HRMS 2.0 Portal</a></strong>.<br/>"
            . "&bull; <strong>Historical SANJOG Archives Preserved:</strong> Existing legacy entries (prior leave balances, sanctioned orders, APAR booklets, loan history, DA Service Books) remain preserved read-only inside the SANJOG Employee Portal.",
            'administration', 'Central Govt. e-HRMS 2.0 Directive & SANJOG Archive Policy',
            [
                'action_links' => [
                    ['title' => 'Open e-HRMS 2.0 Portal', 'url' => 'https://e-hrms.gov.in', 'icon' => 'fa-external-link'],
                    ['title' => 'Employee Portal Archives', 'url' => base_url('emp/login'), 'icon' => 'fa-archive'],
                ],
                'suggestions' => ['Monthly Payslip (PFMS & e-HRMS 2.0)', 'CCS Leave entitlements', 'Form-16 download']
            ]
        );
    }

    protected function respondPayslipDual(int $langId): array {
        return $this->makeResponse(
            "<strong>Monthly Pay Slips, Form-16 &amp; Employee Self-Service:</strong><br/><br/>"
            . "Monthly salary slips are not hosted inside SANJOG directly. Employees have <strong>two official options</strong> to access their monthly Pay Slips — choose whichever portal you prefer:<br/><br/>"
            . "&bull; <strong>Option 1 — PFMS Portal:</strong> View pay &amp; disbursement details via <strong><a href='https://pfms.nic.in/Users/LoginDetails/NewLayoutLogin.aspx' target='_blank' rel='noopener noreferrer'>PFMS</a></strong>.<br/>"
            . "&bull; <strong>Option 2 — e-HRMS 2.0 Portal:</strong> View salary, service book, and submit new HR requests on <strong><a href='https://e-hrms.gov.in' target='_blank' rel='noopener noreferrer'>e-HRMS 2.0</a></strong>.<br/><br/>"
            . "<strong>On SANJOG Employee Portal:</strong> Log in at <a href='" . base_url('emp/login') . "' target='_blank' rel='noopener noreferrer'><strong>Employee Portal Login</strong></a> to open <strong>My Documents &raquo; Form-16 Certificates</strong>, personal Office Orders, and read-only historical HR archives.",
            'administration', 'Employee Self-Service & GoI Portals',
            [
                'action_links' => [
                    ['title' => 'Option 1: Open PFMS Portal', 'url' => 'https://pfms.nic.in/Users/LoginDetails/NewLayoutLogin.aspx', 'icon' => 'fa-inr'],
                    ['title' => 'Option 2: Open e-HRMS 2.0 Portal', 'url' => 'https://e-hrms.gov.in', 'icon' => 'fa-external-link'],
                    ['title' => 'SANJOG Employee Login (Form-16)', 'url' => base_url('emp/login'), 'icon' => 'fa-sign-in'],
                ],
                'suggestions' => ['How to download Form-16?', 'CCS Leave entitlements', 'Office working hours']
            ]
        );
    }

    protected function respondLeaveRules(int $langId): array {
        if ($langId === 2) {
            return $this->makeResponse(
                "<strong>केंद्रीय सिविल सेवा (CCS) अवकाश नियम एवं e-HRMS 2.0:</strong><br/><br/>"
                . "&bull; <strong>आकस्मिक अवकाश (CL):</strong> <code>8 दिन</code> प्रति कैलेंडर वर्ष।<br/>"
                . "&bull; <strong>प्रतिबंधित अवकाश (RH):</strong> <code>2 दिन</code> प्रति वर्ष।<br/>"
                . "&bull; <strong>अर्जित अवकाश (EL):</strong> <code>30 दिन</code> प्रति वर्ष (1 जनवरी व 1 जुलाई को 15-15 दिन; अधिकतम 300 दिन)।<br/>"
                . "&bull; <strong>अर्ध-वेतन अवकाश (HPL):</strong> <code>20 दिन</code> प्रति पूर्ण सेवा वर्ष।<br/><br/>"
                . "<em>नए अवकाश आवेदन केवल <a href='https://e-hrms.gov.in' target='_blank' rel='noopener noreferrer'><strong>e-HRMS 2.0 पोर्टल</strong></a> पर किए जाते हैं; पुराने अभिलेख संयोग पोर्टल पर सुरक्षित हैं।</em>",
                'administration', 'CCS (Leave) Rules & e-HRMS 2.0 Directive',
                [
                    'action_links' => [
                        ['title' => 'e-HRMS 2.0 पोर्टल', 'url' => 'https://e-hrms.gov.in', 'icon' => 'fa-external-link'],
                        ['title' => 'कर्मचारी पोर्टल अभिलेख', 'url' => base_url('emp/login'), 'icon' => 'fa-archive'],
                    ],
                    'suggestions' => ['वेतन पर्ची एवं फॉर्म-16', 'कार्यालय समय एवं अवकाश सूची']
                ]
            );
        }
        if ($langId === 3) {
            return $this->makeResponse(
                "<strong>কেন্দ্রীয় সরকারি (সিসিএস) ছুটির নিয়ম ও ই-এইচআরএমএস ২.০:</strong><br/><br/>"
                . "&bull; <strong>নৈমিত্তিক ছুটি (CL):</strong> প্রতি বছরে <code>৮ দিন</code>।<br/>"
                . "&bull; <strong>সীমাবদ্ধ ছুটি (RH):</strong> প্রতি বছরে <code>২ দিন</code>।<br/>"
                . "&bull; <strong>অর্জিত ছুটি (EL):</strong> প্রতি বছরে <code>৩০ দিন</code> (সর্বোচ্চ ৩০০ দিন জমা)।<br/>"
                . "&bull; <strong>অর্ধ-বেতন ছুটি (HPL):</strong> প্রতি পূর্ণ কর্মবর্ষে <code>২০ দিন</code>।<br/><br/>"
                . "<em>নতুন ছুটির আবেদন শুধুমাত্র <a href='https://e-hrms.gov.in' target='_blank' rel='noopener noreferrer'><strong>e-HRMS 2.0 পোর্টাল</strong></a>-এ জমা দিতে হয়।</em>",
                'administration', 'CCS (Leave) Rules & e-HRMS 2.0 Directive',
                [
                    'action_links' => [
                        ['title' => 'e-HRMS 2.0 পোর্টাল', 'url' => 'https://e-hrms.gov.in', 'icon' => 'fa-external-link'],
                        ['title' => 'কর্মচারী পোর্টাল আর্কাইভ', 'url' => base_url('emp/login'), 'icon' => 'fa-archive'],
                    ],
                    'suggestions' => ['বেতন স্লিপ ও ফর্ম-১৬', 'অফিসের সময়সূচি']
                ]
            );
        }
        return $this->makeResponse(
            "<strong>Central Civil Services (CCS) Leave Rules &amp; e-HRMS 2.0 Migration:</strong><br/><br/>"
            . "&bull; <strong>Casual Leave (CL):</strong> <code>8 days</code> per calendar year.<br/>"
            . "&bull; <strong>Restricted Holidays (RH):</strong> <code>2 days</code> per calendar year.<br/>"
            . "&bull; <strong>Earned Leave (EL):</strong> <code>30 days</code> per year (credited in two installments of 15 days on 1st Jan &amp; 1st July; max accumulation 300 days).<br/>"
            . "&bull; <strong>Half Pay Leave (HPL):</strong> <code>20 days</code> per completed year of service.<br/>"
            . "&bull; <strong>Maternity / Child Care Leave:</strong> 180 days Maternity Leave; up to 730 days Child Care Leave (CCL) for eligible employees.<br/><br/>"
            . "<em>Historical records remain read-only on SANJOG; all fresh leave applications must be submitted on <a href='https://e-hrms.gov.in' target='_blank' rel='noopener noreferrer'><strong>e-HRMS 2.0</strong></a>.</em>",
            'administration', 'CCS (Leave) Rules & e-HRMS 2.0 Directive',
            [
                'action_links' => [
                    ['title' => 'Apply Leave on e-HRMS 2.0', 'url' => 'https://e-hrms.gov.in', 'icon' => 'fa-external-link'],
                    ['title' => 'View Legacy Leave Archive', 'url' => base_url('emp/login'), 'icon' => 'fa-archive'],
                ],
                'suggestions' => ['LTC & Leave Encashment on e-HRMS 2.0', 'Monthly Payslip (PFMS / e-HRMS)', 'Working Hours & Holiday List']
            ]
        );
    }

    protected function respondForm16(int $langId): array {
        return $this->makeResponse(
            "<strong>Income Tax &amp; Form-16 Certificates:</strong><br/><br/>"
            . "&bull; Financial-year PAN-mapped <strong>Form-16</strong> certificates are published for authenticated employees.<br/>"
            . "&bull; Log in to the <a href='" . base_url('emp/login') . "' target='_blank' rel='noopener noreferrer'><strong>Employee Portal</strong></a> and open <strong>My Documents &raquo; Form-16 Certificates</strong> to download your PDF.",
            'administration', 'Employee Accounts Cell',
            [
                'action_links' => [['title' => 'Employee Portal Login', 'url' => base_url('emp/login'), 'icon' => 'fa-file-pdf-o']],
                'suggestions' => ['Where can I download my monthly payslip?', 'e-HRMS 2.0 Portal']
            ]
        );
    }

    protected function respondOfficersDirectory(int $langId): array {
        // Pull live executive leadership directly from DB CMS pages (fallback safe defaults)
        $ag = $this->getCmsPageText('accountant-general', 'AGAE', 1) ?: 'Ms. Madhumita Basu, IA&AS — Principal Accountant General (A&E), West Bengal (Phone: (033) 2248-1714, Email: basum@cag.gov.in)';
        $contactRaw = $this->getCmsPageText('agae-contact-us', 'AGAE', 1);

        $officersHtml = "<strong>Key Executive Leadership — O/o Pr. Accountant General (A&amp;E), West Bengal:</strong><br/><br/>"
            . "&bull; <strong>Principal Accountant General (A&amp;E):</strong> Ms. Madhumita Basu, IA&amp;AS &bull; Phone: <code>(033) 2248-1714</code> &bull; <code>basum@cag.gov.in</code><br/>"
            . "&bull; <strong>DAG (Administration &amp; Record) &amp; IT Security Manager:</strong> Shri Rahul Kumar, IA&amp;AS &bull; Phone: <code>(033) 2243-0235</code> &bull; <code>kumarrahul@cag.gov.in</code><br/>"
            . "&bull; <strong>DAG (Accounts &amp; VLC):</strong> Shri Rahul Kumar, IA&amp;AS &bull; Phone: <code>(033) 2248-0511</code> &bull; <code>kumarrahul@cag.gov.in</code><br/>"
            . "&bull; <strong>DAG (Fund / GPF):</strong> Shri Shish Ram, IA&amp;AS &bull; Phone: <code>(033) 2248-7493</code> &bull; <code>shishram43@cag.gov.in</code><br/>"
            . "&bull; <strong>DAG (Pension):</strong> Shri Shish Ram, IA&amp;AS &bull; Phone: <code>(033) 2248-5293</code> &bull; <code>shishram43@cag.gov.in</code><br/>"
            . "&bull; <strong>Welfare Officer:</strong> Phone: <code>(033) 2213-8002</code> &bull; <code>agaewestbengal@cag.gov.in</code>";

        // If DB contact table has been updated with different names, also attach live DB note cleanly
        if ($ag !== '' && stripos($ag, 'Madhumita Basu') === false) {
            $officersHtml .= "<br/><br/><em>Live DB Note (Pr. AG Page): " . htmlspecialchars(mb_substr($ag, 0, 220, 'UTF-8'), ENT_QUOTES, 'UTF-8') . "</em>";
        } elseif ($contactRaw !== '' && stripos($contactRaw, 'Shish Ram') === false && strlen($contactRaw) > 60) {
            $officersHtml .= "<br/><br/><em>Verify latest officer charges in the <a href='" . base_url('agae/page/agae-contact-us') . "' target='_blank' rel='noopener noreferrer'>Official Contact Directory</a>.</em>";
        }

        return $this->makeResponse(
            $officersHtml,
            'administration', 'Official Executive & Branch Officers Directory',
            [
                'action_links' => [
                    ['title' => 'Official Contact Us & Directory', 'url' => base_url('agae/page/agae-contact-us'), 'icon' => 'fa-phone'],
                    ['title' => 'List of Branch Officers', 'url' => base_url('agae/page/list-of-branch-officers'), 'icon' => 'fa-users'],
                    ['title' => 'Pr. Accountant General Profile', 'url' => base_url('agae/page/accountant-general'), 'icon' => 'fa-user'],
                ],
                'suggestions' => ['Office working hours & address', 'Pension Facilitation Cell helpline', 'Who is the RTI Public Information Officer?']
            ]
        );
    }

    protected function respondWelfareOfficer(int $langId): array {
        $live = $this->getCmsPageText('welfare-officer', 'AGAE', $langId);
        return $this->makeResponse(
            "<strong>Welfare Officer — O/o Pr. Accountant General (A&amp;E), West Bengal:</strong><br/><br/>"
            . "&bull; <strong>Office Location:</strong> Treasury Buildings, 2 Government Place (West), Kolkata - 700 001<br/>"
            . "&bull; <strong>Direct Telephone:</strong> <code>(033) 2213-8002</code><br/>"
            . "&bull; <strong>Official Email:</strong> <code>agaewestbengal@cag.gov.in</code><br/>"
            . ($live !== '' ? "&bull; <strong>Directory Record:</strong> " . htmlspecialchars(mb_substr($live, 0, 220, 'UTF-8'), ENT_QUOTES, 'UTF-8') . "<br/>" : '')
            . "<br/>The Welfare Officer coordinates staff &amp; pensioner welfare measures, compassionate assistance desks, recreational/sports committees, and medical facilitation.",
            'administration', 'Official Welfare Directory (AGAE)',
            [
                'action_links' => [
                    ['title' => 'Welfare Officer Page', 'url' => base_url('agae/page/welfare-officer'), 'icon' => 'fa-heart'],
                    ['title' => 'Contact Us & Executive Directory', 'url' => base_url('agae/page/agae-contact-us'), 'icon' => 'fa-phone'],
                ],
                'suggestions' => ['Office working hours', 'Who is the current Accountant General?', 'How to submit grievance?']
            ]
        );
    }

    protected function respondPfcHelpline(int $langId): array {
        return $this->makeResponse(
            "<strong>Pension Facilitation &amp; Grievance Redressal Cell:</strong><br/><br/>"
            . "&bull; <strong>Location:</strong> Near South Gate, Treasury Buildings, 2 Government Place (West), Kolkata - 700 001.<br/>"
            . "&bull; <strong>Facilitation Cell Phone:</strong> <code>(033) 2213-8160</code> (General EPABX: <code>(033) 2213-8003 / 8004</code>).<br/>"
            . "&bull; <strong>Group Officer (DAG Pension):</strong> Shri Shish Ram, IA&amp;AS &bull; Phone: <code>(033) 2248-5293</code> (11:00 AM to 4:00 PM on working days Mon–Fri).<br/>"
            . "&bull; <strong>Dedicated Pension Email:</strong> <code>edppen-agae-wb@nic.in</code><br/>"
            . "&bull; <strong>Online Complaint Filing:</strong> Lodge tracking queries or written grievances via the <a href='" . base_url('feedback') . "' target='_blank' rel='noopener noreferrer'><strong>Feedback &amp; Grievance Desk</strong></a>.",
            'pension', 'Official Pension Facilitation Cell Directory',
            [
                'action_links' => [
                    ['title' => 'Pension Facilitation Cell Page', 'url' => base_url('agae/page/pension-facilitation-cell'), 'icon' => 'fa-phone'],
                    ['title' => 'Register Grievance / Feedback', 'url' => base_url('feedback'), 'icon' => 'fa-commenting-o'],
                    ['title' => 'Track Pension Case', 'url' => base_url('pension/final_payment_cases'), 'icon' => 'fa-search'],
                ],
                'suggestions' => ['Track Pension Case status', 'Download e-PPO copy', 'Office working hours']
            ]
        );
    }

    protected function respondContactHours(int $langId): array {
        if ($langId === 2) {
            return $this->makeResponse(
                "<strong>कार्यालय समय, पता एवं हेल्पलाइन विवरण:</strong><br/><br/>"
                . "&bull; <strong>कार्यालय समय:</strong> सोमवार से शुक्रवार, <code>10:00 AM to 06:30 PM</code> (भोजनावकाश: <code>2:00 PM – 2:30 PM</code>; राजपत्रित अवकाश को छोड़कर)।<br/>"
                . "&bull; <strong>पता:</strong> प्रधान महालेखाकार (लेखा एवं हकदारी) का कार्यालय, ट्रेज़री बिल्डिंग्स, 2 गवर्नमेंट प्लेस (वेस्ट), कोलकाता - 700001.<br/>"
                . "&bull; <strong>मुख्य EPABX:</strong> <code>(033) 2213-8003 / 8004</code> | फैक्स: <code>(033) 2248-7849</code><br/>"
                . "&bull; <strong>पेंशन सहायता:</strong> <code>(033) 2213-8160</code> | <code>edppen-agae-wb@nic.in</code><br/>"
                . "&bull; <strong>जीपीएफ (निधि) सहायता:</strong> <code>(033) 2248-7493</code> | <code>edpfnd-agae-wb@nic.in</code><br/>"
                . "&bull; <strong>सामान्य ईमेल:</strong> <code>agaewestbengal@cag.gov.in</code>",
                'administration', 'Official Working Hours & Contact Directory',
                [
                    'action_links' => [
                        ['title' => 'संपर्क निर्देशिका', 'url' => base_url('agae/page/agae-contact-us'), 'icon' => 'fa-phone'],
                        ['title' => 'कार्यालय समय पृष्ठ', 'url' => base_url('agae/page/working-hours'), 'icon' => 'fa-clock-o'],
                    ],
                    'suggestions' => ['पेंशन स्थिति कैसे जांचें?', 'जीपीएफ ब्याज दर क्या है?']
                ]
            );
        }
        if ($langId === 3) {
            return $this->makeResponse(
                "<strong>অফিসের সময়সূচি, ঠিকানা ও যোগাযোগের তথ্য:</strong><br/><br/>"
                . "&bull; <strong>কার্যালয়ের সময়:</strong> সোমবার থেকে শুক্রবার, <code>সকাল ১০:০০ টা – সন্ধ্যা ৬:৩০ টা</code> (মধ্যাহ্ন বিরতি: দুপুর ২:০০ টা – ২:৩০ টা; সরকারি ছুটির দিন ব্যতীত)।<br/>"
                . "&bull; <strong>ঠিকানা:</strong> প্রধান মহাহিসাব নিয়ামক (এ অ্যান্ড ই)-এর কার্যালয়, ট্রেজারি বিল্ডিংস, ২ গভর্নমেন্ট প্লেস (ওয়েস্ট), কলকাতা - ৭০০০০১।<br/>"
                . "&bull; <strong>প্রধান EPABX:</strong> <code>(033) 2213-8003 / 8004</code> | <strong>সাধারণ ইমেইল:</strong> <code>agaewestbengal@cag.gov.in</code><br/>"
                . "&bull; <strong>পেনশন হেল্পলাইন:</strong> <code>(033) 2213-8160</code> | <code>edppen-agae-wb@nic.in</code><br/>"
                . "&bull; <strong>জিপিএফ হেল্পলাইন:</strong> <code>(033) 2248-7493</code> | <code>edpfnd-agae-wb@nic.in</code>",
                'administration', 'Official Working Hours & Contact Directory',
                [
                    'action_links' => [
                        ['title' => 'যোগাযোগ নির্দেশিকা', 'url' => base_url('agae/page/agae-contact-us'), 'icon' => 'fa-phone'],
                        ['title' => 'অফিসের সময়সূচি', 'url' => base_url('agae/page/working-hours'), 'icon' => 'fa-clock-o'],
                    ],
                    'suggestions' => ['পেনশন কেস স্ট্যাটাস', 'জিপিএফ সুদের হার']
                ]
            );
        }
        return $this->makeResponse(
            "<strong>Official Office Working Hours, Address &amp; Helplines:</strong><br/><br/>"
            . "&bull; <strong>Office:</strong> Office of the Principal Accountant General (A&amp;E), West Bengal.<br/>"
            . "&bull; <strong>Address:</strong> Treasury Buildings, 2, Government Place (West), Kolkata - 700 001.<br/>"
            . "&bull; <strong>Working Hours:</strong> <strong>10:00 AM to 06:30 PM</strong> (Recess: 2:00 PM to 2:30 PM), Monday to Friday (closed on Gazetted Holidays).<br/>"
            . "&bull; <strong>Main EPABX:</strong> <code>(033) 2213-8003 / (033) 2213-8004</code> &bull; Fax: <code>(033) 2248-7849</code><br/>"
            . "&bull; <strong>Pension Facilitation Cell:</strong> <code>(033) 2213-8160</code> &bull; Email: <code>edppen-agae-wb@nic.in</code><br/>"
            . "&bull; <strong>GPF (Fund) Queries:</strong> DAG (Fund) <code>(033) 2248-7493</code> &bull; Email: <code>edpfnd-agae-wb@nic.in</code><br/>"
            . "&bull; <strong>Administration / RTI Cell:</strong> <code>(033) 2243-0235</code> &bull; General Email: <code>agaewestbengal@cag.gov.in</code>",
            'administration', 'Official Working Hours & Contact Directory',
            [
                'action_links' => [
                    ['title' => 'Contact Us & Directory', 'url' => base_url('agae/page/agae-contact-us'), 'icon' => 'fa-phone'],
                    ['title' => 'Working Hours Page', 'url' => base_url('agae/page/working-hours'), 'icon' => 'fa-clock-o'],
                ],
                'suggestions' => ['Executive Officers (PAG & DAGs)', 'Welfare Officer Contact', 'RTI Public Information Officer']
            ]
        );
    }

    protected function respondHolidays(int $langId): array {
        return $this->makeResponse(
            "<strong>Official Holiday Calendar &amp; Working Days:</strong><br/><br/>"
            . "&bull; O/o Pr. Accountant General (A&amp;E), West Bengal observes <strong>Closed / Gazetted Holidays</strong> and <strong>Restricted Holidays (RH)</strong> notified by the Central Government Employees Welfare Coordination Committee (CGEWCC), Kolkata.<br/>"
            . "&bull; <strong>Office Timings:</strong> <code>10:00 AM to 06:30 PM</code> (Lunch Recess: 2:00 PM – 2:30 PM), Monday to Friday.<br/>"
            . "&bull; <strong>Employee Allowance (CCS Rules):</strong> 8 Casual Leaves (CL) &amp; 2 Restricted Holidays (RH) per calendar year.<br/>"
            . "&bull; View details on the <a href='" . base_url('agae/page/working-hours') . "' target='_blank' rel='noopener noreferrer'><strong>Working Hours &amp; Holiday List Page</strong></a>.",
            'administration', 'CGEWCC / Working Hours Notification',
            [
                'action_links' => [['title' => 'Working Hours & Holiday List', 'url' => base_url('agae/page/working-hours'), 'icon' => 'fa-calendar']],
                'suggestions' => ['CCS Leave Rules', 'Office helpline & address']
            ]
        );
    }

    protected function respondRti(int $langId): array {
        if ($langId === 2) {
            return $this->makeResponse(
                "<strong>सूचना का अधिकार (RTI) अधिनियम, 2005:</strong><br/><br/>"
                . "&bull; <strong>लोक सूचना अधिकारी (PIO):</strong> वरिष्ठ उप महालेखाकार (प्रशासन), ओ/ओ पीएजी (ए एंड ई), पश्चिम बंगाल।<br/>"
                . "&bull; <strong>संपर्क:</strong> फोन: <code>(033) 2243-0235</code> | फैक्स: <code>(033) 2248-7849</code> | ईमेल: <code>janat@cag.gov.in</code><br/>"
                . "&bull; <strong>आवेदन शुल्क:</strong> ₹10/- ('Pay and Accounts Officer (Audit), O/o PAG (A&E), West Bengal' के पक्ष में IPO/ड्राफ्ट)।<br/>"
                . "&bull; अधिक जानकारी <a href='" . base_url('agae/page/right-to-information') . "' target='_blank' rel='noopener noreferrer'><strong>आरटीआई प्रकटीकरण पृष्ठ</strong></a> पर देखें।",
                'administration', 'RTI Cell (CAG WB)',
                [
                    'action_links' => [['title' => 'आरटीआई पृष्ठ देखें', 'url' => base_url('agae/page/right-to-information'), 'icon' => 'fa-balance-scale']],
                    'suggestions' => ['कार्यालय समय व पता', 'शिकायत दर्ज कैसे करें?']
                ]
            );
        }
        if ($langId === 3) {
            return $this->makeResponse(
                "<strong>তথ্যের অধিকার (RTI) আইন, ২০০৫:</strong><br/><br/>"
                . "&bull; <strong>জন তথ্য আধিকারিক (PIO):</strong> বরিষ্ঠ উপ-মহাহিসাব নিয়ামক (প্রশাসন), এজি (এ অ্যান্ড ই), পশ্চিমবঙ্গ।<br/>"
                . "&bull; <strong>যোগাযোগ:</strong> ফোন: <code>(033) 2243-0235</code> | ইমেইল: <code>janat@cag.gov.in</code> | ফি: <code>₹১০/-</code>।<br/>"
                . "&bull; বিস্তারিত <a href='" . base_url('agae/page/right-to-information') . "' target='_blank' rel='noopener noreferrer'><strong>আরটিআই তথ্য পাতা</strong></a>-য় দেখুন।",
                'administration', 'RTI Cell (CAG WB)',
                [
                    'action_links' => [['title' => 'আরটিআই তথ্য পাতা', 'url' => base_url('agae/page/right-to-information'), 'icon' => 'fa-balance-scale']],
                    'suggestions' => ['অফিসের সময়সূচি', 'অভিযোগ দায়েরের পদ্ধতি']
                ]
            );
        }
        return $this->makeResponse(
            "<strong>Right to Information Act, 2005 — O/o PAG (A&amp;E), West Bengal:</strong><br/><br/>"
            . "&bull; <strong>Public Information Officer (PIO):</strong> Sr. Deputy Accountant General (Administration), Treasury Buildings, 2 Govt. Place (West), Kolkata - 700 001.<br/>"
            . "&bull; <strong>Contact Details:</strong> Phone: <code>(033) 2243-0235</code> | Fax: <code>(033) 2248-7849</code> | Email: <code>janat@cag.gov.in</code><br/>"
            . "&bull; <strong>Application Fee:</strong> <code>₹10/-</code> via Indian Postal Order (IPO) or Bank Draft drawn in favour of <em>Pay and Accounts Officer (Audit), O/o PAG (A&amp;E), West Bengal</em>.<br/>"
            . "&bull; <strong>Statutory Response Window:</strong> Information is furnished within 30 days under Section 7(1) of the RTI Act, 2005 (or via the <a href='" . base_url('agae/page/right-to-information') . "' target='_blank' rel='noopener noreferrer'>Proactive Disclosures Page</a>).",
            'administration', 'RTI Cell (CAG WB)',
            [
                'action_links' => [['title' => 'RTI Proactive Disclosures', 'url' => base_url('agae/page/right-to-information'), 'icon' => 'fa-balance-scale']],
                'suggestions' => ['Office Executive Directory', 'How to submit grievance?', 'Office working hours']
            ]
        );
    }

    protected function respondVlcAccounts(int $langId): array {
        return $this->makeResponse(
            "<strong>Voucher Level Computerization (VLC) &amp; State Accounts Compilation:</strong><br/><br/>"
            . "&bull; <strong>Core Mandate:</strong> Under Articles 149–151 of the Constitution of India and CAG's (DPC) Act, 1971, O/o PAG (A&amp;E), WB compiles Monthly Civil Accounts, Finance Accounts, and Appropriation Accounts of the Government of West Bengal.<br/>"
            . "&bull; <strong>VLC System:</strong> Captures detailed voucher-level receipt &amp; expenditure transactions electronically from 88+ State Treasuries, Public Works (PW) divisions, and Forest divisions.<br/>"
            . "&bull; <strong>Legislative Tabling (FAQ #91):</strong> Annual Finance Accounts and Appropriation Accounts are audited by C&amp;AG and laid before the West Bengal State Legislature.",
            'accounts', 'Accounts Wing Operational Framework (Articles 149-151)',
            [
                'action_links' => [
                    ['title' => 'Voucher Level Computerization (VLC)', 'url' => base_url('agae/page/voucher-level-computerization'), 'icon' => 'fa-database'],
                    ['title' => 'Annual Accounts & Reports', 'url' => base_url('agae/page/annual-accounts-and-reports'), 'icon' => 'fa-bar-chart'],
                    ['title' => 'Reconciliation & Treasury Status', 'url' => base_url('agae/page/reconciliation-status'), 'icon' => 'fa-check-square-o'],
                ],
                'suggestions' => ['AC and DC Bills reconciliation', 'Treasury Inspection process', 'Divisional Accountant (DA) Cadre']
            ]
        );
    }

    protected function respondAcDcBills(int $langId): array {
        return $this->makeResponse(
            "<strong>AC &amp; DC Bills Reconciliation (WB Treasury Rules):</strong><br/><br/>"
            . "&bull; <strong>Abstract Contingent (AC) Bills:</strong> Drawn by DDOs on Treasuries for urgent advance expenditure without initial detailed sub-vouchers.<br/>"
            . "&bull; <strong>Detailed Countersigned (DC) Bills:</strong> DDOs must submit complete countersigned expenditure vouchers against every AC drawal within statutory timelines.<br/>"
            . "&bull; <strong>AG Reconciliation &amp; OB Monitoring:</strong> The Accounts Wing tracks unadjusted AC advances through VLC and coordinates with Controlling Officers &amp; Treasuries to clear pending balances.",
            'accounts', 'West Bengal Treasury Rules & Accounts Framework',
            [
                'action_links' => [
                    ['title' => 'Reconciliation Status', 'url' => base_url('agae/page/reconciliation-status'), 'icon' => 'fa-balance-scale'],
                    ['title' => 'Treasury Accounts Status', 'url' => base_url('agae/page/treasury-accounts-status'), 'icon' => 'fa-building'],
                ],
                'suggestions' => ['VLC & Monthly Civil Accounts', 'Treasury Inspection duties', 'DDO Portal Login']
            ]
        );
    }

    protected function respondTreasuryInspection(int $langId): array {
        return $this->makeResponse(
            "<strong>Treasury Inspection &amp; Compilation Oversight:</strong><br/><br/>"
            . "&bull; Dedicated Treasury Inspection parties from O/o PAG (A&amp;E), WB periodically inspect all <strong>88+ State Treasuries &amp; Sub-Treasuries</strong> across West Bengal.<br/>"
            . "&bull; <strong>Scope:</strong> Verifies WBTR compliance, strong-room &amp; cash balances, stamp stock registers, PPO payment records, e-Token workflows, and timely submission of monthly accounts.<br/>"
            . "&bull; <strong>Inspection Reports (IRs):</strong> Observations are issued to Treasury Officers and the State Finance Department for compliance and settlement.",
            'accounts', 'Treasury Inspection Manual & CAG Oversight',
            [
                'action_links' => [
                    ['title' => 'Treasury Inspection Functions', 'url' => base_url('agae/page/treasury-inspection-function'), 'icon' => 'fa-building'],
                    ['title' => 'Inspection Programme', 'url' => base_url('agae/page/treasury-inspection-programme'), 'icon' => 'fa-calendar'],
                ],
                'suggestions' => ['VLC & State Accounts compilation', 'AC and DC Bills settlement', 'Treasury Portal Login']
            ]
        );
    }

    protected function respondDaCadre(int $langId): array {
        $liveIntro = $this->getCmsPageText('training-for-da-cadre', 'AGAE', $langId);
        $extra = $liveIntro !== ''
            ? "<br/>&bull; <strong>Training Mandate:</strong> " . htmlspecialchars(mb_substr($liveIntro, 0, 260, 'UTF-8'), ENT_QUOTES, 'UTF-8')
            : '';

        return $this->makeResponse(
            "<strong>Divisional Accountant (DA) Cadre — Recruitment, Training &amp; Examinations (FAQ #92):</strong><br/><br/>"
            . "&bull; <strong>Cadre Controlling Authority:</strong> O/o Pr. Accountant General (A&amp;E), West Bengal maintains and administers the Divisional Accountant Cadre posted across Public Works (PW) &amp; Irrigation Divisions.<br/>"
            . "&bull; <strong>Induction &amp; Departmental Exams:</strong> Direct recruits/promotees undergo statutory training on Works Accounts, CPWD/PWD Codes, and Government Accounting Rules, followed by Divisional Accountants Grade Examination (DAGE).<br/>"
            . "&bull; <strong>Portals &amp; Results:</strong> Check official exam notices and login through the dedicated DA Cadre &amp; Exam portals below."
            . $extra,
            'accounts', 'Accounts Wing (DA Cadre Control & Training)',
            [
                'action_links' => [
                    ['title' => 'DA Cadre Training Page', 'url' => base_url('agae/page/training-for-da-cadre'), 'icon' => 'fa-graduation-cap'],
                    ['title' => 'Exam Results Archive', 'url' => base_url('agae/exam_result'), 'icon' => 'fa-trophy'],
                    ['title' => 'DA Cadre Employee Login', 'url' => base_url('emp_dacadre/login'), 'icon' => 'fa-sign-in'],
                ],
                'suggestions' => ['List of PWD/Irrigation Divisions', 'Cadre Gradation Lists', 'VLC & Monthly Accounts']
            ]
        );
    }

    protected function respondGradation(int $langId): array {
        return $this->makeResponse(
            "<strong>Cadre Gradation &amp; Seniority Lists:</strong><br/><br/>"
            . "&bull; Authorized officers and staff (Sr. AOs, AAOs, Supervisors, Assistant Supervisors, Sr. Accountants, Accountants, Clerks, and Stenographers) can view official <strong>Gradation Lists</strong> after logging in to the <a href='" . base_url('emp/login') . "' target='_blank' rel='noopener noreferrer'><strong>Employee Portal</strong></a> under <strong>Office Documents &raquo; Gradation List</strong>.<br/>"
            . "&bull; Public leadership rosters are accessible via the <a href='" . base_url('agae/page/list-of-branch-officers') . "' target='_blank' rel='noopener noreferrer'><strong>Branch Officers Directory</strong></a>.",
            'administration', 'Administration (Cadre Management)',
            [
                'action_links' => [
                    ['title' => 'Employee Portal Login', 'url' => base_url('emp/login'), 'icon' => 'fa-sign-in'],
                    ['title' => 'Branch Officers Directory', 'url' => base_url('agae/page/list-of-branch-officers'), 'icon' => 'fa-list-ol'],
                ],
                'suggestions' => ['Executive Officers (PAG & DAGs)', 'DA Cadre Examinations', 'e-HRMS 2.0 Portal']
            ]
        );
    }

    protected function respondLiveFeed(string $kind, int $langId): array {
        if (!class_exists('RagSearchService')) {
            require_once __DIR__ . '/RagSearchService.php';
        }
        $rag = new RagSearchService((object)['db' => $this->db]);
        $items = $rag->getRecentOfficialItems($kind, $langId, 5);

        $labelMap = [
            'tender'    => ['title' => 'Latest Official Tenders &amp; Procurement Notices', 'wing' => 'administration', 'page' => 'agae/tender_notice', 'btn' => 'All Tender Notices', 'icon' => 'fa-bullhorn'],
            'circular'  => ['title' => 'Recent Official Circulars &amp; Office Orders', 'wing' => 'administration', 'page' => 'agae/circular_office_order', 'btn' => 'All Circulars & Orders', 'icon' => 'fa-file-pdf-o'],
            'whats_new' => ['title' => "Latest Official Announcements (What's New)", 'wing' => 'administration', 'page' => 'agae/page/news-and-events', 'btn' => 'News & Announcements', 'icon' => 'fa-newspaper-o'],
        ];
        $meta = $labelMap[$kind] ?? $labelMap['circular'];

        if (empty($items)) {
            return $this->makeResponse(
                "<strong>{$meta['title']}:</strong><br/><br/>All official publications are hosted on the portal's dedicated section: <a href='" . base_url($meta['page']) . "' target='_blank' rel='noopener noreferrer'><strong>{$meta['btn']}</strong></a>.",
                $meta['wing'], 'SANJOG Live Portal Publications',
                [
                    'action_links' => [['title' => $meta['btn'], 'url' => base_url($meta['page']), 'icon' => $meta['icon']]],
                    'suggestions' => ['Track Pension Case', 'Current GPF Interest Rate', 'Office Working Hours']
                ]
            );
        }

        $html = "<strong>{$meta['title']}:</strong><br/><br/>";
        $links = [];
        foreach ($items as $i => $it) {
            $num = $i + 1;
            $t = htmlspecialchars((string)$it['title'], ENT_QUOTES, 'UTF-8');
            $u = (string)($it['url'] ?? '');
            $metaTag = '';
            if (!empty($it['closing_date'])) {
                $metaTag = " <small style='color:#64748b;'>(Closing: " . htmlspecialchars((string)$it['closing_date'], ENT_QUOTES, 'UTF-8') . ")</small>";
            } elseif (!empty($it['date'])) {
                $metaTag = " <small style='color:#64748b;'>(" . htmlspecialchars((string)$it['date'], ENT_QUOTES, 'UTF-8') . ")</small>";
            }
            $html .= "{$num}. " . ($u !== '' ? "<a href='" . htmlspecialchars($u, ENT_QUOTES, 'UTF-8') . "' target='_blank' rel='noopener noreferrer'><strong>{$t}</strong></a>" : "<strong>{$t}</strong>") . "{$metaTag}<br/>";
            if ($i < 3 && $u !== '') {
                $links[] = ['title' => mb_substr($it['title'], 0, 56, 'UTF-8'), 'url' => $u, 'icon' => $meta['icon']];
            }
        }
        $links[] = ['title' => $meta['btn'], 'url' => base_url($meta['page']), 'icon' => 'fa-list'];

        return $this->makeResponse(
            $html,
            $meta['wing'], 'Live SANJOG Portal Repository',
            [
                'action_links' => $links,
                'ai_mode'      => 'local-rag',
                'suggestions'  => ['Missing GPF mobile / minus balance notices', 'Current GPF Interest Rate', 'Contact Directory']
            ]
        );
    }

    protected function respondDownloadForms(int $langId): array {
        return $this->makeResponse(
            "<strong>Official Downloadable Forms Repository:</strong><br/><br/>"
            . "Standard application forms for GPF, Leave, Medical Reimbursement, LTC/TA, and Retirement Benefits can be downloaded from the <a href='" . base_url('agae/page/list-of-forms') . "' target='_blank' rel='noopener noreferrer'><strong>Download Forms Page</strong></a>:<br/><br/>"
            . "&bull; <strong>GPF Forms:</strong> Form 102 (Refundable Advance), Form 103 (Non-Refundable Withdrawal), Form 10A / 10B (Final Payment).<br/>"
            . "&bull; <strong>Leave &amp; Medical:</strong> Earned Leave Form, Medical Fitness/Unfitness (Form 33/34), AMA Medical Reimbursement (MED-97, MED-103A, MED-104), CGHS Card Form.<br/>"
            . "&bull; <strong>LTC / TA / Insurance:</strong> TA Bill (Form 25A/25B), LTC Claim (Form 25C), Group Insurance Payment (Form-4 &amp; Annexure C), ECS Mandate.<br/>"
            . "<em>Note: New employee Leave/LTC/Advance applications must be submitted online via <a href='https://e-hrms.gov.in' target='_blank' rel='noopener noreferrer'><strong>e-HRMS 2.0</strong></a>; downloaded forms serve departmental/archival/GPF submission workflows.</em>",
            'administration', 'Official Forms Repository (AGAE)',
            [
                'action_links' => [
                    ['title' => 'Download Forms Directory', 'url' => base_url('agae/page/list-of-forms'), 'icon' => 'fa-download'],
                    ['title' => 'GPF Subscriber Portal', 'url' => base_url('subs/login'), 'icon' => 'fa-sign-in'],
                ],
                'suggestions' => ['GPF part-final withdrawal rules', 'CCS Leave rules', 'e-HRMS 2.0 Portal']
            ]
        );
    }

    protected function respondAuditOffices(int $langId): array {
        return $this->makeResponse(
            "<strong>Comptroller &amp; Auditor General (IA&amp;AD) Offices in West Bengal:</strong><br/><br/>"
            . "This composite portal connects three independent constitutional offices in Kolkata under the CAG of India:<br/><br/>"
            . "1. <strong>Pr. Accountant General (A&amp;E), West Bengal</strong> (<em>Treasury Buildings, Kolkata</em>): State Accounts Compilation (VLC), Pension &amp; DCRG Authorization, GPF Entitlement, and DA Cadre.<br/>"
            . "2. <strong>Pr. Accountant General (Audit-I / G&amp;SSA)</strong> (<em>Treasury Buildings, Kolkata</em>): General &amp; Social Sector Audit (Health, Education, Panchayati Raj, Local Audit Department).<br/>"
            . "3. <strong>Pr. Accountant General (Audit-II / E&amp;RSA)</strong> (<em>CGO Complex, Salt Lake, Kolkata</em>): Economic &amp; Revenue Sector Audit (State PSUs, Taxation, Infrastructure).",
            'administration', 'IA&AD West Bengal Institutional Overview',
            [
                'action_links' => [
                    ['title' => 'AG (Audit-I / G&SSA) Wing', 'url' => base_url('gssa'), 'icon' => 'fa-university'],
                    ['title' => 'AG (Audit-II / E&RSA) Wing', 'url' => base_url('ersa'), 'icon' => 'fa-building'],
                    ['title' => 'AG (A&E) Mandate', 'url' => base_url('agae/page/mandate'), 'icon' => 'fa-book'],
                ],
                'suggestions' => ['Executive Officers (PAG & DAGs)', 'Office working hours & contacts', 'VLC & State Accounts']
            ]
        );
    }

    protected function respondGrievance(int $langId): array {
        if ($langId === 2) {
            return $this->makeResponse(
                "<strong>शिकायत निवारण एवं हेल्पडेस्क (Grievance Redressal):</strong><br/><br/>"
                . "आधिकारिक शिकायत या विसंगति दर्ज करने के लिए अपना <strong>नाम, पंजीकृत मोबाइल, और GPF खाता संख्या / Pension Application / PPO ID</strong> तैयार रखें:<br/>"
                . "&bull; <strong>ऑनलाइन पोर्टल:</strong> <a href='" . base_url('feedback') . "' target='_blank' rel='noopener noreferrer'><strong>फीडबैक एवं शिकायत पोर्टल</strong></a><br/>"
                . "&bull; <strong>ईमेल सहायता:</strong> पेंशन: <code>edppen-agae-wb@nic.in</code> | जीपीएफ: <code>edpfnd-agae-wb@nic.in</code> | सामान्य: <code>agaewestbengal@cag.gov.in</code>",
                'administration', 'Grievance & Escalation Protocol',
                [
                    'type' => 'escalation',
                    'action_links' => [['title' => 'शिकायत दर्ज करें', 'url' => base_url('feedback'), 'icon' => 'fa-commenting-o']],
                    'suggestions' => ['कार्यालय समय एवं हेल्पलाइन', 'पेंशन सुविधा प्रकोष्ठ (PFC)']
                ]
            );
        }
        return $this->makeResponse(
            "<strong>Official Grievance Redressal &amp; Escalation Desk:</strong><br/><br/>"
            . "To register a formal discrepancy, delay grievance, or administrative complaint for officer-level resolution, please keep the following particulars ready:<br/><br/>"
            . "&bull; <strong>Full Name, Designation / Pensioner Name &amp; Contact Number</strong><br/>"
            . "&bull; <strong>GPF Series &amp; Account No.</strong> or <strong>Pension Application / PPO Number</strong><br/>"
            . "&bull; <strong>Nature of Discrepancy / Pending Reference Details</strong><br/><br/>"
            . "Submit online via the <a href='" . base_url('feedback') . "' target='_blank' rel='noopener noreferrer'><strong>Feedback &amp; Grievance Desk</strong></a> or email the respective wing directly: <code>edppen-agae-wb@nic.in</code> (Pension), <code>edpfnd-agae-wb@nic.in</code> (GPF), or <code>agaewestbengal@cag.gov.in</code> (General).",
            'administration', 'Grievance & Escalation Protocol',
            [
                'type' => 'escalation',
                'action_links' => [
                    ['title' => 'Feedback & Grievance Desk', 'url' => base_url('feedback'), 'icon' => 'fa-commenting-o'],
                    ['title' => 'Pension Facilitation Cell', 'url' => base_url('agae/page/pension-facilitation-cell'), 'icon' => 'fa-phone'],
                ],
                'suggestions' => ['Office Working Hours & Contacts', 'Missing GPF credits procedure', 'Track Pension Case status']
            ]
        );
    }

    /**
     * Read clean plain text of a CMS page from agb_cms_content_nav safely.
     */
    protected function getCmsPageText(string $slug, string $office = 'AGAE', int $langId = 1): string {
        if (!$this->db) {
            return '';
        }
        try {
            $row = $this->db->select('desc_en, desc_hi, desc_bn')
                ->from('cms_content_nav')
                ->where('item_kind', 'PAGE')
                ->where('page_url', $slug)
                ->where('page_office_code', $office)
                ->where('status', 'ACTIVE')
                ->limit(1)
                ->get()
                ->row_array();
            $raw = '';
            if ($row) {
                $raw = $langId === 2
                    ? ($row['desc_hi'] ?: $row['desc_en'])
                    : ($langId === 3 ? ($row['desc_bn'] ?: $row['desc_en']) : $row['desc_en']);
            }
            if (empty($raw)) {
                return '';
            }
            $txt = html_entity_decode(strip_tags((string)$raw), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            return trim((string)preg_replace('/\s+/u', ' ', $txt));
        } catch (\Throwable $e) {
            return '';
        }
    }
}
