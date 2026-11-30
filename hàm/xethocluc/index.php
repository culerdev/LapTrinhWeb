
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xét học lực học sinh</title>
</head>
<body>

    <h2>TÍNH ĐIỂM TRUNG BÌNH HỌC SINH</h2>

    <form method="POST">

        <label>Điểm trung bình năm 1:</label>
        <input type="number" name="nam1"
               min="0" max="10" step="0.1" required>

        <br><br>

        <label>Điểm trung bình năm 2:</label>
        <input type="number" name="nam2"
               min="0" max="10" step="0.1" required>

        <br><br>

        <input type="submit" name="submit" value="Tính điểm">

    </form>

    <!-- Hiển thị kết quả bên dưới form -->
     <?php
        include 'xuly.php';
     ?>
     

</body>
</html>
