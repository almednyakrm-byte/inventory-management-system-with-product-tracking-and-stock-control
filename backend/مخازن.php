<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input_data = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/makhazen' => array('GET', 'POST'),
    '/makhazen/:id' => array('GET', 'PUT', 'DELETE')
);

// Check route and method
$match = false;
foreach ($routes as $route => $methods) {
    if (strpos($route, '/') !== false) {
        $route_parts = explode('/', $route);
        if (count($route_parts) == 2 && $route_parts[0] == 'makhazen' && $route_parts[1] == $input_data['id']) {
            if (in_array($_SERVER['REQUEST_METHOD'], $methods)) {
                $match = true;
                break;
            }
        }
    } elseif ($route == 'makhazen' && in_array($_SERVER['REQUEST_METHOD'], $methods)) {
        $match = true;
        break;
    }
}

if (!$match) {
    http_response_code(405);
    echo json_encode(array('error' => 'Method Not Allowed'));
    exit;
}

// Validate input data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $required_fields = array('name', 'address');
    foreach ($required_fields as $field) {
        if (!isset($input_data[$field]) || empty($input_data[$field])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request'));
            exit;
        }
    }
}

// Sanitize input data
$input_data = array_map('trim', $input_data);

// Connect to database
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $query = 'SELECT * FROM makhazen';
    $stmt = $db->prepare($query);
    $stmt->execute();
    $makhazen = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($makhazen);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $query = 'INSERT INTO makhazen (name, address) VALUES (:name, :address)';
    $stmt = $db->prepare($query);
    $stmt->bindParam(':name', $input_data['name']);
    $stmt->bindParam(':address', $input_data['address']);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Makhazen created successfully'));
    exit;
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $query = 'UPDATE makhazen SET name = :name, address = :address WHERE id = :id';
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $input_data['id']);
    $stmt->bindParam(':name', $input_data['name']);
    $stmt->bindParam(':address', $input_data['address']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Makhazen updated successfully'));
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $query = 'DELETE FROM makhazen WHERE id = :id';
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $input_data['id']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Makhazen deleted successfully'));
    exit;
}