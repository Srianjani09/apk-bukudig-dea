<?php
session_start();
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$nama = trim($_POST["nama"] ?? "");
$instansi = trim($_POST["instansi"] ?? "");
$no_hp = trim($_POST["no_hp"] ?? "");
$tujuan = trim($_POST["tujuan"] ?? "");
$bagian = trim($_POST["bagian_tujuan"] ?? "");

if ($nama === "" || $tujuan === "") {
    die("Nama dan tujuan kunjungan wajib diisi.");
}

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO tamu
    (nama, instansi, no_hp, tujuan, bagian_tujuan)
    VALUES (?, ?, ?, ?, ?)"
);

mysqli_stmt_bind_param(
    $stmt,
    "sssss",
    $nama,
    $instansi,
    $no_hp,
    $tujuan,
    $bagian
);

if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php?status=berhasil");
    exit;
} else {
    echo "Gagal menyimpan data: " .
         htmlspecialchars(mysqli_error($conn));
}

mysqli_stmt_close($stmt);
?>
