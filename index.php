<?php
session_start();

// Làm mới danh sách mẫu
if (isset($_GET['reset'])) {
    unset($_SESSION['sanpham']);
    header('Location: index.php');
    exit;
}

// Xử lý XÓA sản phẩm theo id
if (isset($_GET['delete'])) {
    $idToDelete = $_GET['delete'];
    if (isset($_SESSION['sanpham'])) {
        foreach ($_SESSION['sanpham'] as $key => $sp) {
            if ($sp['id'] === $idToDelete) {
                unset($_SESSION['sanpham'][$key]);
                break;
            }
        }
        // Sắp xếp lại chỉ số mảng sau khi xóa
        $_SESSION['sanpham'] = array_values($_SESSION['sanpham']);
    }
    header('Location: index.php');
    exit;
}

if (!isset($_SESSION['sanpham'])) {
    $_SESSION['sanpham'] = [
        ["id" => "h1", "name" => "áo thun basic", "price" => 100000, "img" => "sp1.jpg"],
        ["id" => "h2", "name" => "quần jeans", "price" => 200000, "img" => "sp2.jpg"],
        ["id" => "h3", "name" => "áo sơ mi", "price" => 300000, "img" => "sp3.jpg"]
    ];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Danh sách sản phẩm</h1>
        <div class="d-flex gap-2">
            <a href="index.php?reset=1" class="btn btn-outline-danger">Làm mới danh sách</a>
            <a href="them.php" class="btn btn-primary">+ Thêm sản phẩm</a>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach ($_SESSION['sanpham'] as $product): ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <img
                        src="<?= htmlspecialchars($product['img'], ENT_QUOTES, 'UTF-8') ?>"
                        class="card-img-top"
                        alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                        style="height: 280px; object-fit: cover;">

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">
                            <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                        </h5>
                        <p class="card-text">
                            Mã: <?= htmlspecialchars($product['id'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <p class="card-text fw-bold text-danger">
                            <?= number_format($product['price'], 0, ',', '.') ?>đ
                        </p>

                        <!-- Nút Sửa và Xóa -->
                        <div class="mt-auto d-flex gap-2">
                            <a href="sua.php?id=<?= urlencode($product['id']) ?>" class="btn btn-warning btn-sm flex-fill">Sửa</a>
                            <a href="index.php?delete=<?= urlencode($product['id']) ?>" 
                               class="btn btn-danger btn-sm flex-fill"
                               onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">Xóa</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>