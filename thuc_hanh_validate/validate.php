<?php
// 1. Hàm kiểm tra tính hợp lệ của điểm số
function kiemTraDiem($giaTri, $tenO) {
    if ($giaTri === '') {
        return "Vui lòng nhập $tenO.";
    }
    if (filter_var($giaTri, FILTER_VALIDATE_FLOAT) === false) {
        return "$tenO phải là một con số hợp lệ (ví dụ: 7.5).";
    }
    if ($giaTri < 0 || $giaTri > 10) {
        return "$tenO phải nằm trong khoảng từ 0 đến 10.";
    }
    return '';
}

// 2. Hàm kiểm tra tính hợp lệ của năm học (chống sửa mã HTML)
function kiemTraNamHoc($year) {
    $danhSachNam = ['Năm 1', 'Năm 2', 'Năm 3'];
    if (!in_array($year, $danhSachNam, true)) {
        return "Năm học được chọn không hợp lệ.";
    }
    return '';
}

// 3. Hàm tính điểm trung bình theo từng năm
function tinhDiemTheoNam($hk1, $hk2, $year) {
    $d1 = (float)$hk1;
    $d2 = (float)$hk2;

    switch ($year) {
        case 'Năm 1':
            // Năm 1: Trung bình cộng thông thường (hệ số 1)
            $tb = ($d1 + $d2) / 2;
            break;
        case 'Năm 2':
            // Năm 2: Học kỳ 2 tính hệ số 2
            $tb = ($d1 + $d2 * 2) / 3;
            break;
        case 'Năm 3':
            // Năm 3: Học kỳ 2 tính hệ số 3
            $tb = ($d1 + $d2 * 3) / 4;
            break;
        default:
            $tb = 0;
            break;
    }

    return round($tb, 2);
}
