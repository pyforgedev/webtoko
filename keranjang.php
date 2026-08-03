<?php
include "service/database.php";
require_once "service/icons.php";
session_start();

// Inisialisasi variabel
$error = '';
$success = '';
$purchases = []; // Array untuk menyimpan data pembelian

// CREATE: Tambah produk baru
if (isset($_POST['add_product'])) {
    $id_produk = $_POST['id_produk'];
    $nama_produk = $_POST['nama_produk'];
    $jumlah = $_POST['jumlah'];
    $harga = $_POST['harga'];

    $sql = "INSERT INTO produk (id_produk, nama_produk, jumlah, harga) 
            VALUES ('$id_produk','$nama_produk','$jumlah','$harga')";
    
    if ($db->query($sql)) {
        $success = "Produk berhasil ditambahkan!";
    } else {
        $error = "Gagal menambahkan produk: " . $db->error;
    }
}

// Tambahkan ke keranjang
if (isset($_POST['add_to_cart'])) {
    $id_produk = $_POST['id_produk'];
    $quantity = $_POST['quantity'];
    
    // Cek stok produk
    $sql = "SELECT jumlah FROM produk WHERE id_produk = '$id_produk'";
    $result = $db->query($sql);
    $product = $result->fetch_assoc();
    
    if ($product['jumlah'] >= $quantity) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        if (isset($_SESSION['cart'][$id_produk])) {
            $_SESSION['cart'][$id_produk] += $quantity;
        } else {
            $_SESSION['cart'][$id_produk] = $quantity;
        }
        $success = "Produk berhasil ditambahkan ke keranjang!";
    } else {
        $error = "Stok produk tidak mencukupi!";
    }
}

// Kurangi jumlah produk
if (isset($_POST['reduce_product'])) {
    $id_produk = $_POST['id_produk'];
    $quantity = $_POST['quantity'];

    // Cek apakah produk ada di keranjang
    if (isset($_SESSION['cart'][$id_produk])) {
        // Kurangi jumlah di keranjang
        if ($_SESSION['cart'][$id_produk] > $quantity) {
            $_SESSION['cart'][$id_produk] -= $quantity;
            $success = "Jumlah produk berhasil dikurangi!";
        } else {
            unset($_SESSION['cart'][$id_produk]);
            $success = "Produk dihapus dari keranjang!";
        }
    } else {
        $error = "Produk tidak ada di keranjang!";
    }
}

// Proses checkout
if (isset($_POST['checkout'])) {
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        // Simpan transaksi ke database
        $total = 0;
        $date = date('Y-m-d H:i:s');
        
        // Kurangi stok produk
        foreach ($_SESSION['cart'] as $id_produk => $quantity) {
            $sql = "UPDATE produk SET jumlah = jumlah - $quantity WHERE id_produk = '$id_produk'";
            $db->query($sql);
            
            // Hitung total
            $sql = "SELECT nama_produk, harga FROM produk WHERE id_produk = '$id_produk'";
            $result = $db->query($sql);
            $product = $result->fetch_assoc();
            $subtotal = $product['harga'] * $quantity;
            $total += $subtotal;

            // Simpan data pembelian
            $purchases[] = [
                'name' => $product['nama_produk'],
                'price' => $product['harga'],
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ];
        }
        
        // Kosongkan keranjang
        unset($_SESSION['cart']);
        $success = "Pembelian berhasil! Total: Rp " . number_format($total, 0, ',', '.');
    } else {
        $error = "Keranjang belanja kosong!";
    }
}

// READ: Ambil semua produk dari database
$sql = "SELECT * FROM produk ORDER BY id_produk DESC";
$products = $db->query($sql);

