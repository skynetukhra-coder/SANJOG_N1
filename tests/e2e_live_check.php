<?php
/**
 * SANJOG 2.0 Live Multi-Role & Visitor End-to-End Verification Script
 * Usage: php tests/e2e_live_check.php [base_url]
 */
$base = rtrim($argv[1] ?? 'http://localhost/SANJOG2/', '/') . '/';

$visitorRoutes200 = [
    '', 'faq', 'faq/fund', 'faq/pension', 'faq/accounts', 'faq/administrator', 'faq/administration',
    'faq/dacadre', 'faq/gssa', 'faq/ersa',
    'sitemap', 'home/on_this_site', 'pension/final_payment_cases',
    'content/privacy-policy', 'content/accessibility-statement', 'home/screen_reader_access',
    'gallery', 'video', 'survey', 'agae/tender_notice', 'agae/exam_result',
    'agae/rates_of_interest', 'agae/circular_office_order', 'site/accounts_entitlement',
    'agae/page/annual-accounts-and-reports', 'agae/page/mandate',
    'agae/page/treasury-inspection', 'agae/page/list-of-divisions', 'agae/page/right-to-information',
    'agae/page/agae-contact-us', 'agae/page/organisation_chart', 'agae/page/accountant-general',
    'gallery/video', 'feedback',
    'gssa/circular_office_order', 'ersa/circular_office_order', 'healthz', 'health/metrics',
    'digilocker_api'
];
$expectedRedirectRoutes = [
    'gssa', 'ersa', 'news'
];
$loginRoutes = [
    'emp/login', 'emp_ersa/login', 'emp_gssa/login', 'emp_dacadre/login',
    'subs/login', 'subs/forgot_password', 'ddo/login', 'department/login',
    'treasury/login', 'admin', 'admin/forgot-password'
];
$authWallRoutes = [
    'emp/dashboard', 'emp_ersa/dashboard', 'emp_gssa/dashboard', 'emp_dacadre/dashboard',
    'subs/dashboard', 'ddo/dashboard', 'department/dashboard', 'treasury/dashboard',
    'admin/dashboard', 'admin/profile', 'pension/dashboard', 'pension/pensioners_copy_download'
];
$postOnlyRoutes = [
    'emp/message_read/1', 'emp/application_permission_save/1', 'emp/BirthDaySMS',
    'admin/administration/all_office_order_flag/1', 'admin/feedback/admin_feedback_close/1'
];
$blockedUploads = [
    'files/agae/results/.htaccess', 'files/agae/missingcr/.htaccess', 'files/agae/leave_documents/.htaccess'
];

$req = static function (string $path, string $method = 'GET', ?array $postFields = null, ?string $cookieFile = null) use ($base): array {
    $ch = curl_init($base . $path);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER         => false,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_TIMEOUT        => 10,
        CURLOPT_CUSTOMREQUEST  => $method,
    ];
    if ($cookieFile !== null) {
        $opts[CURLOPT_COOKIEJAR]  = $cookieFile;
        $opts[CURLOPT_COOKIEFILE] = $cookieFile;
    }
    if ($postFields !== null) {
        $opts[CURLOPT_POSTFIELDS] = http_build_query($postFields);
    }
    curl_setopt_array($ch, $opts);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [(int)$code, (string)$body];
};

$fails = 0;

foreach ($visitorRoutes200 as $r) {
    [$code, $body] = $req($r);
    $bad = ($code !== 200)
        || stripos($body, 'A PHP Error was encountered') !== false
        || stripos($body, 'A Database Error Occurred') !== false
        || stripos($body, 'Fatal error:') !== false;
    if ($bad) {
        $fails++;
        echo "[FAIL Visitor 200] /{$r} -> HTTP {$code}\n";
    }
}
echo "[OK] Public Visitor 200 Routes: " . count($visitorRoutes200) . "\n";

foreach ($expectedRedirectRoutes as $r) {
    [$code, ] = $req($r);
    if (!in_array($code, [301, 302, 303, 307], true)) {
        $fails++;
        echo "[FAIL Redirect Route] /{$r} -> HTTP {$code}\n";
    }
}
echo "[OK] Redirect Wing/News Routes: " . count($expectedRedirectRoutes) . "\n";

foreach ($loginRoutes as $r) {
    [$code, $body] = $req($r);
    $bad = ($code !== 200) || stripos($body, 'Fatal error:') !== false;
    if ($bad) {
        $fails++;
        echo "[FAIL Login] /{$r} -> HTTP {$code}\n";
    }
}
echo "[OK] All 9-Portal Login/Recovery Gateways: " . count($loginRoutes) . "\n";

