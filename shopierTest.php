<?php
$pat = getenv('SHOPIER_PAT');

if (!$pat) {
  exit("SHOPIER_PAT bulunamadı.");
}

$curl = curl_init();
curl_setopt_array($curl, [
  CURLOPT_URL => 'https://api.shopier.com/v1/orders',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_HTTPHEADER => [
    'accept: application/json',
    'Authorization: Bearer ' . $pat
  ],
]);

$response = json_decode(curl_exec($curl), true);
echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);