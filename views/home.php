<?php
$tomorrow = date('Y-m-d', strtotime('+1 day'));
$dayAfter = date('Y-m-d', strtotime('+2 days'));
?>

<section class="hero-section">
  <div class="container hero-grid">
    <div class="hero-copy">
      <span class="eyebrow">Homestay Trà Vinh · Xanh mát &amp; Gần gũi</span>
      <h1>Nghỉ dưỡng bình yên giữa khu vườn dừa tại <span><?= e(APP_NAME) ?></span></h1>
      <p>
        Trải nghiệm lưu trú ấm cúng với phòng nghỉ sạch đẹp, sân vườn BBQ lung linh và dịch vụ chu đáo ngay trung tâm TP. Trà Vinh. Xem phòng trống thực tế và đặt phòng nhanh chỉ trong 1 phút.
      </p>
      <div class="hero-actions">
        <a href="<?= e(url_page('rooms')) ?>" class="btn btn-primary btn-lg">Khám phá các hạng phòng</a>
        <a href="<?= e(url_page('lookup')) ?>" class="btn btn-outline btn-lg">Tra cứu đơn đặt phòng</a>
      </div>
      <div class="hero-metrics">
        <div>
          <strong><?= e($totalRooms) ?>+</strong>
          <span>Hạng phòng đa dạng</span>
        </div>
        <div>
          <strong><?= e(number_format((float) $reviewSummary['avg_rating'], 1)) ?>/5 ★</strong>
          <span><?= e($reviewSummary['total_reviews']) ?>+ đánh giá hài lòng</span>
        </div>
        <div>
          <strong>Từ <?= e(format_vnd($minPrice ?: 350000)) ?></strong>
          <span>Giá minh bạch / đêm</span>
        </div>
      </div>
    </div>

    <div class="hero-visual">
      <img src="assets/images/hero-homestay.svg" alt="Không gian sân vườn xanh mát tại Homestay TV Trà Vinh">
      <div class="hero-floating-badge">
        <strong>Check-in linh hoạt</strong>
        <span>Hỗ trợ 24/7 · Miễn phí bữa sáng đặc sản</span>
      </div>
    </div>
  </div>
</section>

<section class="quick-search-wrap">
  <div class="container">
    <form class="quick-search-card" method="get" action="index.php">
      <input type="hidden" name="page" value="rooms">
      <div class="qs-field">
        <label for="qs-in">Ngày nhận phòng</label>
        <input id="qs-in" type="date" name="check_in" value="<?= e($tomorrow) ?>" min="<?= e(date('Y-m-d')) ?>">
      </div>
      <div class="qs-field">
        <label for="qs-out">Ngày trả phòng</label>
        <input id="qs-out" type="date" name="check_out" value="<?= e($dayAfter) ?>" min="<?= e($tomorrow) ?>">
      </div>
      <div class="qs-field">
        <label for="qs-guests">Số khách</label>
        <select id="qs-guests" name="guests">
          <option value="">Tất cả</option>
          <option value="1">1 khách</option>
          <option value="2" selected>2 khách</option>
          <option value="3">3 khách</option>
          <option value="4">4 khách</option>
          <option value="5">5 khách</option>
        </select>
      </div>
      <div class="qs-field">
        <label for="qs-type">Loại phòng</label>
        <select id="qs-type" name="room_type">
          <option value="">Tất cả loại phòng</option>
          <option value="single">Phòng Đơn</option>
          <option value="double">Phòng Đôi</option>
          <option value="family">Phòng Gia Đình</option>
          <option value="bungalow">Bungalow Vườn</option>
        </select>
      </div>
      <div class="qs-action">
        <button type="submit" class="btn btn-primary btn-block">Tìm phòng trống</button>
      </div>
    </form>
  </div>
</section>

<section class="section">
  <div class="container about-grid">
    <div class="about-image">
      <img src="assets/images/about-garden.svg" alt="Khu vườn nhiệt đới và góc trà chiều tại Homestay TV">
    </div>
    <div class="about-body">
      <span class="section-kicker">Giới thiệu Homestay TV</span>
      <h2>Nơi giữ trọn sự bình dị, ấm áp của đất và người Trà Vinh</h2>
      <p>
        Tọa lạc trên tuyến đường yên tĩnh gần khu vực Trường Đại học Trà Vinh và danh thắng Ao Bà Om, <strong><?= e(APP_NAME) ?></strong> được thiết kế theo phong cách nhà vườn mở — kết hợp hài hòa giữa chất liệu gỗ mộc, ánh sáng tự nhiên và tiện nghi hiện đại.
      </p>
      <ul class="check-list">
        <li>Chỉ mất 5 phút di chuyển tới Ao Bà Om, Chùa Áng và trung tâm ẩm thực TP. Trà Vinh.</li>
        <li>Kiểm tra lịch trống trực tuyến theo thời gian thực, tránh hoàn toàn tình trạng trùng phòng.</li>
        <li>Không gian sân vườn rộng rãi cho tiệc nướng BBQ, họp mặt bạn bè và gia đình.</li>
        <li>Giá niêm yết rõ ràng, tính tiền minh bạch theo đúng số đêm lưu trú thực tế.</li>
      </ul>
      <div class="about-actions">
        <a href="<?= e(url_page('rooms')) ?>" class="btn btn-primary">Xem tất cả phòng</a>
        <a href="<?= e(url_page('contact')) ?>" class="btn btn-outline">Hỏi tư vấn &amp; chỉ đường</a>
      </div>
    </div>
  </div>
</section>

