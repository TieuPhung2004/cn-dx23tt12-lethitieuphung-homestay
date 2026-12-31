<div class="admin-page-head">
  <div>
    <h1>Tổng quan hệ thống <?= e(APP_NAME) ?></h1>
    <p>Theo dõi nhanh tình trạng phòng, đơn đặt phòng mới và doanh thu dự kiến.</p>
  </div>
  <div class="admin-head-actions">
    <a href="<?= e(url_page('admin_bookings', ['status' => 'pending'])) ?>" class="btn btn-primary btn-sm">Xử lý đơn chờ (<?= e($stats['pending_bookings']) ?>)</a>
    <a href="<?= e(url_page('admin_rooms')) ?>" class="btn btn-outline btn-sm">Quản lý phòng</a>
  </div>
</div>

<div class="stat-grid">
  <div class="stat-card">
    <span class="stat-label">Tổng số phòng</span>
    <strong class="stat-value"><?= e($stats['total_rooms']) ?></strong>
    <small>Đang trống: <?= e($stats['available_rooms']) ?> · Bảo trì: <?= e($stats['maintenance_rooms']) ?></small>
  </div>

  <div class="stat-card stat-card-warning">
    <span class="stat-label">Đơn chờ xác nhận</span>
    <strong class="stat-value"><?= e($stats['pending_bookings']) ?></strong>
    <small>Cần liên hệ khách sớm</small>
  </div>

  <div class="stat-card stat-card-success">
    <span class="stat-label">Đơn đã xác nhận</span>
    <strong class="stat-value"><?= e($stats['confirmed_bookings']) ?></strong>
    <small>Hoàn thành: <?= e($stats['completed_bookings']) ?> · Đã hủy: <?= e($stats['cancelled_bookings']) ?></small>
  </div>

  <div class="stat-card stat-card-primary">
    <span class="stat-label">Doanh thu dự kiến</span>
    <strong class="stat-value"><?= e(format_vnd($stats['expected_revenue'])) ?></strong>
    <small>Đã xác nhận/hoàn tất: <?= e(format_vnd($stats['confirmed_revenue'])) ?></small>
  </div>
</div>

<div class="admin-grid-2">
  <section class="admin-panel">
    <div class="panel-head">
      <h2>Đơn đặt phòng mới nhất</h2>
      <a href="<?= e(url_page('admin_bookings')) ?>" class="btn btn-ghost btn-sm">Xem tất cả →</a>
    </div>
    <div class="table-responsive">
      <table class="data-table">
        <thead>
          <tr>
            <th>Mã đơn</th>
            <th>Khách hàng</th>
            <th>Phòng</th>
            <th>Lưu trú</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentBookings)): ?>
            <tr><td colspan="6" class="text-center">Chưa có đơn đặt phòng nào.</td></tr>
          <?php else: ?>
            <?php foreach ($recentBookings as $b): ?>
              <?php $st = booking_status_meta($b['status']); ?>
              <tr>
                <td><strong><?= e($b['booking_code']) ?></strong></td>
                <td>
                  <?= e($b['customer_name']) ?><br>
                  <small class="text-muted"><?= e($b['customer_phone']) ?></small>
                </td>
                <td>[<?= e($b['room_code']) ?>] <?= e($b['room_name']) ?></td>
                <td>
                  <?= e(format_date_vn($b['check_in'])) ?> → <?= e(format_date_vn($b['check_out'])) ?><br>
                  <small class="text-muted"><?= e($b['nights']) ?> đêm · <?= e($b['guests_count']) ?> khách</small>
                </td>
                <td><strong><?= e(format_vnd($b['total_price'])) ?></strong></td>
                <td><span class="badge <?= e($st['class']) ?>"><?= e($st['label']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="admin-panel">
    <div class="panel-head">
      <h2>Tình trạng các hạng phòng</h2>
      <a href="<?= e(url_page('admin_rooms')) ?>" class="btn btn-ghost btn-sm">Chỉnh sửa →</a>
    </div>
    <div class="room-mini-list">
      <?php foreach ($rooms as $r): ?>
        <?php $rm = room_status_meta($r['status']); ?>
        <div class="room-mini-item">
          <img src="<?= e($r['image_path']) ?>" alt="<?= e($r['name']) ?>">
          <div class="room-mini-info">
            <strong>[<?= e($r['room_code']) ?>] <?= e($r['name']) ?></strong>
            <small><?= e(room_type_label($r['room_type'])) ?> · <?= e(format_vnd($r['price_per_night'])) ?>/đêm</small>
          </div>
          <span class="badge <?= e($rm['class']) ?>"><?= e($rm['label']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
    <?php if ($stats['new_contacts'] > 0): ?>
      <div class="alert alert-info mt-16">
        Hiện có <strong><?= e($stats['new_contacts']) ?></strong> tin nhắn liên hệ mới chưa phản hồi.
        <a href="<?= e(url_page('admin_contacts')) ?>">Xem ngay →</a>
      </div>
    <?php endif; ?>
  </section>
</div>
