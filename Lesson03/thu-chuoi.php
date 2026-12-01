<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/ham.php';

echo boDauTiengViet('Đặng Quốc Huy'), "\n";
echo taoSlug('PHP Laravel Web FullStack Developer'), "\n";
echo chuanHoaHoTen('  nguyễn   văn  AN '), "\n";
echo vietTatHoTen('Nguyễn Văn An'), "\n";
echo cheEmail('an.nguyen@example.com'), "\n";
echo cheEmail(null), "\n";
echo var_export(laSoDienThoaiVN('0912345678'), true), "\n";
echo var_export(laEmailHopLe('an@'), true), "\n";
