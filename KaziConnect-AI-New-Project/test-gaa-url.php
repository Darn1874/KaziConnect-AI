
<?php

$url = 'https://www.gaa.go.ke/index.php/sites/default/files/2026-12/Sunset%20Hotel%20Ltd%20in%20Kisumu%20Employment%20Opportunity%20.pdf';

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_MAXREDIRS => 3,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_USERAGENT => 'Mozilla/5.0 KaziConnectAI/1.0',
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2
]);

$content = curl_exec($ch);

echo "HTTP Status: " . curl_getinfo($ch, CURLINFO_HTTP_CODE) . PHP_EOL;
echo "Effective URL: " . curl_getinfo($ch, CURLINFO_EFFECTIVE_URL) . PHP_EOL;
echo "Content Type: " . curl_getinfo($ch, CURLINFO_CONTENT_TYPE) . PHP_EOL;
echo "Downloaded Size: " . strlen($content ?: '') . " bytes" . PHP_EOL;
echo "cURL Error: " . curl_error($ch) . PHP_EOL;

curl_close($ch);
