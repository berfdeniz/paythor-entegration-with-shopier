<?php

$curl = curl_init();

$payload = [
    "user" => [
        "firstname" => "John",
        "lastname" => "Doe",
        "phone" => "905000000000",
        "email" => "user@example.com",
        "password" => "ExamplePassword123!"
    ],
    "merchant" => [
        "program_id" => 1,
        "name" => "Demo Merchant",
        "company" => "Example Company",
        "email" => "merchant@example.com",
        "phone" => "905000000000",
        "web" => "https://example.com",
        "country" => "tr",
        "lang" => "en_US"
    ]
];

curl_setopt_array($curl, [
    CURLOPT_URL => 'https://api.paythor.com/auth/register/',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json'
    ],
]);

$response = curl_exec($curl);

curl_close($curl);

echo $response;
?>