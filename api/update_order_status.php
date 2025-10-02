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

$order_id = intval($input['order_id'] ?? 0);
$status = trim($input['status'] ?? '');

// Validation
if ($order_id <= 0 || empty($status)) {
    jsonResponse(['status' => 'error', 'message' => 'Invalid order ID or status']);
}

$valid_statuses = ['pending', 'confirmed', 'delivered', 'cancelled'];
if (!in_array($status, $valid_statuses)) {
    jsonResponse(['status' => 'error', 'message' => 'Invalid status value']);
}

try {
    // Check if order exists
    $stmt = $db->prepare("SELECT id, status FROM orders WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        jsonResponse(['status' => 'error', 'message' => 'Order not found']);
    }
    
    $order = $result->fetch_assoc();
    $old_status = $order['status'];
    
    // Update order status
    $stmt = $db->prepare("UPDATE orders SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
    $stmt->bind_param("si", $status, $order_id);
    
    if ($stmt->execute()) {
        jsonResponse([
            'status' => 'success',
            'message' => "Order status updated from '{$old_status}' to '{$status}'",
            'order_id' => $order_id,
            'old_status' => $old_status,
            'new_status' => $status
        ]);
    } else {
        jsonResponse(['status' => 'error', 'message' => 'Failed to update order status']);
    }
    
} catch (Exception $e) {
    jsonResponse(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()], 500);
}
?>