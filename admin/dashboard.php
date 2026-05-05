<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ../login.php');
    exit;
}

require_once '../config/database.php';

// Ambil statistik
$total = $pdo->query("SELECT COUNT(*) FROM konsultasi")->fetchColumn();
$baru = $pdo->query("SELECT COUNT(*) FROM konsultasi WHERE status = 'baru'")->fetchColumn();
$diproses = $pdo->query("SELECT COUNT(*) FROM konsultasi WHERE status != 'baru' AND status != 'selesai'")->fetchColumn();
$selesai = $pdo->query("SELECT COUNT(*) FROM konsultasi WHERE status = 'selesai'")->fetchColumn();

// Ambil semua konsultasi
$search = $_GET['search'] ?? '';
if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM konsultasi WHERE nama_lengkap LIKE :search OR nik LIKE :search OR jenis_kasus LIKE :search ORDER BY tanggal_daftar DESC");
    $stmt->execute(['search' => "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM konsultasi ORDER BY tanggal_daftar DESC");
}
$konsultasi_list = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Konsultasi Hukum PTUN</title>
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
        <!-- Statistik -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-clipboard-list"></i>
                <h3><?php echo $total; ?></h3>
                <p>Total Konsultasi</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-clock"></i>
                <h3><?php echo $baru; ?></h3>
                <p>Menunggu Proses</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-spinner"></i>
                <h3><?php echo $diproses; ?></h3>
                <p>Sedang Diproses</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-check-circle"></i>
                <h3><?php echo $selesai; ?></h3>
                <p>Selesai</p>
            </div>
        </div>

        <!-- Tabel -->
        <div class="admin-table-container">
            <div class="admin-table-header">
                <h3><i class="fas fa-list"></i> Daftar Konsultasi</h3>
                <form class="search-box" method="GET">
                    <input type="text" name="search" placeholder="Cari nama, NIK, atau jenis kasus..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>No. HP</th>
                        <th>Jenis Kasus</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($konsultasi_list)): ?>
                        <tr><td colspan="8" style="text-align:center; padding:40px; color:var(--gray);">
                            <i class="fas fa-inbox" style="font-size:2rem;"></i><br>Belum ada data konsultasi
                        </td></tr>
                    <?php else: ?>
                        <?php foreach ($konsultasi_list as $k): ?>
                        <tr>
                            <td><strong>#<?php echo $k['id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($k['nama_lengkap']); ?></td>
                            <td><?php echo htmlspecialchars($k['nik']); ?></td>
                            <td><?php echo htmlspecialchars($k['no_hp']); ?></td>
                            <td><?php echo htmlspecialchars($k['jenis_kasus']); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($k['tanggal_daftar'])); ?></td>
                            <td>
                                <span class="status-badge <?php echo $k['status'] === 'baru' ? 'status-baru' : ($k['status'] === 'selesai' ? 'status-selesai' : 'status-diproses'); ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $k['status'])); ?>
                                </span>
                            </td>
                            <td>
                                <a href="detail_konsultasi.php?id=<?php echo $k['id']; ?>" class="btn-action btn-detail">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>