foreach ($authWallRoutes as $r) {
    [$code, ] = $req($r);
    if (!in_array($code, [302, 303, 307], true)) {
        $fails++;
        echo "[FAIL AuthWall] /{$r} -> expected redirect, got HTTP {$code}\n";
    }
}
echo "[OK] Protected Dashboards & Profile Auth-Walls: " . count($authWallRoutes) . "\n";

foreach ($postOnlyRoutes as $r) {
    [$code, ] = $req($r, 'GET');
    if (!in_array($code, [302, 307, 403, 405], true)) {
        $fails++;
        echo "[FAIL PostOnly] GET /{$r} -> HTTP {$code}\n";
    }
}
echo "[OK] POST-Only State Mutation Guards: " . count($postOnlyRoutes) . "\n";

foreach ($blockedUploads as $r) {
    [$code, ] = $req($r);
    if ($code !== 403) {
        $fails++;
        echo "[FAIL UploadDeny] /{$r} -> expected 403, got HTTP {$code}\n";
    }
}
echo "[OK] Private Upload Folders HTTP 403 Denied: " . count($blockedUploads) . "\n";

// Live Multilingual Switcher Test (English -> Hindi -> English)
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'sanjog_e2e_cookie_' . bin2hex(random_bytes(4)) . '.txt';
[, $homeHtml] = $req('', 'GET', null, $cookieFile);
if (strpos($homeHtml, 'assets/js/sanjog_ui.js') === false) {
    $fails++;
    echo "[FAIL UI Script] sanjog_ui.js not rendered in homepage footer\n";
} else {
    echo "[OK] sanjog_ui.js & accessibility script rendered live\n";
}

// Live AI Help Desk POST Tests (GPF rule + RAG Document Search)
preg_match('/SANJOG_CSRF_HASH\s*=\s*"([a-f0-9]+)"/', $homeHtml, $m);
$csrf = $m[1] ?? '';

[$aiCode1, $aiBody1] = $req('ajax/query_assistant', 'POST', [
    'query'   => 'What is the current GPF interest rate?',
    'aegwbtk' => $csrf,
], $cookieFile);
$aiJson1 = json_decode($aiBody1, true);
if ($aiCode1 !== 200 || empty($aiJson1['success']) || empty($aiJson1['reply'])) {
    $fails++;
    echo "[FAIL AI Rule POST] HTTP {$aiCode1}\n";
} else {
    echo "[OK] Live AI Query (GPF Rate): source=" . ($aiJson1['source'] ?? '?') . "\n";
}

$nextCsrf = $aiJson1['csrf_hash'] ?? $csrf;
[$aiCode2, $aiBody2] = $req('ajax/query_assistant', 'POST', [
    'query'   => 'waste paper sale tender',
    'aegwbtk' => $nextCsrf,
], $cookieFile);
$aiJson2 = json_decode($aiBody2, true);
if ($aiCode2 !== 200 || empty($aiJson2['success']) || empty($aiJson2['reply']) || empty($aiJson2['rag_sources'])) {
    $fails++;
    echo "[FAIL AI RAG POST] HTTP {$aiCode2} mode=" . ($aiJson2['ai_mode'] ?? '?') . " citations=" . count($aiJson2['rag_sources'] ?? []) . "\n";
} else {
    echo "[OK] Live AI RAG Query: mode=" . ($aiJson2['ai_mode'] ?? '?') . " citations=" . count($aiJson2['rag_sources'] ?? []) . "\n";
}

// Verify Homepage Sub-Sites Directory removal & e-HRMS 2.0 integration & no duplicate Employee Corner in Online Services
$forbiddenHome = ['Office-Wise Sub-Sites Directory', 'cag-office-directory-box', 'ag1/west-bengal', 'ag2/west-bengal'];
foreach ($forbiddenHome as $needle) {
    if (stripos($homeHtml, $needle) !== false) {
        $fails++;
        echo "[FAIL Home Cleanup] Found obsolete string '{$needle}' on homepage\n";
    }
}
if (preg_match('/Online Services[\s\S]{0,900}emp\/login_page/', $homeHtml)) {
    $fails++;
    echo "[FAIL Home Navbar] Duplicate Employee Corner link still present in Online Services dropdown\n";
} else {
    echo "[OK] Online Services dropdown clean (no duplicate Employee Corner)\n";
}
if (strpos($homeHtml, 'https://e-hrms.gov.in') === false || strpos($homeHtml, 'quick-disclosure-strip') === false) {
    $fails++;
    echo "[FAIL Home e-HRMS/Disclosures] Missing e-HRMS 2.0 link or Quick Disclosure Strip on homepage\n";
} else {
    echo "[OK] Homepage clean (no Sub-Sites Directory, Quick Disclosure Strip & e-HRMS 2.0 present)\n";
}

