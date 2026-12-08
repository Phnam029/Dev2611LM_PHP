<?php
$error = "";
$bmi = null;
$category = "";
$heightInput = $_GET['height'] ?? "";
$weightInput = $_GET['weight'] ?? "";

if (isset($_GET['height']) && isset($_GET['weight'])) {
    $height = filter_var($_GET['height'], FILTER_VALIDATE_FLOAT);
    $weight = filter_var($_GET['weight'], FILTER_VALIDATE_FLOAT);

    if ($height === false || $weight === false) {
        $error = "Vui lòng nhập số hợp lệ cho chiều cao và cân nặng.";
    } elseif ($height < 100 || $height > 250) {
        $error = "Chiều cao phải nằm trong khoảng từ 100 đến 250 cm.";
    } elseif ($weight < 20 || $weight > 300) {
        $error = "Cân nặng phải nằm trong khoảng từ 20 đến 300 kg.";
    } else {
        $heightMeters = $height / 100;
        $bmi = $weight / ($heightMeters * $heightMeters);

        if ($bmi < 18.5) {
            $category = "Gầy";
        } elseif ($bmi < 23) {
            $category = "Bình thường";
        } elseif ($bmi < 25) {
            $category = "Thừa cân";
        } else {
            $category = "Béo phì";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HW01 - Tính BMI bằng form GET</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            line-height: 1.5;
        }
        form {
            max-width: 360px;
            padding: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input[type="number"] {
            width: 100%;
            padding: 8px;
            margin-top: 4px;
            box-sizing: border-box;
        }
        button {
            margin-top: 14px;
            padding: 8px 16px;
            cursor: pointer;
        }
        .result {
            margin-top: 20px;
            padding: 12px;
            border: 1px solid #bbb;
            border-radius: 6px;
            max-width: 360px;
        }
        .error {
            color: #b00020;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h2>Tính chỉ số BMI (Form GET)</h2>

    <form method="GET" action="">
        <label for="height">Chiều cao (cm):</label>
        <input type="number" step="any" id="height" name="height" value="<?= htmlspecialchars($heightInput) ?>" required>

        <label for="weight">Cân nặng (kg):</label>
        <input type="number" step="any" id="weight" name="weight" value="<?= htmlspecialchars($weightInput) ?>" required>

        <button type="submit">Tính BMI</button>
    </form>

    <?php if ($error !== ""): ?>
        <div class="result error"><?= htmlspecialchars($error) ?></div>
    <?php elseif ($bmi !== null): ?>
        <div class="result">
            <p><strong>BMI:</strong> <?= number_format($bmi, 1, ',', '.') ?></p>
            <p><strong>Phân loại:</strong> <?= htmlspecialchars($category) ?></p>
        </div>
    <?php endif; ?>
</body>
</html>