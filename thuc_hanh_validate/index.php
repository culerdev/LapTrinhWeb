<?php
require_once 'validate.php';

$errors = [];
$hk1 = '';
$hk2 = '';
$year = 'Năm 1';
$diemTB = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hk1 = trim($_POST['hk1'] ?? '');
    $hk2 = trim($_POST['hk2'] ?? '');
    $year = $_POST['year'] ?? 'Năm 1';

    // Validate cả điểm số lẫn năm học
    $loiHK1 = kiemTraDiem($hk1, "Điểm HK1");
    $loiHK2 = kiemTraDiem($hk2, "Điểm HK2");
    $loiYear = kiemTraNamHoc($year);

    if ($loiHK1 !== '') $errors[] = $loiHK1;
    if ($loiHK2 !== '') $errors[] = $loiHK2;
    if ($loiYear !== '') $errors[] = $loiYear;

    // Nếu hợp lệ thì tính điểm trung bình theo năm đã chọn
    if (empty($errors)) {
        $diemTB = tinhDiemTheoNam($hk1, $hk2, $year);
    }
}
?>


<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bảng Điểm Học Sinh</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            padding-top: 40px;
        }
        .card {
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 420px;
        }
        h2 {
            color: #e60000;
            text-align: center;
            margin-bottom: 30px;
            font-size: 22px;
        }
        .form-group {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .form-group label {
            width: 145px;
            font-weight: bold;
            font-size: 14px;
            color: #222;
        }
        .form-group input,
        .form-group select {
            flex: 1;
            padding: 9px 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            outline: none;
        }
        .form-group input:focus,
        .form-group select:focus {
            border-color: #888;
        }
        /* Ô điểm trung bình bị khóa màu xám giống hình */
        .form-group input[readonly] {
            background-color: #e2e5e9;
            cursor: not-allowed;
        }
        .btn-submit {
            display: block;
            margin: 25px auto 0;
            background-color: #ff0000;
            color: white;
            border: none;
            padding: 10px 26px;
            font-size: 14px;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-submit:hover {
            background-color: #cc0000;
        }
        .php-errors {
            color: #d8000c;
            background-color: #ffbaba;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Bảng Điểm Học Sinh</h2>

    <!-- Báo lỗi từ PHP nếu người dùng cố tình vượt qua HTML5 -->
    <?php if (!empty($errors)): ?>
        <div class="php-errors">
            <?php foreach ($errors as $err): ?>
                <div>• <?= htmlspecialchars($err) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="hk1">HK1:</label>
            <input type="number" id="hk1" name="hk1" min="0" max="10" step="any" required value="<?= htmlspecialchars($hk1) ?>">
        </div>

        <div class="form-group">
            <label for="hk2">HK2:</label>
            <input type="number" id="hk2" name="hk2" min="0" max="10" step="any" required value="<?= htmlspecialchars($hk2) ?>">
        </div>

        <div class="form-group">
            <label for="year">Year:</label>
            <select id="year" name="year">
                <option value="Năm 1" <?= $year === 'Năm 1' ? 'selected' : '' ?>>Năm 1</option>
                <option value="Năm 2" <?= $year === 'Năm 2' ? 'selected' : '' ?>>Năm 2</option>
                <option value="Năm 3" <?= $year === 'Năm 3' ? 'selected' : '' ?>>Năm 3</option>
            </select>
        </div>

        <div class="form-group">
            <label for="dtb">Điểm trung bình:</label>
            <input type="text" id="dtb" readonly value="<?= htmlspecialchars((string)$diemTB) ?>">
        </div>

        <button type="submit" class="btn-submit">Tính Điểm</button>
    </form>
</div>

</body>
</html>