$nextCsrf2 = $aiJson2['csrf_hash'] ?? $nextCsrf;
[$aiCode3, $aiBody3] = $req('ajax/query_assistant', 'POST', [
    'query'   => 'How do I apply for transfer or leave encashment?',
    'aegwbtk' => $nextCsrf2,
], $cookieFile);
$aiJson3 = json_decode($aiBody3, true);
$hasEhrmsLink = (strpos((string)($aiJson3['reply'] ?? ''), 'https://e-hrms.gov.in') !== false);
if (!$hasEhrmsLink && !empty($aiJson3['action_links']) && is_array($aiJson3['action_links'])) {
    foreach ($aiJson3['action_links'] as $al) {
        if (strpos((string)($al['url'] ?? ''), 'e-hrms.gov.in') !== false) {
            $hasEhrmsLink = true;
            break;
        }
    }
}
if ($aiCode3 !== 200 || empty($aiJson3['success']) || !$hasEhrmsLink) {
    $fails++;
    echo "[FAIL AI e-HRMS POST] HTTP {$aiCode3}\n";
} else {
    echo "[OK] Live AI e-HRMS Query: source=" . ($aiJson3['source'] ?? '?') . "\n";
}

// Verify live AI payslip (PFMS + e-HRMS 2.0) and working hours (10:00 AM - 06:30 PM, valid action links)
$nextCsrf3 = $aiJson3['csrf_hash'] ?? $nextCsrf2;
[$aiCode4, $aiBody4] = $req('ajax/query_assistant', 'POST', [
    'query'   => 'Where can I get my monthly payslip and office hours?',
    'aegwbtk' => $nextCsrf3,
], $cookieFile);
$aiJson4 = json_decode($aiBody4, true);
if ($aiCode4 !== 200 || empty($aiJson4['success']) || strpos((string)($aiJson4['reply'] ?? ''), 'PFMS') === false || strpos((string)($aiJson4['reply'] ?? ''), 'e-HRMS 2.0') === false) {
    $fails++;
    echo "[FAIL AI Payslip Options POST] HTTP {$aiCode4}\n";
} else {
    echo "[OK] Live AI Payslip Dual Option Query (PFMS + e-HRMS 2.0)\n";
}

// Live Hindi & Bengali AI Query Checks
$nextCsrf4 = $aiJson4['csrf_hash'] ?? $nextCsrf3;
[$aiCodeHi, $aiBodyHi] = $req('ajax/query_assistant', 'POST', [
    'query'   => 'पेंशन स्थिति',
    'aegwbtk' => $nextCsrf4,
], $cookieFile);
$aiJsonHi = json_decode($aiBodyHi, true);
if ($aiCodeHi !== 200 || empty($aiJsonHi['success']) || mb_strpos((string)($aiJsonHi['reply'] ?? ''), 'पेंशन', 0, 'UTF-8') === false) {
    $fails++;
    echo "[FAIL AI Hindi Query POST] HTTP {$aiCodeHi}\n";
} else {
    echo "[OK] Live AI Hindi Query: source=" . ($aiJsonHi['source'] ?? '?') . "\n";
}

$nextCsrf5 = $aiJsonHi['csrf_hash'] ?? $nextCsrf4;
[$aiCodeBn, $aiBodyBn] = $req('ajax/query_assistant', 'POST', [
    'query'   => 'অফিসের সময়সূচি',
    'aegwbtk' => $nextCsrf5,
], $cookieFile);
$aiJsonBn = json_decode($aiBodyBn, true);
if ($aiCodeBn !== 200 || empty($aiJsonBn['success']) || mb_strpos((string)($aiJsonBn['reply'] ?? ''), 'সকাল ১০:০০ টা', 0, 'UTF-8') === false) {
    $fails++;
    echo "[FAIL AI Bengali Query POST] HTTP {$aiCodeBn}\n";
} else {
    echo "[OK] Live AI Bengali Query: source=" . ($aiJsonBn['source'] ?? '?') . "\n";
}

