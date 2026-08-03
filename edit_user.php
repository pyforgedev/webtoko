<?php
include "service/database.php";
require_once "service/icons.php";
session_start();

$error = "";
$success = "";

if (isset($_SESSION['success_message'])) {
    $success = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

// Cek jika ada parameter id (username) untuk mode edit
if (isset($_GET['id'])) {
    $edit_username = $_GET['id'];
    $query = $db->query("SELECT * FROM users WHERE username = '$edit_username'");
    $edit_user = $query->fetch_assoc();

    if (!$edit_user) {
        $error = "Data pengguna tidak ditemukan.";
    }
}

// Proses update
if (isset($_POST['update_user'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $lahir = $_POST['lahir'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $kontak = $_POST['kontak'];
    $nomor = $_POST['nomor'];

    $update = $db->query("UPDATE users SET 
        email = '$email',
        lahir = '$lahir',
        gender = '$gender',
        address = '$address',
        city = '$city',
        kontak = '$kontak',
        nomor = '$nomor'
        WHERE username = '$username'
    ");

    if ($update) {
        $_SESSION['success_message'] = "Data pengguna '$username' berhasil diperbarui.";
        header("Location: edit_user.php");
    } else {
        $error = "Gagal memperbarui data: " . $db->error;
    }
}

// Ambil semua data user untuk daftar
$users = $db->query("SELECT * FROM users ORDER BY username ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengguna — MedShop</title>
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
                <h1>Manage Customer</h1>
                <p>Perbarui data pelanggan terdaftar.</p>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error" role="alert">
                <?php echo icon('error', 24); ?>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success" role="status">
                <?php echo icon('check_circle', 24); ?>
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <div class="stack">
            <section class="card" aria-labelledby="list-title">
                <div class="card-pad" style="padding-bottom: 8px;">
                    <h2 class="card-title" id="list-title">Daftar pengguna</h2>
                    <p class="card-sub">Pilih pengguna untuk mengubah datanya.</p>
                </div>

                <div class="table-wrap" style="padding: 0 8px 8px;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Lahir</th>
                                <th>Gender</th>
                                <th>Kota</th>
                                <th>Kontak</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($users->num_rows > 0): ?>
                                <?php while ($user = $users->fetch_assoc()): ?>
                                    <tr>
                                        <td style="font-weight: 700;"><?= htmlspecialchars($user['username']) ?></td>
                                        <td><?= htmlspecialchars($user['email']) ?></td>
                                        <td class="tabular"><?= htmlspecialchars($user['lahir']) ?></td>
                                        <td><?= htmlspecialchars($user['gender']) ?></td>
                                        <td><?= htmlspecialchars($user['city']) ?></td>
                                        <td class="tabular"><?= htmlspecialchars($user['kontak']) ?></td>
                                        <td>
                                            <a class="btn btn-soft btn-sm" href="?id=<?= urlencode($user['username']) ?>">
                                                <?php echo icon('edit', 16); ?>
                                                Edit
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7">
                                        <div class="table-empty">Belum ada pengguna terdaftar.</div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <?php if (isset($edit_user)): ?>
                <section class="card card-pad" aria-labelledby="edit-title">
                    <h2 class="card-title" id="edit-title">Edit pengguna: <?= htmlspecialchars($edit_user['username']) ?></h2>
                    <p class="card-sub">Ubah data pelanggan sesuai kebutuhan.</p>

                    <form method="POST">
                        <input type="hidden" name="username" value="<?= htmlspecialchars($edit_user['username']) ?>">
                        <div class="grid-2">
                            <div class="field">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" value="<?= htmlspecialchars($edit_user['email']) ?>" required>
                            </div>
                            <div class="field">
                                <label for="lahir">Tanggal Lahir</label>
                                <input type="date" id="lahir" name="lahir" value="<?= htmlspecialchars($edit_user['lahir']) ?>" required>
                            </div>
                            <div class="field">
                                <label for="gender">Gender</label>
                                <select id="gender" name="gender" required>
                                    <option value="Male" <?= $edit_user['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                                    <option value="Female" <?= $edit_user['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                                </select>
                            </div>
                            <div class="field">
                                <label for="city">Kota</label>
                                <input type="text" id="city" name="city" value="<?= htmlspecialchars($edit_user['city']) ?>" required>
                            </div>
                            <div class="field">
                                <label for="address">Alamat</label>
                                <input type="text" id="address" name="address" value="<?= htmlspecialchars($edit_user['address']) ?>" required>
                            </div>
                            <div class="field">
                                <label for="kontak">Kontak</label>
                                <input type="text" id="kontak" name="kontak" value="<?= htmlspecialchars($edit_user['kontak']) ?>" required>
                            </div>
                            <div class="field">
                                <label for="nomor">PayPal / No. Pembayaran</label>
                                <input type="text" id="nomor" name="nomor" value="<?= htmlspecialchars($edit_user['nomor']) ?>" required>
                            </div>
                        </div>

                        <div style="display: flex; gap: 12px; margin-top: 20px; flex-wrap: wrap;">
                            <button class="btn btn-primary" type="submit" name="update_user">
                                <?php echo icon('save', 18); ?>
                                Update Data
                            </button>
                            <a class="btn btn-ghost" href="edit_user.php">Batal</a>
                        </div>
                    </form>
                </section>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
