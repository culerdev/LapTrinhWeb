<?php
session_start();

// khai báo interface
interface Payment {
    public function pay($amount);
}


class VisaPayment implements Payment {
    public function pay($amount) {
        return "Thanh toán Visa thành công: " . number_format($amount) . " VND";
    }
}

class MomoPayment implements Payment {
    public function pay($amount) {
        return "Thanh toán MoMo thành công: " . number_format($amount) . " VND";
    }
}

class PaypalPayment implements Payment {
    public function pay($amount) {
        return "Thanh toán PayPal thành công: " . number_format($amount) . " VND";
    }
}

// Chỉ xử lý khi gửi form bằng POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Vui lòng gửi dữ liệu từ form!");
}

$amount = $_POST["amount"] ?? "";
$paymentMethod = $_POST["payment_method"] ?? "";

// Kiểm tra số tiền
if (!is_numeric($amount) || $amount <= 0) {
    die("Số tiền không hợp lệ!");
}

// Tạo đối tượng theo phương thức
switch ($paymentMethod) {
    case "visa":
        $payment = new VisaPayment();
        break;
    case "momo":
        $payment = new MomoPayment();
        break;
    case "paypal":
        $payment = new PaypalPayment();
        break;
    default:
        die("Phương thức thanh toán không hợp lệ!");
}

// Thanh toán và lưu kết quả vào session
$_SESSION["payment_result"] = $payment->pay($amount);
$_SESSION["payment_amount"] = $amount;
$_SESSION["payment_method"] = $paymentMethod;

// Chuyển sang trang kết quả
header("Location: result.php");
exit();