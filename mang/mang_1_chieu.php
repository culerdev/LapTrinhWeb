<?php
// ============================================================
// MẢNG 1 CHIỀU TRONG PHP
// Chạy: php -S localhost:8000 rồi mở http://localhost:8000/mang_1_chieu.php
// ============================================================
header('Content-Type: text/plain; charset=utf-8');   // in chữ thuần, dễ đọc

function title(string $s): void {
    echo PHP_EOL . "=== $s ===" . PHP_EOL;
}

// ------------------------------------------------------------
// 1. KHAI BÁO
// ------------------------------------------------------------
title("1. Khai báo");

$fruits = ["táo", "cam", "xoài"];                    // mảng chỉ số (key 0,1,2)
$user   = ["name" => "An", "age" => 20, "city" => "Đà Nẵng"];   // mảng kết hợp (key do mình đặt)

print_r($fruits);
print_r($user);

// ------------------------------------------------------------
// 2. TRUY CẬP PHẦN TỬ
// ------------------------------------------------------------
title("2. Truy cập");

echo $fruits[0] . PHP_EOL;            // táo
echo $user["name"] . PHP_EOL;         // An
echo $user["email"] ?? "chưa có email";   // ?? tránh lỗi khi key không tồn tại
echo PHP_EOL;

// ------------------------------------------------------------
// 3. THÊM, SỬA, XÓA
// ------------------------------------------------------------
title("3. Thêm / sửa / xóa");

$fruits[] = "nho";                    // thêm vào cuối
array_push($fruits, "lê", "dừa");     // thêm nhiều phần tử cuối
array_unshift($fruits, "ổi");         // thêm vào đầu
$fruits[1] = "quýt";                  // sửa phần tử vị trí 1
echo "Sau khi thêm/sửa: " . implode(", ", $fruits) . PHP_EOL;

$last  = array_pop($fruits);          // lấy và xóa phần tử cuối
$first = array_shift($fruits);        // lấy và xóa phần tử đầu
echo "Đã lấy ra: $last và $first" . PHP_EOL;

unset($fruits[0]);                    // xóa theo key (KHÔNG đánh lại chỉ số)
print_r($fruits);                     // chú ý: key bắt đầu từ 1, không phải 0
$fruits = array_values($fruits);      // đánh lại chỉ số 0,1,2...
print_r($fruits);

// ------------------------------------------------------------
// 4. DUYỆT MẢNG
// ------------------------------------------------------------
title("4. Duyệt mảng");

foreach ($fruits as $f) {
    echo "- $f" . PHP_EOL;
}

foreach ($fruits as $i => $f) {
    echo ($i + 1) . ". $f" . PHP_EOL;
}

foreach ($user as $key => $value) {
    echo "$key: $value" . PHP_EOL;
}

// ------------------------------------------------------------
// 5. KIỂM TRA VÀ TÌM KIẾM
// ------------------------------------------------------------
title("5. Kiểm tra / tìm kiếm");

echo "Số phần tử: " . count($fruits) . PHP_EOL;
var_dump(in_array("cam", $fruits));              // có giá trị này không?
var_dump(array_search("cam", $fruits));          // trả về key, hoặc false
var_dump(array_key_exists("name", $user));       // có key này không?
var_dump(isset($user["age"]));                   // có key và khác null?
var_dump(empty([]));                             // mảng rỗng?

// ------------------------------------------------------------
// 6. HÀM XỬ LÝ MẢNG HAY DÙNG
// ------------------------------------------------------------
title("6. Hàm xử lý");

$nums = [5, 3, 8, 1, 9, 2];

echo "Tổng: "       . array_sum($nums) . PHP_EOL;
echo "Lớn nhất: "   . max($nums)       . PHP_EOL;
echo "Nhỏ nhất: "   . min($nums)       . PHP_EOL;
echo "Trung bình: " . round(array_sum($nums) / count($nums), 2) . PHP_EOL;