<section class="section section-tinted">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-kicker">Phòng nghỉ nổi bật</span>
        <h2>Lựa chọn yêu thích của du khách tại <?= e(APP_NAME) ?></h2>
      </div>
      <a href="<?= e(url_page('rooms')) ?>" class="btn btn-outline">Xem toàn bộ danh sách →</a>
    </div>

    <div class="room-grid">
      <?php foreach ($featuredRooms as $room): ?>
        <?php $statusMeta = room_status_meta($room['status']); ?>
        <article class="room-card">
          <a href="<?= e(url_page('room_detail', ['id' => $room['id']])) ?>" class="room-thumb">
            <img src="<?= e($room['image_path']) ?>" alt="<?= e($room['name']) ?>">
            <span class="room-type-pill"><?= e(room_type_label($room['room_type'])) ?></span>
            <span class="badge <?= e($statusMeta['class']) ?> room-status-pill"><?= e($statusMeta['label']) ?></span>
          </a>
          <div class="room-card-body">
            <div class="room-meta-row">
              <span><?= e($room['area_sqm']) ?> m²</span>
              <span>Tối đa <?= e($room['max_guests']) ?> khách</span>
              <span>Mã <?= e($room['room_code']) ?></span>
            </div>
            <h3>
              <a href="<?= e(url_page('room_detail', ['id' => $room['id']])) ?>"><?= e($room['name']) ?></a>
            </h3>
            <p class="room-excerpt"><?= e($room['short_description']) ?></p>
            <div class="room-card-foot">
              <div class="price-box">
                <strong><?= e(format_vnd($room['price_per_night'])) ?></strong>
                <small>/ đêm</small>
              </div>
              <div class="card-btn-group">
                <a href="<?= e(url_page('room_detail', ['id' => $room['id']])) ?>" class="btn btn-ghost btn-sm">Chi tiết</a>
                <a href="<?= e(url_page('booking', ['room_id' => $room['id']])) ?>" class="btn btn-primary btn-sm">Đặt ngay</a>
              </div>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" id="amenities">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-kicker">Tiện ích &amp; Gói dịch vụ</span>
        <h2>Trọn vẹn trải nghiệm nghỉ dưỡng tại <?= e(APP_NAME) ?></h2>
      </div>
      <a href="<?= e(url_page('contact')) ?>" class="btn btn-outline">Đăng ký thêm dịch vụ</a>
    </div>

    <div class="amenity-grid">
      <?php foreach ($amenities as $item): ?>
        <div class="amenity-card">
          <div class="amenity-icon" aria-hidden="true">
            <?= amenity_icon_svg($item['icon']) ?>
          </div>
          <div class="amenity-head">
            <h3><?= e($item['name']) ?></h3>
            <span class="amenity-price"><?= e($item['price_label']) ?></span>
          </div>
          <p><?= e($item['description']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-tinted">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-kicker">Đánh giá từ khách hàng</span>
        <h2>Cảm nhận thực tế sau kỳ nghỉ tại <?= e(APP_NAME) ?></h2>
      </div>
      <div class="rating-pill">
        <strong><?= e(number_format((float) $reviewSummary['avg_rating'], 1)) ?> ★</strong>
        <span>dựa trên <?= e($reviewSummary['total_reviews']) ?> đánh giá</span>
      </div>
    </div>

    <div class="review-grid">
      <?php foreach ($reviews as $rv): ?>
        <article class="review-card">
          <div class="review-stars" aria-label="<?= e($rv['rating']) ?> trên 5 sao">
            <?= str_repeat('★', (int) $rv['rating']) . str_repeat('☆', max(0, 5 - (int) $rv['rating'])) ?>
          </div>
          <p class="review-text">“<?= e($rv['comment']) ?>”</p>
          <div class="review-author">
            <span class="author-avatar"><?= e(mb_substr($rv['customer_name'], 0, 1)) ?></span>
            <div>
              <strong><?= e($rv['customer_name']) ?></strong>
              <small>
                <?= e($rv['customer_city']) ?>
                <?php if (!empty($rv['room_name'])): ?>
                  · <?= e($rv['room_name']) ?>
                <?php endif; ?>
              </small>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container location-card">
    <div class="location-info">
      <span class="section-kicker">Vị trí &amp; Liên hệ nhanh</span>
      <h2>Sẵn sàng cho chuyến đi Trà Vinh sắp tới?</h2>
      <p>
        Liên hệ ngay với <?= e(APP_NAME) ?> để được tư vấn chọn phòng phù hợp cho cặp đôi, gia đình hoặc nhóm bạn đi tham quan, công tác.
      </p>
      <div class="location-details">
        <div><strong>Địa chỉ:</strong> <?= e(APP_ADDRESS) ?></div>
        <div><strong>Hotline / Zalo:</strong> <?= e(APP_HOTLINE) ?> (Hỗ trợ 24/7)</div>
        <div><strong>Email:</strong> <?= e(APP_EMAIL) ?></div>
        <div><strong>Giờ nhận – trả phòng:</strong> Nhận từ <?= e(APP_CHECKIN_TIME) ?> · Trả trước <?= e(APP_CHECKOUT_TIME) ?></div>
      </div>
      <div class="hero-actions">
        <a href="<?= e(url_page('booking')) ?>" class="btn btn-primary">Đặt phòng trực tuyến</a>
        <a href="<?= e(url_page('contact')) ?>" class="btn btn-outline">Gửi tin nhắn liên hệ</a>
      </div>
    </div>
    <div class="location-map">
      <img src="assets/images/map-homestay.svg" alt="Bản đồ vị trí Homestay TV tại TP. Trà Vinh">
    </div>
  </div>
</section>
