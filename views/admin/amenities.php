<?php
$editing = !empty($editAmenity);
$formVal = $editAmenity ?? [
    'id'          => 0,
    'name'        => '',
    'category'    => 'facility',
    'icon'        => 'sparkles',
    'price_label' => 'Miễn phí',
    'description' => '',
    'is_active'   => 1,
];
$iconOptions = [
    'utensils' => 'Ẩm thực / Bữa sáng',
    'flame'    => 'Tiệc nướng BBQ',
    'bike'     => 'Xe máy / Xe đạp',
    'car'      => 'Đưa đón / Tour',
    'camera'   => 'Check-in / Chụp ảnh',
    'wifi'     => 'Wifi tốc độ cao',
    'clock'    => 'Check-in linh hoạt',
    'sparkles' => 'Tiện ích tổng hợp',
];
?>

<div class="admin-page-head">
  <div>
    <h1>Quản lý tiện ích &amp; gói dịch vụ</h1>
    <p>Cập nhật các dịch vụ ăn uống, BBQ, thuê xe, đưa đón, check-in hiển thị trên Trang chủ <?= e(APP_NAME) ?>.</p>
  </div>
  <?php if ($editing): ?>
    <a href="<?= e(url_page('admin_amenities')) ?>" class="btn btn-outline btn-sm">+ Thêm tiện ích mới</a>
  <?php endif; ?>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <ul class="error-list">
      <?php foreach ($errors as $err): ?>
        <li><?= e($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<section class="admin-panel mb-24">
  <div class="panel-head">
    <h2><?= $editing ? ('Chỉnh sửa tiện ích: ' . e($formVal['name'])) : 'Thêm tiện ích / dịch vụ mới' ?></h2>
  </div>

  <form method="post" action="<?= e(url_page('admin_amenities')) ?>" class="admin-form">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="amenity_id" value="<?= e($formVal['id']) ?>">

    <div class="form-row-4">
      <div class="form-group">
        <label for="am-name">Tên tiện ích <span class="req">*</span></label>
        <input id="am-name" type="text" name="name" placeholder="VD: Set trà chiều sân vườn" value="<?= e($formVal['name']) ?>" required>
      </div>
      <div class="form-group">
        <label for="am-cat">Nhóm dịch vụ</label>
        <select id="am-cat" name="category">
          <option value="dining" <?= $formVal['category'] === 'dining' ? 'selected' : '' ?>>Ẩm thực &amp; BBQ</option>
          <option value="transport" <?= $formVal['category'] === 'transport' ? 'selected' : '' ?>>Di chuyển &amp; Tour</option>
          <option value="experience" <?= $formVal['category'] === 'experience' ? 'selected' : '' ?>>Trải nghiệm &amp; Check-in</option>
          <option value="facility" <?= $formVal['category'] === 'facility' ? 'selected' : '' ?>>Tiện nghi lưu trú</option>
        </select>
      </div>
      <div class="form-group">
        <label for="am-icon">Biểu tượng</label>
        <select id="am-icon" name="icon">
          <?php foreach ($iconOptions as $k => $lbl): ?>
            <option value="<?= e($k) ?>" <?= $formVal['icon'] === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label for="am-price">Mức giá hiển thị</label>
        <input id="am-price" type="text" name="price_label" placeholder="Miễn phí / 150.000đ" value="<?= e($formVal['price_label']) ?>" required>
      </div>
    </div>

    <div class="form-group">
      <label for="am-desc">Mô tả chi tiết <span class="req">*</span></label>
      <textarea id="am-desc" name="description" rows="2" required><?= e($formVal['description']) ?></textarea>
    </div>

    <div class="form-check-row">
      <label class="checkbox-inline">
        <input type="checkbox" name="is_active" value="1" <?= !empty($formVal['is_active']) ? 'checked' : '' ?>>
        Hiển thị công khai trên Website
      </label>
      <div class="form-submit-group">
        <?php if ($editing): ?>
          <a href="<?= e(url_page('admin_amenities')) ?>" class="btn btn-ghost">Hủy</a>
        <?php endif; ?>
        <button type="submit" class="btn btn-primary"><?= $editing ? 'Lưu tiện ích' : 'Thêm tiện ích' ?></button>
      </div>
    </div>
  </form>
</section>

<section class="admin-panel">
  <div class="panel-head">
    <h2>Danh sách tiện ích (<?= count($amenities) ?>)</h2>
  </div>
  <div class="table-responsive">
    <table class="data-table">
      <thead>
        <tr>
          <th>Tên dịch vụ</th>
          <th>Nhóm</th>
          <th>Giá</th>
          <th>Trạng thái</th>
          <th>Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($amenities as $a): ?>
          <tr>
            <td>
              <strong><?= e($a['name']) ?></strong><br>
              <small class="text-muted"><?= e($a['description']) ?></small>
            </td>
            <td><?= e(amenity_category_label($a['category'])) ?></td>
            <td><strong><?= e($a['price_label']) ?></strong></td>
            <td>
              <span class="badge <?= !empty($a['is_active']) ? 'badge-success' : 'badge-muted' ?>">
                <?= !empty($a['is_active']) ? 'Đang hiển thị' : 'Đang ẩn' ?>
              </span>
            </td>
            <td>
              <div class="action-row">
                <a href="<?= e(url_page('admin_amenities', ['edit' => $a['id']])) ?>" class="btn btn-outline btn-xs">Sửa</a>
                <form method="post" action="<?= e(url_page('admin_amenities')) ?>" data-confirm="Xóa tiện ích <?= e($a['name']) ?>?">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="amenity_id" value="<?= e($a['id']) ?>">
                  <button type="submit" class="btn btn-danger btn-xs">Xóa</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
