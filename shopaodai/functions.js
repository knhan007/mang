<?php
define('PRODUCTS_FILE', __DIR__ . '/products.json');

function getProducts(): array {
    if (!file_exists(PRODUCTS_FILE)) {
        $defaultProducts = [
            ['id' => 1, 'name' => 'Áo dài thêu họa tiết vtc', 'price' => 122000, 'image' => 'sp1.jpg'],
            ['id' => 2, 'name' => 'Áo dài truyền thống', 'price' => 400000, 'image' => 'sp2.jpg'],
            ['id' => 3, 'name' => 'Áo dài', 'price' => 350000, 'image' => 'sp3.jpg'],
            ['id' => 4, 'name' => 'Áo dài hiện đại', 'price' => 564000, 'image' => 'sp4.jpg']
        ];
        saveProducts($defaultProducts);
        return $defaultProducts;
    }

    $content = file_get_contents(PRODUCTS_FILE);
    if ($content === false) {
        return [];
    }

    $data = json_decode($content, true);
    return is_array($data) ? $data : [];
}

function saveProducts(array $products): bool {
    $json = json_encode(array_values($products), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents(PRODUCTS_FILE, $json, LOCK_EX) !== false;
}

function findProductById(int $id): ?array {
    foreach (getProducts() as $product) {
        if ((int)$product['id'] === $id) {
            return $product;
        }
    }
    return null;
}