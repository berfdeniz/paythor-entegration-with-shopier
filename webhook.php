<?php

$gelenVeri = file_get_contents('php://input');
$siparisBilgileri = json_decode($gelenVeri, true);

if (!$siparisBilgileri) {
    http_response_code(400);
    exit("Veri gelmedi.");
}

$siparisNo = $siparisBilgileri['order_id'];
$tutar = $siparisBilgileri['total'];
$musteriAd = $siparisBilgileri['customer']['first_name'];
$musteriEmail = $siparisBilgileri['customer']['email'];
$musteriTelefon = $siparisBilgileri['customer']['phone'];

$paythorToken = getenv('PAYTHOR_TOKEN');

if (!$paythorToken) {
    http_response_code(500);
    exit("PAYTHOR_TOKEN bulunamadı.");
}

$payload = [
    "payment" => [
        "amount" => $tutar,
        "currency" => "TRY",
        "buyer_fee" => "0",
        "method" => "creditcard",
        "merchant_reference" => $siparisNo
    ],
    "payer" => [
        "first_name" => $musteriAd,
        "last_name" => "Müşteri",
        "email" => $musteriEmail,
        "phone" => $musteriTelefon,
        "address" => [
            "line_1" => "Test Adresi",
            "city" => "Antalya",
            "state" => "Antalya",
            "postal_code" => "07000",
            "country" => "TR"
        ],
        "ip" => "127.0.0.1"
    ],
    "order" => [
        "cart" => [
            [
                "id" => "PRD-1",
                "name" => "Shopier Siparişi",
                "type" => "product",
                "price" => $tutar,
                "quantity" => 1
            ]
        ],
        "shipping" => [
            "first_name" => $musteriAd,
            "last_name" => "Müşteri",
            "phone" => $musteriTelefon,
            "email" => $musteriEmail,
            "address" => [
                "line_1" => "Test Adresi",
                "city" => "Antalya",
                "state" => "Antalya",
                "postal_code" => "07000",
                "country" => "TR"
            ]
        ],
        "invoice" => [
            "id" => $siparisNo,
            "first_name" => $musteriAd,
            "last_name" => "Müşteri",
            "price" => $tutar,
            "quantity" => 1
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
        'Authorization: Bearer ' . $paythorToken
    ],
]);

$paythorCevap = curl_exec($curl);

curl_close($curl);

$paythorVerisi = json_decode($paythorCevap, true);

if (isset($paythorVerisi['status']) && $paythorVerisi['status'] === 'success') {
    $link = $paythorVerisi['data']['payment_link'];
    $logMesaji = date('Y-m-d H:i:s') . " - PAYTHOR LINKI ÜRETİLDİ: " . $link . "\n\n";
} else {
    $logMesaji = date('Y-m-d H:i:s') . " - PAYTHOR HATA VERDİ: " . $paythorCevap . "\n\n";
}

file_put_contents('log.txt', $logMesaji, FILE_APPEND);

http_response_code(200);
echo "Sipariş işlendi ve Paythor'a iletildi!";
?>