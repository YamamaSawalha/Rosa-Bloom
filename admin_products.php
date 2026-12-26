<?php
require 'admin_guard.php';
include 'db_config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $_GET['action'] === 'list') {
    $res = $db->query("SELECT * FROM products ORDER BY id DESC");
    $products = [];
    while($row = $res->fetch_assoc()) $products[] = $row;
    echo json_encode($products);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = $_POST['name'];
        $category = $_POST['category'];
        $type = $_POST['type'] ?? '';
        $color = $_POST['color'] ?? '';
        $description = $_POST['description'];
        $price = $_POST['price'];
        $stock = $_POST['stock'];
        $image_url = '';

        // Handle image upload
        if(isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $tmp = $_FILES['image']['tmp_name'];
            $mime = getimagesize($tmp)['mime'] ?? '';
            $ext = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime] ?? null;
            if (!$ext) exit('{"success":false,"error":"Invalid image"}');
            if (!is_dir('uploads')) mkdir('uploads',0755);
            $imgname = bin2hex(random_bytes(16)).'.'.$ext;
            if (!move_uploaded_file($tmp, "uploads/".$imgname)) exit('{"success":false,"error":"Upload failed"}');
            $image_url = "uploads/".$imgname;
        }

        $stmt = $db->prepare("INSERT INTO products (name, category, type, color, description, price, stock, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssdss", $name, $category, $type, $color, $description, $price, $stock, $image_url);
        if($stmt->execute()) echo json_encode(['success'=>true]);
        else echo json_encode(['success'=>false, 'error'=>'DB insert failed']);
        exit;
    }

    if ($action === 'delete') {
        $id = intval($_POST['id']);
        try { $db->query("DELETE FROM products WHERE id=$id"); }
        catch (mysqli_sql_exception $e) { exit('{"success":false,"error":"Product is referenced by an order"}'); }
        echo json_encode(['success'=>true]);
        exit;
    }
}
