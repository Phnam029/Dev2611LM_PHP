<?php

declare(strict_types=1);

// 1. Bảng cửu chương của 7 (từ 7 x 1 đến 7 x 10)
echo "=== Bảng cửu chương 7 ===" . PHP_EOL;
for ($i = 1; $i <= 10; $i++) {
    $tich = 7 * $i;
    echo "7 x {$i} = {$tich}" . PHP_EOL;
}

// 2. Tổng các số từ 1 đến 100 chia hết cho 3 hoặc 5 (mỗi số cộng 1 lần)
$tong = 0;
for ($i = 1; $i <= 100; $i++) {
    if ($i % 3 === 0 || $i % 5 === 0) {
        $tong += $i;
    }
}

echo "Tổng các số từ 1 đến 100 chia hết cho 3 hoặc 5: {$tong}" . PHP_EOL;