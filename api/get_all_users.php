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
    $sql = "SELECT id, name, email, phone, address, role, created_at, updated_at 
            FROM users 
            ORDER BY created_at DESC";
    
    $result = $db->query($sql);
    
    $users = [];
    while ($row = $result->fetch_assoc()) {
        // Don't include password in response
        $users[] = $row;
    }
    
    jsonResponse([
        'status' => 'success',
        'data' => $users,
        'count' => count($users)
    ]);
    
} catch (Exception $e) {
    jsonResponse(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()], 500);
}
?>