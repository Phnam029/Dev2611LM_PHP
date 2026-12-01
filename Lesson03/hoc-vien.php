<?php
declare(strict_types=1);

// ====== Lab 2: Danh sách học viên có tìm kiếm, lọc theo lớp và sắp xếp ======
$tieuDe = 'Danh sách học viên';
$trangHienTai = 'hoc-vien-ds.php';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/du-lieu.php';
require_once __DIR__ . '/includes/ham.php';

if (!function_exists('h')) {
    function h(?string $str): string
    {
        return htmlspecialchars((string) $str, ENT_QUOTES, 'UTF-8');
    }
}

// Tiêu chí tìm kiếm (bài CB04 sẽ lấy từ form). Thử đổi giá trị để quan sát kết quả
$tuKhoa = '';       // ví dụ: 'nguyen', 'thu', 'huy' (không phân biệt hoa thường, có dấu hay không)
$lopLoc = '';       // ví dụ: 'PLFD-K07'; để rỗng là tất cả
$sapXep = 'diem';   // 'diem' (điểm giảm dần) hoặc 'ten' (theo tên A-Z)

$ds = array_map(function (array $hv): array {
    $thucHanh = (float) ($hv['thucHanh'] ?? $hv['diemThucHanh'] ?? 0);
    $quaTrinh = (float) ($hv['quaTrinh'] ?? $hv['diemQuaTrinh'] ?? 0);
    $hv['tongKet'] = tinhTongKet($thucHanh, $quaTrinh);
    return $hv;
}, layDanhSachHocVien());

// Lọc theo lớp và từ khóa (so khớp trên họ tên đã bỏ dấu, chữ thường)
$tuKhoaChuan = strtolower(boDauTiengViet(trim($tuKhoa)));
$ds = array_filter($ds, function (array $hv) use ($lopLoc, $tuKhoaChuan): bool {
    $lop = (string) ($hv['lop'] ?? '');
    if ($lopLoc !== '' && $lop !== $lopLoc) {
        return false;
    }

    return $tuKhoaChuan === '' ||
        str_contains(strtolower(boDauTiengViet((string) $hv['hoTen'])), $tuKhoaChuan);
});

// Sắp xếp
usort($ds, function (array $a, array $b) use ($sapXep): int {
    if ($sapXep === 'ten') {
        $tenA = taoSlug(substr(strrchr(' ' . $a['hoTen'], ' '), 1)); // từ cuối cùng của họ tên
        $tenB = taoSlug(substr(strrchr(' ' . $b['hoTen'], ' '), 1));
        return [$tenA, taoSlug($a['hoTen'])] <=> [$tenB, taoSlug($b['hoTen'])];
    }

    return $b['tongKet'] <=> $a['tongKet'];
});
?>

<section class="card">
    <h2>Tìm thấy <?= count($ds) ?> học viên</h2>
    <p>Từ khóa: <strong><?= h($tuKhoa === '' ? '(không)' : $tuKhoa) ?></strong> · Lớp: <strong><?= h($lopLoc === '' ? 'tất cả' : $lopLoc) ?></strong> · Sắp xếp: <strong><?= $sapXep === 'ten' ? 'theo tên' : 'theo điểm giảm dần' ?></strong></p>

    <table class="bang">
        <tr>
            <th>Mã HV</th>
            <th>Họ tên</th>
            <th>Viết tắt</th>
            <th>Email</th>
            <th>Lớp</th>
            <th>Tổng kết</th>
            <th>Xếp loại</th>
        </tr>
        <?php foreach ($ds as $hv): ?>
            <?php $maSo = (int) ($hv['id'] ?? $hv['soThuTu'] ?? 0); ?>
            <tr>
                <td><?= taoMaHocVien($maSo) ?></td>
                <td><?= h(chuanHoaHoTen((string) $hv['hoTen'])) ?></td>
                <td><?= h(vietTatHoTen((string) $hv['hoTen'])) ?></td>
                <td><?= h(cheEmail($hv['email'] ?? null)) ?></td>
                <td><?= h((string) ($hv['lop'] ?? '')) ?></td>
                <td class="so"><?= dinhDangSo((float) $hv['tongKet']) ?></td>
                <td><span class="nhan <?= $hv['tongKet'] >= DIEM_DAT ? 'nhan-dat' : 'nhan-chua-dat' ?>"><?= xepLoai((float) $hv['tongKet']) ?></span></td>
            </tr>
        <?php endforeach; ?>
        <?php if ($ds === []): ?>
            <tr><td colspan="7">Không có học viên phù hợp.</td></tr>
        <?php endif; ?>
    </table>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
