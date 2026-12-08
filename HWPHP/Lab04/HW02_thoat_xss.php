<?php
declare(strict_types=1);

function thoatHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function dungDanhSachBinhLuan(array $ds): string
{
    $items = [];

    foreach ($ds as $binhLuan) {
        $ten = thoatHtml((string)($binhLuan['ten'] ?? ''));
        $noiDung = thoatHtml((string)($binhLuan['noi_dung'] ?? ''));

        $items[] = '<li><strong>' . $ten . '</strong>: ' . $noiDung . '</li>';
    }

    return '<ul>' . "\n" . implode("\n", $items) . "\n" . '</ul>';
}

$danhSachBinhLuan = [
    [
        'ten' => '<b>Minh</b>',
        'noi_dung' => 'Bình luận bình thường, không có mã độc.'
    ],
    [
        'ten' => 'Hacker_01',
        'noi_dung' => '<script>alert("XSS")</script>Thử chèn script'
    ],
    [
        'ten' => 'Tester "Pro"',
        'noi_dung' => '<img src="x" onerror="alert(1)"> & thử dấu nháy kép "'
    ],
    [
        'ten' => 'An & Bình',
        'noi_dung' => 'So sánh 5 < 10 và 20 > 15 trong nội dung.'
    ],
];

$htmlDanhSach = dungDanhSachBinhLuan($danhSachBinhLuan);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HW02 - Thoát dữ liệu chống XSS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            line-height: 1.6;
        }
        pre {
            background: #f4f4f4;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 6px;
            overflow-x: auto;
        }
        .box {
            margin-top: 20px;
            padding: 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <h2>Danh sách bình luận (Đã thoát XSS)</h2>

    <div class="box">
        <?= $htmlDanhSach ?>
    </div>

    <h3>Chứng minh mã HTML trả về (đã thoát ký tự nguy hiểm)</h3>
    <pre><?= thoatHtml($htmlDanhSach) ?></pre>

    <h3>Kiểm tra tự động</h3>
    <ul>
        <li>Số thẻ &lt;li&gt;: <?= substr_count($htmlDanhSach, '<li>') ?></li>
        <li>Còn thẻ &lt;script&gt; chưa thoát: <?= str_contains($htmlDanhSach, '<script') ? 'Có' : 'Không' ?></li>
        <li>Còn thẻ &lt;img chưa thoát: <?= str_contains($htmlDanhSach, '<img') ? 'Có' : 'Không' ?></li>
        <li>Còn thẻ &lt;b&gt; trong tên chưa thoát: <?= str_contains($htmlDanhSach, '<strong><b>') ? 'Có' : 'Không' ?></li>
    </ul>
</body>
</html>