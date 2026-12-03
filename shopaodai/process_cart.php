<?php
session_start();
require_once 'functions.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$rawData = file_get_contents('php://input');
$data = json_decode($rawData, true);

if (!$data || !isset($data['action'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Yêu cầu không hợp lệ.'
    ]);
    exit;
}

$action = $data['action'];

switch ($action) {
    case 'add':
        $id = (int)($data['id'] ?? 0);
        $product = findProductById($id);

        if (!$product) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Sản phẩm không tồn tại hoặc đã bị xóa.'
            ]);
            exit;
        }

        $key = (string)$product['id'];
        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['quantity'] += 1;
        } else {
            $_SESSION['cart'][$key] = [
                'id' => $key,
                'name' => $product['name'],
                'price' => (int)$product['price'],
                'quantity' => 1
            ];
        }
        break;

    case 'remove':
        $id = (string)($data['id'] ?? '');
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        break;

    case 'clear':
        $_SESSION['cart'] = [];
        break;

    case 'checkout':
        if (empty($_SESSION['cart'])) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Giỏ hàng đang trống, không thể đặt hàng!'
            ]);
            exit;
        }
        $_SESSION['cart'] = [];
        echo json_encode([
            'status' => 'success',
            'message' => 'Đặt hàng thành công! Cảm ơn bạn đã mua sắm.',
            'cart' => [],
            'total_items' => 0,
            'total_price' => 0
        ]);
        exit;

    case 'get':
    default:
        break;
}

$totalItems = 0;
$totalPrice = 0;
foreach ($_SESSION['cart'] as $item) {
    $totalItems += $item['quantity'];
    $totalPrice += $item['price'] * $item['quantity'];
}

echo json_encode([
    'status' => 'success',
    'cart' => $_SESSION['cart'],
    'total_items' => $totalItems,
    'total_price' => $totalPrice
]);