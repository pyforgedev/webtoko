<?php
require_once "service/icons.php";

$cartCount = isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>
<header class="topbar" role="banner">
  <a class="topbar-logo" href="index.php" aria-label="MedShop — Toko Alat Kesehatan">
    <span class="logo-mark" aria-hidden="true">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
        <path d="M12 5v14M5 12h14" />
      </svg>
    </span>
    <span class="logo-word">Med<em>Shop</em></span>
  </a>

  <nav class="topbar-actions" aria-label="Navigasi utama">
    <a class="icon-btn" href="keranjang.php" aria-label="Keranjang belanja" title="Keranjang belanja">
      <?php echo icon('cart', 24); ?>
      <?php if ($cartCount > 0): ?>
        <span class="cart-count" aria-label="Keranjang belanja: <?php echo $cartCount; ?> item"><?php echo $cartCount; ?></span>
      <?php endif; ?>
    </a>

    <?php if (isset($_SESSION['is_login']) && $_SESSION['is_login'] === true): ?>
      <span class="user-chip">
        <span class="avatar" aria-hidden="true"><?php echo htmlspecialchars(mb_substr($_SESSION['username'], 0, 1)); ?></span>
        <span class="chip-name"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
      </span>
      <form action="logout.php" method="POST">
        <button class="icon-btn" type="submit" name="logout" aria-label="Logout" title="Logout">
          <?php echo icon('logout', 24); ?>
        </button>
      </form>
    <?php else: ?>
      <a class="btn btn-soft btn-sm" href="login.php">
        <?php echo icon('login', 18); ?>
        Masuk
      </a>
    <?php endif; ?>
  </nav>
</header>
