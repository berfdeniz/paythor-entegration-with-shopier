<?php

$pat = getenv('SHOPIER_PAT');
$ngrok_url = getenv('WEBHOOK_URL');

if (!$pat || !$ngrok_url) {
    http_response_code(500);
    exit("SHOPIER_PAT veya WEBHOOK_URL bulunamadı.");
}

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => 'https://api.shopier.com/v1/webhooks',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode([
        "event" => "order.created",
        "url" => $ngrok_url
    ]),
    CURLOPT_HTTPHEADER => [
        'accept: application/json',
        'content-type: application/json',
        'Authorization: Bearer ' . $pat
    ],
]);

$response = curl_exec($curl);

curl_close($curl);

echo json_encode(
    json_decode($response),
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);
?>