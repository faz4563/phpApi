// Request: This API handles user login functionality.
<?php
/**
 * User Login API
 * 
 * POST /apiFiles/Auth/login_user.php
 * 
 * This API authenticates a user with email and password credentials.
 * 
 * Request Format (JSON):
 * {
 *   "email": "user@example.com",
 *   "password": "userpassword123"
 * }
 * 
 * status Response (200):
 * {
 *   "status": true,
 *   "message": "Login statusful",
 *   "user": {
 *     "id": 1,
 *     "email": "user@example.com",
 *     "name": "John Doe",
 *     "created_at": "2023-01-01 12:00:00"
 *   }
 * }
 * 
 * Error Responses:
 * 400 Bad Request:
 * {
 *   "status": false,
 *   "error": "Email and password are required"
 * }
 * 
 * 401 Unauthorized:
 * {
 *   "status": false,
 *   "error": "Invalid credentials"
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
 *   "error": "Users file not found"
 * }
 */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => false, 'message' => 'Method not allowed','user' => new stdClass()]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['email']) || !isset($input['password'])) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'Email and password are required','user' => new stdClass()]);
    exit;
}

$email = $input['email'];
$password = $input['password'];

// Read users.json file dynamically
$usersFile = __DIR__ . '/../../jsonFiles/users.json';
if (!file_exists($usersFile)) {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Users file not found','user' => new stdClass()]);
    exit;
}

$users = json_decode(file_get_contents($usersFile), true);
if ($users === null) {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Invalid users file','user' => new stdClass()]);
    exit;
}

// Find user by email
$user = null;
foreach ($users as $u) {
    if ($u['email'] === $email) {
        $user = $u;
        break;
    }
}

if (!$user) {
    http_response_code(401);
    echo json_encode(['status' => false, 'message' => 'Invalid credentials','user' => new stdClass()]);
    exit;
}

// Verify password
if (!password_verify($password, $user['password'])) {
    http_response_code(401);
    echo json_encode(['status' => false, 'message' => 'Invalid credentials','user' => new stdClass()]);
    exit;
}

// Remove password from response
unset($user['password']);

http_response_code(200);
echo json_encode([
    'status' => true,
    'message' => 'Login statusful',
    'user' => $user
]);
?>