<?php
$statusMeta = booking_status_meta($booking['status']);
?>

<section class="section">
  <div class="container">
    <div class="receipt-card">
      <div class="receipt-head">
        <div class="receipt-check" aria-hidden="true">✓</div>
        <div>
          <span class="section-kicker">Phiếu xác nhận đặt phòng</span>
          <h1>Cảm ơn bạn đã đặt phòng tại <?= e(APP_NAME) ?>!</h1>
          <p>Vui lòng lưu lại mã đặt phòng bên dưới để tra cứu trạng thái hoặc xuất trình khi nhận phòng.</p>
        </div>
      </div>

      <div class="receipt-code-bar">
        <div>
          <small>Mã đặt phòng của bạn</small>
          <strong class="booking-code-big"><?= e($booking['booking_code']) ?></strong>
        </div>
        <span class="badge badge-lg <?= e($statusMeta['class']) ?>"><?= e($statusMeta['label']) ?></span>
      </div>

      <div class="receipt-grid">
        <div class="receipt-box">
          <h3>Thông tin lưu trú</h3>
          <dl class="kv-list">
            <div><dt>Phòng đã đặt</dt><dd><strong>[<?= e($booking['room_code']) ?>] <?= e($booking['room_name']) ?></strong></dd></div>
            <div><dt>Loại phòng</dt><dd><?= e(room_type_label($booking['room_type'])) ?></dd></div>
            <div><dt>Ngày nhận phòng</dt><dd><?= e(format_date_vn($booking['check_in'])) ?> (từ <?= e(APP_CHECKIN_TIME) ?>)</dd></div>
            <div><dt>Ngày trả phòng</dt><dd><?= e(format_date_vn($booking['check_out'])) ?> (trước <?= e(APP_CHECKOUT_TIME) ?>)</dd></div>
            <div><dt>Số đêm / Số khách</dt><dd><?= e($booking['nights']) ?> đêm · <?= e($booking['guests_count']) ?> khách</dd></div>
          </dl>
        </div>

        <div class="receipt-box">
          <h3>Thông tin khách hàng</h3>
          <dl class="kv-list">
            <div><dt>Họ và tên</dt><dd><strong><?= e($booking['customer_name']) ?></strong></dd></div>
            <div><dt>Số điện thoại</dt><dd><?= e($booking['customer_phone']) ?></dd></div>
            <div><dt>Email</dt><dd><?= e($booking['customer_email'] !== '' ? $booking['customer_email'] : 'Không cung cấp') ?></dd></div>
            <div><dt>Thời gian gửi đơn</dt><dd><?= e(format_datetime_vn($booking['created_at'])) ?></dd></div>
            <div><dt>Ghi chú</dt><dd><?= e($booking['notes'] !== '' ? $booking['notes'] : 'Không có ghi chú') ?></dd></div>
          </dl>
        </div>
      </div>

      <div class="receipt-total-bar">
        <div>
          <span>Chi tiết giá: <?= e(format_vnd($booking['price_per_night'])) ?> × <?= e($booking['nights']) ?> đêm</span>
          <small>Chưa cần thanh toán trước — lễ tân sẽ liên hệ xác nhận qua số <?= e($booking['customer_phone']) ?>.</small>
        </div>
        <div class="receipt-total-amount">
          <small>Tổng tiền dự kiến</small>
          <strong><?= e(format_vnd($booking['total_price'])) ?></strong>
        </div>
      </div>

      <div class="receipt-actions no-print">
        <button type="button" class="btn btn-primary" onclick="window.print()">In phiếu xác nhận</button>
        <a href="<?= e(url_page('lookup', ['q' => $booking['booking_code']])) ?>" class="btn btn-outline">Tra cứu trạng thái đơn</a>
        <a href="<?= e(url_page('home')) ?>" class="btn btn-ghost">Về Trang chủ</a>
      </div>
    </div>
  </div>
</section>
