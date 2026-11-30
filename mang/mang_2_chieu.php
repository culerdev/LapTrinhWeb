<?php
// ============================================================
// MẢNG 2 CHIỀU TRONG PHP (mảng chứa mảng)
// Chạy: php -S localhost:8000 rồi mở http://localhost:8000/mang_2_chieu.php
// ============================================================
header('Content-Type: text/plain; charset=utf-8');

function title(string $s): void {
    echo PHP_EOL . "=== $s ===" . PHP_EOL;
}

// ------------------------------------------------------------
// 1. KHAI BÁO: giống ví dụ $course trong slide
// ------------------------------------------------------------
title("1. Khai báo");

// Dạng A: key tầng ngoài là tên (như $course trong slide)
$course = [
    'FRONTEND'  => ['title' => 'Khóa học lập trình Frontend Online', 'fee' => 1200000],
    'PHP-MYSQL' => ['title' => 'Khóa học lập trình web PHP-MYSQL',   'fee' => 1680000],
];

// Dạng B: tầng ngoài là chỉ số 0,1,2 (thường gặp khi lấy từ database)
$students = [
    ['id' => 1, 'name' => 'An',   'age' => 20, 'skills' => ['HTML', 'CSS']],
    ['id' => 2, 'name' => 'Bình', 'age' => 25, 'skills' => ['JS', 'PHP', 'SQL']],
    ['id' => 3, 'name' => 'Chi',  'age' => 22, 'skills' => ['PHP']],
];

// Dạng C: bảng số (ma trận)
$matrix = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9],
];

print_r($course);

// ------------------------------------------------------------
// 2. TRUY CẬP: dùng 2 cặp ngoặc [tầng ngoài][tầng trong]
// ------------------------------------------------------------
title("2. Truy cập");

echo $course['FRONTEND']['title'] . PHP_EOL;
echo $course['PHP-MYSQL']['fee'] . PHP_EOL;
echo $students[1]['name'] . PHP_EOL;           // Bình
echo $students[1]['skills'][0] . PHP_EOL;      // JS (3 tầng)
echo $matrix[2][1] . PHP_EOL;                  // 8 (dòng 2, cột 1)

// ------------------------------------------------------------
// 3. DUYỆT BẰNG FOREACH (giống ảnh slide)
// ------------------------------------------------------------
title("3. Duyệt mảng 2 chiều");

foreach ($course as $k => $v) {
    echo $k . PHP_EOL;
    echo "--" . $v['title'] . PHP_EOL;
    echo "--" . number_format($v['fee'], 0, ',', '.') . " đ" . PHP_EOL;
}

echo PHP_EOL;

// Duyệt mảng 3 tầng: foreach lồng nhau
foreach ($students as $s) {
    echo "{$s['id']} - {$s['name']} ({$s['age']} tuổi): ";
    foreach ($s['skills'] as $skill) {
        echo $skill . " ";
    }
    echo PHP_EOL;
}

echo PHP_EOL;

// Duyệt ma trận bằng foreach lồng nhau
foreach ($matrix as $row) {
    foreach ($row as $cell) {
        echo $cell . "\t";
    }
    echo PHP_EOL;
}

// Duyệt bằng for (cần biết chỉ số)
echo PHP_EOL;
for ($i = 0; $i < count($matrix); $i++) {
    for ($j = 0; $j < count($matrix[$i]); $j++) {
        echo "[$i][$j]=" . $matrix[$i][$j] . " ";
    }
    echo PHP_EOL;
}

// ------------------------------------------------------------
// 4. THÊM, SỬA, XÓA
// ------------------------------------------------------------
title("4. Thêm / sửa / xóa");

// Thêm khóa học mới
$course['JAVASCRIPT'] = ['title' => 'Khóa học JavaScript', 'fee' => 900000];

// Sửa một giá trị trong mảng con
$course['FRONTEND']['fee'] = 1300000;

// Thêm key mới vào mảng con
$course['FRONTEND']['duration'] = 12;

// Thêm học viên mới (thêm 1 mảng con vào cuối)
$students[] = ['id' => 4, 'name' => 'Dũng', 'age' => 19, 'skills' => ['CSS']];

// Thêm kỹ năng cho học viên số 0
$students[0]['skills'][] = 'JS';

// Xóa một khóa học
unset($course['JAVASCRIPT']);

// Xóa 1 học viên rồi đánh lại chỉ số
unset($students[3]);
$students = array_values($students);

print_r($course['FRONTEND']);
echo "Số học viên: " . count($students) . PHP_EOL;

// ------------------------------------------------------------
// 5. HÀM XỬ LÝ MẢNG 2 CHIỀU
// ------------------------------------------------------------
title("5. Hàm xử lý");

// array_column: lấy 1 cột
echo "Tên: " . implode(", ", array_column($students, 'name')) . PHP_EOL;

// array_column với key thứ 3: dùng làm key mới
print_r(array_column($students, 'name', 'id'));        // [1 => An, 2 => Bình, ...]

// Tổng học phí của tất cả khóa
echo "Tổng học phí: " . number_format(array_sum(array_column($course, 'fee'))) . PHP_EOL;

