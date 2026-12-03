<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Thêm sản phẩm mới</h1>

    <form action="xuly_session.php" method="POST">
        <label for="productname">Tên sản phẩm:</label>
        <input type="text" name="productname" id="productname" required><br><br>

        <label for="productprice">Giá sản phẩm:</label>
        <input type="number" name="productprice" id="productprice" required><br><br>

        <button type="submit">Thêm sản phẩm</button>
    </form>

    <div id="product-list">
        <h2>Danh sách sản phẩm</h2>
        <ul>
            <?php
            session_start();

            if (isset($_SESSION['products'])) {
                foreach ($_SESSION['products'] as $product) {
                    echo "<li>{$product['name']} - {$product['price']} VNĐ</li>";
                }
            } else {
                echo "<li>Chưa có sản phẩm nào.</li>";
            }
            ?>
        </ul>
</body>
</html>