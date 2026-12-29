
<?php
require_once 'db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peach Trails | Travel Booking</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            🍑 Peach Trails
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="packages.php">Packages</a>
                </li>

                <?php if (isset($_SESSION['user_id'])): ?>

                    <?php if (($_SESSION['role'] ?? 'customer') === 'admin'): ?>

                        <!-- Admin Navigation -->
                        <li class="nav-item">
                            <a class="nav-link" href="admin.php">Admin Dashboard</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="manage_packages.php">Manage Packages</a>
                        </li>

                    <?php else: ?>

                        <!-- Customer Navigation -->
                        <li class="nav-item">
                            <a class="nav-link" href="my_bookings.php">My Bookings</a>
                        </li>

                    <?php endif; ?>

                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>

                <?php else: ?>

                    <!-- Guest Navigation -->
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>

                <?php endif; ?>

            </ul>

            <a href="booking.php" class="btn peach-btn ms-lg-3">
                Plan Your Trip
            </a>

        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6 hero-content">

                <span class="hero-tag">YOUR JOURNEY, YOUR STORY</span>

                <h1>
                    Discover the world,<br>
                    one <span>beautiful trip</span><br>
                    at a time.
                </h1>

                <p>
                    Explore amazing destinations, discover unforgettable
                    experiences and create memories that last a lifetime.
                    Your next adventure begins with Peach Trails.
                </p>

                <a href="packages.php" class="btn peach-btn btn-lg">
                    Explore Packages →
                </a>

                <a href="booking.php" class="btn btn-outline-dark btn-lg ms-2">
                    Book Your Trip
                </a>

            </div>

            <div class="col-lg-6 hero-image">
                <img
                    src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=1000"
                    alt="Beautiful mountain travel destination">
            </div>

        </div>
    </div>
</section>

<!-- Introduction -->
<section class="intro-section text-center">
    <div class="container">

        <span class="section-tag">TRAVEL WITH US</span>

        <h2>Make Every Journey Special</h2>

        <p class="section-description">
            From peaceful beaches to breathtaking mountains,
            find the perfect destination for your next holiday.
            We make planning your vacation simple and enjoyable.
        </p>

    </div>
</section>

<!-- Popular Destinations -->
<section class="destination-section">
    <div class="container">

        <div class="section-heading">

            <div>
                <span class="section-tag">EXPLORE INDIA</span>
                <h2>Popular Destinations</h2>
            </div>

            <a href="packages.php" class="view-link">
                View All Packages →
            </a>

        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-3">
                <div class="destination-card">
                    <img src="https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?w=600"
                         alt="Goa beach">

                    <div class="destination-info">
                        <h5>Goa</h5>
                        <p>Beaches & Relaxation</p>
                        <span>Starting at ₹6,999</span>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="destination-card">
                    <img src="https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?w=600"
                         alt="Manali mountains">

                    <div class="destination-info">
                        <h5>Manali</h5>
                        <p>Mountains & Adventure</p>
                        <span>Starting at ₹12,999</span>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="destination-card">
                    <img src="https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?w=600"
                         alt="Kerala backwaters">

                    <div class="destination-info">
                        <h5>Kerala</h5>
                        <p>Nature & Backwaters</p>
                        <span>Starting at ₹9,999</span>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="destination-card">
                    <img src="https://images.unsplash.com/photo-1599661046827-dacff0c0f09a?w=600"
                         alt="Rajasthan palace">

                    <div class="destination-info">
                        <h5>Rajasthan</h5>
                        <p>Culture & Heritage</p>
                        <span>Starting at ₹11,999</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="why-section">
    <div class="container text-center">

        <span class="section-tag">WHY PEACH TRAILS?</span>

        <h2>Your Travel, Made Easy</h2>

        <div class="row g-4 mt-3">

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">🌍</div>
                    <h5>Amazing Destinations</h5>
                    <p>Explore beautiful places and discover new experiences.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">💰</div>
                    <h5>Affordable Packages</h5>
                    <p>Find exciting holiday packages at reasonable prices.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">✈️</div>
                    <h5>Easy Booking</h5>
                    <p>Plan and book your favourite trip through a simple process.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-section text-center">
    <div class="container">

        <h2>Ready for Your Next Adventure?</h2>

        <p>Choose your destination and let the journey begin!</p>

        <a href="booking.php" class="btn peach-btn btn-lg">
            Book Your Trip Now
        </a>

    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container text-center">

        <h4>🍑 Peach Trails</h4>

        <p>Discover. Explore. Experience.</p>

        <p class="copyright">
            © 2026 Peach Trails. All Rights Reserved.
        </p>

    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>

</body>
</html>
