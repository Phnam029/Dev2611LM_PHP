<?php

declare(strict_types=1);

function laSoNguyenTo(int $n): bool
{
    if ($n < 2) {
        return false;
    }

    for ($i = 2; $i * $i <= $n; $i++) {
        if ($n % $i === 0) {
            return false;
        }
    }

    return true;
}

$soNguyenTos = [];
$tong = 0;

for ($n = 1; $n <= 50; $n++) {
    if (laSoNguyenTo($n)) {
        $soNguyenTos[] = $n;
        $tong += $n;
    }
}

$soLuong = count($soNguyenTos);
echo implode(' ', $soNguyenTos) . "; có {$soLuong} số, tổng {$tong}." . PHP_EOL;