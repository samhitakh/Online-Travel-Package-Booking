
<?php
require_once 'db_connect.php';

// Check customer login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Create CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get customer email
$userStmt = $conn->prepare("SELECT email FROM users WHERE id = :id");
$userStmt->execute([':id' => $user_id]);
$userEmail = $userStmt->fetchColumn();

// Link older bookings with no user_id to this account
if ($userEmail) {
    $updateStmt = $conn->prepare("
        UPDATE bookings
        SET user_id = :user_id
        WHERE user_id IS NULL
        AND LOWER(email) = LOWER(:email)
    ");

    $updateStmt->execute([
        ':user_id' => $user_id,
        ':email' => $userEmail
    ]);
}

// Handle customer cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['cancel_booking'])) {

    $booking_id = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT);

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die("Invalid request. Please go back and try again.");
    }

    if ($booking_id) {
        $cancelStmt = $conn->prepare("
            UPDATE bookings
            SET status = 'Cancelled'
            WHERE id = :id
            AND user_id = :user_id
            AND status IN ('Pending', 'Confirmed')
        ");

        $cancelStmt->execute([
            ':id' => $booking_id,
            ':user_id' => $user_id
        ]);

        if ($cancelStmt->rowCount() > 0) {
            header("Location: my_bookings.php?cancelled=1");
            exit;
        } else {
            header("Location: my_bookings.php?cancelled=0");
            exit;
        }
    }
}

// Fetch all customer bookings
$stmt = $conn->prepare("
    SELECT * FROM bookings
    WHERE user_id = :user_id
    ORDER BY booking_date DESC, id DESC
");

$stmt->execute([':user_id' => $user_id]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Bookings | Peach Trails</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- Navigation -->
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
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="packages.php">Packages</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="my_bookings.php">My Bookings</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>

            </ul>
        </div>

    </div>
</nav>


<!-- My Bookings -->
<div class="container py-5">

    <div class="text-center mb-5">
        <h1>My Bookings</h1>
        <p class="text-muted">
            Hello, <?= htmlspecialchars($_SESSION['user_name']) ?>!
            Manage and track your travel bookings here.
        </p>
    </div>

    <?php if (isset($_GET['cancelled'])): ?>

        <?php if ($_GET['cancelled'] === '1'): ?>
            <div class="alert alert-success">
                Your booking has been cancelled successfully.
            </div>
        <?php else: ?>
            <div class="alert alert-warning">
                This booking could not be cancelled. It may already be cancelled or unavailable.
            </div>
        <?php endif; ?>

    <?php endif; ?>


    <?php if (count($bookings) > 0): ?>

        <div class="row g-4">

            <?php foreach ($bookings as $booking): ?>

                <?php
                $status = $booking['status'] ?? 'Pending';

                $status_class = 'secondary';

                if ($status === 'Confirmed') {
                    $status_class = 'success';
                } elseif ($status === 'Pending') {
                    $status_class = 'warning';
                } elseif ($status === 'Rejected') {
                    $status_class = 'danger';
                }

                $payment_status = $booking['payment_status'] ?? 'Not Paid';

                $payment_class = ($payment_status === 'Paid')
                    ? 'success'
                    : 'warning';
                ?>

                <div class="col-lg-6">

                    <div class="card shadow-sm border-0 h-100">

                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between align-items-start mb-3">

                                <h5 class="card-title">
                                    <?= htmlspecialchars($booking['destination']) ?>
                                </h5>

                                <span class="badge text-bg-<?= $status_class ?>">
                                    <?= htmlspecialchars($status) ?>
                                </span>

                            </div>

                            <p>
                                <strong>Booking ID:</strong>
                                #<?= htmlspecialchars($booking['id']) ?>
                            </p>

                            <p>
                                <strong>Name:</strong>
                                <?= htmlspecialchars($booking['full_name']) ?>
                            </p>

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
                                <?= htmlspecialchars($booking['activities'] ?: 'None selected') ?>
                            </p>

                            <h5 class="mt-3">
                                Total: ₹<?= number_format((float)$booking['total_price'], 2) ?>
                            </h5>

                            <hr>

                            <p>
                                <strong>Payment Method:</strong>
                                <?= htmlspecialchars($booking['payment_method']) ?>
                            </p>

                            <p>
                                <strong>Payment Status:</strong>

                                <span class="badge text-bg-<?= $payment_class ?>">
                                    <?= htmlspecialchars($payment_status) ?>
                                </span>
                            </p>


                            <!-- Booking status message -->
                            <?php if ($status === 'Pending'): ?>

                                <div class="alert alert-warning">
                                    Your booking is waiting for admin approval.
                                </div>

                            <?php elseif ($status === 'Confirmed'): ?>

                                <div class="alert alert-success">
                                    Your booking has been confirmed! Get ready for your trip.
                                </div>

                            <?php elseif ($status === 'Rejected'): ?>

                                <div class="alert alert-danger">
                                    Your booking was not approved.
                                </div>

                            <?php elseif ($status === 'Cancelled'): ?>

                                <div class="alert alert-secondary">
                                    This booking has been cancelled.
                                </div>

                            <?php endif; ?>


                            <!-- Cancel Booking Button -->
                            <?php if (in_array($status, ['Pending', 'Confirmed'], true)): ?>

                                <form method="POST"
                                      action="my_bookings.php"
                                      onsubmit="return confirm('Are you sure you want to cancel this booking?');">

                                    <input type="hidden"
                                           name="booking_id"
                                           value="<?= (int)$booking['id'] ?>">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                                    <button type="submit"
                                            name="cancel_booking"
                                            value="1"
                                            class="btn btn-outline-danger w-100 mt-2">

                                        Cancel My Booking

                                    </button>

                                </form>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="text-center py-5">

            <div style="font-size: 55px;">✈️</div>

            <h4 class="mt-3">No Bookings Yet!</h4>

            <p class="text-muted">
                You haven't booked any trips with Peach Trails.
            </p>

            <a href="packages.php" class="btn btn-primary mt-2">
                Explore Packages
            </a>

        </div>

    <?php endif; ?>

</div>


<!-- Footer -->
<footer class="text-center py-4">
    <p class="mb-0">
        &copy; <?= date('Y') ?> Peach Trails. All Rights Reserved.
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
