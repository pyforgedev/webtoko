<?php
    include "service/database.php";
    require_once "service/icons.php";    session_start();

    if(isset($_SESSION['is_login_admin'])){
        header("location: dashboard.php");
    }

    $error = '';

    if(isset($_POST['login_admin'])){
        $username_admin = $_POST['username_admin'];
        $password_admin = $_POST['password_admin'];
    
        $sql = "SELECT * FROM admin WHERE 
        username_admin='$username_admin' AND password_admin='$password_admin'";
        $result = $db->query($sql);

        if($result->num_rows>0){
            $data = $result->fetch_assoc();
            $_SESSION["username_admin"] = $data["username_admin"];
            $_SESSION["is_login_admin"] = true;
            header("location: dashboard.php");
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
    <title>Masuk Admin — MedShop</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%231f6b4c'/%3E%3Cpath d='M32 18v28M18 32h28' stroke='%23fff' stroke-width='8' stroke-linecap='round'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="css/design-system.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="login.css">
</head>

<body>
    <a class="skip-link" href="#form-admin">Langsung ke form admin</a>
    <?php include 'navbar.php'; ?>

    <div class="auth-shell">
        <aside class="auth-brand" aria-hidden="true">
            <div>
                <h1>Panel admin MedShop.</h1>
                <p class="auth-copy">Kelola produk, pantau stok, dan atur data pelanggan dari satu tempat.</p>
            </div>
            <ul class="brand-points">
                <li><?php echo icon('package', 20); ?> Manajemen produk dan stok</li>
                <li><?php echo icon('users', 20); ?> Data pelanggan terpusat</li>
                <li><?php echo icon('dashboard', 20); ?> Dashboard ringkas dan cepat</li>
            </ul>
        </aside>

        <main class="auth-panel">
            <div class="auth-card">
                <h2>Login admin</h2>
                <p class="auth-sub">Akses khusus pengelola toko</p>

                <?php if ($error): ?>
                    <div class="alert alert-error" role="alert">
                        <?php echo icon('error', 24); ?>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form action="login_admin.php" method="POST" id="form-admin">
                    <div class="field">
                        <label for="username_admin">Username</label>
                        <input id="username_admin" type="text" name="username_admin" placeholder="Username admin" required autofocus>
                    </div>
                    <div class="field">
                        <label for="password_admin">Password</label>
                        <input id="password_admin" type="password" name="password_admin" placeholder="••••••••" required>
                    </div>
                    <div class="form-actions">
                        <button class="btn btn-primary btn-block" type="submit" name="login_admin">Masuk</button>
                    </div>
                </form>

                <p class="auth-alt">Belum punya akun admin? <a href="registrasi_admin.php">Daftar admin</a></p>
                <a class="auth-back" href="index.php">
                    <?php echo icon('arrow_back', 18); ?>
                    Kembali ke toko
                </a>
            </div>
        </main>
    </div>
</body>
</html>
