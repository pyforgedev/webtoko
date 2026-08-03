<?php
require_once "service/icons.php";

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar" aria-label="Navigasi admin">
  <a class="sidebar-logo" href="dashboard.php">
    <span class="logo-mark" aria-hidden="true">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
        <path d="M12 5v14M5 12h14" />
      </svg>
    </span>
    <span>
      <span class="logo-word">Med<em>Shop</em></span>
      <small>Panel Admin</small>
    </span>
  </a>

  <nav class="sidebar-nav">
    <a class="sidebar-link <?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
      <?php echo icon('dashboard', 24); ?> Dashboard
    </a>
    <a class="sidebar-link <?php echo $currentPage === 'admin.php' ? 'active' : ''; ?>" href="admin.php">
      <?php echo icon('package', 24); ?> Produk
    </a>
    <a class="sidebar-link <?php echo $currentPage === 'lihat_users.php' ? 'active' : ''; ?>" href="lihat_users.php">
      <?php echo icon('users', 24); ?> Lihat Users
    </a>
    <a class="sidebar-link <?php echo $currentPage === 'edit_user.php' ? 'active' : ''; ?>" href="edit_user.php">
      <?php echo icon('user', 24); ?> Edit User
    </a>
  </nav>

  <div class="sidebar-foot">
    <?php if (isset($_SESSION['is_login_admin']) && $_SESSION['is_login_admin'] === true): ?>
      <form action="logout_admin.php" method="POST">
        <button class="sidebar-link" type="submit" name="logout">
          <?php echo icon('logout', 24); ?> Logout
        </button>
      </form>
    <?php else: ?>
      <a class="sidebar-link" href="login_admin.php">
        <?php echo icon('login', 24); ?> Login Admin
      </a>
    <?php endif; ?>
  </div>
</aside>
