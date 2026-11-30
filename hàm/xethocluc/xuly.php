
<?php

if (isset($_POST['submit'])) {

    // Lấy dữ liệu
    $nam1 = (float)$_POST['nam1'];
    $nam2 = (float)$_POST['nam2'];

    // Kiểm tra điểm hợp lệ
    if ($nam1 < 0 || $nam1 > 10 || $nam2 < 0 || $nam2 > 10) {
        echo "<p>Điểm không hợp lệ!</p>";
    } else {

        // Tính điểm trung bình
        $diemTB = ($nam1 + $nam2) / 2;

        // Xét học lực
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

        // Hiển thị kết quả
        echo "<h3>KẾT QUẢ HỌC TẬP</h3>";
        echo "Điểm năm 1: $nam1 <br>";
        echo "Điểm năm 2: $nam2 <br>";
        echo "Điểm trung bình: " . round($diemTB, 2) . "<br>";
        echo "Học lực: $hocluc";
    }
}

?>
