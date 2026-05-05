<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konsultasi Sekarang - Konsultasi Hukum PTUN</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <div class="nav-brand">
            <img src="logo.png" alt="Logo" class="nav-logo">
            <span>Konsultasi Hukum PTUN</span>
        </div>
        <ul class="nav-links">
            <li><a href="index.php">Beranda</a></li>
            <li><a href="index.php#fase">Fase Konsultasi</a></li>
        </ul>
    </div>
</nav>

<div style="padding-top: 80px;"></div>

<section id="konsultasi" class="konsultasi-section">
    <div class="container">
        <h2>Formulir Konsultasi Hukum</h2>
        <p class="section-sub">Isi formulir di bawah ini untuk memulai konsultasi hukum PTUN</p>
        <div class="form-container">
            <form action="submit_konsultasi.php" method="POST" id="formKonsultasi">
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Nama Lengkap *</label>
                        <input type="text" name="nama_lengkap" required placeholder="Masukkan nama lengkap">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-id-card"></i> NIK *</label>
                        <input type="text" name="nik" required maxlength="16" placeholder="16 digit NIK">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> No. HP / WhatsApp *</label>
                        <input type="text" name="no_hp" required placeholder="Contoh: 085187269417">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" name="email" placeholder="email@contoh.com">
                    </div>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-map-marker-alt"></i> Alamat Lengkap *</label>
                    <textarea name="alamat" required rows="3" placeholder="Masukkan alamat lengkap Anda"></textarea>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-balance-scale"></i> Jenis Kasus PTUN *</label>
                    <select name="jenis_kasus" required>
                        <option value="">-- Pilih Jenis Kasus --</option>
                        <option value="Gugatan Keputusan Tata Usaha Negara">Gugatan Keputusan Tata Usaha Negara</option>
                        <option value="Sengketa Kepegawaian">Sengketa Kepegawaian</option>
                        <option value="Sengketa Pertanahan">Sengketa Pertanahan</option>
                        <option value="Sengketa Perizinan">Sengketa Perizinan</option>
                        <option value="Sengketa Pajak">Sengketa Pajak</option>
                        <option value="Sengketa Pemilukada">Sengketa Pemilukada</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-file-alt"></i> Detail Kasus *</label>
                    <textarea name="detail_kasus" required rows="5" placeholder="Jelaskan kronologi dan detail kasus Anda secara lengkap..."></textarea>
                </div>
                <div class="form-checkbox">
                    <input type="checkbox" id="setuju" required>
                    <label for="setuju">Saya menyetujui data yang saya isi akan digunakan untuk proses konsultasi hukum PTUN.</label>
                </div>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Kirim Formulir Konsultasi
                </button>
            </form>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <div class="footer-bottom">
            <p>&copy; 2026 Konsultasi Hukum PTUN - Cabang Surabaya. All Rights Reserved.</p>
        </div>
    </div>
</footer>

</body>
</html>