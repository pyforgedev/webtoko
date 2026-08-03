<?php
include "service/database.php";
require_once "service/icons.php";
session_start();

$error = '';
$success = '';
$purchases = [];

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

if (isset($_POST['add_to_cart'])) {
    $id_produk = $_POST['id_produk'];
    $quantity = $_POST['quantity'];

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

if (isset($_POST['checkout'])) {
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        $total = 0;
        $date = date('Y-m-d H:i:s');

        foreach ($_SESSION['cart'] as $id_produk => $quantity) {
            $sql = "UPDATE produk SET jumlah = jumlah - $quantity WHERE id_produk = '$id_produk'";
            $db->query($sql);

            $sql = "SELECT nama_produk, harga FROM produk WHERE id_produk = '$id_produk'";
            $result = $db->query($sql);
            $product = $result->fetch_assoc();
            $subtotal = $product['harga'] * $quantity;
            $total += $subtotal;

            $purchases[] = [
                'name' => $product['nama_produk'],
                'price' => $product['harga'],
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ];
        }

        unset($_SESSION['cart']);
        $success = "Pembelian berhasil! Total: Rp " . number_format($total, 0, ',', '.');
    } else {
        $error = "Keranjang belanja kosong!";
    }
}

$searchTerm = isset($_GET['q']) ? trim($_GET['q']) : '';
$kategoriFilter = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';
$produkList = [];

$kategoriList = [];
$resultKategori = $db->query("SELECT DISTINCT kategori FROM produk ORDER BY kategori ASC");

if ($resultKategori) {
    while ($row = $resultKategori->fetch_assoc()) {
        $kategoriList[] = $row['kategori'];
    }
}

$kategoriCounts = [];
$resultCount = $db->query("SELECT kategori, COUNT(*) AS jumlah FROM produk GROUP BY kategori");
if ($resultCount) {
    while ($row = $resultCount->fetch_assoc()) {
        $kategoriCounts[$row['kategori']] = (int) $row['jumlah'];
    }
}

if ($searchTerm !== '') {
    $stmt = $db->prepare("SELECT * FROM produk WHERE nama_produk LIKE ?");
    $keyword = "%" . $searchTerm . "%";
    $stmt->bind_param("s", $keyword);
    $stmt->execute();
    $result = $stmt->get_result();
    $produkList = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} elseif ($kategoriFilter !== '') {
    $stmt = $db->prepare("SELECT * FROM produk WHERE kategori = ?");
    $stmt->bind_param("s", $kategoriFilter);
    $stmt->execute();
    $result = $stmt->get_result();
    $produkList = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $result = $db->query("SELECT * FROM produk");
    $produkList = $result->fetch_all(MYSQLI_ASSOC);
}

$heroProduct = $produkList[0] ?? null;
$isLoggedIn = isset($_SESSION['is_login']) && $_SESSION['is_login'] === true;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="MedShop — toko alat kesehatan: tensimeter, termometer, oximeter, dan perlengkapan medis rumah tangga.">
    <title>MedShop — Toko Alat Kesehatan</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%231f6b4c'/%3E%3Cpath d='M32 18v28M18 32h28' stroke='%23fff' stroke-width='8' stroke-linecap='round'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="css/design-system.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/index.css">
