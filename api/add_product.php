<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['status' => 'error', 'message' => 'Method not allowed'], 405);
}

// Check if user is admin
$auth = new Auth();
if (!$auth->isAdmin()) {
    jsonResponse(['status' => 'error', 'message' => 'Admin access required'], 403);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    $input = $_POST;
}

$name = trim($input['name'] ?? '');
$category = trim($input['category'] ?? '');
$description = trim($input['description'] ?? '');
$stock_quantity = floatval($input['stock_quantity'] ?? 0);
$price_per_kg = floatval($input['price_per_kg'] ?? 0);
$unit = trim($input['unit'] ?? 'kg');

// Validation
if (empty($name) || empty($category) || $stock_quantity < 0 || $price_per_kg <= 0) {
    jsonResponse(['status' => 'error', 'message' => 'Please fill all required fields with valid values']);
}

try {
    // Check if product name already exists in the same category
    $stmt = $db->prepare("SELECT id FROM products WHERE name = ? AND category = ?");
    $stmt->bind_param("ss", $name, $category);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        jsonResponse(['status' => 'error', 'message' => 'Product with this name already exists in the same category']);
    }
    
    // Insert new product
    $stmt = $db->prepare("INSERT INTO products (category, name, description, stock_quantity, price_per_kg, unit) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdds", $category, $name, $description, $stock_quantity, $price_per_kg, $unit);
    
    if ($stmt->execute()) {
        $product_id = $db->getConnection()->insert_id;
        
        jsonResponse([
            'status' => 'success',
            'message' => 'Product added successfully',
            'product_id' => $product_id
        ]);
    } else {
        jsonResponse(['status' => 'error', 'message' => 'Failed to add product']);
    }
    
} catch (Exception $e) {
    jsonResponse(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()], 500);
}
?>