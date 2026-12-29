
<?php
require_once 'db_connect.php';

// Only admins can access this page
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $package_name = trim($_POST['package_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
    $image = trim($_POST['image'] ?? '');

    if (
        $package_name === '' ||
        $description === '' ||
        $duration === '' ||
        $price === false ||
        $price <= 0
    ) {

        $message = "Please enter all valid package details.";

    } else {

        try {

            $stmt = $conn->prepare("
                INSERT INTO packages
                (package_name, description, price, duration, image)
                VALUES
                (:package_name, :description, :price, :duration, :image)
            ");

            $stmt->execute([
                ':package_name' => $package_name,
                ':description' => $description,
                ':price' => $price,
                ':duration' => $duration,
                ':image' => $image
            ]);

            header("Location: manage_packages.php?success=" . urlencode("Package added successfully!"));
            exit;

        } catch (PDOException $e) {

            $message = "Unable to add package. Please try again.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Package | Peach Trails</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">

    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            🍑 Peach Trails
        </a>

        <div class="ms-auto">

            <a href="manage_packages.php" class="btn btn-outline-dark me-2">
                Back to Packages
            </a>

            <a href="logout.php" class="btn btn-primary">
                Logout
            </a>

        </div>

    </div>

</nav>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="form-container shadow-sm">

                <h2 class="mb-4">Add New Package</h2>

                <?php if ($message !== ''): ?>

                    <div class="alert alert-danger">
                        <?= htmlspecialchars($message) ?>
                    </div>

                <?php endif; ?>

                <form method="POST" action="add_package.php">

                    <!-- Package Name -->
                    <div class="mb-3">

                        <label class="form-label">Package Name</label>

                        <input
                            type="text"
                            name="package_name"
                            class="form-control"
                            placeholder="Enter package name"
                            maxlength="150"
                            required
                        >

                    </div>

                    <!-- Description -->
                    <div class="mb-3">

                        <label class="form-label">Description</label>

                        <textarea
                            name="description"
                            class="form-control"
                            rows="4"
                            placeholder="Describe the travel package"
                            required
                        ></textarea>

                    </div>

                    <!-- Duration -->
                    <div class="mb-3">

                        <label class="form-label">Duration</label>

                        <input
                            type="text"
                            name="duration"
                            class="form-control"
                            placeholder="Example: 3 Days / 2 Nights"
                            required
                        >

                    </div>

                    <!-- Price -->
                    <div class="mb-3">

                        <label class="form-label">Price per Person (₹)</label>

                        <input
                            type="number"
                            name="price"
                            class="form-control"
                            min="1"
                            step="0.01"
                            placeholder="Enter package price"
                            required
                        >

                    </div>

                    <!-- Image URL -->
                    <div class="mb-4">

                        <label class="form-label">Package Image URL</label>

                        <input
                            type="url"
                            name="image"
                            class="form-control"
                            placeholder="https://example.com/image.jpg"
                        >

                        <small class="text-muted">
                            Enter a direct image URL. This field is optional.
                        </small>

                    </div>

                    <button type="submit" class="btn peach-btn w-100">
                        Add Package
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<footer class="text-center py-4">

    <p class="mb-0">
        &copy; <?= date('Y') ?> Peach Trails. All Rights Reserved.
    </p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
