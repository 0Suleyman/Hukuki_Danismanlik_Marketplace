<?php
session_start();
include 'baglan.php';


if (isset($_POST['kullanici_kaydet'])) {
    $ad    = $_POST['ad'];
    $soyad = $_POST['soyad'];
    $tel   = $_POST['tel'];
    $mail  = $_POST['mail'];
    $sifre = $_POST['sifre'];
    
   
    $yeni_id = "K" . uniqid(); 

    
    $sorgu = "CALL Kullanıcı_ekle(?, ?, ?, ?, ?, ?)";
    $hazirlik = mysqli_prepare($baglanti, $sorgu);
    mysqli_stmt_bind_param($hazirlik, "ssssss", $yeni_id, $ad, $soyad, $tel, $mail, $sifre);
    
    if (mysqli_stmt_execute($hazirlik)) {
        
        header("Location: giriş_ekranı.php?durum=basarili");
        exit(); 
    } else {
        die("Kayıt sırasında bir hata oluştu: " . mysqli_error($baglanti));
    }
}


if (isset($_POST['giris_yap'])) {
    $mail  = $_POST['mail'];
    $sifre = $_POST['sifre'];

    $sorgu = "SELECT * FROM kullanicilar WHERE kullanici_mail = ? AND kullanici_sifre = ?";
    $hazirlik = mysqli_prepare($baglanti, $sorgu);
    
    if ($hazirlik) {
        mysqli_stmt_bind_param($hazirlik, "ss", $mail, $sifre);
        mysqli_stmt_execute($hazirlik);
        $sonuc = mysqli_stmt_get_result($hazirlik);

        if ($sonuc && mysqli_num_rows($sonuc) > 0) {
            $kullanici = mysqli_fetch_assoc($sonuc);
            $_SESSION['kullanici_id'] = $kullanici['kullanici_id'];
            $_SESSION['kullanici_ad'] = $kullanici['kullanici_ad'];
            $_SESSION['rol'] = 'kullanici';

            header("Location: anasayfa.php");
            exit();
        } else {
            header("Location: giriş_ekranı.php?durum=hata");
            exit();
        }
    }
}


if (isset($_POST['avukat_giris_yap'])) {
    $baro_no = $_POST['baro_no'];
    $sifre   = $_POST['sifre'];

    $sorgu = "SELECT * FROM avukatlar WHERE avukat_baro_no = ? AND avukat_sifre = ?";
    $hazirlik = mysqli_prepare($baglanti, $sorgu);
    
    if ($hazirlik) {
        mysqli_stmt_bind_param($hazirlik, "ss", $baro_no, $sifre);
        mysqli_stmt_execute($hazirlik);
        $sonuc = mysqli_stmt_get_result($hazirlik);

        if ($sonuc && mysqli_num_rows($sonuc) > 0) {
            $avukat = mysqli_fetch_assoc($sonuc);
            $_SESSION['avukat_id'] = $avukat['avukat_id'];
            $_SESSION['avukat_ad'] = $avukat['avukat_ad'];
            $_SESSION['rol'] = 'avukat';

            header("Location: anasayfa.php");
            exit();
        } else {
            header("Location: avukat_giris.php?durum=hata");
            exit();
        }
    }
}
?>