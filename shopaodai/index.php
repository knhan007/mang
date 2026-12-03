<?php
session_start();
require_once 'functions.php';

// Đọc danh sách sản phẩm từ products.json
$products = getProducts();

// Tính tổng số lượng sản phẩm hiện có trong Session
$totalItems = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $totalItems += $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sản phẩm bán chạy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <!-- Tiêu đề, nút Admin và nút xem giỏ hàng -->
    <div class="section-header">
        <h2 class="section-title">Sản phẩm bán chạy</h2>
        <div class="header-actions">
            <a href="admin.php" class="btn-admin-link">
                <i class="fa-solid fa-gear"></i> Quản lý (Admin)
            </a>
            <button type="button" class="btn-view-cart" id="openCartBtn">
                <i class="fa-solid fa-cart-shopping"></i>
                Giỏ hàng (<span id="cartCount"><?= $totalItems ?></span>)
            </button>
        </div>
    </div>

    <!-- Lưới sản phẩm -->
    <div class="product-grid">
        <?php if (empty($products)): ?>
            <p>Chưa có sản phẩm nào.</p>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?= htmlspecialchars($product['image']) ?>" 
                             alt="<?= htmlspecialchars($product['name']) ?>"
                             onerror="this.src='https://via.placeholder.com/300x400?text=Ao+Dai'">
                    </div>
                    <h3 class="product-name"><?= htmlspecialchars($product['name']) ?></h3>
                    <p class="product-price"><?= number_format((int)$product['price'], 0, ',', '.') ?>đ</p>
                    <button type="button" 
                            class="btn-add-cart" 
                            data-id="<?= (int)$product['id'] ?>"
                            data-name="<?= htmlspecialchars($product['name']) ?>"
                            data-price="<?= (int)$product['price'] ?>"
                            title="Thêm vào giỏ hàng">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </button>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Thông báo nhanh khi thêm sản phẩm -->
<div id="toast" class="toast"></div>

<!-- Modal hiển thị chi tiết giỏ hàng -->
<div id="cartModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Giỏ hàng của bạn</h3>
            <span class="close-modal" id="closeCartBtn">&times;</span>
        </div>
        <div id="cartBody" class="modal-body">
            <!-- Dữ liệu giỏ hàng sẽ được JS tải từ PHP -->
        </div>
        <div class="modal-footer">
            <div class="cart-total">Tổng tiền: <strong id="cartTotal">0đ</strong></div>
            <div>
                <button type="button" id="clearCartBtn" class="btn-danger">Xóa giỏ hàng</button>
                <button type="button" id="checkoutBtn" class="btn-primary">Đặt hàng</button>
            </div>
        </div>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>