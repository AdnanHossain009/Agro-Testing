<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['status' => 'error', 'message' => 'Method not allowed'], 405);
}

// Check if user is logged in
$auth = new Auth();
if (!$auth->isLoggedIn()) {
    jsonResponse(['status' => 'error', 'message' => 'Please login to view orders'], 401);
}

try {
    $user_id = $_SESSION['user_id'];
    $status = $_GET['status'] ?? '';
    
    $sql = "SELECT o.id, o.quantity, o.total_price, o.order_date, o.status, o.delivery_address, o.notes,
                   p.name as product_name, p.category, p.price_per_kg, p.unit
            FROM orders o
            JOIN products p ON o.product_id = p.id
            WHERE o.user_id = ?";
    
    $params = [$user_id];
    $types = 'i';
    
    if (!empty($status)) {
        $sql .= " AND o.status = ?";
        $params[] = $status;
        $types .= 's';
    }
    
    $sql .= " ORDER BY o.order_date DESC";
    
    $stmt = $db->prepare($sql);
    $stmt->bind_param($types, ...$params);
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