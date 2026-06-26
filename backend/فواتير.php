<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/fawateer' => array(
        'GET' => 'getFawateer',
        'POST' => 'createFawateer',
    ),
    '/fawateer/:id' => array(
        'GET' => 'getFawateerById',
        'PUT' => 'updateFawateer',
        'DELETE' => 'deleteFawateer',
    ),
);

// Route the request
$match = false;
foreach ($routes as $route => $methods) {
    if (strpos($route, '/') !== false) {
        $routeParts = explode('/', $route);
        if (count($routeParts) == 2 && $routeParts[0] == 'fawateer' && $routeParts[1] == (int)$input['id']) {
            $match = true;
            break;
        }
    } elseif ($route == '/fawateer') {
        $match = true;
        break;
    }
}
if (!$match) {
    http_response_code(404);
    echo json_encode(array('error' => 'Not found'));
    exit;
}

// Get the method
$method = $_SERVER['REQUEST_METHOD'];
$method = strtolower($method);

// Get the route
$route = $match ? $route : '/fawateer';

// Get the controller
$controller = $routes[$route][$method];

// Call the controller
$controller();

function getFawateer() {
    global $db;
    $stmt = $db->prepare('SELECT * FROM fawateer');
    $stmt->execute();
    $fawateer = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($fawateer);
}

function createFawateer() {
    global $db;
    // Validate input
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }
    
    // Sanitize input
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($input['description'], FILTER_SANITIZE_STRING);
    
    // Prepare statement
    $stmt = $db->prepare('INSERT INTO fawateer (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    
    // Execute statement
    if ($stmt->execute()) {
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Fawateer created successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Error creating fawateer'));
    }
}

function getFawateerById() {
    global $db;
    $stmt = $db->prepare('SELECT * FROM fawateer WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();
    $fawateer = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($fawateer) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($fawateer);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Fawateer not found'));
    }
}

function updateFawateer() {
    global $db;
    // Validate input
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }
    
    // Sanitize input
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($input['description'], FILTER_SANITIZE_STRING);
    
    // Prepare statement
    $stmt = $db->prepare('UPDATE fawateer SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':id', $input['id']);
    
    // Execute statement
    if ($stmt->execute()) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Fawateer updated successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Error updating fawateer'));
    }
}

function deleteFawateer() {
    global $db;
    // Prepare statement
    $stmt = $db->prepare('DELETE FROM fawateer WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    
    // Execute statement
    if ($stmt->execute()) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Fawateer deleted successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Error deleting fawateer'));
    }
}