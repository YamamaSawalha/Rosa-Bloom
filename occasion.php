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
    <title>Rosa Bloom Occasions</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="occasion.css" rel="stylesheet">
    <link href="style1.css" rel="stylesheet">
</head>
<body<?php if (isset($_SESSION['customer_id'])) echo ' class="logged-in"'; ?>>
<?php include 'navbar.php'; ?>

<!-- Poster - cards carousel -->
<section class="poster">
    <div class="carousel-container" aria-label="Hexagon Cards Carousel">
        <div class="hexagon front">
            <a href="#mothers-day-collection" class="content">
                <img src="Photos/mother1.jpg" alt="Mother's Day">
                <h4>Mother's Day</h4>
            </a>
        </div>
        <div class="hexagon back1">
            <a href="#graduation-collection" class="content">
                <img src="Photos/graduation1.jpg" alt="Graduation" />
                <h4>Graduation</h4>
            </a>
        </div>
        <div class="hexagon back2">
            <a href="#birthday-collection" class="content">
                <img src="Photos/birthday1.jpg" alt="Birthday" />
                <h4>Birthday</h4>
            </a>
        </div>
        <div class="hexagon back3">
            <a href="#wedding-collection" class="content">
                <img src="Photos/wedding1.jpg" alt="Wedding" />
                <h4>Wedding</h4>
            </a>
        </div>
        <div class="hexagon back4">
            <a href="#anniversary-collection" class="content">
                <img src="Photos/anniversery1.jpg" alt="Anniversary" />
                <h4>Anniversary</h4>
            </a>
        </div>
        <div class="hexagon back5">
            <a href="#get-well-soon-collection" class="content">
                <img src="Photos/get will soon1.jpg" alt="Get Well Soon" />
                <h4>Get Well Soon</h4>
            </a>
        </div>
    </div>
</section>

<?php
// 1. Get all distinct 'type' values from products with category 'occasion'
$typeQuery = "SELECT DISTINCT type FROM products WHERE category = 'occasion'";
$typeResult = mysqli_query($db, $typeQuery);

$types = [];
while ($row = mysqli_fetch_assoc($typeResult)) {
    $types[] = $row['type'];
}

foreach ($types as $type) {
    $safe_type = mysqli_real_escape_string($db, $type);
    $query = "SELECT * FROM products WHERE category = 'occasion' AND type = '$safe_type'";
    $result = mysqli_query($db, $query);

    // Create container id and section id (lowercase, dash-separated)
    $sectionId = strtolower(str_replace(' ', '-', $type)) . '-collection';
    $containerId = 'cards-' . strtolower(str_replace(' ', '-', $type));
    $paginationId = 'pagination-' . strtolower(str_replace(' ', '-', $type));

    echo '<div class="container my-5" id="' . $sectionId . '">';
    echo "<h2 class='text-center mb-4'>" . htmlspecialchars($type) . " Collection</h2>";
    echo "<div class='row' id='$containerId'>";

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
        <div class="col-md-4 card-item mb-4">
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

    echo "</div>"; // Close cards container

    echo "<nav class='mt-4'><ul class='pagination justify-content-center' id='$paginationId'></ul></nav>";
    echo "</div>"; // Close container
}
?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
        crossorigin="anonymous"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- jQuery (for SweetAlert2 fallback and possible use) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Swiper JS -->
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true
    });
</script>
<script>
    // Hexagon carousel logic
    const cards = Array.from(document.querySelectorAll(".hexagon"));
    const classes = ["front", "back1", "back2", "back3", "back4", "back5"];
    function rotateCarousel() {
        const lastClass = classes.pop();
        classes.unshift(lastClass);
        cards.forEach((card, index) => {
            card.className = "hexagon " + classes[index % classes.length];
        });
    }
    setInterval(rotateCarousel, 3000);
</script>
<script src="occasion.js" defer></script>
</body>
</html>
<?php
include 'footer.php';
?>
