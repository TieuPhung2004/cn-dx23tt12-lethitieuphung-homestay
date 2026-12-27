# Website Giới Thiệu và Đặt Phòng Homestay

- **Sinh viên thực hiện**: Lê Thị Tiểu Phụng (`170123770` - Lớp `DX23TT12`)
- **Giảng viên hướng dẫn**: TS. Nguyễn Nhứt Lam (`lamnn@tvu.edu.vn`)

## Phạm vi bản thử

Phần báo giá nhận ngày đến, ngày đi và đơn giá mỗi đêm của một phòng. Ngày đi phải sau ngày đến. Kết quả gồm số đêm và tiền phòng dự kiến, chưa bao gồm các dịch vụ khác.

## Chạy thử

Dùng PHP 8 trở lên. Mở terminal tại thư mục gốc của dự án rồi chạy lệnh sau.

```sh
php setup/vi_du_dat_phong.php
php setup/vi_du_kiem_tra_lich.php
php setup/vi_du_loc_phong.php
```

Ba ví dụ kiểm tra tính tiền phòng, chặn trùng lịch lưu trú / sinh mã `HSTV-YYYYMMDD-XXXX`, và lọc danh sách phòng trống theo sức chứa, khoảng giá và ngày đặt.

Xem [tính tiền phòng](scr/tien_phong.php), [kiểm tra lịch trống](scr/kiem_tra_lich.php), [lọc phòng](scr/loc_phong.php) và [báo cáo tiến độ tuần 3](progress-report/tuan-03.md).
