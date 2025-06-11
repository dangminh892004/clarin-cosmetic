<?php
// File lưu số lượt truy cập
$counter_file = 'counter.txt';

// Nếu file chưa tồn tại, tạo file với giá trị ban đầu là 0
if (!file_exists($counter_file)) {
    file_put_contents($counter_file, "0");
}

// Đọc số lượt truy cập hiện tại
$visits = (int)file_get_contents($counter_file);

// Tăng lượt truy cập
$visits++;

// Ghi lại số mới vào file
file_put_contents($counter_file, $visits);

// Hiển thị số lượt truy cập
echo "Page Visits: " . number_format($visits);
?>
