<?php
session_start();
header('Content-Type: application/json');

include 'db_config.php'; // Assumes $db is a mysqli connection

// Check if customer is logged in
if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit;
}

if (!isset($_POST['product_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'No product ID provided']);
    exit;
}

$customer_id = $_SESSION['customer_id'];
$product_id = intval($_POST['product_id']);
$quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
if ($quantity < 1) $quantity = 1;

// Check if this product is already in the cart
$stmt = $db->prepare("SELECT quantity FROM customer_cart WHERE customer_id = ? AND product_id = ?");
$stmt->bind_param('ii', $customer_id, $product_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Update quantity
    $stmt->close();
    $stmt = $db->prepare("UPDATE customer_cart SET quantity = quantity + ? WHERE customer_id = ? AND product_id = ?");
    $stmt->bind_param('iii', $quantity, $customer_id, $product_id);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Cart updated']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update cart']);
    }
    $stmt->close();
} else {
    // Insert new
    $stmt->close();
    $stmt = $db->prepare("INSERT INTO customer_cart (customer_id, product_id, quantity) VALUES (?, ?, ?)");
    $stmt->bind_param('iii', $customer_id, $product_id, $quantity);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Added to cart']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add to cart']);
    }
    $stmt->close();
}
?>
