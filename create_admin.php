
<?php
require_once 'db_connect.php';

$message = "";
$success = false;

// Check whether an admin account already exists
$stmt = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'admin'");
$adminExists = (int)$stmt->fetchColumn() > 0;

if ($_SERVER["REQUEST_METHOD"] === "POST" && !$adminExists) {

    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($full_name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid name and email address.";

    } elseif (strlen($password) < 8) {
        $message = "Password must contain at least 8 characters.";

    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";

    } else {

        try {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                INSERT INTO users (full_name, email, password, role)
                VALUES (:name, :email, :password, 'admin')
            ");

            $stmt->execute([
                ':name' => $full_name,
                ':email' => $email,
                ':password' => $hashed_password
            ]);

            $success = true;
            $adminExists = true;
            $message = "Admin account created successfully!";

        } catch (PDOException $e) {
            $message = "Unable to create account. This email may already be registered.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Setup | Peach Trails</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container py-5">

    <div class="form-container mx-auto" style="max-width: 500px;">

        <h2 class="text-center mb-3">🍑 Peach Trails</h2>

        <h4 class="text-center mb-4">Admin Account Setup</h4>

        <?php if ($message !== ''): ?>

            <div class="alert <?= $success ? 'alert-success' : 'alert-danger' ?>">
                <?= htmlspecialchars($message) ?>
            </div>

        <?php endif; ?>

        <?php if ($adminExists): ?>

            <p class="text-center">
                An admin account already exists or has just been created.
            </p>

            <div class="text-center">
                <a href="login.php" class="btn btn-primary">
                    Go to Login
                </a>
            </div>

        <?php else: ?>

            <form method="POST" action="create_admin.php">

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                           class="form-control" minlength="8" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="confirm_password"
                           class="form-control" minlength="8" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Create Admin Account
                </button>

            </form>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
