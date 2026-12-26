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
    <title>Rosa Bloom Vases</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="style1.css" rel="stylesheet">
    <link href="vase.css" rel="stylesheet">

</head>

<body<?php if (isset($_SESSION['customer_id'])) echo ' class="logged-in"'; ?>>
<?php include 'navbar.php'; ?>

<!-- Vase Poster Section -->
<section>
    <div class="container">
        <!-- Slide 1: Elegant Table Design with Slanted Photo -->
        <div class="carousel-item active">
            <div class="row g-0 shadow-lg rounded-5 overflow-hidden slide-rounded">

                <!-- Left Side: Text -->
                <div class="col-md-5 d-flex flex-column justify-content-center p-5 bg-white position-relative z-2">
                    <div class="text-start">
                        <h2 class="mb-3 text-pink">New Vases Collection!</h2>
                        <p class="mb-4">
                            Whatever the place, the style, or the art you want the vase to spread its magic at, you’ll find the perfect choice.
                        </p>
                        <a href="#" class="btn btn-pink">Explore</a>
                    </div>
                </div>

                <!-- Right Side: Slanted Video -->
                <div class="col-md-7 p-0 position-relative overflow-hidden video-wrapper">
                    <video class="w-100 h-100" autoplay muted loop playsinline>
                        <source src="Photos/vasevideo.mp4" type="video/mp4" />
                        Your browser does not support the video tag.
                    </video>
                </div>

            </div>
        </div>
    </div>
</section>

<?php
// Query to get all vases from the database
$query = "SELECT * FROM products WHERE category = 'vase'";
$result = mysqli_query($db, $query);
?>

<div class="section-title" data-aos="fade-up">
    <span>Vases Collection</span>
</div>

<section data-aos="fade-up">
    <div class="container my-5">
        <div class="row g-4" id="card-grid">
            <?php
            while ($product = mysqli_fetch_assoc($result)) {
                $productId = (int)$product['id'];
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
                $heart_class = $is_favorited ? 'fas text-danger' : 'far';
                echo '
                    <div class="col-md-4 card-item">
                        <div class="col option-card-wrapper">
                            <div class="card option-card shadow-sm fixed-card-height">
                                <div class="card-img-top-container">
                                    <img src="' . htmlspecialchars($product['image_url']) . '" class="card-img-top" alt="' . htmlspecialchars($product['name']) . '">
                                </div>
                                <div class="card-body text-center">
                                    <h5 class="card-title mb-1">' . htmlspecialchars($product['name']) . '</h5>
                                    <p class="card-text small text-muted mb-2">' . htmlspecialchars($product['description']) . '</p>
                                    <p class="price text-pink mb-0">Price: <strong>$' . number_format($product['price'], 2) . '</strong></p>
                                </div>
                            </div>
                            <div class="card-actions d-flex justify-content-between mt-2 px-1">
                                <button class="btn btn-sm btn-pink w-75 add-to-cart-btn" data-product-id="' . $productId . '">Add to Bag</button>
                                <button class="heart-btn ms-2 btn btn-outline-danger" data-product-id="' . $productId . '"><i class="' . $heart_class . ' fa-heart"></i></button>
                            </div>
                        </div>
                    </div>';
            }
            ?>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            <nav>
                <ul class="pagination" id="pagination"></ul>
            </nav>
        </div>
    </div>
</section>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
        crossorigin="anonymous"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="vase.js"></script>
<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000, // animation duration (ms)
        once: true      // animate only once
    });
</script>

</body>

</html>

<?php
include 'footer.php';
?>
