<?php
declare(strict_types=1);

require_once __DIR__ . '/../scr/loc_phong.php';

$phongMau = [
    ['id' => 1, 'ten' => 'Phòng Đơn Vườn Xanh', 'loai' => 'single', 'suc_chua' => 2, 'gia_dem' => 350000, 'trang_thai' => 'available'],
    ['id' => 2, 'ten' => 'Phòng Đôi Ban Công', 'loai' => 'double', 'suc_chua' => 4, 'gia_dem' => 550000, 'trang_thai' => 'available'],
    ['id' => 3, 'ten' => 'Phòng Gia Đình Sân Vườn', 'loai' => 'family', 'suc_chua' => 6, 'gia_dem' => 850000, 'trang_thai' => 'available'],
    ['id' => 4, 'ten' => 'Bungalow Bảo Trì', 'loai' => 'bungalow', 'suc_chua' => 4, 'gia_dem' => 700000, 'trang_thai' => 'maintenance'],
];

$donMau = [
    ['room_id' => 2, 'check_in' => '2026-12-30', 'check_out' => '2027-01-02', 'status' => 'confirmed'],
    ['room_id' => 3, 'check_in' => '2026-12-30', 'check_out' => '2027-01-01', 'status' => 'cancelled'],
];

$ketQua = locPhongPhuHop($phongMau, $donMau, [
    'so_khach' => 3,
    'gia_tu' => 400000,
    'gia_den' => 900000,
    'nhan' => '2026-12-31',
    'tra' => '2027-01-02',
]);

if (count($ketQua) !== 1 || $ketQua[0]['id'] !== 3) {
    throw new RuntimeException('Sai kết quả lọc phòng trống theo sức chứa, giá và lịch đặt.');
}

printf("Tìm thấy %d phòng phù hợp: %s (%s đ/đêm)\n", count($ketQua), $ketQua[0]['ten'], number_format($ketQua[0]['gia_dem'], 0, ',', '.'));

try {
    locPhongPhuHop($phongMau, $donMau, ['gia_tu' => 800000, 'gia_den' => 400000]);
    throw new RuntimeException('Không chặn được khoảng giá sai.');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage(), PHP_EOL;
}
