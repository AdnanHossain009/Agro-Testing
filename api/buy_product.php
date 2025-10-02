<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['status' => 'error', 'message' => 'Method not allowed'], 405);
}

// Check if user is logged in
$auth = new Auth();
if (!$auth->isLoggedIn()) {
    jsonResponse(['status' => 'error', 'message' => 'Please login to place an order'], 401);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    $input = $_POST;
}

$user_id = $_SESSION['user_id'];
$product_id = intval($input['product_id'] ?? 0);
$quantity = floatval($input['quantity'] ?? 0);
$delivery_address = trim($input['delivery_address'] ?? '');
$notes = trim($input['notes'] ?? '');

// Validation
if ($product_id <= 0 || $quantity <= 0) {
    jsonResponse(['status' => 'error', 'message' => 'Invalid product or quantity']);
}

try {
    $db->getConnection()->begin_transaction();
    
    // Get product details and check stock
    $stmt = $db->prepare("SELECT name, stock_quantity, price_per_kg FROM products WHERE id = ? AND status = 'active'");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $db->getConnection()->rollback();
        jsonResponse(['status' => 'error', 'message' => 'Product not found']);
    }
    
    $product = $result->fetch_assoc();
    
    if ($product['stock_quantity'] < $quantity) {
        $db->getConnection()->rollback();
        jsonResponse([
            'status' => 'error', 
            'message' => "Not enough stock available. Only {$product['stock_quantity']} units left"
        ]);
    }
    
    // Calculate total price
    $total_price = $quantity * $product['price_per_kg'];
    
    // Update stock
    $new_stock = $product['stock_quantity'] - $quantity;
    $stmt = $db->prepare("UPDATE products SET stock_quantity = ? WHERE id = ?");
    $stmt->bind_param("di", $new_stock, $product_id);
    $stmt->execute();
    
    // Insert order
    $stmt = $db->prepare("INSERT INTO orders (user_id, product_id, quantity, total_price, delivery_address, notes) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiddss", $user_id, $product_id, $quantity, $total_price, $delivery_address, $notes);
    $stmt->execute();
    
    $order_id = $db->getConnection()->insert_id;
    
    // Insert transaction record
    $stmt = $db->prepare("INSERT INTO transactions (order_id, amount) VALUES (?, ?)");
    $stmt->bind_param("id", $order_id, $total_price);
    $stmt->execute();
    
    $db->getConnection()->commit();
    
    jsonResponse([
        'status' => 'success',
        'message' => 'Order placed successfully!',
        'order_id' => $order_id,
        'total_price' => $total_price,
        'remaining_stock' => $new_stock
    ]);
    
} catch (Exception $e) {
    $db->getConnection()->rollback();
    jsonResponse(['status' => 'error', 'message' => 'Order processing failed: ' . $e->getMessage()], 500);
}
?>