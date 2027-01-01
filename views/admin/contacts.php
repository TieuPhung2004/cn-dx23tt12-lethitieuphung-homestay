<div class="admin-page-head">
  <div>
    <h1>Liên hệ &amp; Góp ý từ khách hàng</h1>
    <p>Theo dõi và đánh dấu đã phản hồi các thắc mắc, góp ý gửi từ trang Liên hệ.</p>
  </div>
</div>

<section class="admin-panel">
  <div class="table-responsive">
    <table class="data-table">
      <thead>
        <tr>
          <th>Khách hàng</th>
          <th>Chủ đề &amp; Nội dung</th>
          <th>Thời gian gửi</th>
          <th>Trạng thái</th>
          <th>Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($contacts)): ?>
          <tr><td colspan="5" class="text-center">Chưa có tin nhắn liên hệ nào.</td></tr>
        <?php else: ?>
          <?php foreach ($contacts as $c): ?>
            <tr>
              <td>
                <strong><?= e($c['full_name']) ?></strong><br>
                <small><?= e($c['phone']) ?></small>
                <?php if (!empty($c['email'])): ?>
                  <br><small class="text-muted"><?= e($c['email']) ?></small>
                <?php endif; ?>
              </td>
              <td>
                <strong><?= e($c['subject']) ?></strong><br>
                <span class="contact-msg-preview"><?= nl2br(e($c['message'])) ?></span>
              </td>
              <td><small><?= e(format_datetime_vn($c['created_at'])) ?></small></td>
              <td>
                <span class="badge <?= $c['status'] === 'new' ? 'badge-warning' : 'badge-success' ?>">
                  <?= $c['status'] === 'new' ? 'Mới nhận' : 'Đã phản hồi' ?>
                </span>
              </td>
              <td>
                <div class="action-row">
                  <?php if ($c['status'] === 'new'): ?>
                    <form method="post" action="<?= e(url_page('admin_contacts')) ?>">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="mark_replied">
                      <input type="hidden" name="contact_id" value="<?= e($c['id']) ?>">
                      <button type="submit" class="btn btn-primary btn-xs">Đã phản hồi</button>
                    </form>
                  <?php else: ?>
                    <form method="post" action="<?= e(url_page('admin_contacts')) ?>">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="mark_new">
                      <input type="hidden" name="contact_id" value="<?= e($c['id']) ?>">
                      <button type="submit" class="btn btn-ghost btn-xs">Đánh dấu mới</button>
                    </form>
                  <?php endif; ?>

                  <form method="post" action="<?= e(url_page('admin_contacts')) ?>" data-confirm="Xóa tin nhắn liên hệ này?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="contact_id" value="<?= e($c['id']) ?>">
                    <button type="submit" class="btn btn-danger btn-xs">Xóa</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
