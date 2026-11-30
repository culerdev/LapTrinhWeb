<?php
declare(strict_types=1);

// Biến và kiểu dữ liệu
$name  = "An";
$age   = 20;
$skills = ["HTML", "CSS", "JS"];               // mảng thường (như array của JS)
$user  = ["name" => "An", "age" => 20];        // mảng kết hợp (như object của JS)

// In ra, nối chuỗi bằng dấu chấm
echo "Xin chào, " . $name . "<br>";
echo "Tuổi: {$user['age']}<br>";

// Thêm phần tử và lặp mảng
$skills[] = "PHP";
foreach ($skills as $i => $skill) {
    echo ($i + 1) . ". $skill<br>";
}

// Hàm có khai báo kiểu
function isAdult(int $age): bool {
    return $age >= 18;
}
echo isAdult($age) ? "Đủ tuổi<br>" : "Chưa đủ tuổi<br>";

// Hàm mảng và chuỗi hay dùng nhất
echo implode(", ", array_map(fn($s) => strtoupper($s), $skills)) . "<br>";
$longNames = array_filter($skills, fn($s) => strlen($s) > 2);
echo count($longNames) . " kỹ năng dài hơn 2 ký tự<br>";
var_dump(in_array("PHP", $skills));            // true
echo trim("  xin chào  ") . "<br>";
print_r(explode(",", "a,b,c"));
echo json_encode($user);                       // {"name":"An","age":20}