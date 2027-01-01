<?php
$editing = !empty($editRoom);
$formVal = $editRoom ?? [
    'id'                => 0,
    'room_code'         => '',
    'name'              => '',
    'room_type'         => 'double',
    'price_per_night'   => 450000,
    'area_sqm'          => 28,
    'max_guests'        => 2,
    'bed_info'          => '1 giường đôi Queen 1m6',
    'amenities_text'    => 'Wifi tốc độ cao, Máy lạnh, Smart TV, Phòng tắm riêng',
    'short_description' => '',
    'description'       => '',
    'image_path'        => 'assets/images/room-double.svg',
    'status'            => 'available',
    'is_featured'       => 0,
];
$imageChoices = available_room_images();
?>

<div class="admin-page-head">
  <div>
    <h1>Quản lý phòng nghỉ</h1>
    <p>Thêm mới, chỉnh sửa giá, tiện nghi, trạng thái hiển thị hoặc xóa phòng của <?= e(APP_NAME) ?>.</p>
  </div>
  <?php if ($editing): ?>
    <a href="<?= e(url_page('admin_rooms')) ?>" class="btn btn-outline btn-sm">+ Thêm phòng mới</a>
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
    <h2><?= $editing ? ('Chỉnh sửa phòng: ' . e($formVal['name'])) : 'Thêm phòng nghỉ mới' ?></h2>
  </div>

  <form method="post" action="<?= e(url_page('admin_rooms')) ?>" class="admin-form">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="room_id" value="<?= e($formVal['id']) ?>">

    <div class="form-row-3">
      <div class="form-group">
        <label for="rm-code">Mã phòng <span class="req">*</span></label>
        <input id="rm-code" type="text" name="room_code" placeholder="VD: TV-203" value="<?= e($formVal['room_code']) ?>" required>
      </div>
      <div class="form-group">
        <label for="rm-name">Tên phòng <span class="req">*</span></label>
        <input id="rm-name" type="text" name="name" placeholder="VD: Phòng Đôi Vườn Hoa" value="<?= e($formVal['name']) ?>" required>
      </div>
      <div class="form-group">
        <label for="rm-type">Loại phòng</label>
        <select id="rm-type" name="room_type">
          <option value="single" <?= $formVal['room_type'] === 'single' ? 'selected' : '' ?>>Phòng Đơn</option>
          <option value="double" <?= $formVal['room_type'] === 'double' ? 'selected' : '' ?>>Phòng Đôi</option>
          <option value="family" <?= $formVal['room_type'] === 'family' ? 'selected' : '' ?>>Phòng Gia Đình</option>
          <option value="bungalow" <?= $formVal['room_type'] === 'bungalow' ? 'selected' : '' ?>>Bungalow Vườn</option>
        </select>
      </div>
    </div>

    <div class="form-row-4">
      <div class="form-group">
        <label for="rm-price">Giá mỗi đêm (VNĐ) <span class="req">*</span></label>
        <input id="rm-price" type="number" name="price_per_night" step="10000" min="50000" value="<?= e($formVal['price_per_night']) ?>" required>
      </div>
      <div class="form-group">
        <label for="rm-area">Diện tích (m²)</label>
        <input id="rm-area" type="number" name="area_sqm" min="10" value="<?= e($formVal['area_sqm']) ?>" required>
      </div>
      <div class="form-group">
        <label for="rm-guests">Số khách tối đa</label>
        <input id="rm-guests" type="number" name="max_guests" min="1" max="20" value="<?= e($formVal['max_guests']) ?>" required>
      </div>
      <div class="form-group">
        <label for="rm-status">Trạng thái phòng</label>
        <select id="rm-status" name="status">
          <option value="available" <?= $formVal['status'] === 'available' ? 'selected' : '' ?>>Còn trống</option>
          <option value="occupied" <?= $formVal['status'] === 'occupied' ? 'selected' : '' ?>>Đang có khách</option>
          <option value="maintenance" <?= $formVal['status'] === 'maintenance' ? 'selected' : '' ?>>Đang bảo trì</option>
        </select>
      </div>
    </div>

    <div class="form-row-2">
      <div class="form-group">
        <label for="rm-bed">Thông tin giường</label>
        <input id="rm-bed" type="text" name="bed_info" value="<?= e($formVal['bed_info']) ?>">
      </div>
      <div class="form-group">
        <label for="rm-img">Hình ảnh minh họa cục bộ</label>
        <select id="rm-img" name="image_path">
          <?php foreach ($imageChoices as $path => $label): ?>
            <option value="<?= e($path) ?>" <?= $formVal['image_path'] === $path ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label for="rm-am">Tiện nghi trong phòng (ngăn cách bằng dấu phẩy)</label>
      <input id="rm-am" type="text" name="amenities_text" value="<?= e($formVal['amenities_text']) ?>">
    </div>

    <div class="form-group">
      <label for="rm-short">Mô tả ngắn (hiển thị trên thẻ phòng)</label>
      <input id="rm-short" type="text" name="short_description" value="<?= e($formVal['short_description']) ?>">
    </div>

    <div class="form-group">
      <label for="rm-desc">Mô tả chi tiết</label>
      <textarea id="rm-desc" name="description" rows="3"><?= e($formVal['description']) ?></textarea>
    </div>

    <div class="form-check-row">
      <label class="checkbox-inline">
        <input type="checkbox" name="is_featured" value="1" <?= !empty($formVal['is_featured']) ? 'checked' : '' ?>>
        Hiển thị ở mục Phòng nổi bật trên Trang chủ
      </label>
      <div class="form-submit-group">
        <?php if ($editing): ?>
          <a href="<?= e(url_page('admin_rooms')) ?>" class="btn btn-ghost">Hủy chỉnh sửa</a>
        <?php endif; ?>
        <button type="submit" class="btn btn-primary"><?= $editing ? 'Lưu cập nhật phòng' : 'Thêm phòng mới' ?></button>
      </div>
    </div>
  </form>
