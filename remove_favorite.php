<?php
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['status' => 'not_logged_in', 'message' => 'Please sign in first.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['product_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
    exit;
}

include 'db_config.php';

$customer_id = (int)$_SESSION['customer_id'];
$product_id = (int)$_POST['product_id'];

$stmt = $db->prepare("DELETE FROM customer_favorites WHERE customer_id = ? AND product_id = ?");
if ($stmt === false) {
    echo json_encode(['status' => 'error', 'message' => 'Database error.']);
    exit;
}

$stmt->bind_param('ii', $customer_id, $product_id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    // Successfully removed
    echo json_encode(['status' => 'success', 'message' => 'Removed from favorites!']);
} else {
    // Not found in favorites
    echo json_encode(['status' => 'not_found', 'message' => 'Favorite not found.']);
}
$stmt->close();
?>
