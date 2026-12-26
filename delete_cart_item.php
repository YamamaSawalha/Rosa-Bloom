<?php
// delete_cart_item.php

session_start();
header('Content-Type: application/json');
include 'db_config.php';

if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit;
}
if (!isset($_POST['cart_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Missing cart id']);
    exit;
}

$customer_id = $_SESSION['customer_id'];
$cart_id = intval($_POST['cart_id']);

// Ensure user can only delete their own cart item!
$stmt = $db->prepare("DELETE FROM customer_cart WHERE id = ? AND customer_id = ?");
$stmt->bind_param("ii", $cart_id, $customer_id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Item not found or not yours']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Database error']);
}
$stmt->close();
