<?php
// ============================================================
// xuly_session.php: XỬ LÝ THÊM / SỬA / XÓA SẢN PHẨM
// File này không hiện giao diện, chỉ xử lý rồi chuyển hướng về session.php.
// Chú thích [MỚI] đánh dấu phần thêm so với bản cũ (chỉ có thêm).
// ============================================================

session_start();

// Tên trang giao diện. Đổi 1 chỗ này nếu bạn đặt tên file khác.
// (Bản cũ chuyển về bai3_session.php, còn trang của bạn tên session.php nên tôi đồng bộ lại.)
const TRANG_CHINH = 'session.php';

// ------------------------------------------------------------
// HÀM TIỆN ÍCH
// ------------------------------------------------------------

// Lưu thông báo (nếu có) vào session, chuyển hướng rồi dừng chương trình.
// $type: "success" (xanh) hoặc "danger" (đỏ)
function chuyenHuong(string $url, ?string $type = null, ?string $text = null): void
{
    if ($type !== null) {
        $_SESSION['flash'] = ['type' => $type, 'text' => $text];
    }
    header('Location: ' . $url);
    exit;
}

// [MỚI] Kiểm tra tên và giá. Trả về câu báo lỗi, hoặc "" nếu hợp lệ.
function kiemTra(string $name, string $price): string
{
    if ($name === '') {
        return 'Tên sản phẩm không được để trống.';
    }
    if (mb_strlen($name) > 100) {
        return 'Tên sản phẩm tối đa 100 ký tự.';
    }
    // Giá phải là số nguyên từ 1 trở lên
    if (filter_var($price, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
        return 'Giá phải là số nguyên lớn hơn 0.';
    }
    return '';
}

// ------------------------------------------------------------
// CHỈ NHẬN YÊU CẦU POST (mở thẳng file này trên trình duyệt thì đưa về trang chính)
// ------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    chuyenHuong(TRANG_CHINH);
}

// Khởi tạo nếu session chưa có
$_SESSION['products'] ??= [];
// [MỚI] Bộ đếm id tự tăng: mỗi sản phẩm mới có id riêng, không bao giờ trùng.
// Dùng id để biết chính xác sản phẩm nào cần sửa/xóa (an toàn hơn dùng vị trí trong mảng).
$_SESSION['next_id'] ??= 1;

// [MỚI] Loại hành động, do ô ẩn name="action" trong form gửi lên
$action = $_POST['action'] ?? '';

switch ($action) {

    // ==========================================================
    // THÊM SẢN PHẨM (code cũ, thêm kiểm tra và id)
    // ==========================================================
    case 'add':
        $name  = trim($_POST['productname'] ?? '');
        $price = trim($_POST['productprice'] ?? '');

        $loi = kiemTra($name, $price);
        if ($loi !== '') {
            chuyenHuong(TRANG_CHINH, 'danger', $loi);
        }

        // Thêm vào cuối mảng. $_SESSION['next_id']++ lấy giá trị hiện tại rồi tăng lên 1.
        $_SESSION['products'][] = [
            'id'    => $_SESSION['next_id']++,
            'name'  => $name,
            'price' => (int)$price,
        ];

        chuyenHuong(TRANG_CHINH, 'success', 'Đã thêm sản phẩm.');
        break;

    // ==========================================================
    // [MỚI] SỬA SẢN PHẨM (tên và giá)
    // ==========================================================
    case 'update':
        $id    = (int)($_POST['id'] ?? 0);
        $name  = trim($_POST['productname'] ?? '');
        $price = trim($_POST['productprice'] ?? '');

        // Nếu sai dữ liệu thì quay lại đúng chế độ sửa của sản phẩm đó (?edit=id)
        $loi = kiemTra($name, $price);
        if ($loi !== '') {
            chuyenHuong(TRANG_CHINH . '?edit=' . $id, 'danger', $loi);
        }

        // Tìm sản phẩm có id trùng khớp rồi ghi đè tên và giá
        $found = false;
        foreach ($_SESSION['products'] as $i => $product) {
            if (($product['id'] ?? 0) === $id) {
                $_SESSION['products'][$i]['name']  = $name;          // sửa theo chỉ số $i
                $_SESSION['products'][$i]['price'] = (int)$price;
                $found = true;
                break;                                              // tìm thấy rồi thì dừng
            }
        }

        if ($found) {
            chuyenHuong(TRANG_CHINH, 'success', 'Đã cập nhật sản phẩm.');
        }
        chuyenHuong(TRANG_CHINH, 'danger', 'Không tìm thấy sản phẩm để sửa.');
        break;

    // ==========================================================
    // [MỚI] XÓA SẢN PHẨM
    // ==========================================================
    case 'delete':
        // Ép về số nguyên: dữ liệu lạ gửi lên sẽ thành 0
        $id = (int)($_POST['id'] ?? 0);

        $truoc = count($_SESSION['products']);

        // array_filter: giữ lại những sản phẩm có id KHÁC id cần xóa
        $conLai = array_filter($_SESSION['products'], function ($product) use ($id) {
            return ($product['id'] ?? 0) !== $id;
        });

        // array_values: đánh lại chỉ số 0,1,2... (array_filter giữ nguyên chỉ số cũ)
        $_SESSION['products'] = array_values($conLai);

        if (count($_SESSION['products']) < $truoc) {
            chuyenHuong(TRANG_CHINH, 'success', 'Đã xóa sản phẩm.');
        }
        chuyenHuong(TRANG_CHINH, 'danger', 'Không tìm thấy sản phẩm để xóa.');
        break;

    // Hành động lạ: bỏ qua, về trang chính
    default:
        chuyenHuong(TRANG_CHINH);
}