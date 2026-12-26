<?php


error_reporting(E_ALL);
include 'db_config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}



// Redirect if not logged in
if (!isset($_SESSION['customer_id'])) {
    header('Location: sign.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit;
}


// Fetch user's favorite products from the new table
$customer_id = $_SESSION['customer_id'];
$sql = "SELECT p.id, p.name, p.price, p.image_url 
        FROM products p
        INNER JOIN customer_favorites f ON p.id = f.product_id
        WHERE f.customer_id = ?";
$stmt = $db->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();

$favorites = [];
while ($row = $result->fetch_assoc()) {
    $favorites[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Your Favourites From Rosa Bloom</title>
    <link rel="stylesheet" href="favourite.css">
    <!-- Font Awesome CDN -->
    <!-- Bootstrap CSS -->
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
</head>
<body class="logged-in">
<?php include 'navbar.php'; ?>
<div class="favorites-container">
    <h1>Favorite Products</h1>
    <div class="product-grid" id="productGrid">
        <?php if (empty($favorites)): ?>
            <p style="text-align:center;color:#888;">You have no favorites yet.</p>
        <?php else: ?>
            <?php foreach ($favorites as $product): ?>
                <div class="product-card" data-id="<?= htmlspecialchars($product['id']) ?>">
                    <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                    <div class="product-info">
                        <h4><?= htmlspecialchars($product['name']) ?></h4>
                        <p>$<?= number_format($product['price'], 2) ?></p>
                    </div>
                    <div class="actions">
                        <button type="button" class="heart-btn" title="Remove from favorites">
                            <i class="fa-solid fa-heart text-danger"></i>
                        </button>
                        <button type="button" class="eye-btn" title="View image">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                        <button type="button" class="cart-btn" title="Add to cart">
                            <i class="fa-solid fa-cart-plus"></i>
                        </button>

                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Image popup -->
<div id="image-popup" class="image-popup" style="display: none;">
    <div class="popup-content">
        <img src="" alt="Product Preview" id="popup-img">
        <span class="close-popup">&times;</span>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="favourite.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
include 'footer.php';
?>
