
<?php
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$booking_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$booking_id) {
    die("Invalid booking ID.");
}

// Fetch only the logged-in user's booking
$stmt = $conn->prepare(
    "SELECT * FROM bookings WHERE id = :id AND user_id = :user_id"
);

$stmt->execute([
    ':id' => $booking_id,
    ':user_id' => $_SESSION['user_id']
]);

$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    die("Booking not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Booking Confirmation | Peach Trails</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav class="navbar navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            🍑 Peach Trails
        </a>

        <a href="logout.php" class="btn btn-outline-dark">
            Logout
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="form-container shadow-sm text-center">

                <div class="mb-3" style="font-size: 55px;">
                    🎉
                </div>

                <h2 class="mb-2">Booking Submitted!</h2>

                <p class="text-muted">
                    Thank you for choosing Peach Trails.
                    Your booking has been submitted successfully.
                </p>

                <div class="alert alert-warning mt-4">
                    <strong>Booking Status:</strong>
                    <?= htmlspecialchars($booking['status']) ?>

                    <br>

                    Your booking is awaiting admin approval.
                </div>

                <hr>

                <h4 class="mb-4">Booking Details</h4>

                <div class="text-start">

                    <p>
                        <strong>Booking ID:</strong>
                        #<?= htmlspecialchars($booking['id']) ?>
                    </p>

                    <p>
                        <strong>Customer Name:</strong>
                        <?= htmlspecialchars($booking['full_name']) ?>
                    </p>

                    <p>
                        <strong>Destination:</strong>
                        <?= htmlspecialchars($booking['destination']) ?>
                    </p>

                    <p>
                        <strong>Travel Date:</strong>
                        <?= htmlspecialchars($booking['travel_date']) ?>
                    </p>

                    <p>
                        <strong>Number of Travellers:</strong>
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

                    <p>
                        <strong>Total Price:</strong>
                        ₹<?= number_format((float)$booking['total_price'], 2) ?>
                    </p>

                    <p>
                        <strong>Payment Method:</strong>
                        <?= htmlspecialchars($booking['payment_method']) ?>
                    </p>

                    <p>
                        <strong>Payment Status:</strong>
                        <?= htmlspecialchars($booking['payment_status']) ?>
                    </p>

                </div>

                <hr>

                <p class="text-muted">
                    Payment will be collected at the destination
                    after your booking is confirmed.
                </p>

                <div class="d-grid gap-2 mt-4">

                    <a href="my_bookings.php" class="btn btn-primary">
                        View My Bookings
                    </a>

                    <a href="packages.php" class="btn btn-outline-dark">
                        Explore More Packages
                    </a>

                    <a href="index.php" class="btn btn-outline-secondary">
                        Back to Home
                    </a>

                </div>

            </div>

        </div>
    </div>

</div>

<footer class="text-center py-4">
    <p class="mb-0">
        &copy; <?= date('Y') ?> Peach Trails. All Rights Reserved.
    </p>
</footer>

</body>
</html>
