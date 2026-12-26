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

// Check if already exists
$stmt = $db->prepare("SELECT id FROM customer_favorites WHERE customer_id = ? AND product_id = ?");
$stmt->bind_param('ii', $customer_id, $product_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Already in favorites
    echo json_encode(['status' => 'exists', 'message' => 'Already in favorites']);
    $stmt->close();
    exit;
}
$stmt->close();

// Insert into favorites
$stmt = $db->prepare("INSERT INTO customer_favorites (customer_id, product_id) VALUES (?, ?)");
if ($stmt === false) {
    echo json_encode(['status' => 'error', 'message' => 'Database error.']);
    exit;
}
$stmt->bind_param('ii', $customer_id, $product_id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Added to favorites!']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Could not add to favorites.']);
}
$stmt->close();
?>
