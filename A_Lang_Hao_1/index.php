<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-5">

                <div class="card shadow">
                    <div class="card-body p-4">

                        <h2 class="text-center mb-4"> THANH TOÁN</h2>

                        <form action="xuly.php" method="POST">

                            <div class="mb-3">
                                <label class="form-label">Nhập số tiền (VND):</label>
                                <input type="number" name="amount" class="form-control" min="1" placeholder="Ví dụ: 100000" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Chọn phương thức thanh toán:</label>
                                <select name="payment_method" class="form-select" required>
                                    <option value="">-- Chọn phương thức --</option>
                                    <option value="visa">Visa</option>
                                    <option value="momo">MoMo</option>
                                    <option value="paypal">PayPal</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Thanh toán</button>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>