<?php
declare(strict_types=1);

session_start();

$courses = [
    'PLFD' => [
        'code'  => 'PLFD',
        'name'  => 'PHP Fundamentals',
        'price' => 8000000,
    ],
    'FEND' => [
        'code'  => 'FEND',
        'name'  => 'Front-End Development',
        'price' => 9000000,
    ],
    'PHPOOP' => [
        'code'  => 'PHPOOP',
        'name'  => 'PHP Object-Oriented Programming',
        'price' => 10000000,
    ],
    'MYSQL' => [
        'code'  => 'MYSQL',
        'name'  => 'MySQL Database Design & Query',
        'price' => 7500000,
    ],
];

if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function formatVnd(int $amount): string
{
    return number_format($amount, 0, ',', '.') . ' đ';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? '';
    if (!is_string($submittedToken) || $submittedToken === '' || !hash_equals($_SESSION['csrf_token'], $submittedToken)) {
        http_response_code(419);
        echo '<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><title>419 Page Expired</title></head><body>';
        echo '<h1>419 - CSRF token không hợp lệ hoặc bị thiếu</h1>';
        echo '<p>Yêu cầu POST đã bị từ chối vì thiếu hoặc sai mã xác thực CSRF.</p>';
        echo '</body></html>';
        exit;
    }

    $action = (string)($_POST['action'] ?? '');
    $courseCode = strtoupper(trim((string)($_POST['course_code'] ?? '')));

    if ($action === 'add') {
        if (array_key_exists($courseCode, $courses)) {
            $_SESSION['cart'][$courseCode] = $courseCode;
            $_SESSION['flash'] = 'Đã thêm khóa học ' . $courseCode . ' vào giỏ.';
        } else {
            $_SESSION['flash'] = 'Mã khóa học không hợp lệ.';
        }
    } elseif ($action === 'remove') {
        if (array_key_exists($courseCode, $courses) && isset($_SESSION['cart'][$courseCode])) {
            unset($_SESSION['cart'][$courseCode]);
            $_SESSION['flash'] = 'Đã bỏ khóa học ' . $courseCode . ' khỏi giỏ.';
        } elseif (!array_key_exists($courseCode, $courses)) {
            $_SESSION['flash'] = 'Mã khóa học không hợp lệ.';
        }
    } elseif ($action === 'clear') {
        $_SESSION['cart'] = [];
        $_SESSION['flash'] = 'Đã làm trống giỏ khóa học.';
    } else {
        $_SESSION['flash'] = 'Thao tác không hợp lệ.';
    }

    // Post / Redirect / Get
    header('Location: HW04_gio_khoa_hoc.php');
    exit;
}

$flashMessage = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$cartItems = [];
$totalFee = 0;
foreach ($_SESSION['cart'] as $code) {
    if (isset($courses[$code])) {
        $cartItems[] = $courses[$code];
        $totalFee += $courses[$code]['price'];
    }
}
$cartCount = count($cartItems);
$csrfToken = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HW04 - Giỏ khóa học bằng Session</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            line-height: 1.5;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 720px;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #f5f5f5;
        }
        button {
            padding: 6px 12px;
            cursor: pointer;
        }
        .inline-form {
            display: inline;
        }
        .summary, .flash {
            max-width: 720px;
            padding: 12px 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .flash {
            background: #eef7ee;
            border-color: #9ec99e;
        }
    </style>
</head>
<body>
    <h2>Danh sách khóa học</h2>

    <?php if ($flashMessage !== null): ?>
        <div class="flash"><?= h($flashMessage) ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Mã</th>
                <th>Tên khóa học</th>
                <th>Học phí</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($courses as $course): ?>
                <?php $inCart = isset($_SESSION['cart'][$course['code']]); ?>
                <tr>
                    <td><?= h($course['code']) ?></td>
                    <td><?= h($course['name']) ?></td>
                    <td><?= h(formatVnd($course['price'])) ?></td>
                    <td>
                        <form method="POST" action="HW04_gio_khoa_hoc.php" class="inline-form">
                            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
                            <input type="hidden" name="course_code" value="<?= h($course['code']) ?>">
                            <input type="hidden" name="action" value="<?= $inCart ? 'remove' : 'add' ?>">
                            <button type="submit"><?= $inCart ? 'Bỏ khỏi giỏ' : 'Thêm' ?></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="summary">
        <h3>Thông tin giỏ khóa học</h3>
        <p><strong>Số khóa trong giỏ:</strong> <?= $cartCount ?> khóa</p>
        <p><strong>Tổng học phí:</strong> <?= h(formatVnd($totalFee)) ?></p>

        <?php if ($cartCount > 0): ?>
            <ul>
                <?php foreach ($cartItems as $item): ?>
                    <li><?= h($item['code']) ?> - <?= h($item['name']) ?> (<?= h(formatVnd($item['price'])) ?>)</li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="POST" action="HW04_gio_khoa_hoc.php" class="inline-form">
            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
            <input type="hidden" name="action" value="clear">
            <button type="submit">Làm trống giỏ</button>
        </form>
    </div>
</body>
</html>