<?php
include "service/database.php";
require_once "service/icons.php";
session_start();

// Hapus user jika ada parameter id yang dikirim
$pesan = '';
$gagal = false;

if (isset($_GET['hapus'])) {
    $username = $_GET['hapus'];

    // Hindari menghapus admin atau akun sendiri
    if ($username != $_SESSION['username_admin']) {
        $hapus = $db->query("DELETE FROM users WHERE username = '$username'");
        if ($hapus) {
            $pesan = "Data pengguna '$username' berhasil dihapus.";
        } else {
            $pesan = "Gagal menghapus data: " . $db->error;
            $gagal = true;
        }
    } else {
        $pesan = "Tidak dapat menghapus akun Anda sendiri.";
        $gagal = true;
    }
}

// Ambil semua data users
$data = $db->query("SELECT * FROM users ORDER BY username ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengguna — MedShop</title>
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
                <h1>Data Pengguna</h1>
                <p>Seluruh pelanggan yang terdaftar di MedShop.</p>
            </div>
        </div>

        <?php if ($pesan): ?>
            <div class="alert <?php echo $gagal ? 'alert-error' : 'alert-success'; ?>" role="<?php echo $gagal ? 'alert' : 'status'; ?>">
                <?php echo icon($gagal ? 'error' : 'check_circle', 20); ?>
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <section class="card" aria-labelledby="list-title">
            <div class="card-pad" style="padding-bottom: 8px;">
                <h2 class="card-title" id="list-title">Daftar pelanggan</h2>
                <p class="card-sub"><?= $data->num_rows ?> pengguna terdaftar.</p>
            </div>

            <div class="table-wrap" style="padding: 0 8px 8px;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Lahir</th>
                            <th>Gender</th>
                            <th>Alamat</th>
                            <th>Kota</th>
                            <th>Kontak</th>
                            <th>PayPal / No.</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($data->num_rows > 0): ?>
                            <?php $no = 1; while ($row = $data->fetch_assoc()): ?>
                                <tr>
                                    <td class="tabular"><?= $no++ ?></td>
                                    <td style="font-weight: 700;"><?= htmlspecialchars($row['username']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td class="tabular"><?= htmlspecialchars($row['lahir']) ?></td>
                                    <td><?= htmlspecialchars($row['gender']) ?></td>
                                    <td><?= htmlspecialchars($row['address']) ?></td>
                                    <td><?= htmlspecialchars($row['city']) ?></td>
                                    <td class="tabular"><?= htmlspecialchars($row['kontak']) ?></td>
                                    <td class="tabular"><?= htmlspecialchars($row['nomor']) ?></td>
                                    <td>
                                        <a class="btn btn-danger btn-sm" href="?hapus=<?= urlencode($row['username']) ?>"
                                           onclick="return confirm('Yakin ingin menghapus pengguna ini?');">
                                            <?php echo icon('delete', 16); ?>
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10">
                                    <div class="table-empty">Belum ada pengguna terdaftar.</div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
