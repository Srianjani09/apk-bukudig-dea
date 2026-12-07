<?php
session_start();
require_once "koneksi.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

$cari = trim($_GET["cari"] ?? "");

$totalQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tamu");
$totalData = mysqli_fetch_assoc($totalQuery)["total"];

if ($cari !== "") {
    $kata = "%" . $cari . "%";

    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM tamu
         WHERE nama LIKE ?
         OR instansi LIKE ?
         OR tujuan LIKE ?
         ORDER BY tanggal DESC"
    );

    mysqli_stmt_bind_param($stmt, "sss", $kata, $kata, $kata);
    mysqli_stmt_execute($stmt);
    $dataTamu = mysqli_stmt_get_result($stmt);
} else {
    $dataTamu = mysqli_query(
        $conn,
        "SELECT * FROM tamu ORDER BY tanggal DESC"
    );
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - BUKUDIG</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">
        <div class="logo-icon">
    <img src="assets/logo-selaawi4.jpeg" alt="Logo Kecamatan Selaawi">
</div>
            <h2>BUKUDIG</h2>
            <small>Dashboard Admin</small>
        </div>
    </div>

    <a href="logout.php" class="admin-link"
       onclick="return confirm('Yakin ingin keluar?')">
        Logout
    </a>
</header>

<main class="dashboard-container">

    <section class="dashboard-welcome">
        <span>ADMINISTRATOR</span>
        <h1>Selamat Datang, <?= htmlspecialchars($_SESSION["admin_username"]) ?>!</h1>
        <p>Kelola data kunjungan Kecamatan Selaawi melalui halaman ini.</p>
    </section>

    <section class="stat-card">
        <div class="stat-icon">👥</div>
        <div>
            <p>Total Pengunjung</p>
            <h2><?= (int)$totalData ?></h2>
        </div>
    </section>

    <section class="visitor-section">
        <div class="visitor-heading">
            <div>
                <h2>Data Pengunjung</h2>
                <p>Daftar seluruh kunjungan yang telah tercatat.</p>
            </div>
            <a href="cetak.php" class="print-btn" target="_blank">
                Cetak Laporan
            </a>
        </div>

        <form method="GET" action="dashboard.php" class="search-form">
            <input type="search" name="cari"
                placeholder="Cari nama, instansi, atau tujuan..."
                value="<?= htmlspecialchars($cari) ?>">
            <button type="submit">Cari</button>
            <a href="dashboard.php">Reset</a>
        </form>

        <div class="table-wrapper">
            <table class="visitor-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Instansi / Alamat</th>
                        <th>Nomor HP</th>
                        <th>Tujuan</th>
                        <th>Bagian Dituju</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($dataTamu) > 0): ?>
                    <?php $no = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($dataTamu)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row["nama"]) ?></td>
                            <td><?= htmlspecialchars($row["instansi"] ?? "") ?></td>
                            <td><?= htmlspecialchars($row["no_hp"] ?? "") ?></td>
                            <td><?= htmlspecialchars($row["tujuan"]) ?></td>
                            <td><?= htmlspecialchars($row["bagian_tujuan"] ?? "") ?></td>
                            <td><?= htmlspecialchars($row["tanggal"]) ?></td>
                            
<td>
    <div class="action-buttons">

        <a href="edit.php?id=<?= (int)$row["id"] ?>"
           class="edit-btn">
            Edit
        </a>

        <form method="POST" action="hapus.php"
            onsubmit="return confirm('Yakin ingin menghapus data pengunjung ini?')">

            <input type="hidden" name="id"
                value="<?= (int)$row["id"] ?>">

            <button type="submit" class="delete-btn">
                Hapus
            </button>

        </form>

    </div>
</td>

                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="empty-data">
                            Belum ada data pengunjung ditemukan.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <footer class="dashboard-footer">
        © <?= date("Y") ?> BUKUDIG - Kecamatan Selaawi
    </footer>

</main>
</body>
</html>
<?php
if (isset($stmt)) {
    mysqli_stmt_close($stmt);
}
?>
