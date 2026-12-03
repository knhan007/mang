<?php
require_once 'functions.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Phương thức không hợp lệ.']);
    exit;
}

$action = $_POST['action'] ?? '';
$products = getProducts();

function handleImageUpload(): ?string {
    if (!isset($_FILES['image_file']) || $_FILES['image_file']['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($_FILES['image_file']['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Lỗi khi tải ảnh lên.');
    }

    $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    if (!in_array($ext, $allowed, true)) {
        throw new RuntimeException('Chỉ chấp nhận ảnh JPG, PNG, WEBP, GIF.');
    }

    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $fileName = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $targetPath = $uploadDir . '/' . $fileName;

    if (!move_uploaded_file($_FILES['image_file']['tmp_name'], $targetPath)) {
        throw new RuntimeException('Không thể lưu file ảnh.');
    }

    return 'uploads/' . $fileName;
}

try {
    switch ($action) {
        case 'add':
            $name = trim($_POST['name'] ?? '');
            $price = (int)($_POST['price'] ?? 0);
            $imageUrl = trim($_POST['image_url'] ?? '');

            if ($name === '' || $price <= 0) {
                echo json_encode(['status' => 'error', 'message' => 'Tên sản phẩm và giá phải hợp lệ.']);
                exit;
            }

            $uploadedImage = handleImageUpload();
            $image = $uploadedImage ?? ($imageUrl !== '' ? $imageUrl : 'https://via.placeholder.com/300x400?text=Ao+Dai');

            $maxId = 0;
            foreach ($products as $p) {
                if ((int)$p['id'] > $maxId) {
                    $maxId = (int)$p['id'];
                }
            }

            $products[] = [
                'id' => $maxId + 1,
                'name' => $name,
                'price' => $price,
                'image' => $image
            ];

            saveProducts($products);
            echo json_encode([
                'status' => 'success',
                'message' => 'Đã thêm sản phẩm mới!',
                'products' => $products
            ]);
            break;

        case 'edit':
            $id = (int)($_POST['id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $price = (int)($_POST['price'] ?? 0);
            $imageUrl = trim($_POST['image_url'] ?? '');

            if ($id <= 0 || $name === '' || $price <= 0) {
                echo json_encode(['status' => 'error', 'message' => 'Dữ liệu cập nhật không hợp lệ.']);
                exit;
            }

            $uploadedImage = handleImageUpload();
            $found = false;

            foreach ($products as &$p) {
                if ((int)$p['id'] === $id) {
                    $p['name'] = $name;
                    $p['price'] = $price;
                    if ($uploadedImage !== null) {
                        if (strpos($p['image'], 'uploads/') === 0 && file_exists(__DIR__ . '/' . $p['image'])) {
                            @unlink(__DIR__ . '/' . $p['image']);
                        }
                        $p['image'] = $uploadedImage;
                    } elseif ($imageUrl !== '') {
                        $p['image'] = $imageUrl;
                    }
                    $found = true;
                    break;
                }
            }
            unset($p);

            if (!$found) {
                echo json_encode(['status' => 'error', 'message' => 'Không tìm thấy sản phẩm cần sửa.']);
                exit;
            }

            saveProducts($products);
            echo json_encode([
                'status' => 'success',
                'message' => 'Đã cập nhật sản phẩm!',
                'products' => $products
            ]);
            break;

        case 'delete':
            $id = (int)($_POST['id'] ?? 0);
            $newProducts = [];
            $found = false;

            foreach ($products as $p) {
                if ((int)$p['id'] === $id) {
                    $found = true;
                    if (strpos($p['image'], 'uploads/') === 0 && file_exists(__DIR__ . '/' . $p['image'])) {
                        @unlink(__DIR__ . '/' . $p['image']);
                    }
                    continue;
                }
                $newProducts[] = $p;
            }

            if (!$found) {
                echo json_encode(['status' => 'error', 'message' => 'Không tìm thấy sản phẩm cần xóa.']);
                exit;
            }

            saveProducts($newProducts);
            echo json_encode([
                'status' => 'success',
                'message' => 'Đã xóa sản phẩm!',
                'products' => $newProducts
            ]);
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Hành động không hợp lệ.']);
    }
} catch (RuntimeException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}