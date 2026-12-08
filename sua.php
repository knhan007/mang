<?php
session_start();

$id = $_GET['id'] ?? '';
$productIndex = null;
$currentProduct = null;

// Tìm sản phẩm cần sửa trong Session
if (isset($_SESSION['sanpham'])) {
    foreach ($_SESSION['sanpham'] as $key => $sp) {
        if ($sp['id'] === $id) {
            $productIndex = $key;
            $currentProduct = $sp;
            break;
        }
    }
}

// Nếu không tìm thấy sản phẩm thì quay về trang chủ
if ($currentProduct === null) {
    header('Location: index.php');
    exit;
}

// Xử lý cập nhật khi bấm Lưu
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tensp = trim($_POST['tensp'] ?? '');
    $gia = trim($_POST['gia'] ?? '');
    $imgPath = $currentProduct['img']; // Mặc định giữ lại ảnh cũ

    // Nếu có upload ảnh mới thì thay thế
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
        $_SESSION['sanpham'][$productIndex] = [
            'id'    => $currentProduct['id'], // Giữ nguyên ID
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
    <title>Sửa sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5" style="max-width: 500px;">
    <h2 class="mb-4">Sửa sản phẩm (Mã: <?= htmlspecialchars($currentProduct['id']) ?>)</h2>

    <form action="" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label for="tensp" class="form-label">Tên sản phẩm</label>
            <input type="text" class="form-control" name="tensp" id="tensp" 
                   value="<?= htmlspecialchars($currentProduct['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="gia" class="form-label">Giá sản phẩm (VNĐ)</label>
            <input type="number" class="form-control" name="gia" id="gia" 
                   value="<?= htmlspecialchars($currentProduct['price']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Ảnh hiện tại</label><br>
            <img src="<?= htmlspecialchars($currentProduct['img']) ?>" alt="Ảnh cũ" style="height: 100px; object-fit: cover;" class="rounded mb-2">
        </div>
        <div class="mb-3">
            <label for="hinhanh" class="form-label">Chọn ảnh mới (bỏ trống nếu giữ ảnh cũ)</label>
            <input type="file" class="form-control" name="hinhanh" id="hinhanh" accept="image/*">
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning">Lưu thay đổi</button>
            <a href="index.php" class="btn btn-secondary">Quay lại</a>
        </div>
    </form>
</div>
</body>
</html>