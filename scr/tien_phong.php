<?php
declare(strict_types=1);

function ngayLuuTru(string $ngay): DateTimeImmutable
{
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $ngay);
    if (!$date || $date->format('Y-m-d') !== $ngay) {
        throw new InvalidArgumentException('Ngày không hợp lệ. Hãy nhập theo mẫu YYYY-MM-DD.');
    }
    return $date;
}

function tinhTienPhong(string $nhan, string $tra, int $giaMoiDem): array
{
    $batDau = ngayLuuTru($nhan);
    $ketThuc = ngayLuuTru($tra);
    if ($ketThuc <= $batDau) {
        throw new InvalidArgumentException('Ngày trả phòng phải sau ngày nhận phòng.');
    }
    if ($giaMoiDem <= 0) {
        throw new InvalidArgumentException('Giá phòng mỗi đêm phải lớn hơn 0.');
    }

    // Ngày trả phòng không tính thêm một đêm.
    $soDem = $batDau->diff($ketThuc)->days;
    return ['soDem' => $soDem, 'tongTien' => $soDem * $giaMoiDem];
}
