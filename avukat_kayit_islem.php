<?php
include 'baglan.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    $ad = mysqli_real_escape_string($baglanti, $_POST['ad']);
    $soyad = mysqli_real_escape_string($baglanti, $_POST['soyad']);
    $mail = mysqli_real_escape_string($baglanti, $_POST['mail']);
    $sifre = mysqli_real_escape_string($baglanti, $_POST['sifre']);
    $tel = mysqli_real_escape_string($baglanti, $_POST['tel']);
    $baro_no = mysqli_real_escape_string($baglanti, $_POST['baro_no']);
    $sehir = mysqli_real_escape_string($baglanti, $_POST['sehir']);
    $alan = mysqli_real_escape_string($baglanti, $_POST['alan']);
    $iban = mysqli_real_escape_string($baglanti, $_POST['iban']);

    $kontrol = mysqli_query($baglanti, "SELECT * FROM avukatlar WHERE avukat_mail = '$mail'");
    
    if (mysqli_num_rows($kontrol) > 0) {
        echo "<script>alert('Bu e-posta adresi zaten kayıtlı!'); window.location.href='avukat_kayit.php';</script>";
    } else {
       
$ekle = "INSERT INTO avukatlar (avukat_ad, avukat_soyad, avukat_tel, avukat_mail, avukat_baro_no, avukat_alani, avukat_sifre, avukat_sehir, avukat_iban) 
         VALUES ('$ad', '$soyad', '$tel', '$mail', '$baro_no', '$alan', '$sifre', '$sehir', '$iban')";

        if (mysqli_query($baglanti, $ekle)) {
            echo "<script>alert('Kaydınız başarıyla tamamlandı! Giriş yapabilirsiniz.'); window.location.href='giriş_ekranı.php';</script>";
        } else {
            echo "Hata: " . mysqli_error($baglanti);
        }
    }
}
?>