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
    <title>Rosa Bloom Decoration</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="style1.css" rel="stylesheet">
    <link href="decoration.css" rel="stylesheet">
</head>
<body<?php if (isset($_SESSION['customer_id'])) echo ' class="logged-in"'; ?>>
<?php include 'navbar.php'; ?>

<!-- Decoration Services Posters -->
<section id="decoration-carousel" class="decoration-carousel mb-5" data-aos="fade-up">
    <div class="carousel-wrapper">
        <div id="decorationCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">

                <!-- Slide 1: Elegant Table Design with Slanted Photo -->
                <div class="carousel-item active">
                    <div class="row g-0 shadow-lg rounded-5 overflow-hidden slide-rounded">

                        <!-- Left Side: Text -->
                        <div class="col-md-5 d-flex flex-column justify-content-center p-5 bg-white position-relative z-2">
                            <div class="text-start">
                                <h2 class="mb-3 text-pink">Elegant Table Designs</h2>
                                <p class="mb-4">Transform your event with our beautifully themed table setups.</p>
                                <a href="#table-section" class="btn btn-pink">Explore Table Options</a>
                            </div>
                        </div>

                        <!-- Right Side: Slanted Image -->
                        <div class="col-md-7 p-0 position-relative">
                            <div class="slant-image h-100 w-100" style="background-image: url('Photos/table%20poster.jpg');"></div>
                        </div>

                    </div>
                </div>

                <!-- Slide 2: Setup -->
                <div class="carousel-item">
                    <div class="row g-0 shadow-lg rounded-5 overflow-hidden slide-rounded">
                        <!-- Left -->
                        <div class="col-md-5 d-flex flex-column justify-content-center p-5 bg-white position-relative z-2">
                            <div class="text-start">
                                <h2 class="mb-3 text-pink">Full Venue Setup</h2>
                                <p class="mb-4">Create unforgettable moments with our custom setups for every occasion.</p>
                                <a href="#setup-section" class="btn btn-pink">Explore Setup Options</a>
                            </div>
                        </div>
                        <!-- Right -->
                        <div class="col-md-7 p-0 position-relative">
                            <div class="slant-image h-100 w-100" style="background-image: url('Photos/setup%20poster.jpg');"></div>
                        </div>
                    </div>
                </div>

                <!-- Slide 3: Path -->
                <div class="carousel-item">
                    <div class="row g-0 shadow-lg rounded-5 overflow-hidden slide-rounded">
                        <!-- Left -->
                        <div class="col-md-5 d-flex flex-column justify-content-center p-5 bg-white position-relative z-2">
                            <div class="text-start">
                                <h2 class="mb-3 text-pink">Floral Walkways</h2>
                                <p class="mb-4">Guide your guests in style with our decorative paths and floral aisles.</p>
                                <a href="#path-section" class="btn btn-pink">Explore Path Options</a>
                            </div>
                        </div>
                        <!-- Right -->
                        <div class="col-md-7 p-0 position-relative">
                            <div class="slant-image h-100 w-100" style="background-image: url('Photos/path%20poster.jpg');"></div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#decorationCarousel" data-bs-slide="prev" data-bs-wrap="true">
                <span class="carousel-control-prev-icon"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#decorationCarousel" data-bs-slide="next" data-bs-wrap="true">
                <span class="carousel-control-next-icon"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>

<?php
// Get all distinct decoration types from the database
$typeQuery = "SELECT DISTINCT type FROM products WHERE category = 'decoration'";
$typeResult = mysqli_query($db, $typeQuery);

$types = [];
while ($row = mysqli_fetch_assoc($typeResult)) {
    $types[] = $row['type'];
}

foreach ($types as $type) {
    $safe_type = mysqli_real_escape_string($db, $type);
    $query = "SELECT * FROM products WHERE category = 'decoration' AND type = '$safe_type'";
    $result = mysqli_query($db, $query);

    // Create section ID based on type
    $sectionId = strtolower(str_replace(' ', '-', $type)) . '-section';

    echo '<section id="' . $sectionId . '" class="setup" data-aos="fade-up">';
    echo '<div class="section-title"><span>' . htmlspecialchars($type) . ' Decoration</span></div>';
    echo '<div class="container">';
    echo '<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">';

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
        <div class="col option-card-wrapper">
          <div class="card option-card h-100 shadow-sm">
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
        </div>';
    }

    echo '</div></div></section>';
}
?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
        crossorigin="anonymous"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000, // animation duration (ms)
        once: true      // animate only once
    });
</script>
<script src="decoration.js"></script>
</body>
</html>
<?php
include 'footer.php';
?>
