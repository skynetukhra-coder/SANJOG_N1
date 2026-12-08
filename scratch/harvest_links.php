<?php
/**
 * Exhaustive Link Harvester & Validator for SANJOG 2.0
 */
$baseUrl = 'http://localhost/SANJOG%20-2.0/';
$pagesToScrape = [
    '',
    'agae',
    'pension/login',
    'subs/login',
    'emp/login_page',
    'department/login',
    'faq',
    'feedback',
    'survey',
    'sitemap',
    'gallery',
    'video',
    'screen_reader_access',
    'agae/page/citizens-charter',
    'agae/page/working-hours',
    'agae/page/right-to-information',
    'agae/page/rates_of_interest',
    'gssa/page/citizen-charter',
    'ersa/page/citizen-charter'
];

$allLinks = [];

foreach ($pagesToScrape as $p) {
    $url = $baseUrl . $p;
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $html = curl_exec($ch);
    curl_close($ch);
    
    if (!$html) continue;
    
    // Extract hrefs
    preg_match_all('/<a[^>]+href=[\'"]([^\'"]+)[\'"]/i', $html, $hrefMatches);
    if (!empty($hrefMatches[1])) {
        foreach ($hrefMatches[1] as $link) {
            $link = trim($link);
            if ($link === '' || $link === '#' || strpos($link, '#') === 0 || strpos($link, 'javascript:') === 0 || strpos($link, 'mailto:') === 0 || strpos($link, 'tel:') === 0) {
                continue;
            }
            $allLinks[$link] = true;
        }
    }
    
    // Extract form actions
    preg_match_all('/<form[^>]+action=[\'"]([^\'"]+)[\'"]/i', $html, $formMatches);
    if (!empty($formMatches[1])) {
        foreach ($formMatches[1] as $action) {
            $action = trim($action);
            if ($action === '' || $action === '#' || strpos($action, '#') === 0) continue;
            $allLinks[$action] = true;
        }
    }
}

echo "Discovered " . count($allLinks) . " unique raw links across portal views.\n\n";

$internalLinks = [];
$externalLinks = [];

foreach (array_keys($allLinks) as $link) {
    // strip hash from links like url#tab1
    $linkWithoutHash = preg_replace('/#[^?&]*/', '', $link);
    if ($linkWithoutHash === '') continue;
    
    if (strpos($linkWithoutHash, 'http://') === 0 || strpos($linkWithoutHash, 'https://') === 0) {
        if (strpos($linkWithoutHash, 'localhost/SANJOG') !== false || strpos($linkWithoutHash, '127.0.0.1/SANJOG') !== false) {
            $internalLinks[] = str_replace(' ', '%20', $linkWithoutHash);
        } else {
            $externalLinks[] = $linkWithoutHash;
        }
    } elseif (strpos($linkWithoutHash, '/') === 0) {
        $internalLinks[] = 'http://localhost' . str_replace(' ', '%20', $linkWithoutHash);
    } else {
        $internalLinks[] = $baseUrl . str_replace(' ', '%20', $linkWithoutHash);
    }
}

$internalLinks = array_values(array_unique($internalLinks));
$externalLinks = array_values(array_unique($externalLinks));

echo "Normalized " . count($internalLinks) . " internal application links.\n";
echo "Normalized " . count($externalLinks) . " external government links.\n\n";

$issues = [];
$successCount = 0;

foreach ($internalLinks as $idx => $link) {
    $ch = curl_init($link);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 6);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $redirect = curl_getinfo($ch, CURLINFO_REDIRECT_URL);
    $err = curl_error($ch);
    curl_close($ch);
    
    $hasFatal = false;
    $errorSnippet = '';
    if ($body && preg_match('/(Fatal error|Parse error|A PHP Error was encountered|An uncaught Exception was encountered)/i', $body, $m)) {
        $hasFatal = true;
        $pos = strpos($body, $m[0]);
        $errorSnippet = substr(strip_tags(substr($body, $pos, 250)), 0, 160);
    }
    
    // Status 200, 301, 302, 303 are normal
    if (($code >= 200 && $code < 400) && !$hasFatal) {
        $successCount++;
        // Print progress every 15
        if ($idx % 15 === 0) {
            echo "Progress: $idx / " . count($internalLinks) . " tested (OK)\n";
        }
    } else {
        $issues[] = [
            'url' => $link,
            'code' => $code,
            'redirect' => $redirect,
            'hasFatal' => $hasFatal,
            'errorSnippet' => $errorSnippet,
            'curlErr' => $err
        ];
        echo "❌ [$code] $link" . ($hasFatal ? " | PHP Error: $errorSnippet" : "") . ($err ? " | Curl: $err" : "") . "\n";
    }
}

echo "\n================ AUDIT SUMMARY ================\n";
echo "Total Internal Checked : " . count($internalLinks) . "\n";
echo "Successful (2xx/3xx)   : $successCount\n";
echo "Issues / Broken Links  : " . count($issues) . "\n";
echo "===============================================\n\n";

if (!empty($issues)) {
    echo "DETAILED ISSUES LIST:\n";
    foreach ($issues as $i => $iss) {
        echo ($i + 1) . ". Code: {$iss['code']} | URL: {$iss['url']}\n";
        if ($iss['hasFatal']) echo "   Snippet: {$iss['errorSnippet']}\n";
    }
}
