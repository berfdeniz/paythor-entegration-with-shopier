<?php
$token = getenv('PAYTHOR_TOKEN');

if (!$token) {
  http_response_code(500);
  exit("PAYTHOR_TOKEN bulunamadı.");
}

$curl = curl_init();
curl_setopt_array($curl, [
  CURLOPT_URL => 'https://api.paythor.com/app/list/my',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_HTTPHEADER => [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $token
  ],
]);

$response = curl_exec($curl);
echo json_encode(json_decode($response), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);