<?php
session_start();
require_once "koneksi.php";

// Memeriksa login admin
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

// Mengambil ID pengunjung
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("ID pengunjung tidak valid!");
}

$id = (int) $_GET["id"];

// Mengambil data pengunjung
$stmt = mysqli_prepare($conn, "SELECT * FROM tamu WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$tamu = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$tamu) {
    die("Data pengunjung tidak ditemukan!");
}

$error = "";

// Memproses perubahan data
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $instansi = trim($_POST["instansi"] ?? "");
    $no_hp = trim($_POST["no_hp"] ?? "");
    $tujuan = trim($_POST["tujuan"] ?? "");
    $bagian_tujuan = trim($_POST["bagian_tujuan"] ?? "");

    if ($nama === "" || $tujuan === "") {
        $error = "Nama dan tujuan wajib diisi!";
    } else {
        $update = mysqli_prepare(
            $conn,
            "UPDATE tamu SET nama=?, instansi=?, no_hp=?,
            tujuan=?, bagian_tujuan=? WHERE id=?"
        );

        mysqli_stmt_bind_param(
            $update,
            "sssssi",
            $nama,
            $instansi,
            $no_hp,
            $tujuan,
            $bagian_tujuan,
            $id
        );

        if (mysqli_stmt_execute($update)) {
            mysqli_stmt_close($update);
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Gagal memperbarui data!";
        }

        mysqli_stmt_close($update);
    }

    // Mempertahankan isi formulir jika ada kesalahan
    $tamu["nama"] = $nama;
    $tamu["instansi"] = $instansi;
    $tamu["no_hp"] = $no_hp;
    $tamu["tujuan"] = $tujuan;
    $tamu["bagian_tujuan"] = $bagian_tujuan;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pengunjung - BUKUDIG</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">
        <div class="logo-icon">B</div>
        <div>
            <h2>BUKUDIG</h2>
            <small>Buku Tamu Digital</small>
        </div>
    </div>

    <a href="dashboard.php" class="admin-link">
        Kembali
    </a>
</header>

<main class="login-container">
    <section class="login-card">
        <h1>Edit Data Pengunjung</h1>
        <p class="login-desc">
            Silakan ubah informasi pengunjung.
        </p>

        <?php if ($error !== ""): ?>
            <div class="error-message">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama"
                    value="<?= htmlspecialchars($tamu["nama"]) ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Instansi / Alamat</label>
                <input type="text" name="instansi"
                    value="<?= htmlspecialchars($tamu["instansi"] ?? "") ?>">
            </div>

            <div class="form-group">
                <label>Nomor HP</label>
                <input type="text" name="no_hp"
                    value="<?= htmlspecialchars($tamu["no_hp"] ?? "") ?>">
            </div>

            <div class="form-group">
                <label>Tujuan Kunjungan</label>
                <textarea name="tujuan" required><?= htmlspecialchars($tamu["tujuan"]) ?></textarea>
            </div>

            <div class="form-group">
                <label>Bagian yang Dituju</label>
                <input type="text" name="bagian_tujuan"
                    value="<?= htmlspecialchars($tamu["bagian_tujuan"] ?? "") ?>">
            </div>

            <button type="submit" class="submit-btn">
                Simpan Perubahan
            </button>
        </form>

        <a href="dashboard.php" class="back-link">
            ← Kembali ke Dashboard
        </a>
    </section>
</main>

</body>
</html>
