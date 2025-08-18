<?php
/**
 * Image Upload API
 * 
 * POST /apiFiles/product/uploadImage.php
 * 
 * This API accepts a file upload and saves the image to the declared path.
 * Returns the image URL on success. If same image exists, it replaces it.
 * 
 * Request: multipart/form-data with 'image' field
 * Success Response (201):
 * {
 *   "status": true,
 *   "message": "Image uploaded successfully",
 *   "imageUrl": "images/productImages/product_1_1234567890.jpg"
 * }
 * Error Response:
 * {
 *   "status": false,
 *   "message": "Error message"
 * }
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$imageDir = __DIR__ . '/../../images/productImages/';
if (!file_exists($imageDir)) {
    mkdir($imageDir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => false, 'message' => 'Method not allowed']);
    exit;
}

if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'No image uploaded or upload error']);
    exit;
}

// Generate hash of uploaded file to check for duplicates
$uploadedFileHash = md5_file($_FILES['image']['tmp_name']);

// Check for existing files with same content
$existingFile = null;
$files = glob($imageDir . '*');
foreach ($files as $file) {
    if (is_file($file) && md5_file($file) === $uploadedFileHash) {
        $existingFile = $file;
        break;
    }
}

$ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
$fileName = 'product_' . time() . '.' . $ext;
$fullPath = $imageDir . $fileName;

// If duplicate exists, remove it
if ($existingFile) {
    unlink($existingFile);
}

if (move_uploaded_file($_FILES['image']['tmp_name'], $fullPath)) {
    $imageUrl = 'images/productImages/' . $fileName;
    http_response_code(201);
    echo json_encode(['status' => true, 'message' => 'Image uploaded successfully', 'imageUrl' => $imageUrl]);
} else {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Failed to save image']);
}
?>
