<?php
session_start();
header('Content-Type: application/json');
require 'db_config.php';
$id = (int)($_POST['cart_id'] ?? 0);
$qty = (int)($_POST['quantity'] ?? 0);
$user = (int)($_SESSION['customer_id'] ?? 0);
if (!$user || $id < 1 || $qty < 1) {
    http_response_code(400);
    exit('{"success":false}');
}
$stmt = $db->prepare('UPDATE customer_cart SET quantity=? WHERE id=? AND customer_id=?');
$stmt->bind_param('iii', $qty, $id, $user);
$stmt->execute();
echo json_encode(['success' => $stmt->affected_rows > 0]);
