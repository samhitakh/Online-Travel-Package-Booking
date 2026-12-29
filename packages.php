
<?php
require_once 'db_connect.php';

// Fetch packages from database
$stmt = $conn->query("SELECT * FROM packages ORDER BY id DESC");
$packages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Travel Packages | Peach Trails</title>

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
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="packages.php">Packages</a>
                </li>

                <?php if (isset($_SESSION['user_id'])): ?>

    <?php if (($_SESSION['role'] ?? 'customer') === 'admin'): ?>

        <li class="nav-item">
            <a class="nav-link" href="admin.php">Admin Dashboard</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="manage_packages.php">Manage Packages</a>
        </li>

    <?php else: ?>

        <li class="nav-item">
            <a class="nav-link" href="my_bookings.php">My Bookings</a>
        </li>

    <?php endif; ?>

    <li class="nav-item">
        <a class="nav-link" href="logout.php">Logout</a>
    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>

                <?php endif; ?>

            </ul>

        </div>

    </div>

</nav>


<!-- Page Heading -->
<section class="container py-5">

    <div class="text-center mb-5">

        <h1 class="fw-bold">Explore Our Travel Packages</h1>

        <p class="text-muted">
            Discover beautiful destinations and plan your next adventure with Peach Trails.
        </p>

    </div>


    <!-- Package Cards -->
    <div class="row g-4">

        <?php if (count($packages) > 0): ?>

            <?php foreach ($packages as $package): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card h-100 shadow-sm border-0">

                        <?php if (!empty($package['image'])): ?>

                            <img
                                src="<?= htmlspecialchars($package['image']) ?>"
                                class="card-img-top"
                                alt="<?= htmlspecialchars($package['package_name']) ?>"
                                style="height: 220px; object-fit: cover;"
                            >

                        <?php else: ?>

                            <div class="bg-light d-flex align-items-center justify-content-center"
                                 style="height: 220px;">
                                <span class="text-muted">No image available</span>
                            </div>

                        <?php endif; ?>


                        <div class="card-body d-flex flex-column">

                            <h5 class="card-title fw-bold">
                                <?= htmlspecialchars($package['package_name']) ?>
                            </h5>

                            <p class="card-text text-muted">
                                <?= htmlspecialchars($package['description']) ?>
                            </p>

                            <p class="mb-2">
                                <strong>Duration:</strong>
                                <?= htmlspecialchars($package['duration'] ?? 'Not specified') ?>
                            </p>

                            <h5 class="fw-bold mt-2">
                                ₹<?= number_format((float)$package['price'], 2) ?>
                                <small class="text-muted fs-6">/ person</small>
                            </h5>

                            <a href="booking.php"
                               class="btn peach-btn mt-auto">
                                Book Now
                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12 text-center">

                <div class="alert alert-info">
                    No travel packages are currently available.
                </div>

            </div>

        <?php endif; ?>

    </div>

</section>


<!-- Footer -->
<footer class="text-center py-4">

    <p class="mb-0">
        &copy; <?= date('Y') ?> Peach Trails. All Rights Reserved.
    </p>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
