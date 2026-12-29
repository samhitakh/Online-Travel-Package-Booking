
<?php
require_once 'db_connect.php';

// Only logged-in users can book packages
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch packages from database
$stmt = $conn->query("SELECT * FROM packages ORDER BY package_name ASC");
$packages = $stmt->fetchAll();

// Get selected package
$selected_package = $_GET['package'] ?? '';

// Check whether selected package exists
$packageExists = false;

foreach ($packages as $package) {
    if ($package['package_name'] === $selected_package) {
        $packageExists = true;
        break;
    }
}

if (!$packageExists) {
    $selected_package = '';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Book Your Trip | Peach Trails</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">

    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            🍑 Peach Trails
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="packages.php">Packages</a>
                </li>

                <?php if (($_SESSION['role'] ?? 'customer') === 'admin'): ?>

                    <!-- Admin Navigation -->
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php">
                            Admin Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="manage_packages.php">
                            Manage Packages
                        </a>
                    </li>

                <?php else: ?>

                    <!-- Customer Navigation -->
                    <li class="nav-item">
                        <a class="nav-link" href="my_bookings.php">
                            My Bookings
                        </a>
                    </li>

                <?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>

            </ul>

        </div>

    </div>

</nav>


<!-- Booking Form -->
<div class="container py-5">

    <div class="text-center mb-4">

        <h1>Book Your Dream Trip</h1>

        <p class="text-muted">
            Fill in your details and get ready for your next adventure!
        </p>

    </div>

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="form-container shadow-sm">

                <?php if (count($packages) > 0): ?>

                <form action="process_booking.php"
                      method="POST"
                      enctype="multipart/form-data">

                    <h4 class="mb-3">Traveller Details</h4>

                    <!-- Full Name -->
                    <div class="mb-3">

                        <label class="form-label">Full Name</label>

                        <input type="text"
                               name="full_name"
                               class="form-control"
                               value="<?= htmlspecialchars($_SESSION['user_name']) ?>"
                               required>

                    </div>

                    <!-- Email -->
                    <div class="mb-3">

                        <label class="form-label">Email Address</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="<?= htmlspecialchars($_SESSION['user_email']) ?>"
                               required>

                    </div>

                    <!-- Phone -->
                    <div class="mb-3">

                        <label class="form-label">Phone Number</label>

                        <input type="tel"
                               name="phone"
                               class="form-control"
                               pattern="[0-9]{10}"
                               maxlength="10"
                               placeholder="Enter 10-digit phone number"
                               required>

                    </div>

                    <!-- Gender -->
                    <div class="mb-4">

                        <label class="form-label">Gender</label>

                        <select name="gender" class="form-select" required>

                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                            <option value="Prefer not to say">Prefer not to say</option>

                        </select>

                    </div>

                    <hr>

                    <h4 class="mb-3">Travel Details</h4>

                    <!-- Destination -->
                    <div class="mb-3">

                        <label class="form-label">Select Destination</label>

                        <select name="destination"
                                class="form-select"
                                required>

                            <option value="">Choose a Package</option>

                            <?php foreach ($packages as $package): ?>

                                <option
                                    value="<?= htmlspecialchars($package['package_name']) ?>"
                                    <?= $selected_package === $package['package_name'] ? 'selected' : '' ?>>

                                    <?= htmlspecialchars($package['package_name']) ?>
                                    - <?= htmlspecialchars($package['duration'] ?? 'Duration not specified') ?>
                                    - ₹<?= number_format((float)$package['price']) ?> per person

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <!-- Travel Date -->
                    <div class="mb-3">

                        <label class="form-label">Travel Date</label>

                        <input type="date"
                               name="travel_date"
                               class="form-control"
                               min="<?= date('Y-m-d') ?>"
                               required>

                    </div>

                    <!-- Travellers -->
                    <div class="mb-3">

                        <label class="form-label">Number of Travellers</label>

                        <input type="number"
                               name="travellers"
                               class="form-control"
                               min="1"
                               max="20"
                               value="1"
                               required>

                    </div>

                    <!-- Accommodation -->
                    <div class="mb-4">

                        <label class="form-label">Accommodation Type</label>

                        <select name="accommodation" class="form-select" required>

                            <option value="">Select Accommodation</option>
                            <option value="Standard Hotel">Standard Hotel</option>
                            <option value="Deluxe Hotel">Deluxe Hotel</option>
                            <option value="Luxury Hotel">Luxury Hotel</option>

                        </select>

                    </div>

                    <hr>

                    <h4 class="mb-3">Choose Activities</h4>

                    <p class="text-muted">
                        Select one or more activities you would like to enjoy.
                    </p>

                    <div class="row mb-3">

                        <div class="col-md-6">

                            <div class="form-check mb-2">
                                <input type="checkbox"
                                       class="form-check-input"
                                       name="activities[]"
                                       value="Sightseeing"
                                       id="sightseeing">

                                <label class="form-check-label" for="sightseeing">
                                    Sightseeing
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input type="checkbox"
                                       class="form-check-input"
                                       name="activities[]"
                                       value="Adventure Sports"
                                       id="adventure">

                                <label class="form-check-label" for="adventure">
                                    Adventure Sports
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input type="checkbox"
                                       class="form-check-input"
                                       name="activities[]"
                                       value="Boating"
                                       id="boating">

                                <label class="form-check-label" for="boating">
                                    Boating
                                </label>
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-check mb-2">
                                <input type="checkbox"
                                       class="form-check-input"
                                       name="activities[]"
                                       value="Trekking"
                                       id="trekking">

                                <label class="form-check-label" for="trekking">
                                    Trekking
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input type="checkbox"
                                       class="form-check-input"
                                       name="activities[]"
                                       value="Beach Activities"
                                       id="beach">

                                <label class="form-check-label" for="beach">
                                    Beach Activities
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input type="checkbox"
                                       class="form-check-input"
                                       name="activities[]"
                                       value="Shopping"
                                       id="shopping">

                                <label class="form-check-label" for="shopping">
                                    Shopping
                                </label>
                            </div>

                        </div>

                    </div>

                    <!-- Special Requirements -->
                    <div class="mb-3">

                        <label class="form-label">
                            Special Requirements (Optional)
                        </label>

                        <textarea name="special_requirements"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Mention any special requests..."></textarea>

                    </div>

                    <hr>

                    <h4 class="mb-3">Identity Verification</h4>

                    <!-- Identity Document -->
                    <div class="mb-4">

                        <label class="form-label">
                            Upload Identity Document
                        </label>

                        <input type="file"
                               name="identity_proof"
                               class="form-control"
                               accept=".jpg,.jpeg,.png,.pdf"
                               required>

                        <small class="text-muted">
                            Accepted formats: JPG, JPEG, PNG and PDF.
                            Maximum size: 2 MB.
                        </small>

                    </div>

                    <!-- Payment Information -->
                    <div class="alert alert-info">

                        <strong>Payment Method:</strong>
                        Pay at Destination.

                        Payment will be collected after your booking is confirmed.

                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Submit Booking
                    </button>

                </form>

                <?php else: ?>

                    <div class="alert alert-warning text-center">
                        No travel packages are currently available.
                        Please check again later.
                    </div>

                    <a href="packages.php" class="btn btn-primary w-100">
                        View Packages
                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>


<!-- Footer -->
<footer class="text-center py-4">

    <p class="mb-0">
        &copy; <?= date('Y') ?> Peach Trails. All rights reserved.
    </p>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
