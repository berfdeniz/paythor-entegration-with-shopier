<?php

$token = getenv('PAYTHOR_TOKEN');

if (!$token) {
    http_response_code(500);
    exit("PAYTHOR_TOKEN bulunamadı.");
}

// Örnek kullanıcı ID
$userId = 12345;

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.paythor.com/user/activate/$userId",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'GET',
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $token
    ],
]);

$response = curl_exec($curl);

curl_close($curl);

echo $response;
?>