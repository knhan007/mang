<?php
session_start();

// Nếu ảnh vẫn chưa cập nhật do lưu session cũ, hãy bỏ dấu // ở dòng dưới, tải lại trang 1 lần rồi thêm // lại:
 unset($_SESSION['products']);

// Khởi tạo dữ liệu mẫu vào $_SESSION nếu chưa có
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [
        [
            'name' => 'Áo dài thêu họa tiết vtc',
            'price' => 122000,
            'image' => 'sp4.jpg'
        ],
        [
            'name' => 'Áo dài truyền thống',
            'price' => 400000,
            'image' => 'sp4.jpg'
        ],
        [
            'name' => 'Áo dài',
            'price' => 350000,
            'image' => 'sp4.jpg'
        ],
        [
            'name' => 'Áo dài hiện đại',
            'price' => 564000,
            'image' => 'sp4.jpg'
        ]
    ];
}

// Xử lý tìm kiếm
$search = '';
$display_products = $_SESSION['products'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
    $search = trim($_POST['search']);
    if ($search !== '') {
        $display_products = [];
        foreach ($_SESSION['products'] as $item) {
            if (stripos($item['name'], $search) !== false) {
                $display_products[] = $item;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sản phẩm</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        h2 {
            margin-bottom: 15px;
        }
        .search-form {
            margin-bottom: 20px;
        }
        .search-form input[type="text"] {
            padding: 8px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .search-form input[type="submit"] {
            padding: 8px 15px;
            background-color: #222;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .product-list {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        .product-card {
            border: 1px solid #ccc;
            padding: 10px;
            width: 200px;
            box-sizing: border-box;
        }
        .product-card img {
            width: 100%;
            height: 140px;
            object-fit: cover;
            display: block;
        }
        .product-name {
            font-weight: bold;
            font-size: 14px;
            margin-top: 10px;
            margin-bottom: 5px;
            color: #222;
        }
        .product-price {
            color: #d9534f;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <h2>Danh sách sản phẩm</h2>

    <form class="search-form" action="" method="POST">
        <input type="text" name="search" placeholder="Tìm kiếm tên sản phẩm..." value="<?php echo htmlspecialchars($search); ?>">
        <input type="submit" value="Tìm kiếm">
    </form>

    <div class="product-list">
        <?php if (!empty($display_products)): ?>
            <?php foreach ($display_products as $item): ?>
                <div class="product-card">
                    <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                    <div class="product-name"><?php echo $item['name']; ?></div>
                    <div class="product-price"><?php echo number_format($item['price']); ?> đ</div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Không tìm thấy sản phẩm nào khớp với từ khóa "<strong><?php echo htmlspecialchars($search); ?></strong>".</p>
        <?php endif; ?>
    </div>

</body>
</html>