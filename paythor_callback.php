<?php

// Development amaçlı callback loglama.
// Production ortamında kişisel verileri loglamadan önce gerekli kontroller yapılmalıdır.

$rawVeri = file_get_contents('php://input');
$postVerisi = print_r($_POST, true);
$getVerisi = print_r($_GET, true);

$logMesaji = date('Y-m-d H:i:s') . " - PAYTHOR CALLBACK GELDİ:\n";
$logMesaji .= "--- HAM (RAW) VERİ ---\n" . $rawVeri . "\n";
$logMesaji .= "--- POST VERİSİ ---\n" . $postVerisi . "\n";
$logMesaji .= "--- GET VERİSİ (URL Parametreleri) ---\n" . $getVerisi . "\n";
$logMesaji .= "--------------------------------------------------\n\n";

file_put_contents('log.txt', $logMesaji, FILE_APPEND);

http_response_code(200);
echo "OK";
?>