// Baca isi keranjang + detail produk
$cartItems = [];
$cartTotal = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id_produk => $quantity) {
        $sql = "SELECT nama_produk, harga, gambar FROM produk WHERE id_produk = '$id_produk'";
        $result = $db->query($sql);
        if ($result && $product = $result->fetch_assoc()) {
            $subtotal = $product['harga'] * $quantity;
            $cartTotal += $subtotal;
            $cartItems[] = [
                'id' => $id_produk,
                'name' => $product['nama_produk'],
                'price' => $product['harga'],
                'image' => $product['gambar'],
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ];
        } else {
            unset($_SESSION['cart'][$id_produk]);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja — MedShop</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%231f6b4c'/%3E%3Cpath d='M32 18v28M18 32h28' stroke='%23fff' stroke-width='8' stroke-linecap='round'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="css/design-system.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/keranjang.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
</head>

<body>
    <a class="skip-link" href="#keranjang">Langsung ke keranjang</a>
    <?php include 'navbar.php'; ?>

    <main class="cart-layout" id="keranjang">
        <div class="page-head">
            <h1>Keranjang belanja</h1>
            <p class="page-sub">Periksa kembali pesanan Anda sebelum melanjutkan ke pembayaran.</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error" role="alert" style="margin-top: 24px;">
                <?php echo icon('error', 24); ?>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success" role="status" style="margin-top: 24px;">
                <?php echo icon('check_circle', 24); ?>
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($cartItems)): ?>
            <div class="cart-grid">
                <section aria-label="Isi keranjang">
                    <h2 style="font-size: 1.25rem; margin-bottom: 16px;">Isi keranjang (<?php echo count($cartItems); ?> jenis)</h2>
                    <div class="cart-items">
                        <?php foreach ($cartItems as $item): ?>
                            <article class="cart-item">
                                <img src="upload/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                <div class="cart-item-info">
                                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                    <div class="unit">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?> per unit</div>
                                </div>
                                <div class="cart-item-side">
                                    <div class="qty-ctl" aria-label="Ubah jumlah">
                                        <form method="POST">
                                            <input type="hidden" name="id_produk" value="<?php echo htmlspecialchars($item['id']); ?>">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" name="reduce_product" aria-label="Kurangi jumlah" title="Kurangi">
                                                <?php echo icon('remove', 18); ?>
                                            </button>
                                        </form>
                                        <span aria-hidden="true"><?php echo (int) $item['quantity']; ?></span>
                                        <form method="POST">
                                            <input type="hidden" name="id_produk" value="<?php echo htmlspecialchars($item['id']); ?>">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" name="add_to_cart" aria-label="Tambah jumlah" title="Tambah">
                                                <?php echo icon('add', 18); ?>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="cart-item-total">Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>

                <aside class="summary-card" aria-label="Ringkasan pesanan">
                    <h2 style="font-size: 1.2rem;">Ringkasan pesanan</h2>
                    <div class="summary-rows">
                        <div class="row"><span>Total barang</span><span class="val">Rp <?php echo number_format($cartTotal, 0, ',', '.'); ?></span></div>
                        <div class="row"><span>Pengiriman</span><span class="val">Dihitung manual</span></div>
                        <div class="row total"><span>Total</span><span class="val">Rp <?php echo number_format($cartTotal, 0, ',', '.'); ?></span></div>
                    </div>

                    <form method="POST" action="struk.php">
                        <div class="field">
                            <label for="payment_method">Metode Pembayaran</label>
                            <select name="payment_method" id="payment_method" required>
                                <option value="">-- Pilih metode --</option>
                                <option value="cash">Paypal</option>
                                <option value="cashless">Cash</option>
                            </select>
                        </div>
                        <button class="btn btn-primary btn-block" type="submit" name="checkout" style="margin-top: 16px;">
                            <?php echo icon('check', 20); ?>
                            Proses Pembelian
                        </button>
                    </form>
                </aside>
            </div>

            <section style="margin-top: 48px;" aria-label="Tambah produk lain">
                <h2 style="font-size: 1.25rem; margin-bottom: 16px;">Tambah produk lain</h2>
                <div class="mini-list">
                    <?php if ($products->num_rows > 0): ?>
                        <?php while ($product = $products->fetch_assoc()): ?>
                            <div class="mini-item">
                                <img src="<?php echo product_img_src($product['gambar'] ?? null); ?>" alt="<?php echo htmlspecialchars($product['nama_produk']); ?>">
                                <div class="mi-info">
                                    <div class="mi-name"><?php echo htmlspecialchars($product['nama_produk']); ?></div>
                                    <div class="mi-price">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></div>
                                </div>
                                <form method="POST">
                                    <input type="hidden" name="id_produk" value="<?php echo htmlspecialchars($product['id_produk']); ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" name="add_to_cart" class="icon-btn" aria-label="Tambah ke keranjang" title="Tambah ke keranjang">
                                        <?php echo icon('add', 24); ?>
                                    </button>
                                </form>
                                <form method="POST">
                                    <input type="hidden" name="id_produk" value="<?php echo htmlspecialchars($product['id_produk']); ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" name="reduce_product" class="icon-btn" aria-label="Kurangi dari keranjang" title="Kurangi dari keranjang">
                                        <?php echo icon('remove', 24); ?>
                                    </button>
                                </form>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </section>
        <?php else: ?>
            <div class="card" style="margin-top: 28px;">
                <div class="empty-state">
                    <div class="empty-icon">
                        <?php echo icon('cart', 24); ?>
                    </div>
                    <h3>Keranjang Anda masih kosong</h3>
                    <p>Jelajahi katalog alat kesehatan dan tambahkan produk yang Anda butuhkan.</p>
                    <a class="btn btn-primary" href="index.php">Jelajahi produk</a>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($purchases)): ?>
            <section style="margin-top: 48px;" aria-label="Struk pembelian">
                <h2 style="font-size: 1.25rem; margin-bottom: 16px;">Struk pembelian</h2>
                <div class="receipt">
                    <p style="font-weight: 700;">Detail pembelian</p>
                    <ul>
                        <?php foreach ($purchases as $item): ?>
                            <li>
                                <span class="r-name"><?php echo htmlspecialchars($item['name']); ?> × <?php echo (int) $item['quantity']; ?></span>
                                <span class="r-val">Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="r-total">
                        <span>Total</span>
                        <span>Rp <?php echo number_format(array_sum(array_column($purchases, 'subtotal')), 0, ',', '.'); ?></span>
                    </div>
                    <button id="downloadReceipt" class="btn btn-soft" style="margin-top: 18px;">
                        <?php echo icon('download', 18); ?>
                        Unduh Struk
                    </button>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <script>
        const downloadBtn = document.getElementById('downloadReceipt');
        if (downloadBtn) {
            downloadBtn.addEventListener('click', () => {
                if (!window.jspdf) {
                    downloadBtn.disabled = true;
                    downloadBtn.textContent = 'Unduhan tidak tersedia saat ini';
                    return;
                }
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF();
                doc.setFontSize(18);
                doc.text('Struk Pembelian', 14, 22);
                doc.setFontSize(12);
                doc.text('Detail Pembelian:', 14, 32);
                let y = 42;

                const items = <?php echo json_encode($purchases, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
                items.forEach(item => {
                    const line = `${item.name} (${item.quantity} x Rp ${item.price}) - Rp ${item.subtotal}`;
                    doc.text(line, 14, y);
                    y += 10;
                });

                const total = items.reduce((acc, item) => acc + item.subtotal, 0);
                doc.text(`Total: Rp ${total}`, 14, y);
                doc.save('struk_pembelian.pdf');
            });
        }
    </script>
</body>
</html>
