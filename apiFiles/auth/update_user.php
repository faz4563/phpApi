<?php
/**
 * User Update API
 * 
 * POST /apiFiles/Auth/update_user.php
 * 
 * This API handles user update functionality.
 * 
 * Request Format (JSON):
 * {
 *   "usr_id": 1,
 *   "name": "Updated Name",
 *   "email": "updated@example.com",
 *   "other_field": "value"
 * }
 * 
 * Success Response (200):
 * {
 *   "status": true,
 *   "message": "User updated successfully",
 *   "user": {
 *     "usr_id": 1,
 *     "name": "Updated Name",
 *     "email": "updated@example.com",
 *     "created_at": "2023-01-01 12:00:00"
 *   }
 * }
 * 
 * Error Responses:
 * 400 Bad Request:
 * {
 *   "status": false,
 *   "message": "User ID is required",
 *   "user": {}
 * }
 * 
 * 404 Not Found:
 * {
 *   "status": false,
 *   "message": "User not found",
 *   "user": {}
 * }
 * 
 * 405 Method Not Allowed:
 * {
 *   "status": false,
 *   "message": "Method not allowed",
 *   "user": {}
 * }
 * 
 * 500 Internal Server Error:
 * {
 *   "status": false,
 *   "message": "Users file not found",
 *   "user": {}
 * }
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => false, 'message' => 'Method not allowed', 'user' => new stdClass()]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['usr_id'])) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'User ID is required', 'user' => new stdClass()]);
    exit;
}

$usersFile = __DIR__ . '/../../jsonFiles/users.json';

if (!file_exists($usersFile)) {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Users file not found', 'user' => new stdClass()]);
    exit;
}

$users = json_decode(file_get_contents($usersFile), true);

if ($users === null) {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Invalid users file', 'user' => new stdClass()]);
    exit;
}

$userIndex = -1;
foreach ($users as $index => $user) {
    if ($user['usr_id'] == $input['usr_id']) {
        $userIndex = $index;
        break;
    }
}

if ($userIndex === -1) {
    http_response_code(404);
    echo json_encode(['status' => false, 'message' => 'User not found', 'user' => new stdClass()]);
    exit;
}

// Update user fields
$updatedUser = $users[$userIndex];
foreach ($input as $key => $value) {
    if ($key !== 'usr_id') {
        $updatedUser[$key] = $value;
    }
}

$users[$userIndex] = $updatedUser;

if (file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT))) {
    // Remove password from response if it exists
    $responseUser = $updatedUser;
    if (isset($responseUser['password'])) {
        unset($responseUser['password']);
    }
    
    http_response_code(200);
    echo json_encode(['status' => true, 'message' => 'User updated successfully', 'user' => $responseUser]);
} else {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Failed to update user', 'user' => new stdClass()]);
}
?>