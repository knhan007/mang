<?php
$arr = array("Nam", "Cương", "Hoa", "Phuong", "Lan", "Ngoc", "Phuc", "Loc", "Tho", "Tinh");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $search = $_POST['search'];
    $found = false;
    foreach ($arr as $value) {
        if (in_array($search, $arr)) {
            echo "Tìm thấy: " . $search;
            $found = true;
            break;
        }
    }

    if (!$found) {
        echo "Không tìm thấy: " . $search;
    }
}
?>
