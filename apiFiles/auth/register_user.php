// Request: This API handles user registration functionality.
<?php
/**
 * User Registration API
 * 
 * POST /apiFiles/Auth/register_user.php
 * 
 * This API handles user registration with name, email, age, phone, and password.
 * 
 * Request Format (JSON):
 * {
 *   "name": "John Doe",
 *   "email": "user@example.com",
 *   "age": 25,
 *   "phone": "1234567890",
 *   "password": "userpassword123"
 * }
 * 
 * Success Response (201):
 * {
 *   "status": true,
 *   "message": "User Created Successfully",
 *   "user": {
 *     "user_id": "usr_1",
 *     "name": "John Doe",
 *     "email": "user@example.com",
 *     "age": 25,
 *     "phone": "1234567890"
 *   }
 * }
 * 
 * Error Responses:
 * 400 Bad Request:
 * {
 *   "status": false,
 *   "message": "All fields (name, email, age, phone, password) are required",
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
 * 409 Conflict:
 * {
 *   "status": false,
 *   "message": "User with this email already exists",
 *   "user": {}
 * }
 * 
 * 500 Internal Server Error:
 * {
 *   "status": false,
 *   "message": "Failed to save user",
 *   "user": {}
 * }
 */

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	http_response_code(405);
	echo json_encode(['status' => false, 'message' => 'Method not allowed', 'user' => new stdClass()]);
	exit;
}

// Allow CORS and set content type
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Read raw JSON body
$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (empty($input['name']) || empty($input['email']) || empty($input['age']) || empty($input['phone']) || empty($input['password'])) {
	http_response_code(400);
	echo json_encode(['status' => false, 'message' => 'All fields (name, email, age, phone, password) are required', 'user' => new stdClass()]);
	exit;
}

// Path to JSON file
$jsonFile = __DIR__ . '/../../jsonFiles/users.json';

// Read existing users
if (file_exists($jsonFile)) {
	$users = json_decode(file_get_contents($jsonFile), true);
	if (!is_array($users)) {
		$users = [];
	}
} else {
	$users = [];
}

// Check for existing user by email
$userExists = false;
foreach ($users as $existingUser) {
	if (isset($existingUser['email']) && strtolower($existingUser['email']) === strtolower($input['email'])) {
		$userExists = true;
		break;
	}
}

if ($userExists) {
	http_response_code(409);
	echo json_encode([
		'status' => false,
		'message' => 'User with this email already exists',
		'user' => new stdClass()
	]);
	exit;
}

// Generate unique user_id with usr_ prefix
$nextUserId = 1;
if (!empty($users)) {
	$userIds = array_column($users, 'user_id');
	$numericIds = array_map(function($id) {
		return (int)str_replace('usr_', '', $id);
	}, $userIds);
	$maxId = max($numericIds);
	$nextUserId = $maxId + 1;
}

$user = [
	'user_id' => 'usr_' . $nextUserId,
	'name'  => $input['name'],
	'email' => $input['email'],
	'age'   => $input['age'],
	'phone' => $input['phone'],
	'password' => password_hash($input['password'], PASSWORD_DEFAULT)
];

$users[] = $user;

// Save back to JSON file
if (file_put_contents($jsonFile, json_encode($users, JSON_PRETTY_PRINT))) {
	// Remove password from response
	unset($user['password']);
	
	http_response_code(201);
	echo json_encode([
		'status' => true,
		'message' => 'User Created Successfully',
		'user' => $user
	]);
} else {
	http_response_code(500);
	echo json_encode([
		'status' => false,
		'message' => 'Failed to save user',
		'user' => new stdClass()
	]);
}
?>
