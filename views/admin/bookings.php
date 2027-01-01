<div class="admin-page-head">
  <div>
    <h1>Quản lý đơn đặt phòng</h1>
    <p>Xác nhận, hoàn tất hoặc hủy đơn đặt phòng của khách hàng. Trạng thái sẽ cập nhật ngay trên trang tra cứu của khách.</p>
  </div>
</div>

<div class="filter-tabs">
  <a href="<?= e(url_page('admin_bookings')) ?>" class="tab-pill <?= $statusFilter === '' ? 'active' : '' ?>">
    Tất cả (<?= e($stats['total_bookings']) ?>)
  </a>
  <a href="<?= e(url_page('admin_bookings', ['status' => 'pending'])) ?>" class="tab-pill <?= $statusFilter === 'pending' ? 'active' : '' ?>">
    Chờ xác nhận (<?= e($stats['pending_bookings']) ?>)
  </a>
  <a href="<?= e(url_page('admin_bookings', ['status' => 'confirmed'])) ?>" class="tab-pill <?= $statusFilter === 'confirmed' ? 'active' : '' ?>">
    Đã xác nhận (<?= e($stats['confirmed_bookings']) ?>)
  </a>
  <a href="<?= e(url_page('admin_bookings', ['status' => 'completed'])) ?>" class="tab-pill <?= $statusFilter === 'completed' ? 'active' : '' ?>">
    Hoàn thành (<?= e($stats['completed_bookings']) ?>)
  </a>
  <a href="<?= e(url_page('admin_bookings', ['status' => 'cancelled'])) ?>" class="tab-pill <?= $statusFilter === 'cancelled' ? 'active' : '' ?>">
    Đã hủy (<?= e($stats['cancelled_bookings']) ?>)
  </a>
</div>

<section class="admin-panel">
  <div class="table-responsive">
    <table class="data-table">
      <thead>
        <tr>
          <th>Mã đơn &amp; Ngày tạo</th>
          <th>Khách hàng</th>
          <th>Phòng &amp; Lưu trú</th>
          <th>Tổng tiền</th>
          <th>Trạng thái</th>
          <th>Cập nhật trạng thái</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($bookings)): ?>
          <tr><td colspan="6" class="text-center">Không có đơn đặt phòng nào trong mục này.</td></tr>
        <?php else: ?>
          <?php foreach ($bookings as $b): ?>
            <?php $st = booking_status_meta($b['status']); ?>
            <tr>
              <td>
                <strong><?= e($b['booking_code']) ?></strong><br>
                <small class="text-muted"><?= e(format_datetime_vn($b['created_at'])) ?></small>
              </td>
              <td>
                <strong><?= e($b['customer_name']) ?></strong><br>
                <small><?= e($b['customer_phone']) ?></small>
                <?php if (!empty($b['customer_email'])): ?>
                  <br><small class="text-muted"><?= e($b['customer_email']) ?></small>
                <?php endif; ?>
              </td>
              <td>
                <strong>[<?= e($b['room_code']) ?>] <?= e($b['room_name']) ?></strong><br>
                <small><?= e(format_date_vn($b['check_in'])) ?> → <?= e(format_date_vn($b['check_out'])) ?> (<?= e($b['nights']) ?> đêm · <?= e($b['guests_count']) ?> khách)</small>
                <?php if (!empty($b['notes'])): ?>
                  <br><small class="text-muted">Ghi chú: <?= e($b['notes']) ?></small>
                <?php endif; ?>
              </td>
              <td><strong><?= e(format_vnd($b['total_price'])) ?></strong></td>
              <td><span class="badge <?= e($st['class']) ?>"><?= e($st['label']) ?></span></td>
              <td>
                <div class="action-row">
                  <?php if ($b['status'] === 'pending'): ?>
                    <form method="post" action="<?= e(url_page('admin_bookings')) ?>">
                      <?= csrf_field() ?>
                      <input type="hidden" name="booking_id" value="<?= e($b['id']) ?>">
                      <input type="hidden" name="new_status" value="confirmed">
                      <input type="hidden" name="filter_status" value="<?= e($statusFilter) ?>">
                      <button type="submit" class="btn btn-primary btn-xs">Xác nhận</button>
                    </form>
                  <?php endif; ?>

                  <?php if ($b['status'] === 'confirmed'): ?>
                    <form method="post" action="<?= e(url_page('admin_bookings')) ?>">
                      <?= csrf_field() ?>
                      <input type="hidden" name="booking_id" value="<?= e($b['id']) ?>">
                      <input type="hidden" name="new_status" value="completed">
                      <input type="hidden" name="filter_status" value="<?= e($statusFilter) ?>">
                      <button type="submit" class="btn btn-outline btn-xs">Hoàn thành</button>
                    </form>
                  <?php endif; ?>

                  <?php if (in_array($b['status'], ['pending', 'confirmed'], true)): ?>
                    <form method="post" action="<?= e(url_page('admin_bookings')) ?>" data-confirm="Bạn muốn hủy đơn <?= e($b['booking_code']) ?>?">
                      <?= csrf_field() ?>
                      <input type="hidden" name="booking_id" value="<?= e($b['id']) ?>">
                      <input type="hidden" name="new_status" value="cancelled">
                      <input type="hidden" name="filter_status" value="<?= e($statusFilter) ?>">
                      <button type="submit" class="btn btn-danger btn-xs">Hủy đơn</button>
                    </form>
                  <?php endif; ?>

                  <a href="<?= e(url_page('booking_confirm', ['code' => $b['booking_code']])) ?>" target="_blank" rel="noopener" class="btn btn-ghost btn-xs">Phiếu</a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
