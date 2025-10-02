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

$product_id = intval($input['product_id'] ?? 0);
$stock_quantity = floatval($input['stock_quantity'] ?? 0);

// Validation
if ($product_id <= 0 || $stock_quantity < 0) {
    jsonResponse(['status' => 'error', 'message' => 'Invalid product ID or stock quantity']);
}

try {
    // Check if product exists
    $stmt = $db->prepare("SELECT name, stock_quantity FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        jsonResponse(['status' => 'error', 'message' => 'Product not found']);
    }
    
    $product = $result->fetch_assoc();
    $old_stock = $product['stock_quantity'];
    
    // Update stock
    $stmt = $db->prepare("UPDATE products SET stock_quantity = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
    $stmt->bind_param("di", $stock_quantity, $product_id);
    
    if ($stmt->execute()) {
        jsonResponse([
            'status' => 'success',
            'message' => 'Stock updated successfully',
            'product_name' => $product['name'],
            'old_stock' => $old_stock,
            'new_stock' => $stock_quantity
        ]);
    } else {
        jsonResponse(['status' => 'error', 'message' => 'Failed to update stock']);
    }
    
} catch (Exception $e) {
    jsonResponse(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()], 500);
}
?>