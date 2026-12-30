<section class="page-banner">
  <div class="container">
    <span class="section-kicker">Hỗ trợ &amp; Góp ý</span>
    <h1>Liên hệ <?= e(APP_NAME) ?></h1>
    <p>Cần tư vấn đặt phòng đoàn, tiệc BBQ sân vườn, thuê xe máy hoặc chỉ đường? Gửi tin nhắn ngay để chúng tôi hỗ trợ bạn.</p>
  </div>
</section>

<section class="section">
  <div class="container contact-grid">
    <div class="contact-form-card">
      <h2>Gửi tin nhắn liên hệ / Góp ý</h2>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
          <ul class="error-list">
            <?php foreach ($errors as $err): ?>
              <li><?= e($err) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" action="<?= e(url_page('contact')) ?>">
        <?= csrf_field() ?>

        <div class="form-group">
          <label for="ct-name">Họ và tên <span class="req">*</span></label>
          <input id="ct-name" type="text" name="full_name" placeholder="Nhập họ tên của bạn" value="<?= e($form['full_name']) ?>" required>
        </div>

        <div class="form-row-2">
          <div class="form-group">
            <label for="ct-phone">Số điện thoại <span class="req">*</span></label>
            <input id="ct-phone" type="tel" name="phone" placeholder="09xx xxx xxx" value="<?= e($form['phone']) ?>" required>
          </div>
          <div class="form-group">
            <label for="ct-email">Email</label>
            <input id="ct-email" type="email" name="email" placeholder="example@gmail.com" value="<?= e($form['email']) ?>">
          </div>
        </div>

        <div class="form-group">
          <label for="ct-subject">Chủ đề liên hệ <span class="req">*</span></label>
          <input id="ct-subject" type="text" name="subject" placeholder="VD: Hỏi đặt tiệc BBQ, đặt 2 phòng cuối tuần..." value="<?= e($form['subject']) ?>" required>
        </div>

        <div class="form-group">
          <label for="ct-message">Nội dung chi tiết <span class="req">*</span></label>
          <textarea id="ct-message" name="message" rows="5" placeholder="Nhập câu hỏi hoặc góp ý của bạn cho Homestay TV..." required><?= e($form['message']) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary btn-lg">Gửi liên hệ</button>
      </form>
    </div>

    <div class="contact-info-col">
      <div class="info-card">
        <h3>Thông tin <?= e(APP_NAME) ?></h3>
        <ul class="contact-list">
          <li><strong>Địa chỉ:</strong> <?= e(APP_ADDRESS) ?></li>
          <li><strong>Hotline / Zalo:</strong> <?= e(APP_HOTLINE) ?></li>
          <li><strong>Điện thoại lễ tân:</strong> <?= e(APP_PHONE) ?></li>
          <li><strong>Email:</strong> <?= e(APP_EMAIL) ?></li>
          <li><strong>Thời gian lễ tân:</strong> 06:30 – 22:30 hằng ngày (Check-in muộn báo trước)</li>
        </ul>
      </div>

      <div class="info-card">
        <h3>Sơ đồ vị trí tại TP. Trà Vinh</h3>
        <img src="assets/images/map-homestay.svg" alt="Sơ đồ vị trí Homestay TV gần Ao Bà Om và ĐH Trà Vinh" class="map-img-full">
        <p class="map-caption">Cách Đại học Trà Vinh 400m · Cách Ao Bà Om &amp; Chùa Áng 2.5km · Cách Chợ Trà Vinh 2km.</p>
      </div>
    </div>
  </div>
</section>
