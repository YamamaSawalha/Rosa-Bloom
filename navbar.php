<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$username = $isLoggedIn ? $_SESSION['user_name'] : '';
?>
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Rosa Bloom</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
                aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Rosa Bloom</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body d-flex align-items-center">
                <!-- Navigation links -->
                <ul class="navbar-nav justify-content-center flex-grow-1 pe-3">
                    <li class="nav-item">
                        <a class="nav-link mx-lg-2 active" aria-current="page" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link mx-lg-2" href="index.php#services">Our Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link mx-lg-2" href="flower.php">Shop by Flower</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link mx-lg-2 dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                           aria-expanded="false">
                            Shop by Occasion
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="occasion.php#wedding-collection" target="_blank">Wedding</a></li>
                            <li><a class="dropdown-item" href="occasion.php#mothers-day-collection">Mother Day</a></li>
                            <li><a class="dropdown-item" href="occasion.php#birthday-collection">Birthday</a></li>
                            <li><a class="dropdown-item" href="occasion.php#get-well-soon-collection">Get Well Soon</a></li>
                            <li><a class="dropdown-item" href="occasion.php#graduation-collection">Graduation</a></li>
                            <li><a class="dropdown-item" href="occasion.php#anniversary-collection">Anniversary</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link mx-lg-2" href="decoration.php" target="_blank">Decoration</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link mx-lg-2" href="vase.php" target="_blank">Vases</a>
                    </li>
                </ul>
                <div class="d-flex ms-auto align-items-center gap-3">
                    <a href="buyBag.php" class="text-dark heart-hover-gradient"><i class="bi bi-bag-heart fs-5"></i></a>
                    <a href="favouritePage.php" class="text-dark heart-hover-gradient"><i class="bi bi-heart fs-5"></i></a>

                    <?php if (!$isLoggedIn): ?>
                        <!-- Not logged in: profile icon links to sign.php -->
                        <a href="sign.php" class="text-dark heart-hover-gradient" title="Sign In or Register">
                            <i class="bi bi-person-circle fs-5"></i>
                        </a>
                    <?php else: ?>
                        <!-- Logged in: profile icon with dropdown -->
                        <div class="dropdown">
                            <a class="text-dark heart-hover-gradient dropdown-toggle" href="#" id="profileDropdown"
                               role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle fs-5"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                                <li>
                                    <span class="dropdown-item-text">
                                        <i class="bi bi-person-fill me-2"></i>
                                        <?php echo htmlspecialchars($username); ?>
                                    </span>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="post" action="logout.php" style="margin:0;">
                                        <button type="submit" class="dropdown-item">
                                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</nav>
