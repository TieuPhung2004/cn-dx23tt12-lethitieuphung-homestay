</main>

<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <div class="footer-brand">
        <strong><?= e(APP_NAME) ?></strong>
        <span><?= e(APP_SLOGAN) ?></span>
      </div>
      <p class="footer-desc">
        Không gian lưu trú mộc mạc, gần gũi thiên nhiên tại trung tâm TP. Trà Vinh — thuận tiện tham quan Ao Bà Om, Chùa Áng, Cồn Chim và thưởng thức ẩm thực đặc sản miền Tây.
      </p>
    </div>

    <div>
      <h4>Khám phá nhanh</h4>
      <ul class="footer-links">
        <li><a href="<?= e(url_page('home')) ?>">Trang chủ &amp; Giới thiệu</a></li>
        <li><a href="<?= e(url_page('rooms')) ?>">Danh sách &amp; Tìm phòng trống</a></li>
        <li><a href="<?= e(url_page('booking')) ?>">Đặt phòng trực tuyến</a></li>
        <li><a href="<?= e(url_page('lookup')) ?>">Tra cứu trạng thái đặt phòng</a></li>
        <li><a href="<?= e(url_page('contact')) ?>">Liên hệ &amp; Góp ý</a></li>
      </ul>
    </div>

    <div>
      <h4>Thông tin liên hệ</h4>
      <ul class="footer-info">
        <li><strong>Địa chỉ:</strong> <?= e(APP_ADDRESS) ?></li>
        <li><strong>Hotline 24/7:</strong> <?= e(APP_HOTLINE) ?> · <?= e(APP_PHONE) ?></li>
        <li><strong>Email:</strong> <?= e(APP_EMAIL) ?></li>
        <li><strong>Nhận / Trả phòng:</strong> <?= e(APP_CHECKIN_TIME) ?> / <?= e(APP_CHECKOUT_TIME) ?></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container footer-bottom-inner">
      <span>© <?= date('Y') ?> <?= e(APP_NAME) ?> — Đồ án Thực tập chuyên ngành (Lê Thị Tiểu Phụng · MSSV 170123770 · DX23TT12 · ĐH Trà Vinh)</span>
      <a href="<?= e(url_page('admin_login')) ?>">Khu vực Quản trị</a>
    </div>
  </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
