<?php
session_start();
include 'baglan.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gorusme_tetikle'])) {
    ob_clean();
    header('Content-Type: application/json');

    $av_id = mysqli_real_escape_string($baglanti, $_POST['avukat_id']);

    $ekle = mysqli_query($baglanti, "INSERT INTO gorusmeler (avukat_id) VALUES ('$av_id')");

    if ($ekle) {
        $fonksiyon_sorgu = mysqli_query($baglanti, "SELECT Avukat_Görüşme_Sayisi('$av_id') AS toplam_gorusme");
        $sonuc = mysqli_fetch_assoc($fonksiyon_sorgu);

        echo json_encode([
            'success' => true,
            'yeni_sayi' => $sonuc['toplam_gorusme']
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => mysqli_error($baglanti)
        ]);
    }
    exit();
}

if (!isset($_SESSION['kullanici_id']) && !isset($_SESSION['avukat_id'])) {
    header("Location: giriş_ekranı.php");
    exit();
}

if (isset($_GET['id'])) {
    $avukat_id = mysqli_real_escape_string($baglanti, $_GET['id']);
    $sorgu = mysqli_query($baglanti, "SELECT * FROM avukatlar WHERE avukat_id = '$avukat_id'");
    
    if ($sorgu) {
        $avukat = mysqli_fetch_assoc($sorgu);
    }

    if (!$avukat) {
        echo "Avukat bulunamadı. Veritabanında bu ID'ye sahip bir kayıt olmayabilir.";
        exit();
    }
} else {
    header("Location: anasayfa.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($avukat['avukat_ad']); ?> - Profil Detayı</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-attachment: fixed;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .profil-container {
            background: rgba(255, 255, 255, 0.95);
            color: #333;
            width: 100%;
            max-width: 500px;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
            text-align: center;
        }

        .profil-header i { font-size: 60px; color: #27ae60; margin-bottom: 15px; display: block; }
        .profil-header h1 { margin: 10px 0; color: #2c3e50; font-size: 24px; }
        
        .info-box {
            text-align: left;
            margin: 20px 0;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 12px;
            border: 1px solid #eee;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 5px;
            border-bottom: 1px solid #eee;
        }

        .info-item:last-child { border-bottom: none; }
        .label { font-weight: bold; color: #27ae60; font-size: 13px; }
        .value { color: #444; font-size: 13px; text-align: right; }

        .btn-iletisim {
            display: block;
            background-color: #27ae60;
            color: white;
            padding: 12px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
            width: 100%;
            text-align: center;
            margin-top: 10px;
            cursor: pointer;
        }

        .btn-iletisim:hover { background-color: #2ecc71; }

        .btn-geri { 
            color: #7f8c8d; 
            text-decoration: none; 
            display: inline-block; 
            margin-top: 15px; 
            font-size: 13px; 
        }

        .iban-wrapper {
            background: #f1f8f3;
            padding: 12px;
            border-radius: 8px;
            margin-top: 10px;
            border-left: 4px solid #27ae60;
            text-align: left;
        }
        .iban-text { 
            font-family: monospace; 
            color: #2c3e50; 
            font-size: 12px; 
            display: block; 
            margin-top: 5px;
            word-break: break-all;
        }
    </style>
</head>
<body>

    <div class="profil-container">
        <div class="profil-header">
            <i class="fa-solid fa-circle-user"></i>
            <h1><?php echo htmlspecialchars($avukat['avukat_ad'] . " " . $avukat['avukat_soyad']); ?></h1>
            <span style="background: #27ae60; color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px;">
                <?php echo htmlspecialchars($avukat['avukat_alani']); ?>
            </span>
        </div>

        <div class="info-box">
            <div class="info-item">
                <span class="label">Baro No</span>
                <span class="value"><?php echo htmlspecialchars($avukat['avukat_baro_no']); ?></span>
            </div>
            <div class="info-item">
                <span class="label">Şehir</span>
                <span class="value"><?php echo htmlspecialchars($avukat['avukat_sehir']); ?></span>
            </div>
            <div class="info-item">
                <span class="label">E-Posta</span>
                <span class="value"><?php echo htmlspecialchars($avukat['avukat_mail']); ?></span>
            </div>
            
            <div class="iban-wrapper">
                <span class="label"><i class="fa-solid fa-credit-card"></i> IBAN Bilgisi</span>
                <span class="iban-text">
                    <?php echo !empty($avukat['avukat_iban']) ? htmlspecialchars($avukat['avukat_iban']) : 'Eklenmemiş'; ?>
                </span>
            </div>
        </div>

        <a href="#" id="btnEpostaGonder" data-id="<?php echo $avukat_id; ?>" data-mail="<?php echo htmlspecialchars($avukat['avukat_mail']); ?>" class="btn-iletisim">
            E-Posta Gönder
        </a>

        <a href="anasayfa.php" class="btn-geri">
            <i class="fa-solid fa-chevron-left"></i> Geri Dön
        </a>
    </div>

    <script>
    document.getElementById('btnEpostaGonder').addEventListener('click', function(e) {
        e.preventDefault();
        
        var avukatId = this.getAttribute('data-id');
        var mailAdresi = this.getAttribute('data-mail');

        var veriFormu = new FormData();
        veriFormu.append('gorusme_tetikle', '1');
        veriFormu.append('avukat_id', avukatId);

        fetch(window.location.href, {
            method: 'POST',
            body: veriFormu
        })
        .then(response => response.json())
        .then(data => {
            if(!data.success) {
                console.error("Veritabanı Hatası:", data.error);
            }
            window.location.href = "mailto:" + mailAdresi;
        })
        .catch(error => {
            console.error('İstek Hatası:', error);
            window.location.href = "mailto:" + mailAdresi;
        });
    });
    </script>
</body>
</html>