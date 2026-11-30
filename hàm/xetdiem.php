
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tính điểm học sinh</title>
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

    <?php

    if (isset($_POST['submit'])) {

        $nam1 = (float)$_POST['nam1'];
        $nam2 = (float)$_POST['nam2'];

        // Tính điểm trung bình chung
        $diemTB = ($nam1 + $nam2) / 2;

        // Xét học lực bằng switch case
        switch (true) {

            case ($diemTB >= 9):
                $hocluc = "Xuất sắc";
                break;

            case ($diemTB >= 8):
                $hocluc = "Giỏi";
                break;

            case ($diemTB >= 6.5):
                $hocluc = "Khá";
                break;

            case ($diemTB >= 5):
                $hocluc = "Trung bình";
                break;

            default:
                $hocluc = "Yếu";
                break;
        }

        echo "<h3>KẾT QUẢ</h3>";
        echo "Điểm năm 1: $nam1 <br>";
        echo "Điểm năm 2: $nam2 <br>";
        echo "Điểm trung bình chung: " . round($diemTB, 2) . "<br>";
        echo "Học lực: $hocluc";

    }

    ?>

</body>
</html>
