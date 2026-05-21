<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Hukuk Danışmanlık - Giriş</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); width: 350px; text-align: center; }
        h2 { color: #333; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .btn-giris { width: 100%; background-color: #2c3e50; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .btn-giris:hover { background-color: #34495e; }
        .extra-buttons { margin-top: 20px; display: flex; flex-direction: column; gap: 10px; }
        .btn-kayit { color: #2980b9; text-decoration: none; font-size: 14px; }
        
        /* Buton stilleri */
        .btn-avukat { background-color: #27ae60; color: white; padding: 8px; border-radius: 5px; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .btn-avukat:hover { background-color: #219150; }
        .btn-avukat-kayit { background-color: #f39c12; color: white; padding: 8px; border-radius: 5px; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .btn-avukat-kayit:hover { background-color: #d35400; }

        /* Uyarı Mesajları */
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 5px; font-size: 14px; }
        .alert-success { background-color: #d4edda; color: #155724; }
        .alert-danger { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Hukuk Danışmanlık</h2>
    
    <?php if(isset($_GET['durum']) && $_GET['durum']=="basarili"): ?>
        <div class="alert alert-success">Kayıt başarılı! Giriş yapabilirsiniz.</div>
    <?php endif; ?>

    <?php if(isset($_GET['durum']) && $_GET['durum']=="hata"): ?>
        <div class="alert alert-danger">Hata: E-posta veya şifre yanlış!</div>
    <?php endif; ?>

    <form action="islem.php" method="POST">
        <input type="email" name="mail" placeholder="E-posta Adresiniz" required>
        <input type="password" name="sifre" placeholder="Şifreniz" required>
        <button type="submit" name="giris_yap" class="btn-giris">Giriş Yap</button>
    </form>

    <div class="extra-buttons">
        <a href="kayit.php" class="btn-kayit">Henüz hesabınız yok mu? Kayıt Ol</a>
        <hr>
        <span>Avukat Paneli</span>
        <a href="avukat_giris.php" class="btn-avukat">Avukat Girişi</a>
        <a href="avukat_kayit.php" class="btn-avukat-kayit">Avukat Kayıt Ol</a>
    </div>
</div>

</body>
</html>