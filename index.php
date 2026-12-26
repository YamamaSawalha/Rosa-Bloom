<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rosa Bloom</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <link href="style1.css" rel="stylesheet">
</head>

<body>
<?php
include 'navbar.php';

// Display login success notification
if (isset($_SESSION['login_success'])) {
    $username = htmlspecialchars(isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'User');
    echo <<<HTML
    <div class="alert alert-success alert-dismissible fade show" 
         style="position: fixed; top: 20px; right: 20px; z-index: 9999;"
         id="login-success-alert">
        Welcome back, $username! You have successfully logged in.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <script>
    // Auto-dismiss after 5 seconds if not manually closed
    setTimeout(() => {
        const alert = document.getElementById('login-success-alert');
        if (alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 5000);
    </script>
HTML;
    unset($_SESSION['login_success']);
}
?>




  <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <!-- First slide: video -->
      <div class="carousel-item active">
        <div class="intro-video-container">
          <video autoplay muted loop class="w-100">
            <source src="intro2.mp4" type="video/mp4">
            Your browser does not support the video tag.
          </video>
          <div class="intro-content">
            <h1>Beautiful
              <span
                style="background: linear-gradient(to right, #f56eb3, #53b2e2); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Flowers</span>
            </h1>
            <h1>Unforgettable
              <span
                style="background: linear-gradient(to right, #f56eb3, #53b2e2); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Moments</span>
            </h1>
            <p>Every beautiful flower holds a beautiful memory. You can pick the flower you love, choose the bouquet you
              like, book the flower decoration for your occasion and gift with a card!</p>
            <button>Shop now</button>
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>



  <!-- about us section -->
  <section data-aos="fade-up">
    <div class="space">
    </div>
    <div class="section-title" id="services">
      <span>Our Services</span>
    </div>
    <div class="space">
    </div>
     <div class="space">
    </div>
    <div class="container text-center">
      <div class="row">
        <div class="col">
          <div class="benefit-icon">
            <img src="Photos/cardw.jpg" width="180" alt="Card" class="Photo">
          </div>
          <h6 class="fw-bold "><br><br>Card to notify your feeling!</h6>
          <p class="text-muted small">We provide the card service with whatever you shop with your choosen words.</p>

        </div>
        <div class="col">
          <div class="benefit-icon">
            <img src="Photos/vas.jpg" width="180" alt="Heart" class="Photo">
          </div>
          <h6 class="fw-bold "><br><br>Your chosen vase!</h6>
          <p class="text-muted small">You can pick already worked vases. Also, you can make yours.</p>
        </div>
        <div class="col">
          <div class="benefit-icon">
            <img src="Photos/dec.jpg" width="180" alt="Health" class="Photo">
          </div>
          <h6 class="fw-bold "><br><br>Style your event decoration!</h6>
          <p class="text-muted small">For any occasion event, you can pick the flower decoration fits you.</p>
        </div>
        <div class="col">
          <div class="benefit-icon">
            <img src="Photos/bouquet.jpg" width="180" alt="Health" class="Photo">
          </div>
          <h6 class="fw-bold "><br><br>Collection of bouquets!</h6>
          <p class="text-muted small">We offer always-updated bouquets fit all in your mind.</p>
        </div>
      </div>
    </div>
  </section>
  <!-- end of about us -->

  <!-- Posters for main page sections -->
  
  <!-- Posters End -->

  <!-- shop flower -->
  <section class="make-smile-section "data-aos="fade-up">
     <!-- Section Title -->
<div class="section-title">
      <span>Flowers Collection</span>
    </div>
    <div class="container">

 <!-- See All Button -->
      <div class="text-end mt-3">
        <a href="flower.php" class="btn btn-outline-primary">See All Flowers</a>
      </div>
      <!-- Slider -->
      <div class="flower-slider position-relative">
        <div class="row flex-nowrap overflow-auto slider-track">
          <!-- Slide 1 -->
          <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
            <div class="card h-100 text-center border-0 shadow-sm">
              <img src="Photos/burgendy peony.jpg" class="card-img-top" alt="Burgendy Peony">
              <div class="card-body">
                <h6 class="card-title">Burgendy Peony</h6>
              </div>
            </div>
          </div>

          <!-- Slide 2 -->
          <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
            <div class="card h-100 text-center border-0 shadow-sm">
              <img src="Photos/sunflower.jpg" class="card-img-top" alt="Sun flower">
              <div class="card-body">
                <h6 class="card-title">Sun Flower</h6>
              </div>
            </div>
          </div>

          <!-- Slide 3 -->
          <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
            <div class="card h-100 text-center border-0 shadow-sm">
              <img src="Photos/lavender.jpg" class="card-img-top" alt="lavender">
              <div class="card-body">
                <h6 class="card-title">Lavender</h6>
              </div>
            </div>
          </div>

          <!-- Slide 4 -->
          <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
            <div class="card h-100 text-center border-0 shadow-sm">
              <img src="Photos/pink tulip.jpg" class="card-img-top" alt="pink tulip">
              <div class="card-body">
                <h6 class="card-title">Pink Tulip</h6>
              </div>
            </div>
          </div>

          <!-- Slide 5 -->
          <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
            <div class="card h-100 text-center border-0 shadow-sm">
              <img src="Photos/wight calla lily.jpg" class="card-img-top" alt="whihte calla lily">
              <div class="card-body">
                <h6 class="card-title">White Calla Lily</h6>
              </div>
            </div>
          </div>

          <!-- Slide 6 -->
          <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
            <div class="card h-100 text-center border-0 shadow-sm">
              <img src="Photos/wightpurple orchid.jpg" class="card-img-top" alt="White with purple orchid">
              <div class="card-body">
                <h6 class="card-title">White and Purple Orchid</h6>
              </div>
            </div>
          </div>

        </div>

        <!-- Slider Arrows -->
        <button class="btn btn-slider left" onclick="scrollSlider(-1)"><i class="bi bi-chevron-left"></i></button>
        <button class="btn btn-slider right" onclick="scrollSlider(1)"><i class="bi bi-chevron-right"></i></button>
      </div>

    </div>
  </section>
  <!-- End of shop flower -->
 
<!-- Occasion Section -->
<section class="make-smile-section"data-aos="fade-up">
  <!-- Section Title -->
  <div class="section-title">
    <span>Occasions Collection</span>
  </div>

  <div class="container">
    <!-- See All Button -->
    <div class="text-end mt-3">
      <a href="occasion.php" class="btn btn-outline-primary"> See All Occasions Collection</a>
    </div>

    <!-- Slider -->
    <div class="flower-slider position-relative">
      <div class="row flex-nowrap overflow-auto slider-track" id="occasion-slider">
        <!-- Occasion 1 -->
        <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
          <div class="card h-100 text-center border-0 shadow-sm">
            <img src="Photos/mother1.jpg" class="card-img-top" alt="mother day">
            <div class="card-body">
              <h6 class="card-title">Mother Day</h6>
            </div>
          </div>
        </div>

        <!-- Occasion 2 -->
        <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
          <div class="card h-100 text-center border-0 shadow-sm">
            <img src="Photos/graduation1.jpg" class="card-img-top" alt="Graduation Flowers">
            <div class="card-body">
              <h6 class="card-title">Graduation</h6>
            </div>
          </div>
        </div>

        <!-- Occasion 3 -->
        <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
          <div class="card h-100 text-center border-0 shadow-sm">
            <img src="Photos/wedding1.jpg" class="card-img-top" alt="Wedding Flowers">
            <div class="card-body">
              <h6 class="card-title">Wedding</h6>
            </div>
          </div>
        </div>

 <!-- Occasion 5 -->
        <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
          <div class="card h-100 text-center border-0 shadow-sm">
            <img src="Photos/get will soon1.jpg" class="card-img-top" alt="Get Well Flowers">
            <div class="card-body">
              <h6 class="card-title">Get Well Soon</h6>
            </div>
          </div>
        </div>

        <!-- Occasion 4 -->
        <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
          <div class="card h-100 text-center border-0 shadow-sm">
            <img src="Photos/birthday1.jpg" class="card-img-top" alt="Birthday Flowers">
            <div class="card-body">
              <h6 class="card-title">Birthday</h6>
            </div>
          </div>
        </div>

        <!-- Occasion 6 -->
        <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
          <div class="card h-100 text-center border-0 shadow-sm">
            <img src="Photos/anniversery1.jpg" class="card-img-top" alt="anniversary Flowers">
            <div class="card-body">
              <h6 class="card-title">Anniversary</h6>
            </div>
          </div>
        </div>
      </div>

      <!-- Slider Arrows -->
      <button class="btn btn-slider left" onclick="scrollSliderById('occasion-slider', -1)"><i class="bi bi-chevron-left"></i></button>
      <button class="btn btn-slider right" onclick="scrollSliderById('occasion-slider', 1)"><i class="bi bi-chevron-right"></i></button>
    </div>
  </div>
</section>
  <!-- End of shop as occasion-->

 <!-- Poster Discount Section -->
 <section class="poster-section py-5" data-aos="fade-up">
        <div class="container">
            <div class="row g-0 rounded-4 overflow-hidden shadow-lg">
                <!-- Left Content Column -->
                <div class="col-lg-6 p-5 d-flex flex-column justify-content-center" style="background-color: #f7e0e7;">
                    <div class="p-3">
                        <h4 class="display-5 fw-bold mb-4" style="color: #d63384;"> 20% OFF!</h4>
                        <p class="lead mb-4" style="color: #000000;">
                            <span class="fw-bold" style="color: #d63384;"></span> 
                            Get 20% Discount versus photographing your order as feedback, Take your photo and contact us!
                        </p>
                        <div class="d-flex gap-3 justify-content-center">
                          <a href="#footer"><button class="btnposter" >Contact</button></a>  
                        </div>
                    </div>
                </div>

                <!-- Right Image Column -->
                <div class="col-lg-6">
                    <img src="Photos/discount.jpg" 
                        class="img-fluid h-100 w-100" 
                        style="object-fit: cover;">
                </div>
            </div>
        </div>
    </section>
    <!-- End of Poster Section -->

    <!-- Decoration Section -->
<section class="make-smile-section py-5"data-aos="fade-up">
  <!-- Section Title -->
  <div class="section-title">
    <span>Flower Decoration</span>
  </div>
  <div class="container">
    <!-- Slider -->
    <div class="flower-slider position-relative">
      <div class="row justify-content-center">
        <!-- Slide 1 -->
        <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
           <a href="decoration.php#table-section" target="_blank" class="text-decoration-none text-dark">
          <div class="card h-100 text-center border-0 shadow-sm">
            <img src="Photos/tabledeco.jpg" class="card-img-top" alt="Table Decor">
            <div class="card-body">
              <h6 class="card-title">Table Decoration</h6>
            </div>
          </div>
          </a>
        </div>

        <!-- Slide 2 -->
        <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
           <a href="decoration.php#setup-section" target="_blank" class="text-decoration-none text-dark">
          <div class="card h-100 text-center border-0 shadow-sm">
            <img src="Photos/setup2.jpg" class="card-img-top" alt="Flower Decor">
            <div class="card-body">
              <h6 class="card-title">Flower Setup</h6>
            </div>
          </div>
           </a>
        </div>

        <!-- Slide 3 -->
        <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
           <a href="decoration.php#path-section" target="_blank" class="text-decoration-none text-dark">
          <div class="card h-100 text-center border-0 shadow-sm">
            <img src="Photos/path1.jpg" class="card-img-top" alt="Path Decor">
            <div class="card-body">
              <h6 class="card-title">Path Decoration</h6>
            </div>
          </div>
           </a>
        </div>

    </div>
  </div>
 </section>
</section>

  <!-- End of Decoration Section -->

<!-- Vases Collection Section -->
<section class="make-smile-section py-5"data-aos="fade-up">
  <!-- Section Title -->
  <div class="section-title">
    <span>Vases Collection</span>
  </div>

  <div class="container">
    <!-- See All Button -->
    <div class="text-end mt-3">
      <a href="vase.php" class="btn btn-outline-primary">See All Vases</a>
    </div>

    <!-- Slider -->
    <div class="flower-slider vase-slider position-relative">
      <div class="row flex-nowrap overflow-auto slider-track">
        
        <!-- Vase 1 -->
        <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
          <div class="card h-100 text-center border-0 shadow-sm">
            <img src="Photos/vase2.jpg" class="card-img-top" alt="Modern Glass Vase">
            <div class="card-body">
              <h6 class="card-title">Modern Glass Vase</h6>
            </div>
          </div>
        </div>

        <!-- Vase 2 -->
        <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
          <div class="card h-100 text-center border-0 shadow-sm">
            <img src="Photos/vase3.jpg" class="card-img-top" alt="Ceramic White Vase">
            <div class="card-body">
              <h6 class="card-title">Ceramic White Tall Vase</h6>
            </div>
          </div>
        </div>

        <!-- Vase 3 -->
        <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
          <div class="card h-100 text-center border-0 shadow-sm">
            <img src="Photos/vase5.jpg" class="card-img-top" alt="Bouquet Vase">
            <div class="card-body">
              <h6 class="card-title">Bouquet Vase</h6>
            </div>
          </div>
        </div>

<!-- Vase 4 -->
        <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
          <div class="card h-100 text-center border-0 shadow-sm">
            <img src="Photos/vase7.jpg" class="card-img-top" alt="Bag Vase">
            <div class="card-body">
              <h6 class="card-title">Bag Vase</h6>
            </div>
          </div>
        </div>
<!-- Vase 5 -->
        <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
          <div class="card h-100 text-center border-0 shadow-sm">
            <img src="Photos/vase8.jpg" class="card-img-top" alt="Book Vase">
            <div class="card-body">
              <h6 class="card-title">Book Vase</h6>
            </div>
          </div>
        </div>
<!-- Vase 6 -->
        <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4 flower-card">
          <div class="card h-100 text-center border-0 shadow-sm">
            <img src="Photos/vase4.jpg" class="card-img-top" alt="Pink Vase">
            <div class="card-body">
              <h6 class="card-title">Pink Vase</h6>
            </div>
          </div>
        </div>

      </div>

      <!-- Optional Arrows (if using JS) -->
      <button class="btn btn-slider left" onclick="scrollVaseSlider(-1)">
        <i class="bi bi-chevron-left"></i>
      </button>
      <button class="btn btn-slider right" onclick="scrollVaseSlider(1)">
        <i class="bi bi-chevron-right"></i>
      </button>
    </div>
  </div>
</section>

<!-- Feedback -->
<section class="feedback-display-section py-5"data-aos="fade-up">
  <div class="container">
    <div class="section-title text-center mb-4">
      <span>Voices in Bloom</span>
    </div>

    <div class="row">
      <!-- Feedback Card 1 -->
      <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="card h-100 p-3 shadow-sm border-0 rounded-4">
          <div class="d-flex align-items-center mb-2">
            <div class="bg-pink text-white rounded-circle d-flex justify-content-center align-items-center"
              style="width: 40px; height: 40px;">
              <strong>J</strong>
            </div>
            <div class="ms-3">
              <h6 class="mb-0">Jana T.</h6>
              <small class="text-muted">🌸 May 2025</small>
            </div>
          </div>
          <p class="mb-2">The bouquet was absolutely stunning! It made my friend's day so special. Will definitely order again!</p>
          <div class="text-warning">★★★★☆</div>
        </div>
      </div>

      <!-- Feedback Card 2 -->
      <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="card h-100 p-3 shadow-sm border-0 rounded-4">
          <div class="d-flex align-items-center mb-2">
            <div class="bg-pink text-white rounded-circle d-flex justify-content-center align-items-center"
              style="width: 40px; height: 40px;">
              <strong>M</strong>
            </div>
            <div class="ms-3">
              <h6 class="mb-0">Maya H.</h6>
              <small class="text-muted">💐 April 2025</small>
            </div>
          </div>
          <p class="mb-2">Fast delivery, fresh flowers, and gorgeous arrangements. Loved the experience!</p>
          <div class="text-warning">★★★★★</div>
        </div>
      </div>

      <!-- Feedback Card 3 -->
      <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="card h-100 p-3 shadow-sm border-0 rounded-4">
          <div class="d-flex align-items-center mb-2">
            <div class="bg-pink text-white rounded-circle d-flex justify-content-center align-items-center"
              style="width: 40px; height: 40px;">
              <strong>L</strong>
            </div>
            <div class="ms-3">
              <h6 class="mb-0">Layla M.</h6>
              <small class="text-muted">🌷 April 2025</small>
            </div>
          </div>
          <p class="mb-2">Such a creative bouquet! The mix of colors was perfect for our anniversary dinner. Highly recommend!</p>
          <div class="text-warning">★★★★★</div>
        </div>
      </div>

      <!-- Feedback Card 4 -->
      <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="card h-100 p-3 shadow-sm border-0 rounded-4">
          <div class="d-flex align-items-center mb-2">
            <div class="bg-pink text-white rounded-circle d-flex justify-content-center align-items-center"
              style="width: 40px; height: 40px;">
              <strong>K</strong>
            </div>
            <div class="ms-3">
              <h6 class="mb-0">Khaled R.</h6>
              <small class="text-muted">🌹 March 2025</small>
            </div>
          </div>
          <p class="mb-2">Beautiful arrangement and fast delivery! The flowers looked fresh and smelled amazing.</p>
          <div class="text-warning">★★★★☆</div>
        </div>
      </div>

      
      

    </div>
  </div>
</section>


<!-- Footer -->
 <footer class="footer bg-light text-dark pt-5 pb-4" id="footer">
  <div class="container text-center text-md-start">
    <div class="row">

      <!-- Company Info -->
      <div class="col-md-4 col-lg-4 col-xl-3 mx-auto mb-4">
        <h6 class="text-uppercase fw-bold gradient-text">Rosa Bloom</h6>
        <hr class="mb-4 mt-0 d-inline-block mx-auto" style="width: 60px; background-color: #f56eb3; height: 2px"/>
        <p>
          Beautiful flowers make beautiful memories. We craft elegant bouquets for all occasions.
        </p>
      </div>

      <!-- Quick Links -->
      <div class="col-md-3 col-lg-3 col-xl-2 mx-auto mb-4">
        <h6 class="text-uppercase fw-bold">Quick Links</h6>
        <hr class="mb-4 mt-0 d-inline-block mx-auto" style="width: 60px; background-color: #f56eb3; height: 2px"/>
        <p><a href="index.php" class="text-dark text-decoration-none">Home</a></p>
        <p><a href="flower.php" class="text-dark text-decoration-none">Flowers</a></p>
        <p><a href="decoration.php" class="text-dark text-decoration-none">Decorations</a></p>
        <p><a href="vase.php" class="text-dark text-decoration-none">Vases</a></p>
      </div>

      <!-- Contact -->
      <div class="col-md-4 col-lg-4 col-xl-3 mx-auto mb-md-0 mb-4">
        <h6 class="text-uppercase fw-bold">Contact</h6>
        <hr class="mb-4 mt-0 d-inline-block mx-auto" style="width: 60px; background-color: #f56eb3; height: 2px"/>
        <p><i class="bi bi-geo-alt-fill me-2"></i>Nablus, Palestine</p>
        <p><i class="bi bi-envelope-fill me-2"></i> hello@example.com</p>
        <p><i class="bi bi-phone-fill me-2"></i> Demo</p>
      </div>

    </div>
  </div>

  <!-- Bottom Bar -->
  <div class="text-center p-3 mt-4" style="background-color: rgba(0, 0, 0, 0.05)">
    © 2025 Rosa Bloom. All rights reserved.
  </div>
</footer>
<!-- End of footer-->

  <!-- Bootstrap JS -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
    crossorigin="anonymous"></script>
  <script>
  function scrollSliderById(id, direction) {
    const track = document.getElementById(id);
    if (track) {
      track.scrollBy({
        left: direction * 300,
        behavior: 'smooth'
      });
    }
  }
</script>
  <script>
    function scrollSlider(direction) {
      const slider = document.querySelector('.slider-track');
      const scrollAmount = 300;
      slider.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
    }
  </script>
<script>
  function scrollVaseSlider(direction) {
    const track = document.querySelector('.vase-slider .slider-track');
    const scrollAmount = 300;
    track.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
  }
</script>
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