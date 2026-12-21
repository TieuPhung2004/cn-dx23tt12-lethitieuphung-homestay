<?php
declare(strict_types=1);

require_once __DIR__ . '/../scr/tien_phong.php';

$baoGia = tinhTienPhong('2026-12-30', '2027-01-02', 450000);
if ($baoGia !== ['soDem' => 3, 'tongTien' => 1350000]) {
    throw new RuntimeException('Sai số đêm hoặc tổng tiền khi đặt phòng qua năm mới.');
}
printf("%d đêm — %s đ\n", $baoGia['soDem'], number_format($baoGia['tongTien'], 0, ',', '.'));

foreach ([
    ['2026-12-30', '2026-12-30', 450000],
    ['2026-12-30', '2026-12-29', 450000],
    ['2027-02-29', '2027-03-02', 450000],
    ['2026-12-30', '2026-12-31', 0],
] as $duLieu) {
    try {
        tinhTienPhong(...$duLieu);
        throw new RuntimeException('Dữ liệu không hợp lệ vẫn được chấp nhận.');
    } catch (InvalidArgumentException $e) {
        echo $e->getMessage(), PHP_EOL;
    }
}
