<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Lấy dữ liệu từ form
    $hk1 = $_POST['hk1'];
    $hk2 = $_POST['hk2'];
    $year = $_POST['year'];

    // Tính điểm trung bình
    $dtb = ($hk1 + $hk2) / 2;

    // Chuyển về trang diem.php
   header("Location: bangdiem.php?dtb=" . number_format($dtb, 2));
    exit;
}

?>