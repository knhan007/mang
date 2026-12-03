<?php
require_once 'functions.php';
$products = getProducts();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="section-header">
        <h2 class="section-title">Quản lý sản phẩm</h2>
        <div class="header-actions">
            <a href="index.php" class="btn-admin-link">
                <i class="fa-solid fa-store"></i> Về trang bán hàng
            </a>
            <button type="button" class="btn-primary" id="btnOpenAdd">
                <i class="fa-solid fa-plus"></i> Thêm sản phẩm
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá bán</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody id="adminTableBody">
                <?php if (empty($products)): ?>
                    <tr><td colspan="5" style="text-align:center;">Chưa có sản phẩm nào.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= (int)$product['id'] ?></td>
                            <td>
                                <img src="<?= htmlspecialchars($product['image']) ?>" 
                                     alt="<?= htmlspecialchars($product['name']) ?>" 
                                     class="admin-thumb"
                                     onerror="this.src='https://via.placeholder.com/60x80?text=No+Img'">
                            </td>
                            <td><?= htmlspecialchars($product['name']) ?></td>
                            <td><?= number_format((int)$product['price'], 0, ',', '.') ?>đ</td>
                            <td>
                                <button type="button" 
                                        class="btn-edit"
                                        data-id="<?= (int)$product['id'] ?>"
                                        data-name="<?= htmlspecialchars($product['name']) ?>"
                                        data-price="<?= (int)$product['price'] ?>"
                                        data-image="<?= htmlspecialchars($product['image']) ?>">
                                    <i class="fa-solid fa-pen"></i> Sửa
                                </button>
                                <button type="button" 
                                        class="btn-delete"
                                        data-id="<?= (int)$product['id'] ?>">
                                    <i class="fa-solid fa-trash"></i> Xóa
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Thêm / Sửa sản phẩm -->
<div id="productModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Thêm sản phẩm</h3>
            <span class="close-modal" id="closeProductModal">&times;</span>
        </div>
        <form id="productForm" enctype="multipart/form-data">
            <div class="modal-body">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="productId" value="">

                <div class="form-group">
                    <label for="productName">Tên sản phẩm *</label>
                    <input type="text" id="productName" name="name" required placeholder="Nhập tên áo dài...">
                </div>

                <div class="form-group">
                    <label for="productPrice">Giá bán (VNĐ) *</label>
                    <input type="number" id="productPrice" name="price" min="1000" required placeholder="Ví dụ: 350000">
                </div>

                <div class="form-group">
                    <label for="productImageFile">Tải ảnh lên từ máy (tùy chọn)</label>
                    <input type="file" id="productImageFile" name="image_file" accept="image/*">
                </div>

                <div class="form-group">
                    <label for="productImageUrl">Hoặc nhập tên / đường dẫn ảnh (VD: sp1.jpg)</label>
                    <input type="text" id="productImageUrl" name="image_url" placeholder="sp1.jpg hoặc https://...">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" id="btnCancelModal">Hủy</button>
                <button type="submit" class="btn-primary" id="btnSubmitForm">Lưu lại</button>
            </div>
        </form>
    </div>
</div>

<div id="toast" class="toast"></div>

<script src="admin.js"></script>
</body>
</html>