<?php
require 'admin_guard.php';
include 'db_config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;

$order_id = intval($_POST['order_id']);
$status = $db->real_escape_string($_POST['status']);

$allowed = ['Completed', 'Pending', 'Cancelled'];
if (!in_array($status, $allowed)) {
    echo json_encode(['success' => false]);
    exit;
}

$db->query("UPDATE orders SET status='$status' WHERE id=$order_id");
echo json_encode(['success' => true]);
