<?php
$cookieFile = sys_get_temp_dir() . "/sanjog_test_cookie.txt";
@unlink($cookieFile);

// 1. Switch to Hindi
$ch = curl_init("http://localhost/SANJOG%20-2.0/languageSwitcher/switchLang/hindi");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
curl_exec($ch);
curl_close($ch);

// 2. Fetch Home page with Hindi session
$ch = curl_init("http://localhost/SANJOG%20-2.0/");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
$html = curl_exec($ch);
curl_close($ch);

preg_match('/<h2[^>]*class=[\'"]cag-heading-text[\'"][^>]*>(.*?)<\/h2>/is', $html, $m1);
preg_match('/<a[^>]*class=[\'"]tree-parent.*?<span class=[\'"]lbl[\'"]>(.*?)<\/span>/is', $html, $m2);
echo "Hindi Heading: " . strip_tags($m1[1] ?? 'Not found') . "\n";
echo "Hindi Tree Item: " . strip_tags($m2[1] ?? 'Not found') . "\n";

// 3. Switch to Bengali
$ch = curl_init("http://localhost/SANJOG%20-2.0/languageSwitcher/switchLang/bengali");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
curl_exec($ch);
curl_close($ch);

// 4. Fetch Home page with Bengali session
$ch = curl_init("http://localhost/SANJOG%20-2.0/");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
$htmlB = curl_exec($ch);
curl_close($ch);

preg_match('/<h2[^>]*class=[\'"]cag-heading-text[\'"][^>]*>(.*?)<\/h2>/is', $htmlB, $m1B);
preg_match('/<a[^>]*class=[\'"]tree-parent.*?<span class=[\'"]lbl[\'"]>(.*?)<\/span>/is', $htmlB, $m2B);
echo "Bengali Heading: " . strip_tags($m1B[1] ?? 'Not found') . "\n";
echo "Bengali Tree Item: " . strip_tags($m2B[1] ?? 'Not found') . "\n";

// Switch back to English (1)
$ch = curl_init("http://localhost/SANJOG%20-2.0/languageSwitcher/switchLang/1");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
curl_exec($ch);
curl_close($ch);
@unlink($cookieFile);
