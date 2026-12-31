<?php
$flashes = get_flashes();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? ('Đăng nhập Quản trị - ' . APP_NAME)) ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">
  <div class="login-card">
    <div class="login-brand">
      <span class="brand-mark" aria-hidden="true">
        <svg viewBox="0 0 36 36" fill="none">
          <rect width="36" height="36" rx="10" fill="#0f766e"/>
          <path d="M8 19.5L18 11l10 8.5" stroke="#fef3c7" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M12 18.5V26h12v-7.5" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
          <rect x="16" y="21" width="4" height="5" rx="1" fill="#fbbf24"/>
        </svg>
      </span>
      <div>
        <h1>Quản trị <?= e(APP_NAME) ?></h1>
        <p>Đăng nhập để quản lý phòng, tiện ích và đơn đặt phòng</p>
      </div>
    </div>

    <?php foreach ($flashes as $flash): ?>
      <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endforeach; ?>

    <?php if (!empty($error)): ?>
      <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url_page('admin_login')) ?>" id="adminLoginForm">
      <?= csrf_field() ?>

      <div class="form-group">
        <label for="adm-id">Tên đăng nhập hoặc Email</label>
        <input id="adm-id" type="text" name="identifier" placeholder="admin@homestaytv.vn hoặc admin" value="<?= e($identifier) ?>" required autofocus>
      </div>

      <div class="form-group">
        <label for="adm-pw">Mật khẩu</label>
        <input id="adm-pw" type="password" name="password" placeholder="Nhập mật khẩu quản trị" required>
      </div>

      <button type="submit" class="btn btn-primary btn-lg btn-block">Đăng nhập hệ thống</button>
    </form>

    <div class="demo-box">
      <div class="demo-box-title">Tài khoản Demo để thuyết trình nhanh</div>
      <div class="demo-btns">
        <button type="button" class="btn btn-outline btn-sm" data-demo-user="admin@homestaytv.vn" data-demo-pass="admin123">
          Điền nhanh Admin (admin@homestaytv.vn / admin123)
        </button>
        <button type="button" class="btn btn-ghost btn-sm" data-demo-user="letan@homestaytv.vn" data-demo-pass="123456">
          Điền nhanh Lễ tân (letan@homestaytv.vn / 123456)
        </button>
      </div>
    </div>

    <div class="login-back">
      <a href="<?= e(url_page('home')) ?>">← Quay lại trang khách hàng <?= e(APP_NAME) ?></a>
    </div>
  </div>

  <script src="assets/js/main.js"></script>
</body>
</html>
