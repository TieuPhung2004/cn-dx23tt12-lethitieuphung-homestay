# Website Giới Thiệu và Đặt Phòng Homestay

- **Sinh viên thực hiện**: Lê Thị Tiểu Phụng (`170123770` - Lớp `DX23TT12`)
- **Giảng viên hướng dẫn**: TS. Nguyễn Nhứt Lam (`lamnn@tvu.edu.vn`)

## Phạm vi bản thử

Phần báo giá nhận ngày đến, ngày đi và đơn giá mỗi đêm của một phòng. Ngày đi phải sau ngày đến. Kết quả gồm số đêm và tiền phòng dự kiến, chưa bao gồm các dịch vụ khác.

## Chạy thử

Dùng PHP 8 trở lên. Mở terminal tại thư mục gốc của dự án rồi chạy lệnh sau.

```sh
php setup/vi_du_dat_phong.php
```

Khách nhận phòng ngày 30/12/2026 và trả ngày 02/01/2027. Với giá 450.000 đ mỗi đêm, tổng tiền cho 3 đêm là 1.350.000 đ. Bốn dòng sau minh họa thông báo lỗi khi nhập ngày hoặc giá sai.

Xem [mã xử lý](scr/tien_phong.php), [dữ liệu và kiểm thử](setup/vi_du_dat_phong.php) và [báo cáo tiến độ tuần 3](progress-report/tuan-03.md).
