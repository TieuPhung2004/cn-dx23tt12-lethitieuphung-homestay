# Tiến độ tuần 3 · 21–27/12/2026

Lê Thị Tiểu Phụng · DX23TT12 · Homestay TV

## Kết quả đến ngày 22/12/2026

- [`scr/tien_phong.php`](../scr/tien_phong.php) — Tính số đêm và tổng tiền dự kiến trước khi khách gửi yêu cầu đặt phòng.
- [`setup/vi_du_dat_phong.php`](../setup/vi_du_dat_phong.php) — Kiểm tra một kỳ nghỉ qua năm mới, ngày nhận trùng hoặc sau ngày trả, ngày không tồn tại và giá bằng 0.

## Bước tiếp theo

Hiển thị báo giá khi khách chọn ngày và kiểm tra phòng trống trước khi tiếp nhận đơn.

## Cập nhật ngày 25/12/2026

- [`scr/kiem_tra_lich.php`](../scr/kiem_tra_lich.php) — Viết hàm kiểm tra trùng khoảng ngày lưu trú `[nhan, tra)`, kiểm tra phòng trống theo danh sách đơn hiện có (bỏ qua đơn đã hủy, cho phép nhận phòng đúng ngày khách trước trả phòng) và sinh mã đặt phòng `HSTV-YYYYMMDD-XXXX`.
- [`setup/vi_du_kiem_tra_lich.php`](../setup/vi_du_kiem_tra_lich.php) — Kiểm thử chặn lịch trùng, đặt phòng sát ngày check-out và kiểm tra định dạng mã đặt phòng.

## Chốt tuần 3 (27/12/2026)

- [`scr/loc_phong.php`](../scr/loc_phong.php) — Viết hàm tìm kiếm và lọc danh sách phòng trống theo loại phòng, sức chứa, khoảng giá và khoảng ngày nhận–trả phòng.
- [`setup/vi_du_loc_phong.php`](../setup/vi_du_loc_phong.php) — Kiểm thử lọc kết hợp sức chứa, khoảng giá, loại trừ phòng bảo trì/trùng lịch và chặn khoảng giá không hợp lệ.
