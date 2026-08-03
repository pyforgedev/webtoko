<?php
    include "service/database.php";
    require_once "service/icons.php";    session_start();

    $error = '';

    if(isset($_POST["register_admin"])){
        $username_admin = $_POST['username_admin'];
        $password_admin = $_POST['password_admin'];
        $email_admin = $_POST['email_admin'];
        $kontak_admin = $_POST['kontak_admin'];

        $sql = "INSERT INTO admin (username_admin, 
                                    password_admin, 
                                    email_admin, 
                                    kontak_admin) VALUES ('$username_admin','$password_admin','$email_admin','$kontak_admin')";
        
        if($db->query($sql)){
            header("location: login_admin.php");
        }
        else {
            $error = "Pendaftaran gagal: " . $db->error;
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Admin — MedShop</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%231f6b4c'/%3E%3Cpath d='M32 18v28M18 32h28' stroke='%23fff' stroke-width='8' stroke-linecap='round'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="css/design-system.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="css/registrasi.css">
</head>

<body class="admin-body">
    <a class="skip-link" href="#form-registrasi">Langsung ke form pendaftaran</a>
    <?php include 'navbar_admin.php'; ?>

    <main class="admin-main" id="form-registrasi">
        <div class="admin-head">
            <div>
                <h1>Daftar admin</h1>
                <p>Buat akun untuk mengelola panel admin MedShop</p>
            </div>
        </div>

        <div class="form-register">
            <h2>Akun baru</h2>
            <p class="form-sub">Lengkapi data di bawah untuk membuat akun admin.</p>

            <?php if ($error): ?>
                <div class="alert alert-error" role="alert">
                    <?php echo icon('error', 24); ?>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="registrasi_admin.php" method="POST">
                <div class="grid-2">
                    <div class="field">
                        <label for="username_admin">Username</label>
                        <input id="username_admin" type="text" name="username_admin" placeholder="Username admin" required>
                    </div>
                    <div class="field">
                        <label for="password_admin">Password</label>
                        <input id="password_admin" type="password" name="password_admin" placeholder="Buat kata sandi" required>
                    </div>
                    <div class="field">
                        <label for="email_admin">E-mail</label>
                        <input id="email_admin" type="email" name="email_admin" placeholder="nama@email.com" required>
                    </div>
                    <div class="field">
                        <label for="kontak_admin">No. Kontak</label>
                        <input id="kontak_admin" type="tel" name="kontak_admin" placeholder="08xx-xxxx-xxxx" required>
                    </div>
                </div>

                <div class="form-actions">
                    <button class="btn btn-primary btn-block" type="submit" name="register_admin">Daftar</button>
                </div>
            </form>

            <p class="auth-alt">Sudah punya akun? <a href="login_admin.php">Masuk admin</a></p>
        </div>
    </main>
</body>
</html>
