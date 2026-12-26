<?php
require 'admin_guard.php';
include 'db_config.php';
header('Content-Type: application/json');

$res = $db->query("SELECT id, name, email, phone_number, city, street FROM customers ORDER BY id DESC");
$customers = [];
while($row = $res->fetch_assoc()) $customers[] = $row;
echo json_encode($customers);
?>
