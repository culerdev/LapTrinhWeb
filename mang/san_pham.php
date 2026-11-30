<?php
// ============================================================
// QUẢN LÝ SẢN PHẨM: THÊM + XÓA (lưu trong $_SESSION)
// Lưu file này với tên index.php (code chuyển hướng về index.php)
// Những đoạn có chú thích [MỚI] là phần thêm cho tính năng xóa.
// ============================================================

session_start();

// ------------------------------------------------------------
// 1. DỮ LIỆU BAN ĐẦU
// Chỉ chạy lần đầu (khi session chưa có danh sách sản phẩm)
// ------------------------------------------------------------
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [
        [
            "id" => 1,
            "name" => "Áo dài thêu hoa tiết VTC",
            "price" => 1220000,
            "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRuNy5z0XD-bdYnb07W0GuIgeMTD6k9i6DGD0G3Q07MAA&s=10",
            "new" => false
        ],
        [
            "id" => 2,
            "name" => "Áo dài truyền thống",
            "price" => 400000,
            "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSnqwpKO2ZyqsSydfWmsGGOUYgV2bCUHgjIpGSxZkcZZQ&s=10",
            "new" => true
        ],
        [
            "id" => 3,
            "name" => "Áo dài đỏ",
            "price" => 350000,
            "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTCHWtQe47Ofj7xRT3LD_SV5yTbav2YDIZutyAuPtSH1A&s=10",
            "new" => false
        ],
        [
            "id" => 4,
            "name" => "Áo dài hiện đại",
            "price" => 564000,
            "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRr6MVaQqqnRUijShFkAWERSHIj9eW4n8mAighDYVZXOQ&s=10",
            "new" => false
        ]
    ];
}

// ------------------------------------------------------------
// 2. BIẾN THÔNG BÁO
// ------------------------------------------------------------
$error = "";    // lỗi của form THÊM (hiện ngay tại trang, không chuyển hướng)

// [MỚI] Thông báo "flash": lưu vào session trước khi chuyển hướng,
// sang trang sau đọc ra hiện 1 lần rồi xóa đi.
// Dùng cho thông báo "Đã thêm" / "Đã xóa" vì sau khi xử lý ta chuyển hướng (redirect).
$flash = $_SESSION['flash'] ?? null;   // dạng ["type" => "success", "text" => "..."]
unset($_SESSION['flash']);             // đọc xong xóa luôn để F5 không hiện lại

