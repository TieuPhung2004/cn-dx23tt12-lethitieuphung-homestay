<section class="page-banner">
  <div class="container">
    <span class="section-kicker">Không gian lưu trú <?= e(APP_NAME) ?></span>
    <h1>Danh sách phòng &amp; Tìm kiếm phòng trống</h1>
    <p>Lọc nhanh theo loại phòng, sức chứa, khoảng giá và ngày nhận – trả phòng thực tế để chọn căn phòng ưng ý nhất.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <form class="filter-panel" method="get" action="index.php">
      <input type="hidden" name="page" value="rooms">
      <div class="filter-grid">
        <div class="form-group">
          <label for="f-keyword">Từ khóa</label>
          <input id="f-keyword" type="text" name="keyword" placeholder="Tên phòng, ban công, BBQ..." value="<?= e($filters['keyword']) ?>">
        </div>

        <div class="form-group">
          <label for="f-type">Loại phòng</label>
          <select id="f-type" name="room_type">
            <option value="">Tất cả loại phòng</option>
            <option value="single" <?= $filters['room_type'] === 'single' ? 'selected' : '' ?>>Phòng Đơn</option>
            <option value="double" <?= $filters['room_type'] === 'double' ? 'selected' : '' ?>>Phòng Đôi</option>
            <option value="family" <?= $filters['room_type'] === 'family' ? 'selected' : '' ?>>Phòng Gia Đình</option>
            <option value="bungalow" <?= $filters['room_type'] === 'bungalow' ? 'selected' : '' ?>>Bungalow Vườn</option>
          </select>
        </div>

        <div class="form-group">
          <label for="f-guests">Số khách tối thiểu</label>
          <select id="f-guests" name="guests">
            <option value="">Bất kỳ</option>
            <?php for ($g = 1; $g <= 5; $g++): ?>
              <option value="<?= $g ?>" <?= (string) $filters['guests'] === (string) $g ? 'selected' : '' ?>>Từ <?= $g ?> khách</option>
            <?php endfor; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="f-min">Giá từ (VNĐ/đêm)</label>
          <input id="f-min" type="number" name="min_price" step="50000" min="0" placeholder="VD: 300000" value="<?= e($filters['min_price']) ?>">
        </div>

        <div class="form-group">
          <label for="f-max">Giá đến (VNĐ/đêm)</label>
          <input id="f-max" type="number" name="max_price" step="50000" min="0" placeholder="VD: 900000" value="<?= e($filters['max_price']) ?>">
        </div>

        <div class="form-group">
          <label for="f-in">Ngày nhận phòng</label>
          <input id="f-in" type="date" name="check_in" value="<?= e($filters['check_in']) ?>" min="<?= e(date('Y-m-d')) ?>">
        </div>

        <div class="form-group">
          <label for="f-out">Ngày trả phòng</label>
          <input id="f-out" type="date" name="check_out" value="<?= e($filters['check_out']) ?>" min="<?= e(date('Y-m-d', strtotime('+1 day'))) ?>">
        </div>

        <div class="form-group">
          <label for="f-sort">Sắp xếp</label>
          <select id="f-sort" name="sort">
            <option value="featured" <?= $filters['sort'] === 'featured' ? 'selected' : '' ?>>Nổi bật nhất</option>
            <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Giá thấp đến cao</option>
            <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Giá cao đến thấp</option>
            <option value="guests_desc" <?= $filters['sort'] === 'guests_desc' ? 'selected' : '' ?>>Sức chứa lớn nhất</option>
          </select>
        </div>
      </div>

      <div class="filter-actions">
        <button type="submit" class="btn btn-primary">Lọc &amp; Kiểm tra phòng trống</button>
        <a href="<?= e(url_page('rooms')) ?>" class="btn btn-ghost">Đặt lại bộ lọc</a>
      </div>
    </form>

    <?php if ($dateError !== ''): ?>
      <div class="alert alert-warning"><?= e($dateError) ?></div>
    <?php endif; ?>

    <div class="results-bar">
      <div>
        Tìm thấy <strong><?= count($rooms) ?></strong> phòng phù hợp
        <?php if ($dateFilterApplied): ?>
          <span class="badge badge-success">
            Còn trống từ <?= e(format_date_vn($filters['check_in'])) ?> đến <?= e(format_date_vn($filters['check_out'])) ?> (<?= e($nightsPreview) ?> đêm)
          </span>
        <?php endif; ?>
      </div>
    </div>

    <?php if (empty($rooms)): ?>
      <div class="empty-state">
        <h3>Không tìm thấy phòng phù hợp tiêu chí lọc</h3>
        <p>Bạn hãy thử điều chỉnh khoảng giá, số khách hoặc chọn ngày nhận – trả phòng khác nhé.</p>
        <a href="<?= e(url_page('rooms')) ?>" class="btn btn-primary">Xem tất cả phòng hiện có</a>
      </div>
    <?php else: ?>
      <div class="room-grid">
        <?php foreach ($rooms as $room): ?>
          <?php
          $statusMeta = room_status_meta($room['status']);
          $bookQuery = ['room_id' => $room['id']];
          $detailQuery = ['id' => $room['id']];
          if ($dateFilterApplied) {
              $bookQuery['check_in'] = $filters['check_in'];
              $bookQuery['check_out'] = $filters['check_out'];
              $detailQuery['check_in'] = $filters['check_in'];
              $detailQuery['check_out'] = $filters['check_out'];
          }
          if ($filters['guests'] !== '') {
              $bookQuery['guests'] = $filters['guests'];
              $detailQuery['guests'] = $filters['guests'];
          }
          $estimatedTotal = $dateFilterApplied ? ($nightsPreview * (int) $room['price_per_night']) : 0;
          ?>
          <article class="room-card">
            <a href="<?= e(url_page('room_detail', $detailQuery)) ?>" class="room-thumb">
              <img src="<?= e($room['image_path']) ?>" alt="<?= e($room['name']) ?>">
              <span class="room-type-pill"><?= e(room_type_label($room['room_type'])) ?></span>
              <span class="badge <?= e($statusMeta['class']) ?> room-status-pill">
                <?= $dateFilterApplied ? 'Trống ngày đã chọn' : e($statusMeta['label']) ?>
              </span>
            </a>

            <div class="room-card-body">
              <div class="room-meta-row">
                <span><?= e($room['area_sqm']) ?> m²</span>
                <span>Tối đa <?= e($room['max_guests']) ?> khách</span>
                <span><?= e($room['bed_info']) ?></span>
              </div>
              <h3>
                <a href="<?= e(url_page('room_detail', $detailQuery)) ?>"><?= e($room['name']) ?></a>
              </h3>
              <p class="room-excerpt"><?= e($room['short_description']) ?></p>

              <?php if ($estimatedTotal > 0): ?>
                <div class="estimate-strip">
                  Ước tính <?= e($nightsPreview) ?> đêm: <strong><?= e(format_vnd($estimatedTotal)) ?></strong>
                </div>
              <?php endif; ?>

              <div class="room-card-foot">
                <div class="price-box">
                  <strong><?= e(format_vnd($room['price_per_night'])) ?></strong>
                  <small>/ đêm</small>
                </div>
                <div class="card-btn-group">
                  <a href="<?= e(url_page('room_detail', $detailQuery)) ?>" class="btn btn-ghost btn-sm">Chi tiết</a>
                  <?php if ($room['status'] !== 'maintenance'): ?>
                    <a href="<?= e(url_page('booking', $bookQuery)) ?>" class="btn btn-primary btn-sm">Đặt phòng</a>
                  <?php else: ?>
                    <span class="btn btn-disabled btn-sm">Đang bảo trì</span>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
