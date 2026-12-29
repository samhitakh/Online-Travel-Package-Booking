
<?php
require_once 'db_connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $message = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $message = "Password must contain at least 6 characters.";
    } else {
        try {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (full_name, email, password)
                 VALUES (:full_name, :email, :password)"
            );

            $stmt->execute([
                ':full_name' => $full_name,
                ':email' => $email,
                ':password' => $hashed_password
            ]);

            header("Location: login.php?registered=1");
            exit;

        } catch (PDOException $e) {
            $message = "This email is already registered. Please log in.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Peach Trails</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="form-container">
                <h2 class="text-center mb-2">Create an Account</h2>
                <p class="text-center text-muted mb-4">
                    Join Peach Trails and start planning your next journey!
                </p>

                <?php if ($message !== ""): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($message) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="register.php">

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name"
                               class="form-control" required
                               placeholder="Enter your full name">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email"
                               class="form-control" required
                               placeholder="Enter your email">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password"
                               class="form-control" required
                               minlength="6"
                               placeholder="Create a password">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="confirm_password"
                               class="form-control" required
                               minlength="6"
                               placeholder="Confirm your password">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Register
                    </button>

                </form>

                <p class="text-center mt-4 mb-0">
                    Already have an account?
                    <a href="login.php">Login here</a>
                </p>

                <p class="text-center mt-3">
                    <a href="index.php">Back to Home</a>
                </p>

            </div>

        </div>
    </div>
</div>

</body>
</html>
