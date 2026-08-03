<?php
include "service/database.php";
require_once "service/icons.php";
session_start();

// Inisialisasi variabel untuk mode edit
$edit_mode = false;
$current_product = null;

// CREATE: Tambah produk baru
if (isset($_POST['add_product'])) {
    $id_produk = $_POST['id_produk'];
    $nama_produk = $_POST['nama_produk'];
    $jumlah = $_POST['jumlah'];
    $harga = $_POST['harga'];
    
    $gambar = null;
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
    $tmp = $_FILES['gambar']['tmp_name'];
    $nama_file = basename($_FILES['gambar']['name']);
    $gambar = $nama_file;
    $tujuan = "upload/" . $nama_file;
    move_uploaded_file($tmp, $tujuan);
}
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];

    $sql = "INSERT INTO produk (id_produk, nama_produk, jumlah, harga, gambar, kategori, deskripsi) 
            VALUES ('$id_produk','$nama_produk','$jumlah','$harga','$gambar','$kategori','$deskripsi')";
    
    if ($db->query($sql)) {
        header("Location: admin.php?success=add");
        exit();
    } else {
        $error = "Gagal menambahkan produk: " . $db->error;
    }
}

// PREPARE UPDATE: Ambil data untuk diedit
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = $_GET['edit'];
    $sql = "SELECT * FROM produk WHERE id_produk = '$id'";
    $result = $db->query($sql);
    $current_product = $result->fetch_assoc();
}



// UPDATE: Simpan perubahan produk
if (isset($_POST['update_product'])) {
    $id_produk = $_POST['id_produk'];
    $nama_produk = $_POST['nama_produk'];
    $jumlah = $_POST['jumlah'];
    $harga = $_POST['harga'];

    $update_gambar = '';
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
    $tmp = $_FILES['gambar']['tmp_name'];
    $nama_file = basename($_FILES['gambar']['name']);
    $tujuan = "upload/" . $nama_file;
    move_uploaded_file($tmp, $tujuan);
    $update_gambar = ", gambar = '$nama_file'";
}
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];

$sql = "UPDATE produk SET 
        nama_produk = '$nama_produk', 
        jumlah = '$jumlah', 
        harga = '$harga'
        $update_gambar,
        kategori = '$kategori', 
        deskripsi = '$deskripsi'
        WHERE id_produk = '$id_produk'";


    if ($db->query($sql)) {
        header("Location: admin.php?success=update");
    } else {
        $error = "Gagal memperbarui produk: " . $db->error;
    }
}

// DELETE: Hapus produk
if (isset($_GET['delete'])) {
    $id_produk = $_GET['delete'];
    $sql = "DELETE FROM produk WHERE id_produk = '$id_produk'";
    
    if ($db->query($sql)) {
        header("Location: admin.php?success=delete");
        exit();
    } else {
        $error = "Gagal menghapus produk: " . $db->error;
    }
}

