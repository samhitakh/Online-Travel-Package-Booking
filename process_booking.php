
<?php
require_once 'db_connect.php';

// Check whether the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Display errors safely
function showError($message) {
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Booking Error | Peach Trails</title>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
        <link rel='stylesheet' href='css/style.css'>
    </head>
    <body>
        <div class='container py-5 text-center'>
            <div class='alert alert-danger'>
                " . htmlspecialchars($message) . "
            </div>
            <a href='booking.php' class='btn btn-primary'>Go Back to Booking</a>
        </div>
    </body>
    </html>";
    exit;
}

// Accept only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: booking.php");
    exit;
}

// Get form details
$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$gender = trim($_POST['gender'] ?? '');
$destination = trim($_POST['destination'] ?? '');
$travel_date = trim($_POST['travel_date'] ?? '');
$travellers = filter_var($_POST['travellers'] ?? null, FILTER_VALIDATE_INT);
$accommodation = trim($_POST['accommodation'] ?? '');
$special_requirements = trim($_POST['special_requirements'] ?? '');

$activities = $_POST['activities'] ?? [];

if (!is_array($activities)) {
    showError("Invalid activity selection.");
}

// Validate traveller details
if ($full_name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    showError("Please enter a valid name and email address.");
}

if (!preg_match('/^[0-9]{10}$/', $phone)) {
    showError("Please enter a valid 10-digit phone number.");
}

if (!in_array($gender, ['Male', 'Female', 'Other', 'Prefer not to say'], true)) {
    showError("Please select a valid gender.");
}

// Fetch selected package from database
try {
    $stmt = $conn->prepare(
        "SELECT package_name, price FROM packages WHERE package_name = :name LIMIT 1"
    );

    $stmt->execute([':name' => $destination]);
    $selected_package = $stmt->fetch();

} catch (PDOException $e) {
    showError("Unable to verify the selected package. Please try again.");
}

if (!$selected_package) {
    showError("Selected package was not found. Please choose an available package.");
}

$price_per_person = (float)$selected_package['price'];

if ($price_per_person <= 0) {
    showError("The selected package has an invalid price.");
}

// Validate travel date
$date = DateTime::createFromFormat('Y-m-d', $travel_date);

if (!$date || $date->format('Y-m-d') !== $travel_date ||
    $travel_date < date('Y-m-d')) {
    showError("Please select a valid future travel date.");
}

// Validate number of travellers
if ($travellers === false || $travellers < 1 || $travellers > 20) {
    showError("Number of travellers must be between 1 and 20.");
}

// Validate accommodation
$valid_accommodations = [
    'Standard Hotel',
    'Deluxe Hotel',
    'Luxury Hotel'
];

if (!in_array($accommodation, $valid_accommodations, true)) {
    showError("Please select a valid accommodation type.");
}

// Validate activities
$valid_activities = [
    'Sightseeing',
    'Adventure Sports',
    'Boating',
    'Trekking',
    'Beach Activities',
    'Shopping'
];

foreach ($activities as $activity) {
    if (!in_array($activity, $valid_activities, true)) {
        showError("Invalid activity selected.");
    }
}

// Remove duplicate activities
$activities = array_unique($activities);

// Calculate total price using database price
$total_price = $price_per_person * $travellers;

// Validate identity document
if (!isset($_FILES['identity_proof']) ||
    $_FILES['identity_proof']['error'] !== UPLOAD_ERR_OK) {
    showError("Please upload your identity document.");
}

$file = $_FILES['identity_proof'];

if ($file['size'] > 2 * 1024 * 1024) {
    showError("Identity document must not exceed 2 MB.");
}

// Check actual file type
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime_type = $finfo->file($file['tmp_name']);

$allowed_types = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'application/pdf' => 'pdf'
];

if (!isset($allowed_types[$mime_type])) {
    showError("Only JPG, PNG and PDF files are allowed.");
}

// Create uploads directory if it does not exist
$upload_directory = __DIR__ . '/uploads/';

if (!is_dir($upload_directory)) {
    mkdir($upload_directory, 0755, true);
}

// Generate a unique filename
$file_extension = $allowed_types[$mime_type];
$file_name = 'identity_' . bin2hex(random_bytes(12)) . '.' . $file_extension;

$file_path = $upload_directory . $file_name;
$database_file_path = 'uploads/' . $file_name;

// Move uploaded file
if (!move_uploaded_file($file['tmp_name'], $file_path)) {
    showError("Unable to upload identity document. Please try again.");
}

// Save booking details into SQLite
try {

    $sql = "INSERT INTO bookings (
        user_id,
        full_name,
        email,
        phone,
        gender,
        destination,
        travel_date,
        travellers,
        accommodation,
        activities,
        special_requirements,
        identity_proof,
        total_price,
        status,
        payment_method,
        payment_status
    ) VALUES (
        :user_id,
        :full_name,
        :email,
        :phone,
        :gender,
        :destination,
        :travel_date,
        :travellers,
        :accommodation,
        :activities,
        :special_requirements,
        :identity_proof,
        :total_price,
        'Pending',
        'Pay at Destination',
        'Not Paid'
    )";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':user_id' => $_SESSION['user_id'],
        ':full_name' => $full_name,
        ':email' => $email,
        ':phone' => $phone,
        ':gender' => $gender,
        ':destination' => $destination,
        ':travel_date' => $travel_date,
        ':travellers' => $travellers,
        ':accommodation' => $accommodation,
        ':activities' => implode(', ', $activities),
        ':special_requirements' => $special_requirements,
        ':identity_proof' => $database_file_path,
        ':total_price' => $total_price
    ]);

    // Get the newly created booking ID
    $booking_id = $conn->lastInsertId();

    header("Location: confirmation.php?id=" . $booking_id);
    exit;

} catch (PDOException $e) {

    // Remove uploaded file if database insertion fails
    if (file_exists($file_path)) {
        unlink($file_path);
    }

    showError("Unable to save your booking. Please try again.");
}
?>
