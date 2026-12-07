<?php
session_start();
require_once "koneksi.php";

if (isset($_SESSION["admin_id"])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id, username, password FROM admin WHERE username = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($result);

    if ($admin && password_verify($password, $admin["password"])) {
        session_regenerate_id(true);
        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_username"] = $admin["username"];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }

    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - BUKUDIG</title>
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
    <a href="index.php" class="admin-link">Halaman Utama</a>
</header>

<main class="login-container">
    <section class="login-card">
        <div class="login-icon"></div>
        <img src="assets/logo-selaawi.jpeg"
             alt="Logo Kecamatan Selaawi">
        <h1>Login Admin</h1>
        <p class="login-desc">
            Silakan masuk untuk mengelola data pengunjung.
        </p>

        <?php if ($error !== ""): ?>
            <div class="error-message">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username"
                    placeholder="Masukkan username"
                    maxlength="50" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password"
                    placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="submit-btn">
                Masuk ke Dashboard →
            </button>
        </form>

        <a href="index.php" class="back-link">
            ← Kembali ke halaman utama
        </a>
    </section>
</main>

</body>
</html>
