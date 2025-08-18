<?php
/**
 * Product Retrieval API
 * 
 * GET /apiFiles/product/getProducts.php
 * 
 * This API retrieves product information. Can fetch all products or a specific product by ID.
 * 
 * Query Parameters:
 * - prod_id (optional): Specific product ID to retrieve
 * 
 * Success Response (200):
 * Single Product:
 * {
 *   "prod_id": 1,
 *   "name": "Product Name",
 *   "price": 99.99,
 *   "description": "Product description"
 * }
 * 
 * All Products:
 * [
 *   {
 *     "prod_id": 1,
 *     "name": "Product Name",
 *     "price": 99.99
 *   }
 * ]
 * 
 * Error Responses:
 * 404 Not Found:
 * {
 *   "status": false,
 *   "error": "Product not found"
 * }
 * 
 * 405 Method Not Allowed:
 * {
 *   "status": false,
 *   "error": "Method not allowed"
 * }
 * 
 * 500 Internal Server Error:
 * {
 *   "status": false,
 *   "error": "Product data not found"
 * }
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

// Check if request method is GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['status' => false, 'error' => 'Method not allowed']);
    exit;
}

// Get the product ID from query parameter
$id = isset($_GET['prod_id']) ? $_GET['prod_id'] : null;

// Path to the JSON file
$jsonFile = '../product.json';

// Check if the JSON file exists
if (!file_exists($jsonFile)) {
    http_response_code(500);
    echo json_encode(['status' => false, 'error' => 'Product data not found']);
    exit;
}

// Read and decode the JSON file
$jsonData = file_get_contents($jsonFile);
$products = json_decode($jsonData, true);

if ($products === null) {
    http_response_code(500);
    echo json_encode(['status' => false, 'error' => 'Invalid JSON data']);
    exit;
}

// If ID is provided, find the specific product
if ($id !== null) {
    $foundProduct = null;
    
    foreach ($products as $product) {
        if (isset($product['prod_id']) && $product['prod_id'] == $id) {
            $foundProduct = $product;
            break;
        }
    }
    
    if ($foundProduct) {
        http_response_code(200);
        echo json_encode($foundProduct);
    } else {
        http_response_code(404);
        echo json_encode(['status' => false, 'error' => 'Product not found']);
    }
} else {
    // Return all products if no ID is provided
    http_response_code(200);
    echo json_encode($products);
}
?>