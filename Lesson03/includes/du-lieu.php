<?php
declare(strict_types=1);

function layDanhSachKhoaHoc(): array
{
    return [
        ['ma' => 'PLFD', 'ten' => 'PHP Laravel Web FullStack Developer', 'soGio' => 376, 'hocPhi' => 12_500_000],
        ['ma' => 'FEND', 'ten' => 'Thiết kế giao diện web (FrontEnd)', 'soGio' => 120, 'hocPhi' => 4_500_000],
        ['ma' => 'PHPOOP', 'ten' => 'Lập trình PHP và OOP', 'soGio' => 90, 'hocPhi' => 3_200_000],
        ['ma' => 'MYSQL', 'ten' => 'Cơ sở dữ liệu MySQL', 'soGio' => 60, 'hocPhi' => 2_000_000],
    ];
}

function layDanhSachHocVien(): array
{
    return [
        [
            'soThuTu' => 42,
            'hoTen' => '  nguyễn   văn   an  ',
            'namSinh' => 2002,
            'email' => 'an.nguyen@example.com',
            'sdt' => '0912345678',
            'maKhoaHoc' => 'PLFD',
            'dangKySom' => true,
            'diemThucHanh' => 85.0,
            'diemQuaTrinh' => 77.5,
        ],
        [
            'soThuTu' => 43,
            'hoTen' => 'đặng quốc huy',
            'namSinh' => 2001,
            'email' => 'huy.dang@example.com',
            'sdt' => '+84987654321',
            'maKhoaHoc' => 'FEND',
            'dangKySom' => false,
            'diemThucHanh' => 72.0,
            'diemQuaTrinh' => 68.0,
        ],
        [
            'soThuTu' => 44,
            'hoTen' => 'trần thị minh thu',
            'namSinh' => 2003,
            'email' => null,
            'sdt' => '0356789123',
            'maKhoaHoc' => 'PHPOOP',
            'dangKySom' => true,
            'diemThucHanh' => 55.0,
            'diemQuaTrinh' => 50.0,
        ],
        [
            'soThuTu' => 45,
            'hoTen' => 'lê hoàng nam',
            'namSinh' => 2000,
            'email' => 'nam.le@example.com',
            'sdt' => '0701122334',
            'maKhoaHoc' => 'MYSQL',
            'dangKySom' => false,
            'diemThucHanh' => 40.0,
            'diemQuaTrinh' => 45.0,
        ],
    ];
}

$khoaHocMap = [];
foreach (layDanhSachKhoaHoc() as $kh) {
    $khoaHocMap[$kh['ma']] = $kh;
}

foreach (layDanhSachHocVien() as $hv) {
    $kh = $khoaHocMap[$hv['maKhoaHoc']];
    $maHV = taoMaHocVien($hv['soThuTu']);
    $hoTenChuan = chuanHoaHoTen($hv['hoTen']);
    $tuoi = tinhTuoi($hv['namSinh']);
    $tongPhaiDong = tinhTongPhaiDong($kh['hocPhi'], $hv['dangKySom']);
    $diemTK = tinhTongKet($hv['diemThucHanh'], $hv['diemQuaTrinh']);
    $loai = xepLoai($diemTK);

    echo sprintf(
        "%s | %s (%s) | Tuổi: %d | Email: %s | Khóa: %s | Phải đóng: %s | Điểm: %s (%s)\n",
        $maHV,
        $hoTenChuan,
        vietTatHoTen($hv['hoTen']),
        $tuoi,
        cheEmail($hv['email']),
        $kh['ma'],
        dinhDangTien($tongPhaiDong),
        dinhDangSo($diemTK),
        $loai
    );
}
