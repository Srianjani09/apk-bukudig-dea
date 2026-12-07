<?php
require_once "koneksi.php";

$username = "admin";
$password = "GantiPassword123!";
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO admin (username, password) VALUES (?, ?)"
);

mysqli_stmt_bind_param($stmt, "ss", $username, $hash);

if (mysqli_stmt_execute($stmt)) {
    echo "Akun admin berhasil dibuat!";
} else {
    echo "Gagal membuat akun: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
?>