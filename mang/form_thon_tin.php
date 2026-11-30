<?php
declare(strict_types=1);
session_start();
$_SESSION['list'] ??= [];     // danh sách đã nhập, lưu tạm trong session (là mảng 2 chiều)

// Chống XSS: dùng khi in dữ liệu người dùng ra HTML
function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

$errors = [];
$old = ['id' => '', 'name' => '', 'love' => ''];   // giữ lại giá trị đã nhập khi có lỗi

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Nút "Xóa tất cả"
    if (($_POST['action'] ?? '') === 'clear') {
        $_SESSION['list'] = [];
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    // Nút "OK": lấy và làm sạch dữ liệu
    $old['id']   = trim((string)($_POST['id'] ?? ''));
    $old['name'] = trim((string)($_POST['name'] ?? ''));
    $old['love'] = trim((string)($_POST['love'] ?? ''));

    // Kiểm tra dữ liệu (luôn kiểm tra ở PHP, không tin trình duyệt)
    if ($old['id'] === '' || !ctype_digit($old['id']) || (int)$old['id'] < 1) {
        $errors['id'] = 'ID phải là số nguyên dương.';
    } elseif (in_array((int)$old['id'], array_column($_SESSION['list'], 'id'), true)) {
        $errors['id'] = 'ID này đã tồn tại.';
    }

    if ($old['name'] === '') {
        $errors['name'] = 'Vui lòng nhập tên.';
    } elseif (mb_strlen($old['name']) > 50) {
        $errors['name'] = 'Tên tối đa 50 ký tự.';
    }

    if ($old['love'] === '') {
        $errors['love'] = 'Vui lòng nhập điều bạn thích.';
    } elseif (mb_strlen($old['love']) > 100) {
        $errors['love'] = 'Tối đa 100 ký tự.';
    }

    // Không có lỗi: thêm vào mảng, rồi chuyển hướng để F5 không gửi lại form
    if (!$errors) {
        $_SESSION['list'][] = [
            'id'   => (int)$old['id'],
            'name' => $old['name'],
            'love' => $old['love'],
        ];
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

$list = $_SESSION['list'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form thông tin</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 32px 16px; color: #222; }
        .box { max-width: 460px; margin: 0 auto 24px; background: #fff; border: 1px solid #ddd; border-radius: 6px; padding: 24px; }
        h1 { font-size: 20px; margin: 0 0 20px; }
        .field { margin-bottom: 16px; }
        label { display: block; font-weight: bold; font-size: 14px; margin-bottom: 6px; }
        input[type="text"], input[type="number"] { width: 100%; padding: 9px 10px; border: 1px solid #bbb; border-radius: 4px; font-size: 15px; }
        input:focus { outline: 2px solid #e0b400; border-color: #e0b400; }
        .has-error input { border-color: #c00; }
        .error { color: #c00; font-size: 13px; margin: 4px 0 0; }
        .btn { padding: 9px 22px; border: 1px solid #e0b400; background: #ffd23f; border-radius: 4px; font-size: 15px; font-weight: bold; cursor: pointer; }
        .btn:hover { background: #ffc800; }
        .btn-light { background: #fff; font-weight: normal; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #fafafa; }
        .empty { color: #888; margin: 0 0 12px; }
    </style>
</head>
<body>

    <div class="box">
        <h1>Nhập thông tin</h1>

        <form method="post" novalidate>
            <div class="field <?= isset($errors['id']) ? 'has-error' : '' ?>">
                <label for="id">ID</label>
                <input type="number" id="id" name="id" min="1" value="<?= e($old['id']) ?>">
                <?php if (isset($errors['id'])): ?><p class="error"><?= e($errors['id']) ?></p><?php endif; ?>
            </div>

            <div class="field <?= isset($errors['name']) ? 'has-error' : '' ?>">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="<?= e($old['name']) ?>">
                <?php if (isset($errors['name'])): ?><p class="error"><?= e($errors['name']) ?></p><?php endif; ?>
            </div>

            <div class="field <?= isset($errors['love']) ? 'has-error' : '' ?>">
                <label for="love">Love</label>
                <input type="text" id="love" name="love" value="<?= e($old['love']) ?>">
                <?php if (isset($errors['love'])): ?><p class="error"><?= e($errors['love']) ?></p><?php endif; ?>
            </div>

            <button type="submit" class="btn">OK</button>
        </form>
    </div>

    <div class="box">
        <h1>Danh sách đã nhập (<?= count($list) ?>)</h1>

        <?php if (!$list): ?>
            <p class="empty">Chưa có dữ liệu.</p>
        <?php else: ?>
            <table>
                <tr><th>ID</th><th>Name</th><th>Love</th></tr>
                <?php foreach ($list as $row): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= e($row['name']) ?></td>
                        <td><?= e($row['love']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <form method="post" style="margin-top:12px">
                <input type="hidden" name="action" value="clear">
                <button type="submit" class="btn btn-light">Xóa tất cả</button>
            </form>
        <?php endif; ?>
    </div>

</body>
</html>