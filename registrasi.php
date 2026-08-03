<?php
    include "service/database.php";
    require_once "service/icons.php";    session_start();

    $error = '';

    if(isset($_POST["register"])){
        $username = $_POST['username'];
        $password = $_POST['password'];
        $email = $_POST['email'];
        $lahir = $_POST['lahir'];
        $gender = $_POST['gender'];
        $address = $_POST['address'];
        $city = $_POST['city'];
        $kontak = $_POST['kontak'];
        $nomor = $_POST['nomor'];

        $sql = "INSERT INTO users (username, password, email, lahir, gender, address, city, kontak, nomor) VALUES ('$username','$password','$email','$lahir', '$gender','$address','$city', '$kontak','$nomor')";
        
        if($db->query($sql)){
            header("location: login.php");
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
    <title>Daftar Akun — MedShop</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%231f6b4c'/%3E%3Cpath d='M32 18v28M18 32h28' stroke='%23fff' stroke-width='8' stroke-linecap='round'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="css/design-system.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="css/registrasi.css">
</head>

<body>
    <a class="skip-link" href="#form-registrasi">Langsung ke form pendaftaran</a>
    <?php include 'navbar.php'; ?>

    <main class="auth-panel-wide">
        <div class="form-register">
            <h2>Buat akun baru</h2>
            <p class="form-sub">Daftar untuk berbelanja di MedShop. Pastikan data yang Anda isi benar agar transaksi berjalan lancar.</p>

            <?php if ($error): ?>
                <div class="alert alert-error" role="alert">
                    <?php echo icon('error', 24); ?>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="registrasi.php" method="POST" id="form-registrasi">
                <div class="grid-2">
                    <div class="field">
                        <label for="username">Username</label>
                        <input id="username" type="text" name="username" placeholder="Nama pengguna" required>
                    </div>
                    <div class="field">
                        <label for="email">E-mail</label>
                        <input id="email" type="email" name="email" placeholder="nama@email.com" required>
                    </div>
                    <div class="field">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" placeholder="Buat kata sandi" required>
                    </div>
                    <div class="field">
                        <label for="cpassword">Ulangi Password</label>
                        <input id="cpassword" type="password" name="cpassword" placeholder="Ketik ulang kata sandi">
                    </div>
                    <div class="field">
                        <label for="lahir">Tanggal Lahir</label>
                        <input id="lahir" type="date" name="lahir" required>
                    </div>
                    <div class="field">
                        <label>Jenis Kelamin</label>
                        <div class="radio-group">
                            <label><input type="radio" name="gender" value="Male" checked> Male</label>
                            <label><input type="radio" name="gender" value="Female"> Female</label>
                        </div>
                    </div>
                    <div class="field">
                        <label for="address">Alamat</label>
                        <input id="address" type="text" name="address" placeholder="Alamat lengkap" required>
                    </div>
                    <div class="field">
                        <label for="city">Kota</label>
                        <select id="city" name="city" required>
                            <option value="Surabaya">Surabaya</option>
                            <option value="Sidoarjo">Sidoarjo</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="kontak">No. Kontak</label>
                        <input id="kontak" type="tel" name="kontak" placeholder="08xx-xxxx-xxxx" required>
                    </div>
                    <div class="field">
                        <label for="nomor">PayPal ID / No. Pembayaran</label>
                        <input id="nomor" type="text" name="nomor" placeholder="ID pembayaran Anda" required>
                    </div>
                </div>

                <div class="form-actions">
                    <button class="btn btn-primary btn-block" type="submit" name="register">Daftar</button>
                </div>
            </form>

            <p class="auth-alt">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
        </div>
    </main>
</body>
</html>
