<section class="page-banner">
  <div class="container">
    <span class="section-kicker">Kiểm tra đơn đặt phòng</span>
    <h1>Tra cứu trạng thái đặt phòng</h1>
    <p>Nhập mã đặt phòng (ví dụ: <strong>HSTV-20261220-1001</strong>) hoặc số điện thoại bạn đã dùng để đặt phòng.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <form class="lookup-form" method="get" action="index.php">
      <input type="hidden" name="page" value="lookup">
      <input
        type="text"
        name="q"
        placeholder="Nhập mã đặt phòng (HSTV-...) hoặc số điện thoại (VD: 0912345678)"
        value="<?= e($query) ?>"
        required
      >
      <button type="submit" class="btn btn-primary">Tra cứu ngay</button>
    </form>

    <div class="lookup-hints">
      Gợi ý dữ liệu mẫu để thử nhanh:
      <a href="<?= e(url_page('lookup', ['q' => 'HSTV-20261220-1001'])) ?>">HSTV-20261220-1001</a> ·
      <a href="<?= e(url_page('lookup', ['q' => 'HSTV-20261222-1003'])) ?>">HSTV-20261222-1003</a> ·
      <a href="<?= e(url_page('lookup', ['q' => '0987654321'])) ?>">0987654321</a>
    </div>

    <?php if ($searched): ?>
      <?php if (empty($results)): ?>
        <div class="empty-state">
          <h3>Không tìm thấy đơn đặt phòng phù hợp</h3>
          <p>Không có đơn nào khớp với từ khóa “<strong><?= e($query) ?></strong>”. Vui lòng kiểm tra lại mã đơn hoặc số điện thoại.</p>
          <a href="<?= e(url_page('contact')) ?>" class="btn btn-outline">Liên hệ lễ tân hỗ trợ</a>
        </div>
      <?php else: ?>
        <div class="lookup-results">
          <h2>Tìm thấy <?= count($results) ?> đơn đặt phòng</h2>
          <?php foreach ($results as $b): ?>
            <?php $st = booking_status_meta($b['status']); ?>
            <article class="lookup-card">
              <div class="lookup-card-top">
                <div>
                  <span class="booking-code-chip"><?= e($b['booking_code']) ?></span>
                  <h3>[<?= e($b['room_code']) ?>] <?= e($b['room_name']) ?></h3>
                </div>
                <span class="badge badge-lg <?= e($st['class']) ?>"><?= e($st['label']) ?></span>
              </div>

              <div class="lookup-card-grid">
                <div><small>Khách hàng</small><strong><?= e($b['customer_name']) ?></strong></div>
                <div><small>Số điện thoại</small><strong><?= e($b['customer_phone']) ?></strong></div>
                <div><small>Nhận – Trả phòng</small><strong><?= e(format_date_vn($b['check_in'])) ?> → <?= e(format_date_vn($b['check_out'])) ?></strong></div>
                <div><small>Số đêm &amp; khách</small><strong><?= e($b['nights']) ?> đêm · <?= e($b['guests_count']) ?> khách</strong></div>
                <div><small>Tổng tiền dự kiến</small><strong class="text-primary"><?= e(format_vnd($b['total_price'])) ?></strong></div>
              </div>

              <?php if (!empty($b['notes'])): ?>
                <p class="lookup-note"><strong>Ghi chú:</strong> <?= e($b['notes']) ?></p>
              <?php endif; ?>

              <div class="lookup-card-foot">
                <small>Ngày tạo đơn: <?= e(format_datetime_vn($b['created_at'])) ?></small>
                <a href="<?= e(url_page('booking_confirm', ['code' => $b['booking_code']])) ?>" class="btn btn-outline btn-sm">Xem phiếu xác nhận</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
