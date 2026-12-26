<?php
require 'admin_guard.php';
include 'db_config.php';

$status = isset($_GET['status']) ? $_GET['status'] : 'all';

$where = '';
if ($status !== 'all') {
    $where = "WHERE o.status = '" . $db->real_escape_string(ucfirst($status)) . "'";
}

$sql = "SELECT o.id, c.name as customer_name, o.status, o.total_amount, o.created_at
        FROM orders o
        JOIN customers c ON o.customer_id = c.id
        $where
        ORDER BY o.id DESC";
$result = $db->query($sql);

$orders = [];
while ($row = $result->fetch_assoc()) {
    // Fetch products for this order
    $products = [];
    $itemsRes = $db->query("SELECT p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = " . $row['id']);
    while ($item = $itemsRes->fetch_assoc()) {
        $products[] = $item['name'];
    }
    $orders[] = [
        'id' => $row['id'],
        'customer_name' => $row['customer_name'],
        'products' => implode(', ', $products),
        'status' => $row['status'],
        'total_price' => $row['total_amount'],
        'order_date' => date('Y-m-d', strtotime($row['created_at']))
    ];
}
echo json_encode($orders);
