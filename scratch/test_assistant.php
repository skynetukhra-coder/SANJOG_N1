<?php
/**
 * SANJOG AI Help Desk - Exhaustive Functional & E2E Test Suite
 */
$baseUrl = 'http://localhost/SANJOG%20-2.0/ajax/query_assistant';

function callAssistant($query, $userType = 'GUEST') {
    global $baseUrl;
    $ch = curl_init($baseUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['query' => $query]));
    curl_setopt($ch, CURLOPT_TIMEOUT, 6);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    $json = json_decode($res, true);
    return ['code' => $code, 'raw' => $res, 'data' => $json];
}

echo "=== SANJOG AI HELP DESK EXHAUSTIVE FUNCTIONAL TEST ===\n\n";

$testCases = [
    // 1. Initial State & Main Menu
    'MAIN_MENU' => ['expected_type' => 'main_menu', 'wing' => 'general'],
    '' => ['expected_type' => 'main_menu', 'wing' => 'general'], // empty query should default to main menu
    
    // 2. Level 1 Categories
    'MENU_PENSION' => ['expected_type' => 'wing_menu', 'wing' => 'pension'],
    'MENU_FUND' => ['expected_type' => 'wing_menu', 'wing' => 'fund'],
    'MENU_ACCOUNTS' => ['expected_type' => 'wing_menu', 'wing' => 'accounts'],
    'MENU_ADMINISTRATION' => ['expected_type' => 'wing_menu', 'wing' => 'administration'],
    
    // 3. Level 2 -> Level 3: Pension Queries
    'Check pension status' => ['expected_type' => 'case_result|answer', 'wing' => 'pension'],
    'How is pension calculated under WBS DCRB 1971?' => ['expected_type' => 'answer', 'wing' => 'pension'],
    'How do I download my PPO copy?' => ['expected_type' => 'answer', 'wing' => 'pension'],
    'What is the maximum limit for Retirement Gratuity?' => ['expected_type' => 'answer', 'wing' => 'pension'],
    'What is commutation of pension and how much can be commuted?' => ['expected_type' => 'answer', 'wing' => 'pension'],
    'What is family pension and who is eligible?' => ['expected_type' => 'answer', 'wing' => 'pension'],
    
    // 4. Level 2 -> Level 3: GPF Queries
    'What is the current GPF interest rate?' => ['expected_type' => 'answer', 'wing' => 'fund'],
    'How can I view or download my GPF annual statement?' => ['expected_type' => 'answer', 'wing' => 'fund'],
    'What should I do if my GPF subscription is missing or not credited?' => ['expected_type' => 'answer', 'wing' => 'fund'],
    'What are the rules for GPF advances and non-refundable withdrawals?' => ['expected_type' => 'answer', 'wing' => 'fund'],
    'What is the process for GPF final payment at retirement?' => ['expected_type' => 'answer', 'wing' => 'fund'],
    
    // 5. Level 2 -> Level 3: Accounts Queries
    'What is VLC (Voucher Level Computerisation)?' => ['expected_type' => 'answer', 'wing' => 'accounts'],
    'Where can I view monthly and annual state civil accounts?' => ['expected_type' => 'answer', 'wing' => 'accounts'],
    'What is the procedure for Treasury inspection and compilation?' => ['expected_type' => 'answer', 'wing' => 'accounts'],
    'How are AC and DC bills reconciled?' => ['expected_type' => 'answer', 'wing' => 'accounts'],
    
    // 6. Level 2 -> Level 3: Administration Queries
    'What are the leave entitlements under WBSR?' => ['expected_type' => 'answer', 'wing' => 'administration'],
    'How do I download Form-16?' => ['expected_type' => 'answer', 'wing' => 'administration'],
    'What is the procedure for filing an RTI application?' => ['expected_type' => 'answer', 'wing' => 'administration'],
    'What are the office working hours and address?' => ['expected_type' => 'answer', 'wing' => 'administration'],
    'What are the official helpline contact numbers?' => ['expected_type' => 'answer', 'wing' => 'administration'],
    
    // 7. Case Search / PPO Tracking
    '10/P/12345' => ['expected_type' => 'case_result|answer', 'wing' => 'pension'],
    'CASE_SEARCH' => ['expected_type' => 'answer', 'wing' => 'pension'],
    
    // 8. Natural Language & Edge Cases
    'Hello, can you help me?' => ['expected_type' => 'answer', 'wing' => 'general'],
    'Where is the canteen located?' => ['expected_type' => 'fallback|escalation|answer', 'wing' => 'general'],
    '<script>alert(1)</script>' => ['expected_type' => 'fallback|escalation|answer', 'wing' => 'general'],
    str_repeat('a', 500) => ['expected_type' => 'fallback|escalation|answer', 'wing' => 'general']
];

$passCount = 0;
$failCount = 0;

foreach ($testCases as $q => $spec) {
    $res = callAssistant($q);
    $pass = true;
    $notes = [];
    
    if ($res['code'] !== 200) {
        $pass = false;
        $notes[] = "HTTP " . $res['code'];
    }
    
    if (!$res['data'] || !isset($res['data']['success']) || $res['data']['success'] !== true) {
        $pass = false;
        $notes[] = "Invalid JSON or success!=true";
    } else {
        $type = $res['data']['type'] ?? '';
        $wing = $res['data']['wing'] ?? '';
        $reply = $res['data']['reply'] ?? '';
        $actionLinks = $res['data']['action_links'] ?? [];
        
        $expectedTypes = explode('|', $spec['expected_type']);
        if (!in_array($type, $expectedTypes)) {
            $notes[] = "Type mismatch: got '$type', expected '{$spec['expected_type']}'";
        }
        
        if (empty($reply)) {
            $pass = false;
            $notes[] = "Empty reply";
        }
        
        // If it's a menu, check that menu_items exists and is non-empty
        if (strpos($type, 'menu') !== false && empty($res['data']['menu_items'])) {
            $pass = false;
            $notes[] = "Menu type but empty menu_items";
        }
    }
    
    $displayQ = ($q === '') ? '[EMPTY_STRING]' : (strlen($q) > 35 ? substr($q, 0, 32) . '...' : $q);
    if ($pass && empty($notes)) {
        $passCount++;
        printf("✅ [PASS] %-38s | Type: %-12s | Wing: %-14s | Reply: %d chars\n", 
            $displayQ, 
            $res['data']['type'] ?? 'N/A', 
            $res['data']['wing'] ?? 'N/A', 
            strlen($res['data']['reply'] ?? '')
        );
    } else {
        $failCount++;
        printf("❌ [FAIL] %-38s | Notes: %s\n", $displayQ, implode('; ', $notes));
    }
}

echo "\n--- ASSISTANT TEST SUMMARY ---\n";
echo "Total Tests : " . count($testCases) . "\n";
echo "Passed      : $passCount\n";
echo "Failed      : $failCount\n";