</section>

<section class="admin-panel">
  <div class="panel-head">
    <h2>Danh sách phòng hiện có (<?= count($rooms) ?>)</h2>
  </div>
  <div class="table-responsive">
    <table class="data-table">
      <thead>
        <tr>
          <th>Phòng</th>
          <th>Loại</th>
          <th>Thông số</th>
          <th>Giá / đêm</th>
          <th>Trạng thái</th>
          <th>Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rooms as $r): ?>
          <?php $rm = room_status_meta($r['status']); ?>
          <tr>
            <td>
              <div class="table-room-cell">
                <img src="<?= e($r['image_path']) ?>" alt="<?= e($r['name']) ?>">
                <div>
                  <strong>[<?= e($r['room_code']) ?>] <?= e($r['name']) ?></strong>
                  <?php if (!empty($r['is_featured'])): ?>
                    <span class="badge badge-info">Nổi bật</span>
                  <?php endif; ?>
                  <br><small class="text-muted"><?= e($r['bed_info']) ?></small>
                </div>
              </div>
            </td>
            <td><?= e(room_type_label($r['room_type'])) ?></td>
            <td><?= e($r['area_sqm']) ?> m² · <?= e($r['max_guests']) ?> khách</td>
            <td><strong><?= e(format_vnd($r['price_per_night'])) ?></strong></td>
            <td><span class="badge <?= e($rm['class']) ?>"><?= e($rm['label']) ?></span></td>
            <td>
              <div class="action-row">
                <a href="<?= e(url_page('admin_rooms', ['edit' => $r['id']])) ?>" class="btn btn-outline btn-xs">Sửa</a>
                <form method="post" action="<?= e(url_page('admin_rooms')) ?>" data-confirm="Bạn chắc chắn muốn xóa phòng <?= e($r['name']) ?>?">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="room_id" value="<?= e($r['id']) ?>">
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