// Tuổi trung bình
$ages = array_column($students, 'age');
echo "Tuổi TB: " . round(array_sum($ages) / count($ages), 1) . PHP_EOL;

// array_filter: lọc dòng thỏa điều kiện
$expensive = array_filter($course, fn($c) => $c['fee'] > 1500000);
echo "Khóa trên 1.5tr: " . implode(", ", array_keys($expensive)) . PHP_EOL;

// array_map: biến đổi từng dòng (giảm 10% học phí)
$sale = array_map(function ($c) {
    $c['fee'] = $c['fee'] * 0.9;
    return $c;
}, $course);
echo "Giá sau giảm của PHP-MYSQL: " . $sale['PHP-MYSQL']['fee'] . PHP_EOL;

// Tìm 1 học viên theo id
$found = array_filter($students, fn($s) => $s['id'] === 2);
echo "Tìm id=2: " . reset($found)['name'] . PHP_EOL;

// Dùng id làm key để tra cứu nhanh
$byId = array_column($students, null, 'id');
echo "Tra nhanh id=3: " . $byId[3]['name'] . PHP_EOL;

// ------------------------------------------------------------
// 6. SẮP XẾP MẢNG 2 CHIỀU
// ------------------------------------------------------------
title("6. Sắp xếp");

// Sắp theo tuổi tăng dần
usort($students, fn($a, $b) => $a['age'] <=> $b['age']);
echo "Theo tuổi tăng: " . implode(", ", array_column($students, 'name')) . PHP_EOL;

// Sắp theo tên A-Z
usort($students, fn($a, $b) => strcmp($a['name'], $b['name']));
echo "Theo tên A-Z:  " . implode(", ", array_column($students, 'name')) . PHP_EOL;

// Sắp khóa học theo học phí giảm dần, GIỮ key tên khóa
uasort($course, fn($a, $b) => $b['fee'] <=> $a['fee']);
echo "Học phí giảm:  " . implode(", ", array_keys($course)) . PHP_EOL;

// ------------------------------------------------------------
// 7. IN RA BẰNG HÀM ĐỆ QUY (không cần biết số tầng)
// ------------------------------------------------------------
title("7. Hàm đệ quy");

function printAll(array $arr, int $level = 0): void {
    foreach ($arr as $key => $value) {
        echo str_repeat("    ", $level);
        if (is_array($value)) {
            echo "$key:" . PHP_EOL;
            printAll($value, $level + 1);      // gặp mảng thì đi sâu vào
        } else {
            echo "$key: $value" . PHP_EOL;
        }
    }
}

printAll($students);

// ------------------------------------------------------------
// 8. CHUYỂN QUA LẠI VỚI JSON (dùng khi làm API với fetch của JS)
// ------------------------------------------------------------
title("8. JSON");

$json = json_encode($students, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
echo $json . PHP_EOL;

$back = json_decode($json, true);              // true = trả về mảng thay vì object
echo "Đọc lại: " . $back[0]['name'] . PHP_EOL;

// ============================================================
// BÀI TẬP TỰ LÀM (viết code ngay bên dưới, chạy lại để kiểm tra)
// ============================================================
title("BÀI TẬP");

$products = [
    ["id" => 1, "name" => "Bút",   "price" => 5000,  "qty" => 10],
    ["id" => 2, "name" => "Vở",    "price" => 12000, "qty" => 0],
    ["id" => 3, "name" => "Thước", "price" => 8000,  "qty" => 25],
    ["id" => 4, "name" => "Tẩy",   "price" => 3000,  "qty" => 7],
];

// Bài 1: In tên tất cả sản phẩm, cách nhau bởi dấu phẩy (array_column + implode)
// Bài 2: In danh sách sản phẩm còn hàng (qty > 0)
// Bài 3: Tính tổng giá trị kho = tổng của price * qty (array_reduce hoặc foreach)
// Bài 4: Sắp xếp theo giá giảm dần và in ra (usort)
// Bài 5: Tìm sản phẩm có id = 3 và in tên
// Bài 6: Tạo mảng mới dạng ["Bút" => 5000, "Vở" => 12000, ...] (array_column 3 tham số)
// Bài 7: In sản phẩm ra theo dạng "1. Bút - 5.000 đ - còn 10" (number_format)
// Bài 8: Xuất ra JSON rồi đọc lại bằng json_decode($json, true)

$school = [
    "lop10A" => [
        ["name" => "An",   "scores" => ["toán" => 8, "văn" => 7]],
        ["name" => "Bình", "scores" => ["toán" => 6, "văn" => 9]],
    ],
    "lop10B" => [
        ["name" => "Chi",  "scores" => ["toán" => 9, "văn" => 8]],
    ],
];

// Bài 9:  In theo dạng lớp -> học sinh -> môn: điểm (3 vòng foreach lồng nhau)
// Bài 10: Tính điểm trung bình môn toán của toàn trường
// Bài 11: Tính điểm trung bình của từng học sinh và in cạnh tên
// Bài 12: Tìm học sinh có điểm trung bình cao nhất toàn trường