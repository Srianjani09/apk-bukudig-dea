
<?php
session_start();
require_once "koneksi.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

$data = mysqli_query(
    $conn,
    "SELECT * FROM tamu ORDER BY tanggal DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Buku Tamu Kecamatan Selaawi</title>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 30px;
    color: #222;
}

/* KOP LAPORAN */
.kop-laporan {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
    padding-bottom: 12px;
    border-bottom: 3px solid black;
}

.logo-kop img {
    width: 90px;
    height: 90px;
    object-fit: contain;
}

.teks-kop {
    text-align: center;
}

.teks-kop h3 {
    font-size: 16px;
    margin: 0 0 5px;
}

.teks-kop h2 {
    font-size: 22px;
    margin: 0 0 5px;
}

.teks-kop p {
    font-size: 12px;
    margin: 0;
}

.judul-laporan {
    text-align: center;
    margin-top: 20px;
}

.judul-laporan h2 {
    font-size: 19px;
    margin-bottom: 8px;
}

.judul-laporan p {
    font-size: 13px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
}

th, td {
    border: 1px solid #777;
    padding: 9px;
    text-align: left;
    font-size: 12px;
}

th {
    background: #e5efff;
}

button {
    padding: 10px 20px;
    background: #0756b5;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-bottom: 15px;
}

@media print {
    button {
        display: none;
    }

    body {
        margin: 10px;
    }
}
</style>
</head>

<body>

<!-- KOP KANTOR KECAMATAN -->
<div class="kop-laporan">

    <div class="logo-kop">
        <img src="assets/logo-selaawi.jpeg"
             alt="Logo Kecamatan Selaawi">
    </div>

    <div class="teks-kop">
        <h3>PEMERINTAH KABUPATEN GARUT</h3>
        <h2>KECAMATAN SELAAWI</h2>
        <p>Kabupaten Garut, Jawa Barat</p>
    </div>

</div>

<!-- JUDUL LAPORAN -->
<div class="judul-laporan">
    <h2>LAPORAN BUKU TAMU DIGITAL</h2>
    <p>Daftar Data Kunjungan Pengunjung</p>
</div>

<button onclick="window.print()">Cetak Laporan</button>

<table>
<thead>
<tr>
    <th>No.</th>
    <th>Nama</th>
    <th>Instansi / Alamat</th>
    <th>Nomor HP</th>
    <th>Tujuan</th>
    <th>Bagian Dituju</th>
    <th>Tanggal</th>
</tr>
</thead>

<tbody>
<?php $no = 1; ?>
<?php while ($row = mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($row["nama"]) ?></td>
    <td><?= htmlspecialchars($row["instansi"] ?? "") ?></td>
    <td><?= htmlspecialchars($row["no_hp"] ?? "") ?></td>
    <td><?= htmlspecialchars($row["tujuan"]) ?></td>
    <td><?= htmlspecialchars($row["bagian_tujuan"] ?? "") ?></td>
    <td><?= htmlspecialchars($row["tanggal"]) ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</body>
</html>
