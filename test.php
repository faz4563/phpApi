<?php
// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

// Allow CORS and set content type
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Path to JSON file
$jsonFile = __DIR__ . '/test.json';

// Read raw JSON body
$input = json_decode(file_get_contents("php://input"), true);

// Validate input
if (empty($input['name']) || empty($input['email']) || empty($input['age']) || empty($input['phone'])) {
    http_response_code(400);
    echo json_encode(['error' => 'All fields (name, email, age, phone) are required']);
    exit;
}

// Create user array
$user = [
    'name'  => $input['name'],
    'email' => $input['email'],
    'age'   => $input['age'],
    'phone' => $input['phone']
];

// Read existing users
if (file_exists($jsonFile)) {
    $users = json_decode(file_get_contents($jsonFile), true);
    if (!is_array($users)) {
        $users = [];
    }
} else {
    $users = [];
}

// Add new user

// Check for existing user by email
$userExists = false;
foreach ($users as $existingUser) {
    if (isset($existingUser['email']) && strtolower($existingUser['email']) === strtolower($user['email'])) {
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

$users[] = $user;

// Save back to JSON file
if (file_put_contents($jsonFile, json_encode($users, JSON_PRETTY_PRINT))) {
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

