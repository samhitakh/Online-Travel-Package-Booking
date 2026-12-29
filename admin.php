
<?php
require_once 'db_connect.php';

// Only admins can access this page
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

// Create CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = "";

// Handle admin actions
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die("Invalid request.");
    }

    $booking_id = filter_var(
        $_POST['booking_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $action = $_POST['action'] ?? '';

    if (!$booking_id) {
        $message = "Invalid booking ID.";
    } else {

        try {

            if ($action === 'Confirm') {

                $stmt = $conn->prepare(
                    "UPDATE bookings SET status = 'Confirmed'
                     WHERE id = :id AND status = 'Pending'"
                );

                $stmt->execute([':id' => $booking_id]);
                $message = "Booking confirmed successfully.";

            } elseif ($action === 'Reject') {

                $stmt = $conn->prepare(
                    "UPDATE bookings SET status = 'Rejected'
                     WHERE id = :id AND status = 'Pending'"
                );

                $stmt->execute([':id' => $booking_id]);
                $message = "Booking rejected.";

            } elseif ($action === 'Cancel') {

                $stmt = $conn->prepare(
                    "UPDATE bookings SET status = 'Cancelled'
                     WHERE id = :id AND status = 'Confirmed'"
                );

                $stmt->execute([':id' => $booking_id]);
                $message = "Booking cancelled.";

            } elseif ($action === 'Mark Paid') {

                $stmt = $conn->prepare(
                    "UPDATE bookings SET payment_status = 'Paid'
                     WHERE id = :id AND status = 'Confirmed'"
                );

                $stmt->execute([':id' => $booking_id]);
                $message = "Payment status updated successfully.";

            } else {
                $message = "Invalid action.";
            }

        } catch (PDOException $e) {
            $message = "Unable to update booking. Please try again.";
        }
    }
}

// Fetch all bookings
$stmt = $conn->query(
    "SELECT * FROM bookings ORDER BY booking_date DESC"
);

$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Dashboard statistics
$total_bookings = count($bookings);
$pending = 0;
$confirmed = 0;
$rejected = 0;
$cancelled = 0;

foreach ($bookings as $booking) {

    if ($booking['status'] === 'Pending') {
        $pending++;
    } elseif ($booking['status'] === 'Confirmed') {
        $confirmed++;
    } elseif ($booking['status'] === 'Rejected') {
        $rejected++;
    } elseif ($booking['status'] === 'Cancelled') {
        $cancelled++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | Peach Trails</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
</head>

<body>


<!-- Navigation -->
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
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="packages.php">Packages</a>
                </li>


                <li class="nav-item">
                    <a class="nav-link active" href="admin.php">
                        Admin Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="manage_packages.php">
                        Manage Packages
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>

            </ul>

        </div>
    </div>
</nav>


<!-- Dashboard -->
<div class="container py-5">

    <div class="mb-4">
        <span class="section-tag">ADMIN PANEL</span>

        <h1>Admin Dashboard</h1>

        <p class="text-muted">
            Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!
            Manage customer bookings and payments here.
        </p>
    </div>

    <?php if ($message !== ''): ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <!-- Statistics -->
    <div class="row g-3 mb-5">

        <div class="col-6 col-lg-3">
            <div class="card shadow-sm border-0 p-3 text-center">
                <h3><?= $total_bookings ?></h3>
                <p class="mb-0">Total Bookings</p>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card shadow-sm border-0 p-3 text-center">
                <h3><?= $pending ?></h3>
                <p class="mb-0">Pending</p>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card shadow-sm border-0 p-3 text-center">
                <h3><?= $confirmed ?></h3>
                <p class="mb-0">Confirmed</p>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card shadow-sm border-0 p-3 text-center">
                <h3><?= $rejected + $cancelled ?></h3>
                <p class="mb-0">Rejected / Cancelled</p>
            </div>
        </div>

    </div>

    <!-- Booking Management -->
    <h3 class="mb-4">Customer Bookings</h3>

    <?php if (count($bookings) > 0): ?>

        <div class="row g-4">

            <?php foreach ($bookings as $booking): ?>

                <div class="col-12">

                    <div class="card shadow-sm border-0">

                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between flex-wrap gap-2">

                                <h5>
                                    Booking #<?= htmlspecialchars($booking['id']) ?>
                                    - <?= htmlspecialchars($booking['destination']) ?>
                                </h5>

                                <span class="badge text-bg-<?=
                                    $booking['status'] === 'Confirmed' ? 'success' :
                                    ($booking['status'] === 'Pending' ? 'warning' :
                                    ($booking['status'] === 'Rejected' ? 'danger' : 'secondary'))
                                ?>">
                                    <?= htmlspecialchars($booking['status']) ?>
                                </span>

                            </div>

                            <hr>

                            <div class="row">

                                <div class="col-md-6">

                                    <p>
                                        <strong>Customer:</strong>
                                        <?= htmlspecialchars($booking['full_name']) ?>
                                    </p>

                                    <p>
                                        <strong>Email:</strong>
                                        <?= htmlspecialchars($booking['email']) ?>
                                    </p>

                                    <p>
                                        <strong>Phone:</strong>
                                        <?= htmlspecialchars($booking['phone']) ?>
                                    </p>

                                    <p>
                                        <strong>Gender:</strong>
                                        <?= htmlspecialchars($booking['gender']) ?>
                                    </p>

                                </div>

                                <div class="col-md-6">

                                    <p>
                                        <strong>Travel Date:</strong>
                                        <?= htmlspecialchars($booking['travel_date']) ?>
                                    </p>

                                    <p>
                                        <strong>Travellers:</strong>
                                        <?= htmlspecialchars($booking['travellers']) ?>
                                    </p>

                                    <p>
                                        <strong>Accommodation:</strong>
                                        <?= htmlspecialchars($booking['accommodation']) ?>
                                    </p>

                                    <p>
                                        <strong>Activities:</strong>
                                        <?= htmlspecialchars($booking['activities'] ?: 'None') ?>
                                    </p>

                                </div>

                            </div>

                            <p>
                                <strong>Special Requirements:</strong>
                                <?= htmlspecialchars($booking['special_requirements'] ?: 'None') ?>
                            </p>

                            <h5 class="mt-3">
                                Total Price: ₹<?= number_format((float)$booking['total_price'], 2) ?>
                            </h5>

                            <p>
                                <strong>Payment Method:</strong>
                                <?= htmlspecialchars($booking['payment_method']) ?>
                            </p>

                            <p>
                                <strong>Payment Status:</strong>

                                <span class="badge text-bg-<?=
                                    $booking['payment_status'] === 'Paid' ? 'success' : 'warning'
                                ?>">
                                    <?= htmlspecialchars($booking['payment_status']) ?>
                                </span>
                            </p>

                            <hr>

                            <!-- Admin Actions -->
                            <form method="POST" action="admin.php"
                                  class="d-flex flex-wrap gap-2">

                                <input type="hidden" name="csrf_token"
                                       value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                                <input type="hidden" name="booking_id"
                                       value="<?= htmlspecialchars($booking['id']) ?>">

                                <?php if ($booking['status'] === 'Pending'): ?>

                                    <button type="submit"
                                            name="action"
                                            value="Confirm"
                                            class="btn btn-success">
                                        Confirm Booking
                                    </button>

                                    <button type="submit"
                                            name="action"
                                            value="Reject"
                                            class="btn btn-danger">
                                        Reject Booking
                                    </button>

                                <?php elseif ($booking['status'] === 'Confirmed'): ?>

                                    <?php if ($booking['payment_status'] !== 'Paid'): ?>

                                        <button type="submit"
                                                name="action"
                                                value="Mark Paid"
                                                class="btn btn-success">
                                            Mark Payment as Paid
                                        </button>

                                    <?php endif; ?>

                                    <button type="submit"
                                            name="action"
                                            value="Cancel"
                                            class="btn btn-outline-danger">
                                        Cancel Booking
                                    </button>

                                <?php endif; ?>

                            </form>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="alert alert-info">
            No customer bookings are available yet.
        </div>

    <?php endif; ?>

</div>

<footer class="text-center py-4">
    <p class="mb-0">
        &copy; <?= date('Y') ?> Peach Trails. All Rights Reserved.
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