// ------------------------------------------------------------
// 3. XỬ LÝ KHI NGƯỜI DÙNG GỬI FORM (POST)
// Có 2 loại form: THÊM và XÓA, phân biệt bằng ô ẩn name="action"
// ------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // [MỚI] Lấy loại hành động. Không có thì mặc định là "add"
    $action = $_POST["action"] ?? "add";

    // ==========================================================
    // [MỚI] 3A. XÓA SẢN PHẨM
    // ==========================================================
    if ($action === "delete") {

        // Ép về số nguyên: nếu ai đó gửi dữ liệu lạ (chữ, mã độc...) thì thành 0
        $deleteId = (int)($_POST["id"] ?? 0);

        // Đếm số sản phẩm trước khi xóa để biết có xóa được hay không
        $countBefore = count($_SESSION['products']);

        // array_filter: giữ lại các sản phẩm có id KHÁC id cần xóa
        // (tức là sản phẩm có id cần xóa sẽ bị loại bỏ)
        $remaining = array_filter($_SESSION['products'], function ($product) use ($deleteId) {
            return (int)$product["id"] !== $deleteId;
        });

        // array_values: đánh lại chỉ số 0,1,2... vì array_filter giữ nguyên chỉ số cũ
        $_SESSION['products'] = array_values($remaining);

        // So sánh số lượng trước/sau để báo kết quả
        if (count($_SESSION['products']) < $countBefore) {
            $_SESSION['flash'] = ["type" => "success", "text" => "Đã xóa sản phẩm có ID $deleteId."];
        } else {
            $_SESSION['flash'] = ["type" => "danger", "text" => "Không tìm thấy sản phẩm để xóa."];
        }

        // Chuyển hướng để F5 không gửi lại lệnh xóa, rồi dừng chương trình
        header("Location:  san_pham.php");
        exit;
    }

    // ==========================================================
    // 3B. THÊM SẢN PHẨM (code gốc của bạn, giữ nguyên logic)
    // ==========================================================
    elseif ($action === "add") {

        // Lấy dữ liệu từ form ("?? ''" để không báo lỗi nếu thiếu key)
        $id = $_POST["id"] ?? "";
        $name = trim($_POST["name"] ?? "");
        $image = trim($_POST["image"] ?? "");
        $price = $_POST["price"] ?? "";

        // Kiểm tra dữ liệu lần lượt, gặp lỗi đầu tiên thì dừng
        if ($id == "" || $name == "" || $image == "" || $price == "") {
            $error = "Vui lòng nhập đầy đủ thông tin!";
        }
        elseif (!is_numeric($id) || $id <= 0 || $id != (int)$id) {
            $error = "ID phải là số nguyên dương!";
        }
        elseif (!is_numeric($price) || $price <= 0) {
            $error = "Giá phải là số lớn hơn 0!";
        }
        elseif (!filter_var($image, FILTER_VALIDATE_URL)) {
            $error = "Link ảnh không hợp lệ!";
        }
        else {

            // Kiểm tra ID đã tồn tại chưa
            $exists = false;

            foreach ($_SESSION['products'] as $product) {
                if ($product["id"] == $id) {
                    $exists = true;
                    break;
                }
            }

            if ($exists) {
                $error = "ID sản phẩm đã tồn tại!";
            } else {

                // Tạo sản phẩm mới
                $newProduct = [
                    "id" => (int)$id,
                    "name" => $name,
                    "price" => (float)$price,
                    "image" => $image,
                    "new" => true
                ];

                // Thêm sản phẩm vào cuối danh sách
                $_SESSION['products'][] = $newProduct;

                // [MỚI] Báo thành công (hiện ở trang sau khi chuyển hướng)
                $_SESSION['flash'] = ["type" => "success", "text" => "Đã thêm sản phẩm \"$name\"."];

                // Chuyển hướng để tránh thêm trùng khi F5
                header("Location:  san_pham.php");
                exit;
            }
        }
    }
}

