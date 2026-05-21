<?php
session_start();
include 'baglan.php'; 


if (!isset($_SESSION['kullanici_id']) && !isset($_SESSION['avukat_id'])) {
    header("Location: giriş_ekranı.php");
    exit();
}


$sehir_filtre = isset($_GET['sehir']) ? $_GET['sehir'] : '';
$alan_filtre = isset($_GET['alan']) ? $_GET['alan'] : '';


$sql = "SELECT * FROM avukatlar WHERE 1=1";

if (!empty($sehir_filtre)) {
    $sql .= " AND avukat_sehir = '$sehir_filtre'";
}
if (!empty($alan_filtre)) {
    $sql .= " AND avukat_alani = '$alan_filtre'";
}

$sorgu = mysqli_query($baglanti, $sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Anasayfa - Hukuk Danışmanlık</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            overflow-y: auto;
        }

        header {
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(0, 0, 0, 0.5);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo { font-size: 24px; font-weight: bold; letter-spacing: 1px; }
        .user-info { display: flex; align-items: center; gap: 15px; }
        .btn-cikis { background-color: #e74c3c; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; transition: 0.3s; }
        .btn-cikis:hover { background-color: #c0392b; }

        .hero {
            height: 75vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .hero h1 { font-size: 48px; margin-bottom: 30px; text-shadow: 2px 2px 10px rgba(0,0,0,0.7); }

        
        .search-container {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            padding: 25px;
            border-radius: 15px;
            display: flex;
            gap: 15px;
            width: 95%;
            max-width: 1100px;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .search-container select { 
            flex: 2; 
            padding: 15px; 
            border: none; 
            border-radius: 8px; 
            font-size: 16px; 
            background-color: white; 
            color: #333; 
            cursor: pointer;
        }

        .btn-ara { 
            flex: 1; 
            background-color: #27ae60; 
            color: white; 
            padding: 15px; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            font-size: 18px; 
            font-weight: bold; 
            transition: 0.3s;
        }
        .btn-ara:hover { background-color: #2ecc71; transform: translateY(-2px); }

       
        .avukatlar-section { padding: 50px 40px; background: rgba(0, 0, 0, 0.3); }
        .section-title { text-align: center; font-size: 32px; margin-bottom: 40px; text-transform: uppercase; letter-spacing: 2px; }
        .avukat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; max-width: 1200px; margin: 0 auto; }

        .avukat-card {
            background: rgba(255, 255, 255, 0.95);
            color: #333;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            cursor: pointer;
        }
        .avukat-card:hover { transform: translateY(-10px); box-shadow: 0 10px 25px rgba(39, 174, 96, 0.4); }
        .avukat-card i.main-icon { font-size: 50px; color: #27ae60; margin-bottom: 15px; display: block; }
        .avukat-card h3 { margin-bottom: 10px; color: #2c3e50; font-size: 20px; }
        .avukat-card p { color: #555; font-size: 14px; margin-bottom: 8px; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .avukat-card .alan-label { background: #27ae60; color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; display: inline-block; margin-top: 10px; }
        
        .no-result { text-align: center; width: 100%; font-size: 20px; color: #ffeb3b; padding: 40px; }
    </style>
</head>
<body>

    <header>
        <div class="logo">HUKUKİ DANIŞMANLIK</div>
        <div class="user-info">
            <span><i class="fa-solid fa-user"></i> Hoş geldin, 
                <strong><?php echo isset($_SESSION['kullanici_ad']) ? $_SESSION['kullanici_ad'] : $_SESSION['avukat_ad']; ?></strong>
            </span>
            <a href="cikis.php" class="btn-cikis">Çıkış Yap</a>
        </div>
    </header>

    <div class="hero">
        <h1>Adalete Ulaşmak Bir Tık Uzağınızda</h1>
        
        <form action="anasayfa.php#sonuclar" method="GET" class="search-container">
            <select name="sehir">
                <option value="">Tüm Şehirler</option>
                <option value="İstanbul" <?php if($sehir_filtre == 'İstanbul') echo 'selected'; ?>>İstanbul</option>
                <option value="Ankara" <?php if($sehir_filtre == 'Ankara') echo 'selected'; ?>>Ankara</option>
                <option value="İzmir" <?php if($sehir_filtre == 'İzmir') echo 'selected'; ?>>İzmir</option>
                <option value="Zonguldak" <?php if($sehir_filtre == 'Zonguldak') echo 'selected'; ?>>Zonguldak</option>
                </select>
            
            <select name="alan">
                <option value="">Tüm Alanlar</option>
                <option value="Ceza Hukuku" <?php if($alan_filtre == 'Ceza Hukuku') echo 'selected'; ?>>Ceza Hukuku</option>
                <option value="Aile Hukuku" <?php if($alan_filtre == 'Aile Hukuku') echo 'selected'; ?>>Aile Hukuku</option>
                <option value="İş Hukuku" <?php if($alan_filtre == 'İş Hukuku') echo 'selected'; ?>>İş Hukuku</option>
                <option value="Ticaret Hukuku" <?php if($alan_filtre == 'Ticaret Hukuku') echo 'selected'; ?>>Ticaret Hukuku</option>
            </select>

            <button type="submit" class="btn-ara">
                <i class="fa-solid fa-magnifying-glass"></i> Avukat Bul
            </button>
        </form>
    </div>

    <div id="sonuclar" class="avukatlar-section">
        <h2 class="section-title">
            <?php echo (!empty($sehir_filtre) || !empty($alan_filtre)) ? "Arama Sonuçları" : "Uzman Avukatlarımız"; ?>
        </h2>
        
        <div class="avukat-grid">
            <?php
            if (mysqli_num_rows($sorgu) > 0) {
                while($avukat = mysqli_fetch_assoc($sorgu)) {
            ?>
                <a href="avukat_detay.php?id=<?php echo $avukat['avukat_id']; ?>" style="text-decoration: none; color: inherit;">
                    <div class="avukat-card">
                        <i class="fa-solid fa-user-tie main-icon"></i>
                        <h3><?php echo $avukat['avukat_ad'] . " " . $avukat['avukat_soyad']; ?></h3>
                        <p><i class="fa-solid fa-id-card"></i> Baro No: <?php echo $avukat['avukat_baro_no']; ?></p>
                        <p><i class="fa-solid fa-location-dot"></i> Şehir: <?php echo $avukat['avukat_sehir']; ?></p>
                        <span class="alan-label"><?php echo $avukat['avukat_alani']; ?></span>
                    </div>
                </a>
            <?php 
                } 
            } else {
                echo "<div class='no-result'>Aradığınız kriterlere uygun avukat bulunamadı.</div>";
            }
            ?>
        </div>
    </div>

</body>
</html>