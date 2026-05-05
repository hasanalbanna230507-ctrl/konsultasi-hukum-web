<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ../login.php');
    exit;
}

require_once '../config/database.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM konsultasi WHERE id = :id");
$stmt->execute(['id' => $id]);
$konsultasi = $stmt->fetch();

if (!$konsultasi) {
    header('Location: dashboard.php');
    exit;
}

$status_list = [
    'baru' => 'Baru',
    'diproses' => 'Sedang Diproses',
    'fase_1' => 'Fase 1 - Pendaftaran & Identifikasi',
    'fase_2' => 'Fase 2 - Verifikasi Data',
    'fase_3' => 'Fase 3 - Konsultasi Awal',
    'fase_4' => 'Fase 4 - Analisis Legal',
    'fase_5' => 'Fase 5 - Penyusunan Strategi',
    'fase_6' => 'Fase 6 - Penyiapan Dokumen',
    'fase_7' => 'Fase 7 - Pengajuan ke PTUN',
    'fase_8' => 'Fase 8 - Persidangan',
    'fase_9' => 'Fase 9 - Eksekusi Putusan',
    'fase_10' => 'Fase 10 - Evaluasi & Penutup',
    'selesai' => 'Selesai'
];

$nomor_fase = ['fase_1','fase_2','fase_3','fase_4','fase_5','fase_6','fase_7','fase_8','fase_9','fase_10'];
$current_fase = array_search($konsultasi['status'], $nomor_fase);
if ($current_fase === false) $current_fase = -1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Konsultasi #<?php echo $konsultasi['id']; ?> - PTUN</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="admin-page">

<div class="admin-header">
    <div class="container">
        <h2><i class="fas fa-gavel"></i> Dashboard Admin PTUN</h2>
        <div class="admin-info">
            <span><i class="fas fa-user-circle"></i> <?php echo $_SESSION['admin_username']; ?></span>
            <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</div>

<div class="admin-content">
    <div class="container">
        <a href="dashboard.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>

        <div class="detail-container">
            <div class="detail-header">
                <h2><i class="fas fa-file-alt"></i> Detail Konsultasi #<?php echo $konsultasi['id']; ?></h2>
                <p style="opacity:0.8; margin-top:5px;">
                    <i class="fas fa-clock"></i> <?php echo date('d/m/Y H:i', strtotime($konsultasi['tanggal_daftar'])); ?>
                </p>
            </div>
            <div class="detail-body">
                <div class="detail-row">
                    <span class="detail-label"><i class="fas fa-user"></i> Nama Lengkap</span>
                    <span class="detail-value"><?php echo htmlspecialchars($konsultasi['nama_lengkap']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><i class="fas fa-id-card"></i> NIK</span>
                    <span class="detail-value"><?php echo htmlspecialchars($konsultasi['nik']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><i class="fas fa-phone"></i> No. HP</span>
                    <span class="detail-value"><?php echo htmlspecialchars($konsultasi['no_hp']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><i class="fas fa-envelope"></i> Email</span>
                    <span class="detail-value"><?php echo htmlspecialchars($konsultasi['email'] ?: '-'); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><i class="fas fa-map-marker-alt"></i> Alamat</span>
                    <span class="detail-value"><?php echo nl2br(htmlspecialchars($konsultasi['alamat'])); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><i class="fas fa-balance-scale"></i> Jenis Kasus</span>
                    <span class="detail-value"><?php echo htmlspecialchars($konsultasi['jenis_kasus']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><i class="fas fa-file-alt"></i> Detail Kasus</span>
                    <span class="detail-value"><?php echo nl2br(htmlspecialchars($konsultasi['detail_kasus'])); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><i class="fas fa-tag"></i> Status</span>
                    <span class="detail-value">
                        <span class="status-badge <?php echo $konsultasi['status'] === 'baru' ? 'status-baru' : ($konsultasi['status'] === 'selesai' ? 'status-selesai' : 'status-diproses'); ?>">
                            <?php echo ucfirst(str_replace('_', ' ', $konsultasi['status'])); ?>
                        </span>
                    </span>
                </div>

                <!-- Fase Tracker -->
                <div class="fase-tracker">
                    <h3><i class="fas fa-tasks"></i> Progress Fase Konsultasi</h3>
                    <div class="fase-progress">
                        <?php foreach ($nomor_fase as $i => $fase): 
                            $faseNum = $i + 1;
                            $cls = '';
                            if ($i < $current_fase) $cls = 'done';
                            elseif ($i === $current_fase) $cls = 'active';
                        ?>
                            <div class="fase-step <?php echo $cls; ?>" title="<?php echo $status_list[$fase]; ?>">
                                <?php echo $faseNum; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Update Fase -->
                    <form class="fase-update-form" action="update_fase.php" method="POST">
                        <input type="hidden" name="konsultasi_id" value="<?php echo $konsultasi['id']; ?>">
                        <label><strong>Update Fase:</strong></label>
                        <select name="status">
                            <?php foreach ($status_list as $key => $label): ?>
                                <option value="<?php echo $key; ?>" <?php echo $konsultasi['status'] === $key ? 'selected' : ''; ?>>
                                    <?php echo $label; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <label><strong>Catatan Admin:</strong></label>
                        <textarea name="catatan" rows="3" placeholder="Tambahkan catatan..."><?php echo htmlspecialchars($konsultasi['catatan_admin'] ?? ''); ?></textarea>
                        <button type="submit" class="btn-update">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>

                <!-- Kirim WhatsApp -->
                <div style="margin-top: 25px; padding-top: 25px; border-top: 2px solid #f0f0f0;">
                    <h3><i class="fab fa-whatsapp" style="color: #25D366;"></i> Kirim Pesan WhatsApp</h3>
                    <div class="fase-update-form">
                        <textarea id="waMessage" rows="4" placeholder="Tulis pesan untuk klien..."><?php echo "Halo " . htmlspecialchars($konsultasi['nama_lengkap']) . ",\n\nTerima kasih telah menghubungi Konsultasi Hukum PTUN Cabang Surabaya.\n\nStatus konsultasi Anda saat ini: " . ucfirst(str_replace('_', ' ', $konsultasi['status'])); ?></textarea>
                        <a id="waLink" href="#" target="_blank" class="btn-whatsapp" style="display: inline-flex; margin-top: 10px; text-decoration: none;">
                            <i class="fab fa-whatsapp"></i> Kirim via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('waLink').addEventListener('click', function(e) {
    e.preventDefault();
    var msg = document.getElementById('waMessage').value;
    var nohp = '<?php echo $konsultasi['no_hp']; ?>';
    nohp = nohp.replace(/^0/, '62');
    var url = 'https://wa.me/' + nohp + '?text=' + encodeURIComponent(msg);
    window.open(url, '_blank');
});
</script>

</body>
</html>