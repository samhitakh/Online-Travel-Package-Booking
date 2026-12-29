
CREATE TABLE IF NOT EXISTS bookings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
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
    total_price REAL,
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
