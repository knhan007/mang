<?php
session_start();

if (!isset($_SESSION['sanpham'])) {
    $_SESSION['sanpham'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tensp = trim($_POST['tensp'] ?? '');
    $gia = trim($_POST['gia'] ?? '');
    $imgPath = 'sp4.jpg'; // Ảnh mặc định nếu không upload

    // Xử lý upload ảnh
    if (isset($_FILES['hinhanh']) && $_FILES['hinhanh']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . '_' . basename($_FILES['hinhanh']['name']);
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['hinhanh']['tmp_name'], $targetFile)) {
            $imgPath = $targetFile;
        }
    }

    if ($tensp !== '' && is_numeric($gia)) {
        $_SESSION['sanpham'][] = [
            'id'    => 'h' . (count($_SESSION['sanpham']) + 1),
            'name'  => $tensp,
            'price' => (int)$gia,
            'img'   => $imgPath
        ];

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5" style="max-width: 500px;">
    <h2 class="mb-4">Thêm sản phẩm mới</h2>

    <form action="" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label for="tensp" class="form-label">Tên sản phẩm</label>
            <input type="text" class="form-control" name="tensp" id="tensp" placeholder="Nhập tên sản phẩm" required>
        </div>
        <div class="mb-3">
            <label for="gia" class="form-label">Giá sản phẩm (VNĐ)</label>
            <input type="number" class="form-control" name="gia" id="gia" placeholder="Nhập giá sản phẩm" required>
        </div>
        <div class="mb-3">
            <label for="hinhanh" class="form-label">Hình ảnh sản phẩm</label>
            <input type="file" class="form-control" name="hinhanh" id="hinhanh" accept="image/*" required>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Thêm sản phẩm</button>
            <a href="index.php" class="btn btn-secondary">Quay lại</a>
        </div>
    </form>
</div>
</body>
</html>