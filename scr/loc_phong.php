<?php
declare(strict_types=1);

require_once __DIR__ . '/kiem_tra_lich.php';

/**
 * Lọc danh sách phòng Homestay TV theo loại phòng, số khách, khoảng giá và khoảng ngày trống.
 *
 * @param array<int, array{id: int, ten: string, loai: string, suc_chua: int, gia_dem: int, trang_thai: string}> $danhSachPhong
 * @param array<int, array{room_id: int, check_in: string, check_out: string, status?: string}> $danhSachDon
 * @param array{loai?: string, so_khach?: int, gia_tu?: int, gia_den?: int, nhan?: string, tra?: string} $boLoc
 * @return array<int, array{id: int, ten: string, loai: string, suc_chua: int, gia_dem: int, trang_thai: string}>
 */
function locPhongPhuHop(array $danhSachPhong, array $danhSachDon, array $boLoc): array
{
    $loai = trim((string) ($boLoc['loai'] ?? ''));
    $soKhach = (int) ($boLoc['so_khach'] ?? 0);
    $giaTu = isset($boLoc['gia_tu']) ? (int) $boLoc['gia_tu'] : null;
    $giaDen = isset($boLoc['gia_den']) ? (int) $boLoc['gia_den'] : null;
    $nhan = trim((string) ($boLoc['nhan'] ?? ''));
    $tra = trim((string) ($boLoc['tra'] ?? ''));

    if ($giaTu !== null && $giaDen !== null && $giaDen < $giaTu) {
        throw new InvalidArgumentException('Mức giá tối đa không được nhỏ hơn mức giá tối thiểu.');
    }

    $ketQua = [];
    foreach ($danhSachPhong as $phong) {
        if (($phong['trang_thai'] ?? 'available') !== 'available') {
            continue;
        }
        if ($loai !== '' && $phong['loai'] !== $loai) {
            continue;
        }
        if ($soKhach > 0 && $phong['suc_chua'] < $soKhach) {
            continue;
        }
        if ($giaTu !== null && $phong['gia_dem'] < $giaTu) {
            continue;
        }
        if ($giaDen !== null && $phong['gia_dem'] > $giaDen) {
            continue;
        }
        if ($nhan !== '' && $tra !== '') {
            $donCuaPhong = array_values(array_filter(
                $danhSachDon,
                static fn(array $don): bool => (int) $don['room_id'] === (int) $phong['id']
            ));
            if (!kiemTraPhongTrong($nhan, $tra, $donCuaPhong)) {
                continue;
            }
        }
        $ketQua[] = $phong;
    }

    return $ketQua;
}
