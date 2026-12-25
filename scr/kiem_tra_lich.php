<?php
declare(strict_types=1);

require_once __DIR__ . '/tien_phong.php';

/**
 * Kiểm tra hai khoảng lưu trú nửa mở [nhan, tra) có bị trùng nhau hay không.
 * Khách mới nhận phòng đúng ngày khách cũ trả phòng được phép (không trùng).
 */
function khoangNgayTrungNhau(string $nhanA, string $traA, string $nhanB, string $traB): bool
{
    $batDauA = ngayLuuTru($nhanA);
    $ketThucA = ngayLuuTru($traA);
    $batDauB = ngayLuuTru($nhanB);
    $ketThucB = ngayLuuTru($traB);

    if ($ketThucA <= $batDauA || $ketThucB <= $batDauB) {
        throw new InvalidArgumentException('Ngày trả phòng phải sau ngày nhận phòng.');
    }

    return $batDauA < $ketThucB && $batDauB < $ketThucA;
}

/**
 * Kiểm tra một phòng còn trống trong khoảng ngày yêu cầu hay không.
 *
 * @param array<int, array{check_in: string, check_out: string, status?: string}> $donHienCo
 */
function kiemTraPhongTrong(string $nhan, string $tra, array $donHienCo): bool
{
    $batDau = ngayLuuTru($nhan);
    $ketThuc = ngayLuuTru($tra);
    if ($ketThuc <= $batDau) {
        throw new InvalidArgumentException('Ngày trả phòng phải sau ngày nhận phòng.');
    }

    foreach ($donHienCo as $don) {
        if (($don['status'] ?? 'pending') === 'cancelled') {
            continue;
        }
        if (khoangNgayTrungNhau($nhan, $tra, $don['check_in'], $don['check_out'])) {
            return false;
        }
    }

    return true;
}

function taoMaDatPhong(string $ngayDat, int $soThuTu): string
{
    $ngay = ngayLuuTru($ngayDat);
    if ($soThuTu <= 0) {
        throw new InvalidArgumentException('Số thứ tự đơn đặt phòng phải lớn hơn 0.');
    }

    return sprintf('HSTV-%s-%04d', $ngay->format('Ymd'), $soThuTu);
}
