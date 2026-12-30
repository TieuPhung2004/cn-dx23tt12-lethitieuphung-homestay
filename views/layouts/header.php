<?php
$flashes = get_flashes();
$currentNav = $activeNav ?? 'home';
$adminUser = current_admin();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? APP_NAME) ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="<?= e(url_page('home')) ?>">
      <span class="brand-mark" aria-hidden="true">
        <svg viewBox="0 0 36 36" fill="none">
          <rect width="36" height="36" rx="10" fill="#0f766e"/>
          <path d="M8 19.5L18 11l10 8.5" stroke="#fef3c7" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M12 18.5V26h12v-7.5" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
          <rect x="16" y="21" width="4" height="5" rx="1" fill="#fbbf24"/>
        </svg>
      </span>
      <span class="brand-text">
        <strong><?= e(APP_NAME) ?></strong>
        <small>Trà Vinh Homestay</small>
      </span>
    </a>

    <button class="nav-toggle" type="button" id="navToggle" aria-label="Mở menu điều hướng" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>

    <nav class="main-nav" id="mainNav">
      <a href="<?= e(url_page('home')) ?>" class="<?= $currentNav === 'home' ? 'active' : '' ?>">Trang chủ</a>
      <a href="<?= e(url_page('rooms')) ?>" class="<?= $currentNav === 'rooms' ? 'active' : '' ?>">Phòng nghỉ</a>
      <a href="<?= e(url_page('booking')) ?>" class="<?= $currentNav === 'booking' ? 'active' : '' ?>">Đặt phòng</a>
      <a href="<?= e(url_page('lookup')) ?>" class="<?= $currentNav === 'lookup' ? 'active' : '' ?>">Tra cứu đơn</a>
      <a href="<?= e(url_page('contact')) ?>" class="<?= $currentNav === 'contact' ? 'active' : '' ?>">Liên hệ</a>
      <?php if ($adminUser): ?>
        <a href="<?= e(url_page('admin_dashboard')) ?>" class="btn btn-outline btn-sm">Quản trị</a>
      <?php else: ?>
        <a href="<?= e(url_page('admin_login')) ?>" class="btn btn-outline btn-sm">Đăng nhập Admin</a>
      <?php endif; ?>
      <a href="<?= e(url_page('booking')) ?>" class="btn btn-primary btn-sm">Đặt phòng ngay</a>
    </nav>
  </div>
</header>

<?php if (!empty($flashes)): ?>
  <div class="container flash-stack">
    <?php foreach ($flashes as $flash): ?>
      <div class="alert alert-<?= e($flash['type']) ?>">
        <?= e($flash['message']) ?>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<main class="site-main">
