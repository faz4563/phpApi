<?php
/**
 * Add Product API
 * 
 * POST /apiFiles/product/addProduct.php
 * 
 * This API adds a new product to the system. The image should be uploaded separately using uploadImage.php, and the image URL provided here.
 * 
 * Request Format (JSON):
 * {
 *   "name": "Product Name",
 *   "price": 29.99,
 *   "description": "Product description (optional)",
 *   "image": "images/productImages/product_1_1234567890.jpg" // optional image URL
 * }
 * 
 * Success Response (201):
 * {
 *   "status": true,
 *   "message": "Product added successfully",
 *   "product": {
 *     "id": 1,
 *     "name": "Product Name",
 *     "price": 29.99,
 *     "description": "Product description",
 *     "image": "images/productImages/product_1_1234567890.jpg",
 *     "created_at": "2023-01-01 12:00:00"
 *   }
 * }
 * 
 * Error Responses:
 * 400 Bad Request:
 * {
 *   "status": false,
 *   "message": "Field 'name' is required",
 *   "product": {}
 * }
 * 
 * 405 Method Not Allowed:
 * {
 *   "status": false,
 *   "message": "Method not allowed",
 *   "product": {}
 * }
 * 
 * 500 Internal Server Error:
 * {
 *   "status": false,
 *   "message": "Failed to save product",
 *   "product": {}
 * }
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => false, 'message' => 'Method not allowed', 'product' => new stdClass()]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'Invalid JSON input', 'product' => new stdClass()]);
    exit;
}

$jsonFile = __DIR__ . '/../../jsonFiles/product.json';
// ...existing code...

// Read existing products
if (file_exists($jsonFile)) {
    $products = json_decode(file_get_contents($jsonFile), true);
    if (!$products) {
        $products = [];
    }
} else {
    $products = [];
}

// Validate required fields
$requiredFields = ['name', 'price'];
foreach ($requiredFields as $field) {
    if (!isset($input[$field]) || empty($input[$field])) {
        http_response_code(400);
        echo json_encode(['status' => false, 'message' => "Field '$field' is required", 'product' => new stdClass()]);
        exit;
    }
}

// Generate new ID
$newId = count($products) > 0 ? max(array_column($products, 'id')) + 1 : 1;

// Get image URL if provided
$imagePath = isset($input['image']) ? $input['image'] : null;

// Create new product
// Create new product
$newProduct = [
    'id' => $newId,
    'name' => $input['name'],
    'price' => floatval($input['price']),
    'description' => $input['description'] ?? '',
    'image' => $imagePath,
    'created_at' => date('Y-m-d H:i:s')
];

// Add to products array
$products[] = $newProduct;

// Save to file
if (file_put_contents($jsonFile, json_encode($products, JSON_PRETTY_PRINT))) {
    http_response_code(201);
    echo json_encode(['status' => true, 'message' => 'Product added successfully', 'product' => $newProduct]);
} else {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Failed to save product', 'product' => new stdClass()]);
}
?>