</head>
<body>
    <a class="skip-link" href="#katalog">Langsung ke katalog</a>
    <?php include 'navbar.php'; ?>

    <section class="hero" aria-labelledby="hero-title">
        <div class="hero-inner">
            <div>
                <h1 id="hero-title">Kesehatan keluarga, <em>perlengkapan</em> yang tepat.</h1>
                <p class="hero-sub">Tensimeter, termometer, oximeter, hingga perlengkapan P3K — semua alat kesehatan rumah tangga terpercaya dalam satu toko.</p>

                <form class="hero-search" action="index.php" method="GET" role="search">
                    <label class="sr-only" for="hero-q">Cari produk</label>
                    <input id="hero-q" type="text" name="q" placeholder="Cari alat kesehatan…" value="<?php echo htmlspecialchars($searchTerm); ?>">
                    <button class="btn btn-primary" type="submit">
                        <?php echo icon('search', 20); ?>
                        Cari
                    </button>
                </form>

                <?php if (!empty($kategoriList)): ?>
                    <div class="hero-chips" aria-label="Kategori populer">
                        <a class="chip <?php echo $kategoriFilter === '' ? 'active' : ''; ?>" href="index.php">Semua</a>
                        <?php foreach (array_slice($kategoriList, 0, 5) as $kategori): ?>
                            <a class="chip <?php echo $kategoriFilter === $kategori ? 'active' : ''; ?>" href="?kategori=<?php echo urlencode($kategori); ?>">
                                <?php echo htmlspecialchars($kategori); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($heroProduct): ?>
                <div class="hero-visual" aria-hidden="true">
                    <div class="hero-card">
                        <img src="upload/<?php echo htmlspecialchars($heroProduct['gambar']); ?>" alt="">
                        <div class="hero-card-name"><?php echo htmlspecialchars($heroProduct['nama_produk']); ?></div>
                        <div class="hero-card-price">Rp <?php echo number_format($heroProduct['harga'], 0, ',', '.'); ?></div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <main id="katalog" class="catalog">
        <div>
            <?php if ($success): ?>
                <div class="alert alert-success" role="status">
                    <?php echo icon('check_circle', 24); ?>
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-error" role="alert">
                    <?php echo icon('error', 24); ?>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <div class="section-head">
                <h2>
                    <?php if ($searchTerm !== ''): ?>
                        Hasil pencarian
                    <?php elseif ($kategoriFilter !== ''): ?>
                        <?php echo htmlspecialchars($kategoriFilter); ?>
                    <?php else: ?>
                        Semua produk
                    <?php endif; ?>
                </h2>
                <span class="count"><?php echo count($produkList); ?> produk</span>
            </div>

            <?php if (empty($produkList)): ?>
                <div class="card">
                    <div class="empty-state">
                        <div class="empty-icon">
                            <?php echo icon('search_off', 24); ?>
                        </div>
                        <h3>Tidak ada produk ditemukan</h3>
                        <p>Coba kata kunci lain atau lihat kembali semua produk.</p>
                        <a class="btn btn-primary" href="index.php">Lihat semua produk</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($produkList as $product): ?>
                        <article class="product-card" aria-labelledby="prod-<?php echo htmlspecialchars($product['id_produk']); ?>">
                            <div class="product-thumb">
                                <span class="badge badge-cat"><?php echo htmlspecialchars($product['kategori'] ?? 'Umum'); ?></span>
                                <img src="<?php echo product_img_src($product['gambar'] ?? null); ?>" alt="<?php echo htmlspecialchars($product['nama_produk']); ?>" loading="lazy">
                            </div>
                            <div class="product-body">
                                <h3 class="product-name" id="prod-<?php echo htmlspecialchars($product['id_produk']); ?>"><?php echo htmlspecialchars($product['nama_produk']); ?></h3>
                                <?php if (!empty($product['deskripsi'])): ?>
                                    <p class="product-desc"><?php echo htmlspecialchars($product['deskripsi']); ?></p>
                                <?php endif; ?>
                                <div class="product-price">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></div>
                                <div class="product-actions">
                                    <button class="btn btn-ghost btn-sm" type="button" data-open-drawer
                                            data-gambar="<?php echo htmlspecialchars($product['gambar']); ?>"
                                            data-nama="<?php echo htmlspecialchars($product['nama_produk']); ?>"
                                            data-stok="<?php echo (int) $product['jumlah']; ?>"
                                            data-harga="<?php echo (int) $product['harga']; ?>"
                                            data-kategori="<?php echo htmlspecialchars($product['kategori'] ?? ''); ?>"
                                            data-deskripsi="<?php echo htmlspecialchars($product['deskripsi'] ?? ''); ?>"
                                            data-id="<?php echo htmlspecialchars($product['id_produk']); ?>">
                                        <?php echo icon('visibility', 18); ?>
                                        Detail
                                    </button>
                                    <form method="POST">
                                        <input type="hidden" name="id_produk" value="<?php echo htmlspecialchars($product['id_produk']); ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <?php if ($isLoggedIn): ?>
                                            <button class="btn btn-primary btn-sm" name="add_to_cart">
                                                <?php echo icon('cart', 18); ?>
                                                Beli
                                            </button>
                                        <?php else: ?>
                                            <a class="btn btn-primary btn-sm" href="login.php">
                                                <?php echo icon('cart', 18); ?>
                                                Beli
                                            </a>
                                        <?php endif; ?>
                                    </form>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <aside class="sidebar-card" aria-label="Kategori Produk">
            <h2>Kategori</h2>
            <ul class="cat-list">
                <li>
                    <a href="index.php" class="<?php echo $kategoriFilter === '' && $searchTerm === '' ? 'active' : ''; ?>">
                        Semua produk
                        <span class="count"><?php echo count($produkList); ?></span>
                    </a>
                </li>
                <?php if (!empty($kategoriList)): ?>
                    <?php foreach ($kategoriList as $kategori): ?>
                        <li>
                            <a href="?kategori=<?php echo urlencode($kategori); ?>" class="<?php echo $kategoriFilter === $kategori ? 'active' : ''; ?>">
                                <?php echo htmlspecialchars($kategori); ?>
                                <span class="count"><?php echo $kategoriCounts[$kategori] ?? 0; ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li><em class="muted">Belum ada kategori</em></li>
                <?php endif; ?>
            </ul>
        </aside>
    </main>

    <div id="productDrawerBackdrop" class="drawer-backdrop"></div>
    <div id="productDrawer" class="drawer" role="dialog" aria-modal="true" aria-labelledby="drawer-title">
        <div class="drawer-head">
            <h3 id="drawer-title">Detail produk</h3>
            <button class="icon-btn" type="button" id="drawerClose" aria-label="Tutup">
                <?php echo icon('close', 24); ?>
            </button>
        </div>
        <div class="drawer-body">
            <img id="drawerImage" class="drawer-img" src="" alt="Produk">
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <span id="drawerKategori" class="badge badge-cat"></span>
                <span id="drawerStok" class="badge badge-stock"></span>
            </div>
            <h3 id="drawerName" style="font-size: 1.4rem;"></h3>
            <div id="drawerHarga" class="product-price" style="font-size: 1.3rem;"></div>
            <p id="drawerDeskripsi" class="muted" style="font-size: 0.95rem;"></p>
            <?php if ($isLoggedIn): ?>
                <form method="POST" id="drawerForm">
                    <input type="hidden" name="id_produk" id="drawerId" value="">
                    <div class="field">
                        <label for="drawerQty">Jumlah</label>
                        <input type="number" name="quantity" id="drawerQty" value="1" min="1" max="999">
                    </div>
                    <button class="btn btn-primary btn-block" name="add_to_cart" style="margin-top: 14px;">
                        <?php echo icon('cart', 20); ?>
                        Tambah ke keranjang
                    </button>
                </form>
            <?php else: ?>
                <a class="btn btn-primary btn-block" href="login.php">
                    <?php echo icon('login', 20); ?>
                    Masuk untuk membeli
                </a>
            <?php endif; ?>
        </div>
    </div>

    <script>
        const backdrop = document.getElementById('productDrawerBackdrop');
        const drawer = document.getElementById('productDrawer');

        function formatRp(n) {
            return 'Rp ' + Number(n).toLocaleString('id-ID');
        }

        document.querySelectorAll('[data-open-drawer]').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('drawerImage').src = btn.dataset.gambar ? 'upload/' + btn.dataset.gambar : <?php echo json_encode(product_img_src(null)); ?>;
                document.getElementById('drawerImage').alt = btn.dataset.nama;
                document.getElementById('drawerName').textContent = btn.dataset.nama;
                document.getElementById('drawerKategori').textContent = btn.dataset.kategori || 'Umum';
                const stok = parseInt(btn.dataset.stok, 10);
                const stokBadge = document.getElementById('drawerStok');
                stokBadge.textContent = stok > 0 ? 'Stok: ' + stok : 'Stok habis';
                stokBadge.className = 'badge ' + (stok > 0 ? 'badge-stock' : 'badge-out');
                document.getElementById('drawerHarga').textContent = formatRp(btn.dataset.harga);
                document.getElementById('drawerDeskripsi').textContent = btn.dataset.deskripsi || 'Belum ada deskripsi untuk produk ini.';
                document.getElementById('drawerId').value = btn.dataset.id;
                const qty = document.getElementById('drawerQty');
                if (qty) { qty.value = 1; qty.max = stok; }
                drawer.classList.add('open');
                backdrop.classList.add('open');
                document.body.style.overflow = 'hidden';
            });
        });

        function closeDrawer() {
            drawer.classList.remove('open');
            backdrop.classList.remove('open');
            document.body.style.overflow = '';
        }

        document.getElementById('drawerClose').addEventListener('click', closeDrawer);
        backdrop.addEventListener('click', closeDrawer);
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeDrawer();
        });
    </script>
</body>
</html>
