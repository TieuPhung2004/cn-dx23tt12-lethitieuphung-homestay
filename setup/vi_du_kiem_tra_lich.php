<?php
declare(strict_types=1);

require_once __DIR__ . '/../scr/kiem_tra_lich.php';

$donHienCo = [
    ['check_in' => '2026-12-26', 'check_out' => '2026-12-28', 'status' => 'confirmed'],
    ['check_in' => '2026-12-29', 'check_out' => '2026-12-31', 'status' => 'cancelled'],
];

// 1. Trùng một phần với đơn đã xác nhận -> không trống
if (kiemTraPhongTrong('2026-12-27', '2026-12-29', $donHienCo) !== false) {
    throw new RuntimeException('Không phát hiện được lịch đặt phòng bị trùng.');
}

// 2. Nhận phòng đúng ngày khách trước trả phòng (28/12) và chỉ gặp đơn đã hủy -> còn trống
if (kiemTraPhongTrong('2026-12-28', '2026-12-30', $donHienCo) !== true) {
    throw new RuntimeException('Đáng lẽ phòng phải trống khi sát ngày trả phòng hoặc đơn kia đã hủy.');
}

// 3. Sinh mã đặt phòng chuẩn Homestay TV
$maDon = taoMaDatPhong('2026-12-25', 7);
if ($maDon !== 'HSTV-20261225-0007') {
    throw new RuntimeException("Mã đặt phòng không đúng định dạng: $maDon");
}

echo "Trùng lịch 27/12–29/12: Đã chặn\n";
echo "Đặt sát ngày trả 28/12–30/12 (bỏ qua đơn hủy): Phòng trống\n";
echo "Mã đặt phòng mẫu: $maDon\n";
