<?php

$token = getenv('PAYTHOR_TOKEN');

if (!$token) {
    http_response_code(500);
    exit("PAYTHOR_TOKEN bulunamadı.");
}

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => 'https://api.paythor.com/app/install/102',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode([
        "install" => [
            "store_url" => "https://example.com",
            "app_stage" => "development"
        ]
    ]),
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token
    ],
]);

$response = json_decode(curl_exec($curl), true);

curl_close($curl);

echo json_encode(
    $response,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);