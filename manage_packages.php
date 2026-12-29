
<?php
require_once 'db_connect.php';

// Only admins can access this page
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

// Fetch all packages
$stmt = $conn->query("SELECT * FROM packages ORDER BY id DESC");
$packages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Packages | Peach Trails</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
                    <a class="nav-link" href="admin.php">Admin Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="manage_packages.php">Manage Packages</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>

            </ul>

        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <span class="section-tag">ADMIN PANEL</span>
            <h1>Manage Packages</h1>
            <p class="text-muted">
                Add, view, edit and delete travel packages.
            </p>
        </div>

        <a href="add_package.php" class="btn peach-btn">
            + Add New Package
        </a>

    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($_GET['success']) ?>
        </div>
    <?php endif; ?>

    <?php if (count($packages) > 0): ?>

        <div class="row g-4">

            <?php foreach ($packages as $package): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card h-100 shadow-sm border-0">

                        <?php if (!empty($package['image'])): ?>
                            <img
                                src="<?= htmlspecialchars($package['image']) ?>"
                                class="card-img-top"
                                alt="<?= htmlspecialchars($package['package_name']) ?>"
                                style="height: 210px; object-fit: cover;">
                        <?php endif; ?>

                        <div class="card-body">

                            <h5 class="card-title">
                                <?= htmlspecialchars($package['package_name']) ?>
                            </h5>

                            <p class="card-text text-muted">
                                <?= htmlspecialchars($package['description']) ?>
                            </p>

                            <h5 class="mb-3">
                                ₹<?= number_format((float)$package['price'], 2) ?>
                                <small class="text-muted">per person</small>
                            </h5>

                            <div class="d-flex gap-2">

                                <a href="edit_package.php?id=<?= $package['id'] ?>"
                                   class="btn btn-outline-primary btn-sm">
                                    Edit
                                </a>

                                <form action="delete_package.php"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this package?');">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= $package['id'] ?>">

                                    <button type="submit"
                                            class="btn btn-outline-danger btn-sm">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="alert alert-info">
            No packages have been added yet. Click "Add New Package" to get started.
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
