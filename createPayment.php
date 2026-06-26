<?php

$token = getenv('PAYTHOR_TOKEN');

if (!$token) {
    http_response_code(500);
    exit("PAYTHOR_TOKEN bulunamadı.");
}

$payload = [
    "payment" => [
        "amount" => "100.00",
        "currency" => "TRY",
        "buyer_fee" => "0",
        "method" => "creditcard",
        "merchant_reference" => "ORDER-123"
    ],
    "payer" => [
        "first_name" => "John",
        "last_name" => "Doe",
        "email" => "john.doe@example.com",
        "phone" => "5000000000",
        "address" => [
            "line_1" => "123 Main St",
            "city" => "Istanbul",
            "state" => "Istanbul",
            "postal_code" => "07050",
            "country" => "TR"
        ],
        "ip" => "127.0.0.1"
    ],
    "order" => [
        "cart" => [
            [
                "id" => "PRD-123",
                "name" => "Product Name",
                "type" => "product",
                "price" => "100.00",
                "quantity" => 1
            ]
        ],
        "invoice" => [
            "id" => "INV-123",
            "first_name" => "John",
            "last_name" => "Doe",
            "price" => "100.00",
            "quantity" => 1
        ],
        "shipping" => [
            "first_name" => "John",
            "last_name" => "Doe",
            "address" => [
                "line_1" => "123 Main St",
                "city" => "Istanbul",
                "state" => "Istanbul",
                "postal_code" => "07050",
                "country" => "TR"
            ]
        ]
    ]
];

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => 'https://api.paythor.com/payment/create',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token
    ],
]);

$response = json_decode(curl_exec($curl), true);

curl_close($curl);

if (isset($response['status']) && $response['status'] === 'success') {
    echo "Payment created successfully!\n";
    echo "Payment Link: " . $response['data']['payment_link'] . "\n";
    echo "Payment Token: " . $response['data']['payment_token'] . "\n";
} else {
    echo "Error: " . ($response['message'] ?? 'Unknown error') . "\n";
}