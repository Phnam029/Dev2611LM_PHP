<?php
declare(strict_types=1);

function kiemTraDangKyKhoa(array $post): array
{
    $errors = [];
    $allowedCourses = ['PLFD', 'FEND', 'PHPOOP', 'MYSQL'];

    // 1. Họ tên: từ 4 ký tự, chỉ chữ cái (kể cả tiếng Việt) và khoảng trắng
    $fullname = trim((string)($post['fullname'] ?? ''));
    if ($fullname === '' || mb_strlen($fullname, 'UTF-8') < 4) {
        $errors['fullname'] = 'Họ tên phải có từ 4 ký tự trở lên.';
    } elseif (!preg_match('/^[\p{L}\s]+$/u', $fullname)) {
        $errors['fullname'] = 'Họ tên chỉ được chứa chữ cái và khoảng trắng.';
    }

    // 2. Email hợp lệ
    $email = trim((string)($post['email'] ?? ''));
    if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Email không hợp lệ.';
    }

    // 3. Khóa học thuộc PLFD, FEND, PHPOOP, MYSQL
    $course = trim((string)($post['course'] ?? ''));
    if ($course === '' || !in_array($course, $allowedCourses, true)) {
        $errors['course'] = 'Khóa học phải là một trong các mã: PLFD, FEND, PHPOOP, MYSQL.';
    }

    // 4. Số tháng nguyên từ 1 đến 12
    $rawMonths = $post['months'] ?? null;
    $months = filter_var(
        $rawMonths,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 12]]
    );
    if ($months === false) {
        $errors['months'] = 'Số tháng phải là số nguyên từ 1 đến 12.';
    }

    // 5. Phải đồng ý điều khoản
    $agreeRaw = $post['agree'] ?? null;
    $isAgreed = in_array($agreeRaw, [true, 1, '1', 'on', 'yes', 'true'], true);
    if (!$isAgreed) {
        $errors['agree'] = 'Bạn phải đồng ý với điều khoản đăng ký.';
    }

    return $errors;
}

// --- Kiểm thử với 3 bộ dữ liệu giả lập $post ---
$boHopLe = [
    'fullname' => 'Nguyễn Minh Anh',
    'email'    => 'minhanh@example.com',
    'course'   => 'PHPOOP',
    'months'   => '6',
    'agree'    => '1',
];

$boSaiNhieuTruong = [
    'fullname' => 'A1',              // Sai: < 4 ký tự và có số
    'email'    => 'email-sai-dinh-dang', // Sai: email không hợp lệ
    'course'   => 'PYTHON',          // Sai: không thuộc danh sách
    'months'   => '15',              // Sai: ngoài khoảng 1..12
    'agree'    => '0',               // Sai: chưa đồng ý điều khoản
];

$boThieuTruong = [
    // Thiếu toàn bộ 5 trường (không có cảnh báo Undefined array key)
];

$testCases = [
    'Bộ hợp lệ'         => $boHopLe,
    'Bộ sai nhiều trường' => $boSaiNhieuTruong,
    'Bộ thiếu trường'    => $boThieuTruong,
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HW03 - Kiểm tra form đăng ký khóa học</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            line-height: 1.5;
        }
        .case {
            border: 1px solid #ccc;
            border-radius: 6px;
            padding: 16px;
            margin-bottom: 20px;
        }
        .ok {
            color: #1b5e20;
            font-weight: bold;
        }
        .err-title {
            color: #b00020;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h2>Kết quả kiểm thử hàm kiemTraDangKyKhoa()</h2>

    <?php foreach ($testCases as $label => $samplePost): ?>
        <?php $errors = kiemTraDangKyKhoa($samplePost); ?>
        <div class="case">
            <h3><?= htmlspecialchars($label, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h3>

            <?php if (count($errors) === 0): ?>
                <p class="ok">OK (0 lỗi)</p>
            <?php else: ?>
                <p class="err-title"><?= count($errors) ?> lỗi:</p>
                <ul>
                    <?php foreach ($errors as $field => $msg): ?>
                        <li>
                            <strong><?= htmlspecialchars($field, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>:</strong>
                            <?= htmlspecialchars($msg, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</body>
</html>