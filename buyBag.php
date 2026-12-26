<?php


error_reporting(E_ALL);
include 'db_config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}



// Fetch customer info if logged in
$customer = [
    'name' => '',
    'phone_number' => '',
    'city' => '',
    'street' => ''
];
if (isset($_SESSION['customer_id'])) {
    $customer_id = intval($_SESSION['customer_id']);
    $custRes = $db->query("SELECT name, phone_number, city, street FROM customers WHERE id=$customer_id");
    if ($custRes && $custRes->num_rows > 0) {
        $customer = $custRes->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cart Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="style1.css" rel="stylesheet">
    <link rel="stylesheet" href="buyBag.css">

    <style>
        /* Only minimal tweaks to integrate with your previous theme */
        .cart-section, .checkout-section {
            background: #fff;
            border-radius: 12px;
            padding: 24px 18px;
            margin: 24px 0;
            box-shadow: 0 2px 8px #ddd;
        }
        .cart-item {
            display: flex;
            align-items: center;
            background: #f8f9fa;
            border-radius: 8px;
            margin-bottom: 14px;
            padding: 12px 14px;
            box-shadow: 0 1px 3px #e7e7e7;
        }
        .cart-item img {
            width: 60px; height: 60px; object-fit: cover; border-radius: 8px; margin-right: 16px;
        }
        .item-details { flex: 2; }
        .item-details h4 { margin: 0 0 4px 0; font-size: 1.1em; }
        .quantity {
            display: flex; align-items: center; gap: 5px;
            background: #e9ecef; border-radius: 5px; padding: 4px 10px;
        }
        .quantity button { background: #dee2e6; border: none; border-radius: 50%; width: 24px; height: 24px; }
        .quantity .qty { font-weight: bold; width: 22px; text-align: center; }
        .delete-btn, .eye-btn {
            background: none; border: none; color: #343a40; font-size: 1.1em; margin-left: 10px;
        }
        .checkout-section form label { margin-top: 12px; }
        .checkout-section input, .checkout-section select, .checkout-section textarea {
            width: 100%; border-radius: 4px; border: 1px solid #ced4da; padding: 8px; margin-bottom: 8px;
        }
        .checkout-section input[disabled], .checkout-section select[disabled] { background: #f1f3f5; color: #777;}
        .summary { display: flex; justify-content: space-between; margin: 12px 0; font-weight: bold; }
        .checkout-btn {
            background: #007bff; color: #fff; border: none; border-radius: 6px;
            padding: 12px 0; width: 100%; font-size: 1.1em; font-weight: bold; margin-top: 8px;
        }
        .checkout-btn:hover { background: #0056b3; }
        .image-popup {
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.4);
            display: flex; align-items: center; justify-content: center; z-index: 9999;
        }
        .popup-content {
            background: #fff; padding: 24px; border-radius: 16px; position: relative;
        }
        .popup-content img { max-width: 400px; max-height: 400px; border-radius: 12px; }
        .close-popup {
            position: absolute; top: 8px; right: 18px; font-size: 2em; color: #343a40; cursor: pointer;
        }
        .underline { border: 0; border-top: 2px solid #dee2e6; margin: 10px 0 22px 0; }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container">
    <!-- Cart Section -->
    <div class="cart-section">
        <h2>List Product In Cart</h2>
        <hr class="underline">

        <?php
        $total_qty = 0;
        $total_price = 0.0;
        $cart_items = [];

        if (!$db) {
            die("Database connection failed.");
        }

        if (isset($_SESSION['customer_id'])) {
            $customer_id = intval($_SESSION['customer_id']);

            $sql = "SELECT cc.id AS cart_id, cc.quantity, p.id AS product_id, p.name, p.price, p.image_url
                    FROM customer_cart cc
                    JOIN products p ON cc.product_id = p.id
                    WHERE cc.customer_id = $customer_id";

            $result = $db->query($sql);

            if (!$result) {
                die("Query failed: " . $db->error);
            }

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $qty = $row['quantity'];
                    $price = $row['price'];
                    $total_qty += $qty;
                    $total_price += $qty * $price;
                    $cart_items[] = [
                        'cart_id' => $row['cart_id'],
                        'product_id' => $row['product_id'],
                        'name' => $row['name'],
                        'price' => $price,
                        'qty' => $qty,
                        'img' => $row['image_url']
                    ];
                    ?>
                    <div class="cart-item" data-cart-id="<?php echo $row['cart_id']; ?>" data-price="<?php echo $price; ?>" data-product-id="<?php echo $row['product_id']; ?>">
                        <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="">
                        <div class="item-details">
                            <h4><?php echo htmlspecialchars($row['name']); ?></h4>
                            <p>$<?php echo number_format($price, 2); ?></p>
                        </div>
                        <div class="quantity">
                            <button type="button" class="minus-btn">–</button>
                            <span class="qty"><?php echo $qty; ?></span>
                            <button type="button" class="plus-btn">+</button>
                        </div>
                        <button type="button" class="eye-btn"><i class="fas fa-eye"></i></button>
                        <button type="button" class="delete-btn"><i class="fas fa-trash"></i></button>
                    </div>
                    <?php
                }
            } else {
                echo "<p>Your cart is empty.</p>";
            }
        } else {
            echo "<p>Please log in to view your cart.</p>";
        }
        ?>
    </div>

    <!-- Checkout Section -->
    <div class="checkout-section">
        <h2>CHECKOUT</h2>
        <form id="checkout-form" autocomplete="off">
            <label for="name">Name</label>
            <input type="text" id="name" value="<?php echo htmlspecialchars($customer['name']); ?>" disabled>
            <label for="phone">Phone Number</label>
            <input type="text" id="phone" value="<?php echo htmlspecialchars($customer['phone_number']); ?>" disabled>
            <label for="city">City</label>
            <input type="text" id="city" value="<?php echo htmlspecialchars($customer['city']); ?>" required>
            <label for="street">Street</label>
            <input type="text" id="street" value="<?php echo htmlspecialchars($customer['street']); ?>" required>
            <label for="delivery-date">Delivery Date</label>
            <input type="date" id="delivery-date" required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
            <label for="notes">Notes</label>
            <textarea id="notes" placeholder="Write any edited information for delivering here"></textarea>

            <div class="summary">
                <span>Total Quantity: <span id="total-qty"><?php echo $total_qty; ?></span></span>
                <span>Total Price: $<span id="total-price"><?php echo number_format($total_price, 2); ?></span></span>
            </div>

            <button type="submit" class="checkout-btn">BUY</button>
        </form>
    </div>
</div>

<!-- Image popup -->
<div id="image-popup" class="image-popup" style="display: none;">
    <div class="popup-content">
        <img src="" alt="Product Preview" id="popup-img">
        <span class="close-popup">&times;</span>
    </div>
</div>

<script>
    window.CART_ITEMS = <?php echo json_encode($cart_items); ?>;
</script>
<script src="buyBag.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
include 'footer.php';
?>
