<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả thanh toán</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-5">

                <div class="card shadow">
                    <div class="card-body p-4">

                        <h2 class="text-center mb-4">KẾT QUẢ THANH TOÁN</h2>

                        <?php if (isset($_SESSION["payment_result"])): ?>

                            <div class="alert alert-success text-center">
                                 <?= htmlspecialchars($_SESSION["payment_result"]) ?>
                            </div>

                            <p>Số tiền: <b><?= number_format((float) $_SESSION["payment_amount"]) ?> VND</b></p>
                            <p>Phương thức: <b><?= htmlspecialchars($_SESSION["payment_method"]) ?></b></p>

                            <?php
                            // Xóa kết quả sau khi hiển thị
                            unset($_SESSION["payment_result"]);
                            unset($_SESSION["payment_amount"]);
                            unset($_SESSION["payment_method"]);
                            ?>

                        <?php else: ?>

                            <div class="alert alert-danger text-center">
                                Không tìm thấy thông tin thanh toán!
                            </div>

                        <?php endif; ?>

                        <a href="index.php" class="btn btn-outline-primary w-100 mt-2">← Quay lại trang thanh toán</a>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>