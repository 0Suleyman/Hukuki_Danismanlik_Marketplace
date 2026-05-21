<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Avukat Kayıt Paneli</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px;
        }
        .kayit-container {
            background: white; padding: 30px; border-radius: 15px; width: 100%; max-width: 500px; box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        }
        h2 { text-align: center; color: #2c3e50; margin-bottom: 20px; }
        .input-group { margin-bottom: 15px; }
        .input-group label { display: block; margin-bottom: 5px; color: #666; font-size: 14px; }
        .input-group input, .input-group select {
            width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 15px;
        }
        .btn-kayit {
            width: 100%; background: #27ae60; color: white; padding: 12px; border: none; border-radius: 5px;
            font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s;
        }
        .btn-kayit:hover { background: #2ecc71; }
        .link { text-align: center; margin-top: 15px; display: block; color: #3498db; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="kayit-container">
    <h2>Avukat Kayıt Formu</h2>
    <form action="avukat_kayit_islem.php" method="POST">
        <div class="input-group">
            <label>Adınız</label>
            <input type="text" name="ad" required placeholder="Örn: Süleyman">
        </div>
        <div class="input-group">
            <label>Soyadınız</label>
            <input type="text" name="soyad" required placeholder="Örn: Yılmaz">
        </div>
        <div class="input-group">
            <label>E-Posta Adresiniz</label>
            <input type="email" name="mail" required placeholder="isminiz@mail.com">
        </div>
        <div class="input-group">
            <label>Şifre</label>
            <input type="password" name="sifre" required placeholder="********">
        </div>
        <div class="input-group">
            <label>Telefon</label>
            <input type="text" name="tel" required placeholder="05XX XXX XX XX">
        </div>
        <div class="input-group">
            <label>Baro Sicil No</label>
            <input type="text" name="baro_no" required placeholder="Örn: 12345">
        </div>
        <div class="input-group">
            <label>Şehir</label>
            <select name="sehir" required>
                <option value="İstanbul">İstanbul</option>
                <option value="Ankara">Ankara</option>
                <option value="Zonguldak">Zonguldak</option>
                </select>
        </div>
        <div class="input-group">
            <label>Uzmanlık Alanı</label>
            <select name="alan" required>
                <option value="Ceza Hukuku">Ceza Hukuku</option>
                <option value="Aile Hukuku">Aile Hukuku</option>
                <option value="İş Hukuku">İş Hukuku</option>
            </select>
        </div>
        <div class="input-group">
            <label>IBAN Adresi</label>
            <input type="text" name="iban" required placeholder="TR00 0000 0000...">
        </div>
        <button type="submit" class="btn-kayit">Kayıt Ol ve Sisteme Gir</button>
        <a href="giriş_ekranı.php" class="link">Zaten hesabım var, Giriş Yap</a>
    </form>
</div>

</body>
</html>