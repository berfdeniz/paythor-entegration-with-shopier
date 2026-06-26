<?php
session_start(); // Hafıza odasını burada da açıyoruz ki veriyi okuyabilelim

// Hafızada kaydettiğimiz link duruyor mu bakıyoruz, yoksa ana Shopier sayfasını yedek koyuyoruz
$butonaGidilecekLink = isset($_SESSION['shopier_donus_url']) ? $_SESSION['shopier_donus_url'] : 'https://www.shopier.com';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ödeme Başarısız</title>
    <style>
        body { 
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; 
            background-color: #f0f2f5; 
            display: flex; justify-content: center; align-items: center; 
            height: 100vh; margin: 0; 
            position: relative;
        }
        .top-logo { position: absolute; top: 40px; max-width: 180px; }
        .card { 
            background: #ffffff; padding: 40px; border-radius: 12px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.05); text-align: center; 
            max-width: 400px; width: 90%; 
        }
        .icon { 
            width: 64px; height: 64px; background-color: #fff1f0; color: #f5222d; 
            border: 1px solid #ffa39e; border-radius: 50%; 
            display: flex; justify-content: center; align-items: center; 
            font-size: 32px; font-weight: bold; margin: 0 auto 20px auto; 
        }
        h1 { font-size: 24px; color: #262626; margin-bottom: 12px; }
        p { color: #595959; margin-bottom: 30px; line-height: 1.5; font-size: 15px; }
        .btn { 
            display: inline-block; padding: 12px 24px; 
            background-color: #f5222d; color: white; 
            text-decoration: none; border-radius: 6px; 
            font-weight: 500; font-size: 16px; transition: background 0.3s; 
        }
        .btn:hover { background-color: #ff4d4f; }
        .footer { position: absolute; bottom: 20px; width: 100%; text-align: center; font-size: 14px; color: #595959; }
        .footer::before { content: ""; display: block; width: 250px; height: 1px; background-color: #e8e8e8; margin: 0 auto 15px auto; }
        .footer a { color: #1890ff; text-decoration: none; font-weight: 500; }
        .footer a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <img src="spp-logo.png" alt="SanalPOS PRO" class="top-logo">

    <div class="card">
        <div class="icon">✕</div>
        <h1>Ödeme Başarısız</h1>
        <p>İşleminiz gerçekleştirilemedi. Lütfen kart bilgilerinizi kontrol edip tekrar deneyiniz.</p>
        
        <a href="<?php echo $butonaGidilecekLink; ?>" class="btn">Tekrar Dene</a>
    </div>

    <div class="footer">
        &copy; Copyright <a href="#">EticSoft</a> | <a href="#">Sanal Pos PRO</a>
    </div>
</body>
</html>