<?php
    include "service/database.php";
    require_once "service/icons.php";    session_start();

    if(isset($_SESSION['is_login'])){
        header("location: index.php");
    }

    $error = '';

    if(isset($_POST['login'])){
        $username = $_POST['username'];
        $password = $_POST['password'];
    
        $sql = "SELECT * FROM users WHERE 
        username='$username' AND password='$password'";
        $result = $db->query($sql);

        if($result->num_rows>0){
            $data = $result->fetch_assoc();
            $_SESSION["username"] = $data["username"];
            $_SESSION["is_login"] = true;
            header("location: index.php");
        } else {
            $error = "Username atau password salah.";
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — MedShop</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%231f6b4c'/%3E%3Cpath d='M32 18v28M18 32h28' stroke='%23fff' stroke-width='8' stroke-linecap='round'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="css/design-system.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="login.css">
</head>

<body>
    <a class="skip-link" href="#form-masuk">Langsung ke form masuk</a>
    <?php include 'navbar.php'; ?>

    <div class="auth-shell">
        <aside class="auth-brand" aria-hidden="true">
            <div>
                <h1>Alat kesehatan yang siap diandalkan.</h1>
                <p class="auth-copy">Masuk untuk mulai berbelanja tensimeter, termometer, dan perlengkapan medis rumah tangga terpercaya.</p>
            </div>
            <ul class="brand-points">
                <li><?php echo icon('verified', 20); ?> Produk medis terpilih dan terverifikasi</li>
                <li><?php echo icon('shipping', 20); ?> Pengiriman cepat ke seluruh kota</li>
                <li><?php echo icon('support', 20); ?> Layanan pelanggan yang siap membantu</li>
            </ul>
        </aside>

        <main class="auth-panel">
            <div class="auth-card">
                <h2>Masuk ke akun</h2>
                <p class="auth-sub">Selamat datang kembali di MedShop</p>

                <?php if ($error): ?>
                    <div class="alert alert-error" role="alert">
                        <?php echo icon('error', 24); ?>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST" id="form-masuk">
                    <div class="field">
                        <label for="username">Username</label>
                        <input id="username" type="text" name="username" placeholder="Nama pengguna Anda" required autofocus>
                    </div>
                    <div class="field">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" placeholder="••••••••" required>
                    </div>
                    <div class="form-actions">
                        <button class="btn btn-primary btn-block" type="submit" name="login">Masuk</button>
                    </div>
                </form>

                <p class="auth-alt">Belum punya akun? <a href="registrasi.php">Daftar sekarang</a></p>
                <a class="auth-back" href="index.php">
                    <?php echo icon('arrow_back', 18); ?>
                    Kembali ke toko
                </a>
            </div>
        </main>
    </div>
</body>
</html>
