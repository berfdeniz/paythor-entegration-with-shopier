<?php
session_start();

$paythorToken = getenv('PAYTHOR_TOKEN');
$baseUrl = getenv('APP_BASE_URL');

if (!$paythorToken || !$baseUrl) {
    http_response_code(500);
    exit("PAYTHOR_TOKEN veya APP_BASE_URL bulunamadı.");
}

$shopierDonusLinki = $_POST['return_url'] ?? 'https://www.shopier.com';
$_SESSION['shopier_donus_url'] = $shopierDonusLinki;

$postData = [
    "amount" => 100.00,
    "currency" => "TRY",
    "order_id" => "TEST-" . time(),
    "payer" => [
        "ip" => $_SERVER['REMOTE_ADDR']
    ],
    "customer" => [
        "first_name" => "Test",
        "last_name" => "User",
        "email" => "test@example.com",
        "phone" => "5551234567"
    ],
    "order" => [
        "shipping" => [
            "address" => [
                "line1" => "Example test address",
                "city" => "Istanbul",
                "state" => "Istanbul",
                "postal_code" => "34000",
                "country" => "TR"
            ]
        ]
    ],
    "return_url" => $baseUrl . "/success.php",
    "cancel_url" => $baseUrl . "/fail.php",
    "callback_url" => $baseUrl . "/paythor_callback.php"
];

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => 'https://api.paythor.com/payment/create',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode($postData),
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $paythorToken,
        'Content-Type: application/json'
    ],
]);

$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);

$link = "fail.php";

if (!$err) {
    $responseData = json_decode($response, true);

    if (isset($responseData['link'])) {
        $link = $responseData['link'];
    } elseif (isset($responseData['data']['link'])) {
        $link = $responseData['data']['link'];
    } elseif (isset($responseData['data']['payment_link'])) {
        $link = $responseData['data']['payment_link'];
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Güvenli Ödeme</title>
    <meta http-equiv="refresh" content="2;url=<?php echo htmlspecialchars($link); ?>">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #ffffff;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            height: 100vh; margin: 0;
        }
        .loader {
            border: 3px solid #f3f3f3; border-top: 3px solid #b3004b; border-radius: 50%;
            width: 40px; height: 40px; animation: spin 0.8s linear infinite; margin-bottom: 24px;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        h2 { font-weight: 700; color: #b3004b; margin: 0 0 12px 0; font-size: 22px; letter-spacing: -0.5px; }
        p { color: #666; font-size: 16px; margin: 0; font-weight: 400; }
    </style>
</head>
<body>
    <div class="loader"></div>
    <h2>Ödeme Sayfasına Yönlendiriliyorsunuz</h2>
    <p>Lütfen tarayıcınızı kapatmayın</p>
</body>
</html>