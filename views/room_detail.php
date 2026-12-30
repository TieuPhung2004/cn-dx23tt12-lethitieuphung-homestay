<?php
$statusMeta = room_status_meta($room['status']);
$amenityTags = array_filter(array_map('trim', explode(',', (string) $room['amenities_text'])));
$bookParams = ['room_id' => $room['id']];
if ($prefillIn !== '') {
    $bookParams['check_in'] = $prefillIn;
}
if ($prefillOut !== '') {
    $bookParams['check_out'] = $prefillOut;
}
if ($prefillGuest > 0) {
    $bookParams['guests'] = min($prefillGuest, (int) $room['max_guests']);
}
?>

<section class="section">
  <div class="container">
    <nav class="breadcrumb" aria-label="Đường dẫn">
      <a href="<?= e(url_page('home')) ?>">Trang chủ</a>
      <span>/</span>
      <a href="<?= e(url_page('rooms')) ?>">Danh sách phòng</a>
      <span>/</span>
      <strong><?= e($room['name']) ?></strong>
    </nav>

    <div class="detail-grid">
      <div class="detail-main">
        <div class="detail-hero-img">
          <img src="<?= e($room['image_path']) ?>" alt="<?= e($room['name']) ?>">
          <span class="room-type-pill"><?= e(room_type_label($room['room_type'])) ?></span>
          <span class="badge <?= e($statusMeta['class']) ?> room-status-pill"><?= e($statusMeta['label']) ?></span>
        </div>

        <div class="detail-header">
          <div>
            <span class="room-code-label">Mã phòng: <?= e($room['room_code']) ?></span>
            <h1><?= e($room['name']) ?></h1>
          </div>
          <div class="detail-price">
            <strong><?= e(format_vnd($room['price_per_night'])) ?></strong>
            <span>/ đêm</span>
          </div>
        </div>

        <div class="spec-pills">
          <div class="spec-item">
            <small>Diện tích</small>
            <strong><?= e($room['area_sqm']) ?> m²</strong>
          </div>
          <div class="spec-item">
            <small>Sức chứa tối đa</small>
            <strong><?= e($room['max_guests']) ?> khách</strong>
          </div>
          <div class="spec-item">
            <small>Bố trí giường</small>
            <strong><?= e($room['bed_info']) ?></strong>
          </div>
          <div class="spec-item">
            <small>Nhận / Trả phòng</small>
            <strong><?= e(APP_CHECKIN_TIME) ?> / <?= e(APP_CHECKOUT_TIME) ?></strong>
          </div>
        </div>

        <div class="content-box">
          <h2>Mô tả không gian phòng</h2>
          <p><?= nl2br(e($room['description'])) ?></p>
        </div>

        <div class="content-box">
          <h2>Tiện nghi trong phòng</h2>
          <div class="tag-list">
            <?php foreach ($amenityTags as $tag): ?>
              <span class="tag-chip">✓ <?= e($tag) ?></span>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="content-box">
          <h2>Lịch đã được đặt sắp tới</h2>
          <?php if (empty($bookedRanges)): ?>
            <p class="text-success">Hiện chưa có lịch đặt nào sắp tới — bạn có thể chọn ngày linh hoạt!</p>
          <?php else: ?>
            <ul class="booked-list">
              <?php foreach ($bookedRanges as $rng): ?>
                <?php $bMeta = booking_status_meta($rng['status']); ?>
                <li>
                  <span>Từ <strong><?= e(format_date_vn($rng['check_in'])) ?></strong> đến <strong><?= e(format_date_vn($rng['check_out'])) ?></strong></span>
                  <span class="badge <?= e($bMeta['class']) ?>"><?= e($bMeta['label']) ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>

        <?php if (!empty($reviews)): ?>
          <div class="content-box">
            <h2>Đánh giá của khách từng lưu trú</h2>
            <div class="review-list-inline">
              <?php foreach ($reviews as $rv): ?>
                <div class="review-inline-item">
                  <div class="review-stars"><?= str_repeat('★', (int) $rv['rating']) ?></div>
                  <p>“<?= e($rv['comment']) ?>”</p>
                  <small><strong><?= e($rv['customer_name']) ?></strong> · <?= e($rv['customer_city']) ?> · <?= e(format_date_vn($rv['stay_date'])) ?></small>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <aside class="detail-sidebar">
        <div class="booking-aside-card">
          <h3>Đặt phòng này ngay</h3>
          <div class="aside-price">
            <strong><?= e(format_vnd($room['price_per_night'])) ?></strong>
            <span>/ đêm (đã gồm bữa sáng)</span>
          </div>

          <ul class="aside-perks">
            <li>Không tính thêm đêm vào ngày trả phòng</li>
            <li>Kiểm tra trùng lịch tự động, xác nhận nhanh</li>
            <li>Thanh toán linh hoạt khi nhận phòng</li>
          </ul>

          <?php if ($room['status'] !== 'maintenance'): ?>
            <a href="<?= e(url_page('booking', $bookParams)) ?>" class="btn btn-primary btn-block btn-lg">
              Tiến hành đặt phòng
            </a>
          <?php else: ?>
            <div class="alert alert-danger">Phòng hiện đang bảo trì, tạm ngưng nhận đặt.</div>
          <?php endif; ?>

          <a href="<?= e(url_page('contact')) ?>" class="btn btn-outline btn-block">
            Liên hệ tư vấn: <?= e(APP_HOTLINE) ?>
          </a>
        </div>

        <div class="booking-aside-card">
          <h4>Dịch vụ nổi bật đi kèm</h4>
          <ul class="mini-amenities">
            <?php foreach ($amenities as $am): ?>
              <li>
                <strong><?= e($am['name']) ?></strong>
                <span><?= e($am['price_label']) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </aside>
    </div>

    <?php if (!empty($otherRooms)): ?>
      <div class="related-section">
        <h2>Các hạng phòng khác tại <?= e(APP_NAME) ?></h2>
        <div class="room-grid room-grid-3">
          <?php foreach ($otherRooms as $or): ?>
            <article class="room-card">
              <a href="<?= e(url_page('room_detail', ['id' => $or['id']])) ?>" class="room-thumb">
                <img src="<?= e($or['image_path']) ?>" alt="<?= e($or['name']) ?>">
                <span class="room-type-pill"><?= e(room_type_label($or['room_type'])) ?></span>
              </a>
              <div class="room-card-body">
                <h3><a href="<?= e(url_page('room_detail', ['id' => $or['id']])) ?>"><?= e($or['name']) ?></a></h3>
                <div class="room-card-foot">
                  <div class="price-box"><strong><?= e(format_vnd($or['price_per_night'])) ?></strong><small>/ đêm</small></div>
                  <a href="<?= e(url_page('room_detail', ['id' => $or['id']])) ?>" class="btn btn-outline btn-sm">Xem phòng</a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
