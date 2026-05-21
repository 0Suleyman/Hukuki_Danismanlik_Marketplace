<?php
session_start();


if (!isset($_SESSION['avukat_id']) || $_SESSION['rol'] !== 'avukat') {
    header("Location: avukat_giris.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Avukat Paneli - Hukuk Danışmanlık</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; margin: 0; }
        .navbar { background-color: #27ae60; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .container { padding: 40px; text-align: center; }
        .welcome-box { background: white; padding: 50px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); display: inline-block; }
        .btn-cikis { background-color: #c0392b; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>Avukat Yönetim Paneli</h2>
        <div>
            <span>Hoş geldiniz, <strong><?php echo $_SESSION['avukat_ad']; ?></strong></span>
            <a href="cikis.php" class="btn-cikis" style="margin-left:20px;">Çıkış Yap</a>
        </div>
    </div>

    <div class="container">
        <div class="welcome-box">
            <h1>Sisteme Başarıyla Giriş Yaptınız!</h1>
            <p>Buradan randevularınızı yönetebilir ve profil bilgilerinizi düzenleyebilirsiniz.</p>
            <hr style="margin: 20px 0;">
            <p><strong>Yakında Gelecek Özellikler:</strong> Mesajlar, Dava Takibi, Takvim.</p>
        </div>
    </div>

</body>
</html>