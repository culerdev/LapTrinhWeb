<?php
// ============================================================
// session.php: TRANG GIAO DIỆN (form + danh sách)
// Chú thích [MỚI] đánh dấu phần thêm so với bản cũ.
// ============================================================

// [ĐÃ CHUYỂN LÊN ĐẦU FILE] session_start() phải chạy TRƯỚC khi in bất kỳ HTML nào.
// Bản cũ để giữa trang, dễ báo lỗi "headers already sent" tùy cấu hình.
session_start();

// Danh sách sản phẩm trong session (chưa có thì là mảng rỗng)
$products = $_SESSION['products'] ?? [];

// [MỚI] Thông báo flash do xuly_session.php lưu lại: đọc 1 lần rồi xóa
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Chống XSS: dùng mỗi khi in dữ liệu ra HTML
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// [MỚI] CHẾ ĐỘ SỬA: bấm "Sửa" sẽ mở trang với ?edit=ID
// Tìm sản phẩm có id đó để điền sẵn vào form
$editProduct = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    foreach ($products as $p) {
        if (($p['id'] ?? 0) === $editId) {
            $editProduct = $p;
            break;
        }
    }
}
$isEdit = $editProduct !== null;   // true = đang sửa, false = đang thêm mới
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 640px; margin: 30px auto; padding: 0 12px; }
        .alert { padding: 10px 12px; border-radius: 4px; margin-bottom: 16px; }
        .alert-success { background: #e8f6e8; color: #1b6b1b; }
        .alert-danger  { background: #fdeaea; color: #c00; }
        li { margin: 8px 0; }
        .inline-form { display: inline; }
        .btn-link { font: inherit; color: #c00; background: none; border: none; cursor: pointer; padding: 0; text-decoration: underline; }
    </style>
</head>
<body>

    <!-- Tiêu đề đổi theo chế độ -->
    <h1><?= $isEdit ? 'Sửa sản phẩm' : 'Thêm sản phẩm mới' ?></h1>

    <!-- [MỚI] Thông báo thành công / lỗi (chỉ hiện khi có) -->
    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>">
            <?= e($flash['text']) ?>
        </div>
    <?php endif; ?>

    <!-- ======================================================
         FORM DÙNG CHUNG CHO THÊM VÀ SỬA
         ====================================================== -->
    <form action="xuly_session.php" method="POST">

        <!-- [MỚI] Ô ẩn báo cho xuly_session.php biết là "add" hay "update" -->
        <input type="hidden" name="action" value="<?= $isEdit ? 'update' : 'add' ?>">

        <!-- [MỚI] Khi sửa, gửi kèm id của sản phẩm đang sửa -->
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int)$editProduct['id'] ?>">
        <?php endif; ?>

        <label for="productname">Tên sản phẩm:</label>
        <!-- [MỚI] value="..." điền sẵn tên cũ khi đang sửa -->
        <input type="text" name="productname" id="productname" maxlength="100"
               value="<?= $isEdit ? e($editProduct['name']) : '' ?>" required><br><br>

        <label for="productprice">Giá sản phẩm:</label>
        <input type="number" name="productprice" id="productprice" min="1"
               value="<?= $isEdit ? (int)$editProduct['price'] : '' ?>" required><br><br>

        <button type="submit"><?= $isEdit ? 'Lưu thay đổi' : 'Thêm sản phẩm' ?></button>

        <!-- [MỚI] Nút hủy sửa: quay về trang không có ?edit -->
        <?php if ($isEdit): ?>
            <a href="session.php">Hủy</a>
        <?php endif; ?>
    </form>

    <!-- ======================================================
         DANH SÁCH SẢN PHẨM
         ====================================================== -->
    <div id="product-list">
        <h2>Danh sách sản phẩm (<?= count($products) ?>)</h2>
        <ul>
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $product): ?>
                    <?php $pid = (int)($product['id'] ?? 0); ?>
                    <li>
                        <!-- e() chống XSS, number_format đổi 1220000 thành 1.220.000 -->
                        <?= e($product['name']) ?> - <?= number_format((int)$product['price'], 0, ',', '.') ?> VNĐ

                        <!-- [MỚI] Link Sửa: mở lại trang ở chế độ sửa của sản phẩm này -->
                        | <a href="session.php?edit=<?= $pid ?>">Sửa</a>

                        <!-- [MỚI] Form Xóa: dùng POST vì xóa làm thay đổi dữ liệu.
                             confirm(): hỏi xác nhận, bấm Hủy thì không gửi form. -->
                        |
                        <form class="inline-form" action="xuly_session.php" method="POST"
                              onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $pid ?>">
                            <button type="submit" class="btn-link">Xóa</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li>Chưa có sản phẩm nào.</li>
            <?php endif; ?>
        </ul>
    </div>

</body>
</html>