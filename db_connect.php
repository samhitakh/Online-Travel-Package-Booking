
<?php

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
$db_file = __DIR__ . '/travel_booking.db';

try {

    $conn = new PDO("sqlite:" . $db_file);

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Create users table
    $conn->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            full_name TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            role TEXT DEFAULT 'customer',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Create bookings table
    $conn->exec("
        CREATE TABLE IF NOT EXISTS bookings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER,
            full_name TEXT NOT NULL,
            email TEXT NOT NULL,
            phone TEXT NOT NULL,
            gender TEXT,
            destination TEXT NOT NULL,
            travel_date TEXT NOT NULL,
            travellers INTEGER NOT NULL,
            accommodation TEXT,
            activities TEXT,
            special_requirements TEXT,
            identity_proof TEXT,
            total_price REAL NOT NULL,
            status TEXT DEFAULT 'Pending',
            payment_method TEXT DEFAULT 'Pay at Destination',
            payment_status TEXT DEFAULT 'Not Paid',
            booking_date DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Create packages table
    $conn->exec("
        CREATE TABLE IF NOT EXISTS packages (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            package_name TEXT NOT NULL,
            description TEXT NOT NULL,
            price REAL NOT NULL,
            duration TEXT,
            image TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Function to add missing columns
    function addMissingColumns($conn, $table, $columns) {

        $existingColumns = $conn->query(
            "PRAGMA table_info($table)"
        )->fetchAll(PDO::FETCH_COLUMN, 1);

        foreach ($columns as $column => $type) {

            if (!in_array($column, $existingColumns)) {

                $conn->exec(
                    "ALTER TABLE $table ADD COLUMN $column $type"
                );
            }
        }
    }

    // Ensure users columns exist
    addMissingColumns($conn, 'users', [
        'full_name' => 'TEXT',
        'email' => 'TEXT',
        'password' => 'TEXT',
        'role' => "TEXT DEFAULT 'customer'",
        'created_at' => 'DATETIME'
    ]);

    // Ensure bookings columns exist
    addMissingColumns($conn, 'bookings', [
        'user_id' => 'INTEGER',
        'full_name' => 'TEXT',
        'email' => 'TEXT',
        'phone' => 'TEXT',
        'gender' => 'TEXT',
        'destination' => 'TEXT',
        'travel_date' => 'TEXT',
        'travellers' => 'INTEGER',
        'accommodation' => 'TEXT',
        'activities' => 'TEXT',
        'special_requirements' => 'TEXT',
        'identity_proof' => 'TEXT',
        'total_price' => 'REAL',
        'status' => "TEXT DEFAULT 'Pending'",
        'payment_method' => "TEXT DEFAULT 'Pay at Destination'",
        'payment_status' => "TEXT DEFAULT 'Not Paid'",
        'booking_date' => 'DATETIME'
    ]);

    // Ensure packages columns exist
    addMissingColumns($conn, 'packages', [
        'package_name' => 'TEXT',
        'description' => 'TEXT',
        'price' => 'REAL',
        'duration' => 'TEXT',
        'image' => 'TEXT',
        'created_at' => 'DATETIME'
    ]);

} catch (PDOException $e) {

    die("Database connection failed: " . $e->getMessage());

}
?>
