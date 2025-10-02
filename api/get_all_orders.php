<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['status' => 'error', 'message' => 'Method not allowed'], 405);
}

// Check if user is admin
$auth = new Auth();
if (!$auth->isAdmin()) {
    jsonResponse(['status' => 'error', 'message' => 'Admin access required'], 403);
}

try {
    $status = $_GET['status'] ?? '';
    
    $sql = "SELECT o.id, o.quantity, o.total_price, o.order_date, o.status, o.delivery_address, o.notes,
                   p.name as product_name, p.category, p.unit,
                   u.name as customer_name, u.email as customer_email
            FROM orders o
            JOIN products p ON o.product_id = p.id
            JOIN users u ON o.user_id = u.id";
    
    $params = [];
    $types = '';
    
    if (!empty($status)) {
        $sql .= " WHERE o.status = ?";
        $params[] = $status;
        $types .= 's';
    }
    
    $sql .= " ORDER BY o.order_date DESC";
    
    $stmt = $db->prepare($sql);
    
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    
    jsonResponse([
        'status' => 'success',
        'data' => $orders,
        'count' => count($orders)
    ]);
    
} catch (Exception $e) {
    jsonResponse(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()], 500);
}
?>