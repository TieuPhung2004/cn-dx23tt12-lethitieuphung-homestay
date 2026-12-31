<?php
$flashes = get_flashes();
$adminUser = current_admin();
$activeAdminNav = $adminNav ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? ('Quản trị - ' . APP_NAME)) ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="admin-body">
<div class="admin-shell">
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-brand">
      <a href="<?= e(url_page('admin_dashboard')) ?>">
        <strong><?= e(APP_NAME) ?></strong>
        <span>Hệ thống Quản trị</span>
      </a>
    </div>

    <nav class="admin-menu">
      <a href="<?= e(url_page('admin_dashboard')) ?>" class="<?= $activeAdminNav === 'dashboard' ? 'active' : '' ?>">
        <span>Tổng quan &amp; Thống kê</span>
      </a>
      <a href="<?= e(url_page('admin_bookings')) ?>" class="<?= $activeAdminNav === 'bookings' ? 'active' : '' ?>">
        <span>Quản lý đơn đặt phòng</span>
      </a>
      <a href="<?= e(url_page('admin_rooms')) ?>" class="<?= $activeAdminNav === 'rooms' ? 'active' : '' ?>">
        <span>Quản lý phòng nghỉ</span>
      </a>
      <a href="<?= e(url_page('admin_amenities')) ?>" class="<?= $activeAdminNav === 'amenities' ? 'active' : '' ?>">
        <span>Quản lý tiện ích</span>
      </a>
      <a href="<?= e(url_page('admin_contacts')) ?>" class="<?= $activeAdminNav === 'contacts' ? 'active' : '' ?>">
        <span>Liên hệ &amp; Góp ý</span>
      </a>
      <div class="admin-menu-sep"></div>
      <a href="<?= e(url_page('home')) ?>" target="_blank" rel="noopener">
        <span>Xem trang khách hàng ↗</span>
      </a>
      <a href="<?= e(url_page('admin_logout')) ?>" class="menu-logout">
        <span>Đăng xuất</span>
      </a>
    </nav>
  </aside>

  <div class="admin-main">
    <header class="admin-topbar">
      <button class="nav-toggle admin-toggle" type="button" id="adminToggle" aria-label="Bật/tắt menu quản trị">
        <span></span><span></span><span></span>
      </button>
      <div class="admin-topbar-title">
        <strong><?= e($pageTitle ?? 'Quản trị Homestay TV') ?></strong>
      </div>
      <div class="admin-user-chip">
        <span class="user-avatar"><?= e(mb_substr((string) ($adminUser['full_name'] ?? 'A'), 0, 1)) ?></span>
        <div>
          <strong><?= e($adminUser['full_name'] ?? 'Quản trị viên') ?></strong>
          <small><?= e($adminUser['email'] ?? '') ?></small>
        </div>
      </div>
    </header>

    <div class="admin-content">
      <?php if (!empty($flashes)): ?>
        <div class="flash-stack">
          <?php foreach ($flashes as $flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>">
              <?= e($flash['message']) ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php require $contentView; ?>
    </div>
  </div>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>
