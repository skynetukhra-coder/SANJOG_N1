<?php
/**
 * Exhaustive E2E QA Crawler & Endpoint Validator
 */
$baseUrl = 'http://localhost/SANJOG%20-2.0/';

$routes = [
    // Core Frontend & Home
    '' => 'Home Page',
    'agae' => 'AGAE Home Alias',
    'screen_reader_access' => 'Screen Reader Access',
    
    // Pension Wing
    'pension/login' => 'Pension Case Login / Status',
    'pension/final_payment_cases' => 'Pension Final Payment Cases',
    'pension/status' => 'Pension Status',
    
    // GPF / Subscriber Wing
    'subs/login' => 'GPF Subscriber Login',
    'subs/forgot_password' => 'Subscriber Forgot Password',
    'subs/register' => 'Subscriber Registration',
    
    // Employee Self Service
    'emp/login_page' => 'Employee Login Page',
    'emp/login' => 'Employee Login',
    'emp/forgot_password' => 'Employee Forgot Password',
    
    // Department / DDO
    'department/login' => 'Department / DDO Login',
    
    // Public Content Pages
    'page/citizens-charter' => 'Citizens Charter',
    'page/working-hours' => 'Working Hours',
    'page/right-to-information' => 'RTI Page',
    'page/rates_of_interest' => 'Rates of Interest',
    'faq' => 'FAQ Page',
    'feedback' => 'Feedback Page',
    'survey' => 'Survey Page',
    'sitemap' => 'Sitemap Page',
    'news' => 'News Archive',
    'gallery' => 'Photo Gallery',
    'video' => 'Video Gallery',
    
    // Assistant API Endpoints
    'ajax/query_assistant' => 'SANJOG AI Assistant Query (POST)',
    'ajax/assistant_feedback' => 'Assistant Feedback (POST)',
    
    // Admin
    'agadmin' => 'Admin Gateway',
    'agadmin/adminlogin' => 'Admin Login Page',
    
    // Language Switcher
    'languageSwitcher/switchLang/1' => 'Switch to English',
    'languageSwitcher/switchLang/2' => 'Switch to Hindi',
    'languageSwitcher/switchLang/3' => 'Switch to Bengali',
];

echo "=== SANJOG 2.0 AUTOMATED ENDPOINT AUDIT ===\n\n";

$results = [];
foreach ($routes as $route => $name) {
    $url = $baseUrl . $route;
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false); // check direct status & redirects
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_HEADER, true);
    
    if (strpos($name, '(POST)') !== false) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['query' => 'MAIN_MENU']));
    }
    
    $rawResponse = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $headers = substr($rawResponse, 0, $headerSize);
    $body = substr($rawResponse, $headerSize);
    $curlErr = curl_error($ch);
    curl_close($ch);
    
    $redirectLocation = '';
    if (preg_match('/Location:\s*([^\r\n]+)/i', $headers, $matches)) {
        $redirectLocation = trim($matches[1]);
    }
    
    // Check for PHP Fatal Errors or Exceptions
    $hasFatal = false;
    $errorMsg = '';
    if (preg_match('/(Fatal error|Parse error|Uncaught Exception|A PHP Error was encountered)/i', $body, $errMatches)) {
        $hasFatal = true;
        // extract first 120 chars around error
        $pos = strpos($body, $errMatches[0]);
        $errorMsg = substr(strip_tags(substr($body, $pos, 200)), 0, 150);
    }
    
    $statusText = 'OK';
    if ($httpCode === 200) {
        $statusText = $hasFatal ? 'PHP ERROR IN OUTPUT' : '200 OK';
    } elseif ($httpCode === 301 || $httpCode === 302) {
        $statusText = "$httpCode REDIRECT -> $redirectLocation";
    } elseif ($httpCode === 404) {
        $statusText = '404 NOT FOUND';
    } elseif ($httpCode >= 500) {
        $statusText = "$httpCode SERVER ERROR";
    } else {
        $statusText = "HTTP $httpCode";
    }
    
    $results[] = [
        'route' => $route,
        'name' => $name,
        'httpCode' => $httpCode,
        'statusText' => $statusText,
        'hasFatal' => $hasFatal,
        'errorMsg' => $errorMsg,
        'bodyLength' => strlen($body)
    ];
    
    printf("[%s] %-30s | %-35s | Size: %d bytes\n", 
        $httpCode, 
        substr($name, 0, 30), 
        substr($statusText, 0, 35), 
        strlen($body)
    );
    if ($hasFatal) {
        echo "   --> ERROR: $errorMsg\n";
    }
}

echo "\nTotal endpoints tested: " . count($results) . "\n";