// Verify public Feedback FA icons, Contact Us map card, and zero external FontAwesome CDN or broken userfiles links
[, $fbHtml] = $req('feedback', 'GET', null, $cookieFile);
if (strpos($fbHtml, 'captcha-reload-btn') === false || strpos($fbHtml, 'cdnjs.cloudflare.com') !== false) {
    $fails++;
    echo "[FAIL Feedback Assets/Icons] Missing captcha-reload-btn or unexpected external FA CDN\n";
} else {
    echo "[OK] Feedback page renders local FontAwesome & .captcha-reload-btn cleanly\n";
}

[, $contactHtml] = $req('agae/page/agae-contact-us', 'GET', null, $cookieFile);
if (strpos($contactHtml, 'contact-map-card') === false || stripos($contactHtml, 'agaeawestbengal') !== false || strpos($contactHtml, '-------') !== false) {
    $fails++;
    echo "[FAIL Contact Us Page] Missing .contact-map-card or residual typo/placeholder\n";
} else {
    echo "[OK] Contact Us page clean (.contact-map-card present, no placeholders/typos)\n";
}

[, $orgHtml] = $req('agae/page/organisation_chart', 'GET', null, $cookieFile);
if (preg_match('/(?:src|href)=["\'][^"\']*\/userfiles\//i', $orgHtml)) {
    $fails++;
    echo "[FAIL Org Chart CMS] Residual broken /userfiles/ reference found\n";
} else {
    echo "[OK] Organisation Chart CMS references normalized to local fallback assets\n";
}

// Live Enterprise NLU (Typos, Multi-Turn Follow-up, Officers, & Circular/Notice RAG) Checks
$nextCsrfAdv = $aiJsonBn['csrf_hash'] ?? $nextCsrf5;
[$adv1Code, $adv1Body] = $req('ajax/query_assistant', 'POST', [
    'query'   => 'What is my pensoin gratuty celing?',
    'aegwbtk' => $nextCsrfAdv,
], $cookieFile);
$adv1Json = json_decode($adv1Body, true);
if ($adv1Code !== 200 || empty($adv1Json['success']) || strpos((string)($adv1Json['reply'] ?? ''), '20,00,000') === false) {
    $fails++;
    echo "[FAIL AI Typo NLU POST] HTTP {$adv1Code}\n";
} else {
    echo "[OK] Live AI Typo Correction (pensoin gratuty celing -> ₹20,00,000)\n";
}

$nextCsrfAdv2 = $adv1Json['csrf_hash'] ?? $nextCsrfAdv;
[$adv2Code, $adv2Body] = $req('ajax/query_assistant', 'POST', [
    'query'   => 'What documents or nomination does it require?',
    'history' => json_encode([
        ['role' => 'user', 'content' => 'What is the maximum gratuity amount?'],
        ['role' => 'assistant', 'content' => 'Gratuity (DCRG) Rules & Maximum Ceiling: ₹20,00,000/-.'],
    ]),
    'aegwbtk' => $nextCsrfAdv2,
], $cookieFile);
$adv2Json = json_decode($adv2Body, true);
if ($adv2Code !== 200 || empty($adv2Json['success']) || strpos((string)($adv2Json['reply'] ?? ''), 'Form A') === false) {
    $fails++;
    echo "[FAIL AI Multi-Turn Followup POST] HTTP {$adv2Code}\n";
} else {
    echo "[OK] Live AI Multi-Turn Follow-up Context (DCRG Form A/B)\n";
}

$nextCsrfAdv3 = $adv2Json['csrf_hash'] ?? $nextCsrfAdv2;
[$adv3Code, $adv3Body] = $req('ajax/query_assistant', 'POST', [
    'query'   => 'Any notice about missing mobile number in GPF records or minus balance?',
    'aegwbtk' => $nextCsrfAdv3,
], $cookieFile);
$adv3Json = json_decode($adv3Body, true);
if ($adv3Code !== 200 || empty($adv3Json['success']) || stripos((string)($adv3Json['reply'] ?? ''), 'minus balance') === false) {
    $fails++;
    echo "[FAIL AI Live What's New RAG POST] HTTP {$adv3Code}\n";
} else {
    echo "[OK] Live AI What's New Notice RAG Retrieval\n";
}

