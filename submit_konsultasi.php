<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $nik = trim($_POST['nik']);
    $no_hp = trim($_POST['no_hp']);
    $email = trim($_POST['email'] ?? '');
    $alamat = trim($_POST['alamat']);
    $jenis_kasus = trim($_POST['jenis_kasus']);
    $detail_kasus = trim($_POST['detail_kasus']);
    
    $stmt = $pdo->prepare("INSERT INTO konsultasi 
        (nama_lengkap, nik, no_hp, email, alamat, jenis_kasus, detail_kasus, status) 
        VALUES (:nama, :nik, :hp, :email, :alamat, :jenis, :detail, 'baru')");
    
    $stmt->execute([
        'nama' => $nama_lengkap,
        'nik' => $nik,
        'hp' => $no_hp,
        'email' => $email,
        'alamat' => $alamat,
        'jenis' => $jenis_kasus,
        'detail' => $detail_kasus
    ]);
    
    $konsultasi_id = $pdo->lastInsertId();
    
    // Kirim notifikasi ke WhatsApp Admin
    $pesan_wa = urlencode("🔔 *KONSULTASI BARU - PTUN SURABAYA*\n\n"
        . "ID: #$konsultasi_id\n"
        . "Nama: $nama_lengkap\n"
        . "NIK: $nik\n"
        . "HP: $no_hp\n"
        . "Jenis Kasus: $jenis_kasus\n\n"
        . "Detail: $detail_kasus");
    
    $wa_admin = "6285187269417";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terima Kasih - Konsultasi Hukum PTUN</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="success-page">
    <div class="success-box fade-in">
        <div class="icon-success">
            <i class="fas fa-check"></i>
        </div>
        <h2>Terima Kasih!</h2>
        <p>Formulir konsultasi Anda telah berhasil dikirim.</p>
        <p>ID Konsultasi: <strong>#<?php echo $konsultasi_id; ?></strong></p>
        <p>Tim kami akan segera menghubungi Anda melalui WhatsApp.</p>
        <br>
        <a href="https://wa.me/<?php echo $wa_admin; ?>?text=<?php echo $pesan_wa; ?>" 
           target="_blank" class="btn-whatsapp" style="display: inline-flex;">
            <i class="fab fa-whatsapp"></i> Konfirmasi via WhatsApp
        </a>
        <br><br>
        <a href="index.php" class="btn-primary" style="display: inline-flex; text-decoration: none;">
            <i class="fas fa-home"></i> Kembali ke Beranda
        </a>
    </div>
</div>
</body>
</html>