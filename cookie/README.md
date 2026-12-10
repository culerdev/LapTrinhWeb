# Cookie trong PHP

Tài liệu giải thích cookie trong PHP: cách tạo, đọc, hiển thị, cập nhật, xóa và bảo mật. Dành cho sinh viên đã biết PHP cơ bản.

## Mục lục

1. [Cookie là gì?](#1-cookie-là-gì)
2. [Tạo cookie](#2-tạo-cookie)
3. [Đọc và hiển thị cookie](#3-đọc-và-hiển-thị-cookie)
4. [Cập nhật cookie](#4-cập-nhật-cookie)
5. [Xóa cookie](#5-xóa-cookie)
6. [Các tham số của setcookie()](#6-các-tham-số-của-setcookie)
7. [Lưu mảng và dữ liệu phức tạp](#7-lưu-mảng-và-dữ-liệu-phức-tạp)
8. [Ví dụ thực hành](#8-ví-dụ-thực-hành)
9. [Bảo mật cookie](#9-bảo-mật-cookie)
10. [Lỗi thường gặp](#10-lỗi-thường-gặp)
11. [Cách kiểm tra cookie trên trình duyệt](#11-cách-kiểm-tra-cookie-trên-trình-duyệt)
12. [Cookie và Session](#12-cookie-và-session)
13. [Tóm tắt](#13-tóm-tắt)

---

## 1. Cookie là gì?

Cookie là một đoạn dữ liệu nhỏ (tối đa khoảng 4KB) mà **server gửi cho trình duyệt** để lưu trên máy người dùng. Ở mỗi request tiếp theo đến cùng website, trình duyệt tự động gửi kèm cookie đó lên server.

Nhờ cookie, website có thể "nhớ" người dùng:

- Ngôn ngữ, giao diện sáng/tối
- Trạng thái "Ghi nhớ đăng nhập"
- Số lần truy cập
- Sản phẩm đã xem gần đây

**Luồng hoạt động:**

```
1. Trình duyệt  --- request --->  Server
2. Server       --- response + Set-Cookie: username=an --->  Trình duyệt (lưu lại)
3. Trình duyệt  --- request + Cookie: username=an --->  Server (đọc được qua $_COOKIE)
```

---

## 2. Tạo cookie

Dùng hàm `setcookie()`:

```php
setcookie(name, value, expire, path, domain, secure, httponly);
```

Chỉ `name` là bắt buộc, các tham số còn lại là tùy chọn.

### Ví dụ cơ bản

```php
<?php
// Cookie hết hạn khi đóng trình duyệt
setcookie("username", "an");

// Cookie sống 1 ngày (86400 giây)
setcookie("username", "an", time() + 86400);

// Cookie sống 7 ngày, dùng được trên toàn website
setcookie("username", "an", time() + 86400 * 7, "/");
?>
```

### Quy tắc quan trọng

`setcookie()` phải được gọi **trước mọi output** (HTML, `echo`, khoảng trắng hay dòng trống trước `<?php`). Lý do: cookie được gửi qua HTTP header, mà header phải gửi trước nội dung trang.

```php
<?php
setcookie("username", "an", time() + 3600, "/");  // ĐÚNG: gọi trước
?>
<!DOCTYPE html>
<html>
...
```

Nếu sai, PHP báo lỗi:

```
Warning: Cannot modify header information - headers already sent
```

---

## 3. Đọc và hiển thị cookie

Cookie được đọc qua biến siêu toàn cục `$_COOKIE`.

```php
<?php
if (isset($_COOKIE["username"])) {
    echo "Xin chào, " . htmlspecialchars($_COOKIE["username"]);
} else {
    echo "Chưa có cookie.";
}
?>
```

### Lưu ý 1: Cookie chỉ đọc được ở request kế tiếp

Ngay trong lần chạy gọi `setcookie()`, `$_COOKIE["username"]` **chưa có**. Trình duyệt phải nhận cookie rồi gửi lại ở request sau (F5 hoặc chuyển trang).

```php
<?php
setcookie("test", "123", time() + 3600, "/");
echo $_COOKIE["test"] ?? "Chưa có (hãy F5 lại)";  // lần đầu: chưa có
?>
```

Cách xử lý: dùng `header("Location: ...")` để tải lại trang.

```php
setcookie("test", "123", time() + 3600, "/");
header("Location: " . $_SERVER["PHP_SELF"]);
exit;
```

### Lưu ý 2: Luôn dùng `htmlspecialchars()` khi hiển thị

Cookie là dữ liệu từ phía người dùng, có thể bị sửa thành mã độc (tấn công XSS). Hãy escape trước khi in ra HTML:

```php
echo htmlspecialchars($_COOKIE["username"]);
```

### Hiển thị toàn bộ cookie

```php
<?php
echo "<pre>";
print_r($_COOKIE);
echo "</pre>";
?>
```

Hoặc dùng vòng lặp:

```php
<?php
foreach ($_COOKIE as $name => $value) {
    echo htmlspecialchars($name) . " = " . htmlspecialchars($value) . "<br>";
}
?>
```

### Dùng giá trị mặc định

```php
<?php
$theme = $_COOKIE["theme"] ?? "light";  // không có cookie thì dùng "light"
?>
```

---

## 4. Cập nhật cookie

PHP không có hàm "sửa cookie". Chỉ cần gọi lại `setcookie()` với **cùng tên và cùng path**:

```php
<?php
setcookie("username", "an", time() + 86400, "/");     // tạo
setcookie("username", "binh", time() + 86400, "/");   // cập nhật thành "binh"
?>
```

---

## 5. Xóa cookie

Đặt thời gian hết hạn về **quá khứ**:

```php
<?php
setcookie("username", "", time() - 3600, "/");
unset($_COOKIE["username"]);  // xóa luôn trong request hiện tại
?>
```

**Chú ý:** `path` và `domain` khi xóa phải **giống hệt** lúc tạo, nếu không cookie sẽ không bị xóa.

---

## 6. Các tham số của setcookie()

### Cú pháp truyền thống

```php
setcookie(
    "username",        // name: tên cookie
    "an",              // value: giá trị
    time() + 86400,    // expire: thời điểm hết hạn
    "/",               // path: phạm vi đường dẫn có hiệu lực
    "",                // domain: tên miền (mặc định là domain hiện tại)
    false,             // secure: true = chỉ gửi qua HTTPS
    true               // httponly: true = JavaScript không đọc được
);
```

### Cú pháp mảng options (PHP 7.3 trở lên, khuyên dùng)

Dễ đọc, không cần nhớ thứ tự tham số, và hỗ trợ thêm `samesite`:

```php
setcookie("username", "an", [
    "expires"  => time() + 86400,
    "path"     => "/",
    "domain"   => "",
    "secure"   => false,
    "httponly" => true,
    "samesite" => "Lax"
]);
```

### Giải thích từng tham số

| Tham số | Ý nghĩa |
|---|---|
| `name` | Tên cookie |
| `value` | Giá trị (luôn là chuỗi) |
| `expires` | Thời điểm hết hạn (timestamp). `0` hoặc bỏ qua = hết hạn khi đóng trình duyệt |
| `path` | Cookie có hiệu lực ở đường dẫn nào. Dùng `"/"` để áp dụng toàn website |
| `domain` | Tên miền được phép nhận cookie |
| `secure` | `true` = chỉ gửi qua HTTPS |
| `httponly` | `true` = JavaScript (`document.cookie`) không đọc được, chống XSS |
| `samesite` | `Lax`, `Strict` hoặc `None`: hạn chế gửi cookie từ site khác, chống CSRF |

### Các mốc thời gian thường dùng

```php
time() + 3600          // 1 giờ
time() + 86400         // 1 ngày
time() + 86400 * 7     // 1 tuần
time() + 86400 * 30    // 30 ngày
time() + 86400 * 365   // 1 năm
0                      // hết hạn khi đóng trình duyệt
```

---

## 7. Lưu mảng và dữ liệu phức tạp

Cookie chỉ lưu được **chuỗi**. Có hai cách lưu mảng.

### Cách 1: JSON (khuyên dùng)

```php
<?php
$settings = ["theme" => "dark", "lang" => "vi"];

// Ghi
setcookie("settings", json_encode($settings), time() + 86400 * 30, "/");

// Đọc
if (isset($_COOKIE["settings"])) {
    $data = json_decode($_COOKIE["settings"], true);  // true = trả về mảng
    if (is_array($data)) {
        echo htmlspecialchars($data["theme"]);
    }
}
?>
```

### Cách 2: Cú pháp mảng của cookie

Mỗi phần tử là một cookie riêng:

```php
<?php
setcookie("user[name]", "An", time() + 3600, "/");
setcookie("user[age]", "20", time() + 3600, "/");

// Đọc (ở request sau)
echo $_COOKIE["user"]["name"];
echo $_COOKIE["user"]["age"];
?>
```

---

## 8. Ví dụ thực hành

### 8.1. Ghi nhớ tên người dùng

```php
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["forget"])) {
        setcookie("username", "", time() - 3600, "/");
    } elseif (!empty(trim($_POST["name"] ?? ""))) {
        $remember = isset($_POST["remember"]);
        // Tick "ghi nhớ" thì sống 7 ngày, không thì hết hạn khi đóng trình duyệt
        setcookie("username", trim($_POST["name"]), $remember ? time() + 86400 * 7 : 0, "/");
    }
    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;
}
?>
<!DOCTYPE html>
<html>
<body>
<?php if (isset($_COOKIE["username"])): ?>
    <h2>Chào mừng trở lại, <?= htmlspecialchars($_COOKIE["username"]) ?>!</h2>
    <form method="post">
        <button name="forget" value="1">Quên tôi</button>
    </form>
<?php else: ?>
    <form method="post">
        <input type="text" name="name" placeholder="Nhập tên của bạn" required><br>
        <label><input type="checkbox" name="remember"> Ghi nhớ tôi 7 ngày</label><br>
        <button type="submit">Lưu</button>
    </form>
<?php endif; ?>
</body>
</html>
```

### 8.2. Chọn giao diện sáng/tối

```php
<?php
if (isset($_GET["theme"])) {
    $allowed = ["light", "dark"];
    $theme = in_array($_GET["theme"], $allowed) ? $_GET["theme"] : "light";

    setcookie("theme", $theme, time() + 86400 * 30, "/");
    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;
}

$theme = $_COOKIE["theme"] ?? "light";
$bg    = ($theme === "dark") ? "#222" : "#fff";
$color = ($theme === "dark") ? "#fff" : "#000";
?>
<!DOCTYPE html>
<html>
<body style="background: <?= $bg ?>; color: <?= $color ?>;">
    <h2>Giao diện hiện tại: <?= htmlspecialchars($theme) ?></h2>
    <a href="?theme=light">Sáng</a> | <a href="?theme=dark">Tối</a>
</body>
</html>
```

### 8.3. Đếm số lần truy cập

```php
<?php
$visits = isset($_COOKIE["visits"]) ? (int)$_COOKIE["visits"] + 1 : 1;
setcookie("visits", $visits, time() + 86400 * 365, "/");
?>
<!DOCTYPE html>
<html>
<body>
    <p>Bạn đã truy cập trang này <?= $visits ?> lần.</p>
</body>
</html>
```

---

## 9. Bảo mật cookie

### 9.1. Không tin dữ liệu cookie

Người dùng có thể mở F12 và sửa cookie tùy ý. Vì vậy:

- Luôn kiểm tra giá trị bằng danh sách cho phép (`in_array`)
- Ép kiểu số bằng `(int)`
- Luôn `htmlspecialchars()` khi in ra HTML
- Luôn có giá trị mặc định khi cookie không tồn tại hoặc sai định dạng

### 9.2. Bật các cờ bảo mật

```php
setcookie("username", "an", [
    "expires"  => time() + 86400,
    "path"     => "/",
    "secure"   => true,       // chỉ gửi qua HTTPS
    "httponly" => true,       // JS không đọc được
    "samesite" => "Lax"       // chống CSRF
]);
```

### 9.3. Chống sửa cookie bằng chữ ký HMAC (nâng cao)

Gắn thêm chữ ký tính bằng khóa bí mật chỉ server biết. Nếu cookie bị sửa, chữ ký không khớp và server từ chối.

```php
<?php
class CookieManager
{
    private string $secret;

    public function __construct(string $secret)
    {
        $this->secret = $secret;
    }

    public function set(string $name, string $value, int $ttl = 0, array $opts = []): void
    {
        $defaults = [
            "expires"  => $ttl > 0 ? time() + $ttl : 0,
            "path"     => "/",
            "secure"   => !empty($_SERVER["HTTPS"]),
            "httponly" => true,
            "samesite" => "Lax",
        ];

        $signature = hash_hmac("sha256", $value, $this->secret);
        setcookie($name, $value . "." . $signature, array_merge($defaults, $opts));
    }

    public function get(string $name, ?string $default = null): ?string
    {
        if (!isset($_COOKIE[$name])) {
            return $default;
        }

        $raw = $_COOKIE[$name];
        $pos = strrpos($raw, ".");
        if ($pos === false) {
            return $default;
        }

        $value     = substr($raw, 0, $pos);
        $signature = substr($raw, $pos + 1);
        $expected  = hash_hmac("sha256", $value, $this->secret);

        return hash_equals($expected, $signature) ? $value : $default;
    }

    public function delete(string $name): void
    {
        setcookie($name, "", ["expires" => time() - 3600, "path" => "/"]);
        unset($_COOKIE[$name]);
    }
}

// Cách dùng
$cookies = new CookieManager("chuoi-bi-mat-dai-va-ngau-nhien");
$cookies->set("username", "an", 86400 * 7);
echo htmlspecialchars($cookies->get("username", "Khách"));
```

> Chữ ký chỉ chống được việc **sửa** cookie, không **giấu** được nội dung. Người dùng vẫn đọc được giá trị.

### 9.4. Những điều không nên làm

- Không lưu mật khẩu hay thông tin nhạy cảm vào cookie
- Không dùng cookie làm cách duy nhất xác thực đăng nhập (dùng session)
- Không phụ thuộc hoàn toàn vào cookie vì người dùng có thể tắt cookie

---

## 10. Lỗi thường gặp

| Lỗi | Nguyên nhân | Cách sửa |
|---|---|---|
| `headers already sent` | Có output (HTML, echo, khoảng trắng) trước `setcookie()` | Đưa `setcookie()` lên đầu file, không để dòng trống trước `<?php` |
| Cookie không đọc được ngay | Cookie chỉ có ở request kế tiếp | Dùng `header("Location: ...")` hoặc F5 |
| Không xóa được cookie | Khác `path`/`domain` so với lúc tạo | Truyền cùng `path`, ví dụ `"/"` |
| Cookie trang này không thấy ở trang kia | Chưa đặt `path` là `"/"` | Thêm `"/"` vào tham số path |
| Cookie bị mất | Hết hạn hoặc người dùng xóa/tắt cookie | Luôn có giá trị mặc định khi `$_COOKIE` không tồn tại |
| `Undefined array key` | Đọc cookie chưa tồn tại | Dùng `isset()` hoặc toán tử `??` |

---

## 11. Cách kiểm tra cookie trên trình duyệt

1. Mở trang web, nhấn **F12**
2. Chrome/Edge: tab **Application** → **Cookies** → chọn domain
3. Firefox: tab **Storage** → **Cookies**
4. Tại đây bạn xem được tên, giá trị, ngày hết hạn, path và các cờ `HttpOnly`, `Secure`, `SameSite`

---

## 12. Cookie và Session

| | Cookie | Session |
|---|---|---|
| Lưu ở đâu | Trình duyệt (client) | Server |
| Bảo mật | Thấp, người dùng sửa được | Cao hơn |
| Thời gian sống | Tùy đặt (ngày, tháng, năm) | Mặc định đến khi đóng trình duyệt |
| Dung lượng | Khoảng 4KB | Lớn hơn nhiều |
| Hàm chính | `setcookie()`, `$_COOKIE` | `session_start()`, `$_SESSION` |
| Dùng cho | Giao diện, ngôn ngữ, "ghi nhớ tôi" | Đăng nhập, giỏ hàng, dữ liệu nhạy cảm |

Session thực chất cũng dùng một cookie (`PHPSESSID`) để lưu Session ID, còn dữ liệu thật nằm trên server.

---

## 13. Tóm tắt

| Việc cần làm | Cách làm |
|---|---|
| Tạo cookie | `setcookie("name", "value", time() + 86400, "/");` |
| Đọc cookie | `$_COOKIE["name"]` |
| Kiểm tra tồn tại | `isset($_COOKIE["name"])` hoặc `$_COOKIE["name"] ?? "mặc định"` |
| Cập nhật cookie | Gọi lại `setcookie()` cùng tên, cùng path |
| Xóa cookie | `setcookie("name", "", time() - 3600, "/");` |
| Lưu mảng | `json_encode()` khi ghi, `json_decode($x, true)` khi đọc |
| Hiển thị an toàn | `htmlspecialchars($_COOKIE["name"])` |
| Bảo mật | Bật `httponly`, `secure`, `samesite`; kiểm tra đầu vào; không lưu dữ liệu nhạy cảm |

**Ghi nhớ:** `setcookie()` phải gọi trước mọi output, và cookie chỉ đọc được từ request kế tiếp.