// Live Dark Mode & Font Size POST State Checks
$nextCsrf6 = $adv3Json['csrf_hash'] ?? $nextCsrfAdv3;
[$thmCode, $thmBody] = $req('ajax/change_theam/black', 'POST', [
    'theam'   => 'black',
    'aegwbtk' => $nextCsrf6,
], $cookieFile);
$thmJson = json_decode($thmBody, true);
[, $darkHtml] = $req('', 'GET', null, $cookieFile);
if ($thmCode !== 200 || empty($thmJson['success']) || strpos($darkHtml, 'data-theme="dark"') === false || strpos($darkHtml, 'theme-high-contrast') === false) {
    $fails++;
    echo "[FAIL Dark Mode POST] HTTP {$thmCode}\n";
} else {
    echo "[OK] Live Dark Mode Toggle (data-theme=\"dark\" & theme-high-contrast active)\n";
}

$nextCsrf7 = $thmJson['csrf_hash'] ?? $nextCsrf6;
[$langCode, $langBody] = $req('LanguageSwitcher/switchLang/hindi', 'POST', [
    'language' => 'hindi',
    'aegwbtk'  => $nextCsrf7,
], $cookieFile);
$langJson = json_decode($langBody, true);
[, $hiHomeHtml] = $req('', 'GET', null, $cookieFile);
if ($langCode !== 200 || empty($langJson['success']) || ($langJson['site_lang'] ?? '') !== 'hindi' || strpos($hiHomeHtml, 'संयोग') === false) {
    $fails++;
    echo "[FAIL Language Switcher POST] HTTP {$langCode}\n";
} else {
    echo "[OK] Live Language Switcher POST (hindi)\n";
}

// Live Font Resizer POST State Checks (-3 to +3 steps, clamping, and persistence)
$nextCsrf8 = $langJson['csrf_hash'] ?? $nextCsrf7;
$stepCsrf = $nextCsrf8;
foreach ([1, 2, 3, 3] as $idx => $expectedStep) {
    [$fCode, $fBody] = $req('ajax/increase_font', 'POST', ['aegwbtk' => $stepCsrf], $cookieFile);
    $fJson = json_decode($fBody, true);
    $stepCsrf = $fJson['csrf_hash'] ?? $stepCsrf;
    if ($fCode !== 200 || empty($fJson['success']) || (int)($fJson['font_step'] ?? 99) !== $expectedStep) {
        $fails++;
        echo "[FAIL Font Resizer + step #{$idx}] HTTP {$fCode} got step=" . ($fJson['font_step'] ?? '?') . "\n";
    }
}
[, $lg3Html] = $req('', 'GET', null, $cookieFile);
if (strpos($lg3Html, 'data-font-scale="3"') === false || strpos($lg3Html, 'sanjog_v2.css') === false) {
    $fails++;
    echo "[FAIL Font Resizer +3 Persist] data-font-scale=\"3\" missing after reload\n";
} else {
    echo "[OK] Live Font Resizer +1..+3 (+3 clamped & persisted across reload)\n";
}

[$rstCode, $rstBody] = $req('ajax/default_font', 'POST', ['aegwbtk' => $stepCsrf], $cookieFile);
$rstJson = json_decode($rstBody, true);
$stepCsrf = $rstJson['csrf_hash'] ?? $stepCsrf;
foreach ([-1, -2, -3, -3] as $idx => $expectedStep) {
    [$fCode, $fBody] = $req('ajax/decrese_font', 'POST', ['aegwbtk' => $stepCsrf], $cookieFile);
    $fJson = json_decode($fBody, true);
    $stepCsrf = $fJson['csrf_hash'] ?? $stepCsrf;
    if ($fCode !== 200 || empty($fJson['success']) || (int)($fJson['font_step'] ?? 99) !== $expectedStep) {
        $fails++;
        echo "[FAIL Font Resizer - step #{$idx}] HTTP {$fCode} got step=" . ($fJson['font_step'] ?? '?') . "\n";
    }
}
[, $sm3Html] = $req('', 'GET', null, $cookieFile);
if ($rstCode !== 200 || strpos($sm3Html, 'data-font-scale="-3"') === false) {
    $fails++;
    echo "[FAIL Font Resizer -3 Persist] data-font-scale=\"-3\" missing after reload\n";
} else {
    echo "[OK] Live Font Resizer -1..-3 (-3 clamped & persisted across reload)\n";
}

// Reset back to 0 cleanly
[$rst2Code, ] = $req('ajax/default_font', 'POST', ['aegwbtk' => $stepCsrf], $cookieFile);
if ($rst2Code !== 200) {
    $fails++;
    echo "[FAIL Font Resizer Reset] HTTP {$rst2Code}\n";
}

@unlink($cookieFile);

echo "\nTotal E2E Failures: {$fails}\n";
exit($fails > 0 ? 1 : 0);
