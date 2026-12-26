<?php


error_reporting(E_ALL);
include 'db_config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


?>

    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8" />
        <title>Rosa Bloom Shop By Flower</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
              integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
        <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
        <!-- SweetAlert2 -->
        <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

        <link href="style1.css" rel="stylesheet">
        <link href="flower.css" rel="stylesheet">
    </head>
    <body<?php if (isset($_SESSION['customer_id'])) echo ' class="logged-in"'; ?>>
<?php include 'navbar.php'; ?>

    <!-- Poster -->
    <section class="flower-section" id="flower-section">
        <div class="flower-container">
            <div class="leaf"><span>Peony</span></div>
            <div class="leaf"><span>Sun Flower</span></div>
            <div class="leaf"><span>Lavender</span></div>
            <div class="leaf"><span>Tulip</span></div>
            <div class="leaf"><span>Calla Lily</span></div>
            <div class="leaf"><span>Orchid</span></div>
            <a href="flower.php" class="center-circle" style="text-decoration: none;">
                <span>Flowers</span>
            </a>
        </div>
    </section>
    <!-- End of Poster -->

    <!-- Shop By Flower -->
    <div class="section-title" id="shopbyflower">
        <span>Pick Your Favourite Flower</span>
    </div>
    <section id="flower-shop-section">
        <div class="filter-bar container mb-4">
            <select id="typeFilter" class="form-select">
                <option value="all">All Types</option>
                <option value="Peony">Peony</option>
                <option value="Sun Flower">Sun Flower</option>
                <option value="Lavender">Lavender</option>
                <option value="Tulip">Tulip</option>
                <option value="Calla Lily">Calla Lily</option>
                <option value="Orchid">Orchid</option>
            </select>

            <select id="colorFilter" class="form-select">
                <option value="all">All Colors</option>
                <option value="red">Red</option>
                <option value="blue">Blue</option>
                <option value="yellow">Yellow</option>
                <option value="purple">Purple</option>
                <option value="pink">Pink</option>
                <option value="white">White</option>
            </select>
        </div>

        <div class="container">
            <div class="row row-cols-1 row-cols-md-3 g-4" id="flowerCards">
                <?php
                // Database query
                $sql = "SELECT id, type, color, price, image_url, name, description FROM products WHERE category = 'flower'";
                $result = $db->query($sql);

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        // Sanitize all outputs
                        $type = htmlspecialchars($row['type']);
                        $color = htmlspecialchars($row['color']);
                        $name = htmlspecialchars($row['name']);
                        $desc = htmlspecialchars($row['description']);
                        $price = number_format($row['price'], 2);
                        $image = htmlspecialchars($row['image_url']);
                        $productId = (int)$row['id'];

                        // Check if the product is in favorites for the logged-in user
                        $is_favorited = false;
                        if (isset($_SESSION['customer_id'])) {
                            $customer_id = $_SESSION['customer_id'];
                            $fav_sql = "SELECT id FROM customer_favorites WHERE customer_id = ? AND product_id = ?";
                            $stmt = $db->prepare($fav_sql);
                            if ($stmt) {
                                $stmt->bind_param("ii", $customer_id, $productId);
                                $stmt->execute();
                                $fav_result = $stmt->get_result();
                                $is_favorited = $fav_result->num_rows > 0;
                                $stmt->close();
                            }
                        }
                        // Set heart icon class based on favorite status
                        $heart_class = $is_favorited ? 'fas text-danger' : 'far';


                        echo '
<div class="col option-card-wrapper" data-type="' . $type . '" data-color="' . $color . '">
    <div class="card option-card h-100 shadow-sm d-flex flex-column">
        <div class="card-img-top-container">
            <img src="' . $image . '" class="card-img-top" alt="' . $name . '">
        </div>
        <div class="card-body text-center">
            <h5 class="card-title mb-1">' . $name . '</h5>
            <p class="card-text small text-muted mb-2">' . $desc . '</p>
            <p class="price text-pink mb-0">Price: <strong>$' . $price . '</strong></p>
        </div>
        <div class="card-actions d-flex justify-content-between mt-auto px-3 pb-3">
            <button class="btn btn-sm btn-pink w-75 add-to-cart-btn" data-product-id="' . $productId . '">
                <i></i> Add to Bag
            </button>
            <button class="heart-btn btn btn-outline-danger" data-product-id="' . $productId . '">
                <i class="' . $heart_class . ' fa-heart"></i>
            </button>
        </div>
    </div>
</div>';

                    }
                } else {
                    echo '<div class="col-12 text-center py-5"><p class="lead">No flower products found. Please check back later.</p></div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
            crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="flower.js"></script>
    </body>
    </html>

<?php
include 'footer.php';
?>