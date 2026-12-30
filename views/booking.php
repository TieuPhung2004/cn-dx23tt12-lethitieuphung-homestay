<section class="page-banner">
  <div class="container">
    <span class="section-kicker">Đặt phòng trực tuyến</span>
    <h1>Gửi yêu cầu đặt phòng tại <?= e(APP_NAME) ?></h1>
    <p>Chọn phòng, ngày nhận – trả phòng và thông tin liên hệ. Hệ thống tự động tính số đêm, tổng tiền và kiểm tra trùng lịch.</p>
  </div>
</section>

<section class="section">
  <div class="container booking-layout">
    <div class="booking-form-card">
      <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
          <strong>Vui lòng kiểm tra lại thông tin:</strong>
          <ul class="error-list">
            <?php foreach ($errors as $err): ?>
              <li><?= e($err) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" action="<?= e(url_page('booking')) ?>" id="bookingForm" novalidate>
        <?= csrf_field() ?>

        <div class="form-section-title">1. Thông tin phòng &amp; thời gian lưu trú</div>

        <div class="form-group">
          <label for="bk-room">Chọn phòng lưu trú <span class="req">*</span></label>
          <select id="bk-room" name="room_id" required>
            <?php foreach ($rooms as $r): ?>
              <option
                value="<?= e($r['id']) ?>"
                data-price="<?= e($r['price_per_night']) ?>"
                data-max-guests="<?= e($r['max_guests']) ?>"
                data-name="<?= e($r['name']) ?>"
                data-code="<?= e($r['room_code']) ?>"
                data-bed="<?= e($r['bed_info']) ?>"
                <?= (int) $form['room_id'] === (int) $r['id'] ? 'selected' : '' ?>
              >
                [<?= e($r['room_code']) ?>] <?= e($r['name']) ?> — <?= e(format_vnd($r['price_per_night'])) ?>/đêm (Tối đa <?= e($r['max_guests']) ?> khách)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-row-2">
          <div class="form-group">
            <label for="bk-in">Ngày nhận phòng <span class="req">*</span></label>
            <input id="bk-in" type="date" name="check_in" value="<?= e($form['check_in']) ?>" min="<?= e(date('Y-m-d')) ?>" required>
          </div>
          <div class="form-group">
            <label for="bk-out">Ngày trả phòng <span class="req">*</span></label>
            <input id="bk-out" type="date" name="check_out" value="<?= e($form['check_out']) ?>" min="<?= e(date('Y-m-d', strtotime('+1 day'))) ?>" required>
          </div>
        </div>

        <div class="form-group">
          <label for="bk-guests">Số lượng khách <span class="req">*</span></label>
          <input id="bk-guests" type="number" name="guests_count" min="1" max="10" value="<?= e($form['guests_count']) ?>" required>
          <small class="field-hint" id="guestHint">Tối đa theo sức chứa của phòng đã chọn.</small>
        </div>

        <div class="form-section-title">2. Thông tin khách hàng</div>

        <div class="form-group">
          <label for="bk-name">Họ và tên <span class="req">*</span></label>
          <input id="bk-name" type="text" name="customer_name" placeholder="Ví dụ: Nguyễn Văn An" value="<?= e($form['customer_name']) ?>" required>
        </div>

        <div class="form-row-2">
          <div class="form-group">
            <label for="bk-phone">Số điện thoại <span class="req">*</span></label>
            <input id="bk-phone" type="tel" name="customer_phone" placeholder="Ví dụ: 0912345678" value="<?= e($form['customer_phone']) ?>" required>
          </div>
          <div class="form-group">
            <label for="bk-email">Email (không bắt buộc)</label>
            <input id="bk-email" type="email" name="customer_email" placeholder="example@gmail.com" value="<?= e($form['customer_email']) ?>">
          </div>
        </div>

        <div class="form-group">
          <label for="bk-notes">Ghi chú / Yêu cầu thêm</label>
          <textarea id="bk-notes" name="notes" rows="3" placeholder="Ví dụ: Giờ dự kiến đến, đặt thêm tiệc BBQ, thuê xe máy..."><?= e($form['notes']) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary btn-lg btn-block">Xác nhận gửi đơn đặt phòng</button>
      </form>
    </div>

    <aside class="booking-summary-col">
      <div class="summary-card" id="bookingSummaryCard">
        <h3>Tạm tính chi phí lưu trú</h3>
        <div class="summary-room-name" id="sumRoomName">
          <?= e($selectedRoom['name'] ?? 'Đang chọn phòng') ?>
        </div>
        <div class="summary-room-meta" id="sumRoomMeta">
          <?= e($selectedRoom['bed_info'] ?? '') ?>
        </div>

        <div class="summary-rows">
          <div class="sum-row">
            <span>Đơn giá mỗi đêm</span>
            <strong id="sumPricePerNight">0 đ</strong>
          </div>
          <div class="sum-row">
            <span>Ngày nhận – trả phòng</span>
            <strong id="sumDateRange">—</strong>
          </div>
          <div class="sum-row">
            <span>Số đêm lưu trú</span>
            <strong id="sumNights">0 đêm</strong>
          </div>
          <div class="sum-row">
            <span>Số lượng khách</span>
            <strong id="sumGuests"><?= e($form['guests_count']) ?> khách</strong>
          </div>
          <div class="sum-row sum-total">
            <span>Tổng tiền dự kiến</span>
            <strong id="sumTotalPrice">0 đ</strong>
          </div>
        </div>

        <div class="alert alert-warning is-hidden" id="sumDateWarning">
          Ngày trả phòng phải sau ngày nhận phòng ít nhất 1 đêm.
        </div>

        <p class="summary-note">
          * Công thức tính tiền thống nhất: ngày trả phòng không tính thêm một đêm. Thanh toán trực tiếp tại homestay khi nhận phòng.
        </p>
      </div>

      <?php if (!empty($upcomingBooked)): ?>
        <div class="summary-card">
          <h4>Lịch đã đặt của phòng đang chọn</h4>
          <ul class="booked-list booked-list-compact">
            <?php foreach ($upcomingBooked as $item): ?>
              <li>
                <span><?= e(format_date_vn($item['check_in'])) ?> → <?= e(format_date_vn($item['check_out'])) ?></span>
                <span class="badge <?= e(booking_status_meta($item['status'])['class']) ?>"><?= e(booking_status_meta($item['status'])['label']) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
    </aside>
  </div>
</section>
