<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Avukat Giriş Paneli</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); width: 350px; text-align: center; border-top: 5px solid #27ae60; }
        h2 { color: #27ae60; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .btn-avukat-giris { width: 100%; background-color: #27ae60; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .btn-avukat-giris:hover { background-color: #219150; }
        .back-link { display: block; margin-top: 15px; color: #7f8c8d; text-decoration: none; font-size: 14px; }
        .alert { background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 15px; border-radius: 5px; font-size: 14px; }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Avukat Giriş Paneli</h2>
    <p style="color: #666; font-size: 14px;">Baro numaranız ile sisteme erişebilirsiniz.</p>

    <?php if(isset($_GET['durum']) && $_GET['durum']=="hata"): ?>
        <div class="alert">Baro No veya Şifre Hatalı!</div>
    <?php endif; ?>

    <form action="islem.php" method="POST">
        <input type="text" name="baro_no" placeholder="Baro Numaranız" required>
        <input type="password" name="sifre" placeholder="Sistem Şifreniz" required>
        <button type="submit" name="avukat_giris_yap" class="btn-avukat-giris">Giriş Yap</button>
    </form>

    <a href="giriş_ekranı.php" class="back-link">← Kullanıcı Girişine Dön</a>
</div>

</body>
</html>