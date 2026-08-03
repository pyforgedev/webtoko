<?php
session_start();
require_once "service/icons.php";

// Pastikan hanya admin yang bisa mengakses dashboard
if (!isset($_SESSION['is_login_admin'])) {
    header("Location: login_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — MedShop</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%231f6b4c'/%3E%3Cpath d='M32 18v28M18 32h28' stroke='%23fff' stroke-width='8' stroke-linecap='round'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="css/design-system.css">
    <link rel="stylesheet" href="css/admin.css">
</head>

<body class="admin-body">
    <a class="skip-link" href="#konten">Langsung ke konten</a>
    <?php include 'navbar_admin.php'; ?>

    <main class="admin-main" id="konten">
        <div class="admin-head">
            <div>
                <h1>Selamat datang, <?= htmlspecialchars($_SESSION["username_admin"] ?? "Admin") ?></h1>
                <p>Kelola toko kesehatan Anda dari satu tempat.</p>
            </div>
        </div>

        <div class="tile-grid">
            <a class="tile" href="admin.php">
                <span class="tile-icon"><?php echo icon('package', 24); ?></span>
                <h3>Produk Toko</h3>
                <p>Tambah, edit, dan hapus produk. Atur stok, harga, kategori, serta gambar produk.</p>
                <span class="go">Buka panel <?php echo icon('arrow_forward', 16); ?></span>
            </a>

            <a class="tile" href="lihat_users.php">
                <span class="tile-icon"><?php echo icon('users', 24); ?></span>
                <h3>Lihat Users</h3>
                <p>Pantau seluruh data pelanggan terdaftar beserta informasi kontaknya.</p>
                <span class="go">Buka panel <?php echo icon('arrow_forward', 16); ?></span>
            </a>

            <a class="tile" href="edit_user.php">
                <span class="tile-icon"><?php echo icon('user', 24); ?></span>
                <h3>Manage Customer</h3>
                <p>Perbarui data pelanggan seperti alamat, kontak, dan informasi pembayaran.</p>
                <span class="go">Buka panel <?php echo icon('arrow_forward', 16); ?></span>
            </a>
        </div>
    </main>
</body>
</html>
