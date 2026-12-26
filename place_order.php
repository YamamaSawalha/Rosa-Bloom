<?php


error_reporting(E_ALL);
header('Content-Type: application/json');
include 'db_config.php';

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (
    !$data ||
    empty($data['city']) ||
    empty($data['street']) ||
    empty($data['delivery_date']) ||
    !is_array($data['items']) || count($data['items']) == 0
) {
    echo json_encode(['success' => false, 'message' => 'Invalid data.']);
    exit;
}

$customer = (int)$_SESSION['customer_id'];
$city = trim($data['city']);
$street = trim($data['street']);
$date = $data['delivery_date'];
$notes = $data['notes'] ?? '';
try {
    $db->begin_transaction();
    $lookup = $db->prepare('SELECT p.price, p.stock FROM products p JOIN customer_cart c ON p.id=c.product_id WHERE c.customer_id=? AND p.id=? FOR UPDATE');
    $totalCents = $count = 0;
    $lines = [];
    foreach ($data['items'] as $line) {
        $id = (int)$line['product_id'];
        $qty = (int)$line['quantity'];
        $lookup->bind_param('ii',$customer,$id);
        $lookup->execute();
        $row = $lookup->get_result()->fetch_assoc();
        if (!$row || isset($lines[$id]) || $qty < 1 || $qty > $row['stock']) throw new Exception();
        $lines[$id] = [$qty, $row['price']];
        $totalCents += $qty * (int) round($row['price'] * 100);
        $count += $qty;
    }
    $total = $totalCents / 100;
    $order = $db->prepare('INSERT INTO orders(customer_id,delivery_date,total_amount,total_quantity,city,street,notes) VALUES(?,?,?,?,?,?,?)');
    $order->bind_param('isdisss',$customer,$date,$total,$count,$city,$street,$notes);
    $order->execute();
    $orderId = $order->insert_id;
    $insert = $db->prepare('INSERT INTO order_items(order_id,product_id,quantity,price) VALUES(?,?,?,?)');
    $delete = $db->prepare('DELETE FROM customer_cart WHERE customer_id=? AND product_id=?');
    $stock = $db->prepare('UPDATE products SET stock=stock-? WHERE id=?');
    foreach ($lines as $id => [$qty,$price]) {
        $insert->bind_param('iiid',$orderId,$id,$qty,$price);
        $insert->execute();
        $stock->bind_param('ii',$qty,$id);
        $stock->execute();
        $delete->bind_param('ii',$customer,$id);
        $delete->execute();
    }
    $db->commit();
    echo json_encode(['success'=>true]);
} catch (Throwable $e) {
    $db->rollback();
    echo json_encode(['success'=>false,'message'=>'Please check availability and delivery details.']);
}
