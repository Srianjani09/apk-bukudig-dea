<?php
date_default_timezone_set('Asia/Jakarta');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BUKUDIG - Buku Tamu Digital</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">
        <div class="logo-icon">
            <img src="assets/logo-selaawi4.jpeg"
                 alt="Logo Kecamatan Selaawi">
        </div>

        <div>
            <h2>BUKUDIG</h2>
            <small>Buku Tamu Digital</small>
        </div>
    </div>

    <a href="login.php" class="admin-link">Login Admin</a>
</header>

<main class="container">
    <section class="hero">
        <span class="label">PELAYANAN PUBLIK DIGITAL</span>
        <h1>Selamat Datang di<br>
            <span>Kecamatan Selaawi</span>
        </h1>
        <p>
            Silakan isi formulir buku tamu digital
            sebelum melakukan kunjungan.
        </p>
    </section>

    <section class="form-card">
        <div class="form-heading">
            <div class="form-icon">📝</div>

            <div>
                <h2>Formulir Buku Tamu</h2>
                <p>Lengkapi data kunjungan Anda.</p>
            </div>
        </div>

        <form action="simpan.php" method="POST">

            <div class="form-group">
                <label>Nama Lengkap *</label>
                <input type="text" name="nama"
                    placeholder="Masukkan nama lengkap"
                    maxlength="100" required>
            </div>

            <div class="form-group">
                <label>Instansi / Alamat</label>
                <input type="text" name="instansi"
                    placeholder="Nama instansi atau alamat"
                    maxlength="150">
            </div>

            <div class="form-group">
                <label>Nomor HP</label>
                <input type="tel" name="no_hp"
                    placeholder="Masukkan nomor HP"
                    maxlength="20">
            </div>

            <div class="form-group">
                <label>Tujuan Kunjungan *</label>
                <textarea name="tujuan" rows="4"
                    placeholder="Tuliskan tujuan kunjungan Anda"
                    required></textarea>
            </div>

            <div class="form-group">
                <label>Bagian / Pegawai yang Dituju</label>
                <select name="bagian_tujuan">
                    <option value="">-- Pilih tujuan --</option>
                    <option value="Pelayanan Umum">Pelayanan Umum</option>
                    <option value="Administrasi">Administrasi</option>
                    <option value="Kependudukan">Kependudukan</option>
                    <option value="Kepegawaian">Kepegawaian</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <button type="submit" class="submit-btn">
                Kirim Data Kunjungan →
            </button>

            <p class="privacy">
                Data kunjungan digunakan untuk keperluan
                administrasi pelayanan Kecamatan Selaawi.
            </p>
        </form>
    </section>

    <footer>
        <p>© <?php echo date('Y'); ?> Kecamatan Selaawi</p>
        <p>BUKUDIG — Buku Tamu Digital</p>
    </footer>
</main>

</body>
</html>
