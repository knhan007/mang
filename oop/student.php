<?php
class Student {
    public $name;
    public $age;

    // Hàm khởi tạo: chạy ngay khi new đối tượng
    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    // Phương thức hiển thị thông tin
    public function showInfo() {
        echo "<div class='card p-3 shadow-sm'>";
        echo "<h5 class='text-primary'>Thông tin sinh viên</h5>";
        echo "<p><b>Tên:</b> " . htmlspecialchars($this->name, ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p><b>Tuổi:</b> " . htmlspecialchars((string)$this->age, ENT_QUOTES, 'UTF-8') . "</p>";
        echo "</div>";
    }
}
?>  