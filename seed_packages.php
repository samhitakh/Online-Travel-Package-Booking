
<?php
require_once 'db_connect.php';

// Admin access only
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

$packages = [
    [
        'Goa Beach Escape',
        'Enjoy beautiful beaches, sunsets and relaxing coastal experiences.',
        5999,
        '3 Days / 2 Nights',
        'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2'
    ],
    [
        'Manali Mountain Retreat',
        'Explore snow-covered mountains, valleys and scenic landscapes.',
        9999,
        '5 Days / 4 Nights',
        'https://images.unsplash.com/photo-1626621341517-bbf3d9990a23'
    ],
    [
        'Kerala Backwater Tour',
        'Experience peaceful backwaters, houseboats and greenery.',
        8499,
        '4 Days / 3 Nights',
        'https://images.unsplash.com/photo-1602216056096-3b40cc0c9944'
    ],
    [
        'Mysore Heritage Trip',
        'Discover royal palaces, gardens and rich cultural heritage.',
        3999,
        '2 Days / 1 Night',
        'https://images.unsplash.com/photo-1599661046827-dacff0c0f09a'
    ],
    [
        'Ooty Hill Station',
        'Enjoy tea gardens, cool weather and beautiful hill views.',
        5499,
        '3 Days / 2 Nights',
        'https://images.unsplash.com/photo-1597074866923-dc0589150358'
    ],
    [
        'Jaipur Royal Tour',
        'Explore magnificent forts, palaces and colourful markets.',
        6999,
        '3 Days / 2 Nights',
        'https://images.unsplash.com/photo-1599661046827-dacff0c0f09a'
    ]
];

$inserted = 0;

$stmt = $conn->prepare("
    SELECT id FROM packages WHERE package_name = :name
");

$insert = $conn->prepare("
    INSERT INTO packages
    (package_name, description, price, duration, image)
    VALUES
    (:name, :description, :price, :duration, :image)
");

foreach ($packages as $package) {

    $stmt->execute([':name' => $package[0]]);

    if (!$stmt->fetch()) {

        $insert->execute([
            ':name' => $package[0],
            ':description' => $package[1],
            ':price' => $package[2],
            ':duration' => $package[3],
            ':image' => $package[4]
        ]);

        $inserted++;
    }
}

echo "Existing packages transferred successfully!<br>";
echo "Packages added: " . $inserted . "<br>";
echo "<a href='manage_packages.php'>Go to Manage Packages</a>";
?>
