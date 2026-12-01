<?php

declare(strict_types=1);

function xepLoaiIf(float $diem): string
{
    if ($diem >= 85) {
        return 'Giỏi';
    } elseif ($diem >= 70) {
        return 'Khá';
    } elseif ($diem >= 60) {
        return 'Trung bình';
    } else {
        return 'Chưa đạt';
    }
}

function xepLoaiMatch(float $diem): string
{
    return match (true) {
        $diem >= 85 => 'Giỏi',
        $diem >= 70 => 'Khá',
        $diem >= 60 => 'Trung bình',
        default => 'Chưa đạt',
    };
}

$dsDiem = [92, 78.5, 64, 59.9, 30];
$ketQuaIf = [];
$ketQuaMatch = [];

foreach ($dsDiem as $diem) {
    $d = (float) $diem;
    $kqIf = xepLoaiIf($d);
    $kqMatch = xepLoaiMatch($d);

    $ketQuaIf[] = $kqIf;
    $ketQuaMatch[] = $kqMatch;

    $khop = ($kqIf === $kqMatch) ? 'Khớp' : 'Lệch';
    echo "Điểm {$diem}: IF = {$kqIf} | MATCH = {$kqMatch} -> {$khop}" . PHP_EOL;
}

echo "Kết quả IF: " . implode(', ', $ketQuaIf) . PHP_EOL;
echo "Kết quả MATCH: " . implode(', ', $ketQuaMatch) . PHP_EOL;