// map / filter / reduce (giống JS nhưng thứ tự tham số khác)
$double = array_map(fn($n) => $n * 2, $nums);
$even   = array_filter($nums, fn($n) => $n % 2 === 0);   // giữ nguyên key!
$sum    = array_reduce($nums, fn($carry, $n) => $carry + $n, 0);

echo "Nhân đôi: " . implode(", ", $double) . PHP_EOL;
echo "Số chẵn: "  . implode(", ", $even)   . PHP_EOL;
echo "Reduce: $sum" . PHP_EOL;

echo "Đảo ngược: " . implode(", ", array_reverse($nums)) . PHP_EOL;
echo "Lấy 3 phần tử từ vị trí 1: " . implode(", ", array_slice($nums, 1, 3)) . PHP_EOL;
echo "Bỏ trùng: " . implode(", ", array_unique([1, 2, 2, 3, 3])) . PHP_EOL;

// ------------------------------------------------------------
// 7. SẮP XẾP (các hàm này SỬA TRỰC TIẾP mảng gốc)
// ------------------------------------------------------------
title("7. Sắp xếp");

$a = [5, 3, 8, 1];
sort($a);                              // tăng dần
echo "sort:  " . implode(", ", $a) . PHP_EOL;
rsort($a);                             // giảm dần
echo "rsort: " . implode(", ", $a) . PHP_EOL;

$ages = ["An" => 30, "Bình" => 25, "Chi" => 28];
asort($ages);                          // theo giá trị tăng dần, giữ key
echo "asort: "; print_r($ages);
ksort($ages);                          // theo key
echo "ksort: "; print_r($ages);

// ------------------------------------------------------------
// 8. GỘP MẢNG, CHUỖI <-> MẢNG
// ------------------------------------------------------------
title("8. Gộp mảng, chuỗi <-> mảng");

$x = [1, 2];
$y = [3, 4];
echo implode(", ", array_merge($x, $y)) . PHP_EOL;   // 1, 2, 3, 4
echo implode(", ", [...$x, ...$y]) . PHP_EOL;        // spread, giống JS

print_r(explode(",", "a,b,c"));                      // chuỗi -> mảng
echo implode(" - ", ["a", "b", "c"]) . PHP_EOL;      // mảng -> chuỗi
echo json_encode($user, JSON_UNESCAPED_UNICODE) . PHP_EOL;   // mảng -> JSON

// ------------------------------------------------------------
// 9. BẪY HAY GẶP
// ------------------------------------------------------------
title("9. Bẫy hay gặp");

$p = [1, 2, 3];
$q = $p;                 // PHP COPY mảng (khác JS là tham chiếu)
$q[] = 4;
echo "p: " . implode(",", $p) . " | q: " . implode(",", $q) . PHP_EOL;   // p không đổi

var_dump(in_array("1", [1, 2, 3]));         // true  (so sánh lỏng)
var_dump(in_array("1", [1, 2, 3], true));   // false (so sánh chặt kiểu, nên dùng)

// ============================================================
// BÀI TẬP TỰ LÀM (viết code ngay bên dưới, chạy lại để kiểm tra)
// ============================================================
title("BÀI TẬP");

$scores = [7, 9, 5, 10, 6, 8, 4];

// Bài 1: In ra điểm cao nhất, thấp nhất và điểm trung bình (làm tròn 2 số lẻ)
// Bài 2: Đếm có bao nhiêu điểm >= 8 (dùng array_filter + count)
// Bài 3: Sắp xếp điểm giảm dần và in ra 3 điểm cao nhất (rsort + array_slice)
// Bài 4: Cộng thêm 1 điểm cho mọi bạn, nhưng điểm tối đa là 10 (array_map + min)
// Bài 5: Tạo mảng kết hợp ["An" => 7, "Bình" => 9, ...] rồi in ra theo dạng "An: 7"
// Bài 6: Tìm tên bạn có điểm cao nhất trong mảng ở bài 5 (arsort + array_key_first)
// Bài 7: Đảo ngược chuỗi "xin chao the gioi" theo từng từ (explode, array_reverse, implode)