// ------------------------------------------------------------
// 4. LẤY DANH SÁCH ĐỂ HIỂN THỊ
// ------------------------------------------------------------
$products = $_SESSION['products'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quản lý sản phẩm</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <style>

body {
    background-color: #f8f9fa;
    font-family: Arial, sans-serif;
}

/* Card sản phẩm */
.product-card {
    border: 1px solid #ddd;
    border-radius: 10px;
    overflow: hidden;
    transition: 0.3s;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
}

/* Khung ảnh */
.image-box {
    position: relative;
    width: 100%;
    height: 280px;
    background-color: white;
}

.product-image {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 5px;
}

/* Badge */
.product-badge {
    position: absolute;
    top: 10px;
    left: 10px;
}

/* ID sản phẩm */
.product-id {
    font-size: 12px;
    color: #888;
    margin-bottom: 5px;
}

/* Tên sản phẩm */
.product-name {
    font-size: 16px;
    min-height: 45px;
}

/* Giá */
.product-price {
    color: #dc3545;
    font-size: 17px;
    font-weight: bold;
    margin: 15px 0;
}

/* Responsive */
@media (max-width: 576px) {
    .image-box {
        height: 220px;
    }

    .product-name {
        font-size: 14px;
    }
}

    </style>

<div class="container py-5">

    <h2 class="text-center mb-4">Quản lý sản phẩm</h2>

    <!-- [MỚI] THÔNG BÁO "ĐÃ THÊM / ĐÃ XÓA" (chỉ hiện khi có $flash) -->
    <?php if ($flash) { ?>
        <!-- $flash["type"] là "success" (xanh) hoặc "danger" (đỏ) -->
        <div class="alert alert-<?php echo htmlspecialchars($flash["type"]); ?>">
            <?php echo htmlspecialchars($flash["text"]); ?>
        </div>
    <?php } ?>

    <!-- ======================================================
         FORM THÊM SẢN PHẨM
         ====================================================== -->
    <div class="card shadow-sm p-4 mb-5">

        <h4 class="mb-3">Thêm sản phẩm mới</h4>

        <!-- Hiện lỗi của form thêm (nếu có) -->
        <?php if ($error != "") { ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <form method="POST">

            <!-- [MỚI] Ô ẩn báo cho PHP biết đây là form THÊM -->
            <input type="hidden" name="action" value="add">

            <div class="row g-3">

                <!-- ID -->
                <div class="col-md-3">
                    <label class="form-label">ID sản phẩm</label>
                    <input type="number"
                           name="id"
                           class="form-control"
                           placeholder="Nhập ID"
                           required>
                </div>

                <!-- NAME -->
                <div class="col-md-9">
                    <label class="form-label">Tên sản phẩm</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Nhập tên sản phẩm"
                           required>
                </div>

                <!-- IMAGE -->
                <div class="col-md-8">
                    <label class="form-label">Link hình ảnh</label>
                    <input type="url"
                           name="image"
                           class="form-control"
                           placeholder="https://example.com/image.jpg"
                           required>
                </div>

                <!-- PRICE -->
                <div class="col-md-4">
                    <label class="form-label">Giá sản phẩm</label>
                    <input type="number"
                           name="price"
                           class="form-control"
                           placeholder="Nhập giá"
                           min="1"
                           required>
                </div>

                <!-- BUTTON -->
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        + Thêm sản phẩm
                    </button>
                </div>

            </div>

        </form>

    </div>


    <!-- ======================================================
         DANH SÁCH SẢN PHẨM
         ====================================================== -->
    <h4 class="mb-4">Danh sách sản phẩm (<?php echo count($products); ?>)</h4>

    <!-- [MỚI] Danh sách rỗng (đã xóa hết) thì hiện câu thông báo -->
    <?php if (count($products) === 0) { ?>
        <p class="text-muted">Chưa có sản phẩm nào. Hãy thêm sản phẩm ở form phía trên.</p>
    <?php } ?>

    <div class="row g-4">

        <!-- Mỗi vòng lặp in ra 1 thẻ sản phẩm -->
        <?php foreach ($products as $product) { ?>

            <div class="col-6 col-md-4 col-lg-3">

                <div class="card product-card h-100">

                    <div class="image-box">

                        <img src="<?php echo htmlspecialchars($product['image']); ?>"
                             class="product-image"
                             alt="<?php echo htmlspecialchars($product['name']); ?>">

                        <!-- Badge sản phẩm mới -->
                        <?php if ($product['new'] == true) { ?>
                            <span class="badge bg-danger product-badge">
                                Sản phẩm mới
                            </span>
                        <?php } ?>

                    </div>

                    <div class="card-body text-center d-flex flex-column">

                        <p class="product-id">
                            ID: <?php echo $product['id']; ?>
                        </p>

                        <h5 class="product-name">
                            <?php echo htmlspecialchars($product['name']); ?>
                        </h5>

                        <p class="product-price">
                            <?php echo number_format($product['price'], 0, ',', '.'); ?>đ
                        </p>

                        <!-- [MỚI] Nhóm nút, nằm dưới cùng của thẻ (mt-auto đẩy xuống đáy) -->
                        <div class="d-grid gap-2 mt-auto">

                            <button type="button" class="btn btn-outline-dark">
                                🛒 Thêm vào giỏ
                            </button>

                            <!-- [MỚI] FORM XÓA: mỗi sản phẩm có 1 form riêng.
                                 - Dùng method POST (không dùng link GET) vì xóa là thao tác làm thay đổi dữ liệu.
                                 - onsubmit="return confirm(...)": hỏi xác nhận, bấm Hủy thì form KHÔNG được gửi. -->
                            <form method="POST"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">

                                <!-- Báo cho PHP biết đây là lệnh XÓA -->
                                <input type="hidden" name="action" value="delete">

                                <!-- Gửi kèm ID của sản phẩm cần xóa -->
                                <input type="hidden" name="id" value="<?php echo (int)$product['id']; ?>">

                                <button type="submit" class="btn btn-outline-danger w-100">
                                    🗑 Xóa
                                </button>
                            </form>

                        </div>

                    </div>

                </div>

            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>