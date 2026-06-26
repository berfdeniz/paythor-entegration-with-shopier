<?php

$webhook_url = getenv('WEBHOOK_URL');

$sahte_siparis = [
    "order_id" => "SHP-987654321",
    "total" => "100.00",
    "currency" => "TRY",
    "customer" => [
        "first_name" => "Test User",
        "email" => "user@example.com",
        "phone" => "5000000000"
    ]
];

$curl = curl_init();
curl_setopt_array($curl, [
  CURLOPT_URL => $webhook_url,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => json_encode($sahte_siparis),
  CURLOPT_HTTPHEADER => ['Content-Type: application/json']
]);

$response = curl_exec($curl);
echo "Sahte kargo fırlatıldı! Kapıdan gelen cevap: " . $response . "\n";
?>