// READ: Ambil semua produk
$sql = "SELECT * FROM produk ORDER BY id_produk DESC";
$products = $db->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk — MedShop</title>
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
                <h1>Manajemen Produk</h1>
                <p>Tambah, ubah, dan kelola stok produk toko.</p>
            </div>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-error" role="alert">
                <?php echo icon('error', 24); ?>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success" role="status">
                <?php echo icon('check_circle', 24); ?>
                <?php
                switch($_GET['success']) {
                    case 'add': echo "Produk berhasil ditambahkan."; break;
                    case 'update': echo "Produk berhasil diperbarui."; break;
                    case 'delete': echo "Produk berhasil dihapus."; break;
                }
                ?>
            </div>
        <?php endif; ?>

        <div class="stack">
            <!-- Form Tambah/Edit Produk -->
            <section class="card card-pad" aria-labelledby="form-title">
                <h2 class="card-title" id="form-title"><?php echo $edit_mode ? 'Edit produk' : 'Tambah produk baru'; ?></h2>
                <p class="card-sub"><?php echo $edit_mode ? 'Ubah data produk "' . htmlspecialchars($current_product['nama_produk']) . '".' : 'Lengkapi data di bawah untuk menambahkan produk ke katalog.'; ?></p>

                <form method="POST" enctype="multipart/form-data">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="id_produk" value="<?php echo htmlspecialchars($current_product['id_produk']); ?>">
                    <?php endif; ?>

                    <div class="grid-2">
                        <div class="field">
                            <label for="id_produk">ID Produk</label>
                            <input type="text" id="id_produk" name="id_produk"
                                   value="<?php echo $edit_mode ? htmlspecialchars($current_product['id_produk']) : ''; ?>"
                                   <?php echo $edit_mode ? 'readonly' : ''; ?> required>
                        </div>

                        <div class="field">
                            <label for="nama_produk">Nama Produk</label>
                            <input type="text" id="nama_produk" name="nama_produk"
                                   value="<?php echo $edit_mode ? htmlspecialchars($current_product['nama_produk']) : ''; ?>" required>
                        </div>

                        <div class="field">
                            <label for="kategori">Kategori</label>
                            <input type="text" id="kategori" name="kategori"
                                   value="<?php echo $edit_mode ? htmlspecialchars($current_product['kategori']) : ''; ?>" required>
                        </div>

                        <div class="field">
                            <label for="harga">Harga (Rp)</label>
                            <input type="number" id="harga" name="harga"
                                   value="<?php echo $edit_mode ? htmlspecialchars($current_product['harga']) : ''; ?>" min="0" required>
                        </div>

                        <div class="field">
                            <label for="jumlah">Jumlah Stok</label>
                            <input type="number" id="jumlah" name="jumlah"
                                   value="<?php echo $edit_mode ? htmlspecialchars($current_product['jumlah']) : ''; ?>" min="0" required>
                        </div>

                        <div class="field file-field">
                            <label for="gambar">Gambar Produk</label>
                            <input type="file" name="gambar" id="gambar" <?php echo $edit_mode ? '' : 'required'; ?>>
                            <?php if ($edit_mode): ?>
                                <span class="hint">Kosongkan jika tidak ingin mengganti gambar.</span>
                            <?php endif; ?>
                        </div>

                        <div class="field" style="grid-column: 1 / -1;">
                            <label for="deskripsi">Deskripsi Produk</label>
                            <textarea id="deskripsi" name="deskripsi" rows="3"
                                      placeholder="Deskripsi singkat produk…" required><?php echo $edit_mode ? htmlspecialchars($current_product['deskripsi']) : ''; ?></textarea>
                        </div>
                    </div>

                    <div style="display: flex; gap: 12px; margin-top: 20px; flex-wrap: wrap;">
                        <?php if ($edit_mode): ?>
                            <button class="btn btn-primary" type="submit" name="update_product">
                                <?php echo icon('save', 18); ?>
                                Simpan Perubahan
                            </button>
                            <a class="btn btn-ghost" href="admin.php">
                                <?php echo icon('close', 18); ?>
                                Batal
                            </a>
                        <?php else: ?>
                            <button class="btn btn-primary" type="submit" name="add_product">
                                <?php echo icon('add', 18); ?>
                                Tambah Produk
                            </button>
                        <?php endif; ?>
                    </div>
                </form>
            </section>

            <!-- Daftar Produk -->
            <section class="card" aria-labelledby="list-title">
                <div class="card-pad" style="padding-bottom: 8px;">
                    <h2 class="card-title" id="list-title">Daftar produk</h2>
                    <p class="card-sub"><?php echo $products->num_rows; ?> produk tersimpan di katalog.</p>
                </div>

                <div class="table-wrap" style="padding: 0 8px 8px;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th class="num">Stok</th>
                                <th class="num">Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($products->num_rows > 0): ?>
                                <?php while($product = $products->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                                                <img src="<?php echo product_img_src($product['gambar'] ?? null); ?>" class="thumb" alt="<?php echo htmlspecialchars($product['nama_produk']); ?>">
                                                <div style="min-width: 0;">
                                                    <div style="font-weight: 700;"><?php echo htmlspecialchars($product['nama_produk']); ?></div>
                                                    <div class="muted" style="font-size: 0.8rem;"><?php echo htmlspecialchars($product['id_produk']); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge badge-cat"><?php echo htmlspecialchars($product['kategori']); ?></span></td>
                                        <td class="num">
                                            <?php if ((int) $product['jumlah'] > 0): ?>
                                                <span class="badge badge-stock badge-dot"><?php echo (int) $product['jumlah']; ?></span>
                                            <?php else: ?>
                                                <span class="badge badge-out">Habis</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="num" style="font-weight: 700; font-variant-numeric: tabular-nums;">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></td>
                                        <td>
                                            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                                <a href="admin.php?edit=<?php echo urlencode($product['id_produk']); ?>" class="btn btn-soft btn-sm">
                                                    <?php echo icon('edit', 16); ?>
                                                    Edit
                                                </a>
                                                <a href="admin.php?delete=<?php echo urlencode($product['id_produk']); ?>"
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                                    <?php echo icon('delete', 16); ?>
                                                    Hapus
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5">
                                        <div class="table-empty">Belum ada produk. Tambahkan produk pertama Anda.</div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
