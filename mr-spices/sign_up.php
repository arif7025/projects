<?php
// Start the session (if needed for user management)
session_start();

// Set content type to JSON for API-style response (optional)
header("Content-Type: text/plain");

// Allow only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    die("Method Not Allowed");
}

// Database connection settings
$servername = "localhost";
$username = "root"; // Update as needed
$password = ""; // Update as needed
$dbname = "mrspices_db"; // Update with your database name

// Connect to MySQL database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    http_response_code(500);
    die("Database connection failed: " . $conn->connect_error);
}

// Retrieve and sanitize form data
$name = htmlspecialchars(trim($_POST["name"]));
$phone = htmlspecialchars(trim($_POST["phone"]));
$email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
$password = $_POST["password"];
$confirmPassword = $_POST["confirmPassword"];

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    die("Invalid email format.");
}

// Validate phone number (must be exactly 10 digits)
if (!preg_match("/^[0-9]{10}$/", $phone)) {
    http_response_code(400);
    die("Invalid phone number format.");
}

// Validate passwords match
if ($password !== $confirmPassword) {
    http_response_code(400);
    die("Error: Passwords do not match.");
}

// Hash password securely
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// Check if email or phone already exists
$checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
$checkStmt->bind_param("ss", $email, $phone);
$checkStmt->execute();
$checkStmt->store_result();
if ($checkStmt->num_rows > 0) {
    http_response_code(409);
    die("Error: Email or phone number already registered.");
}
$checkStmt->close();

// Insert user into the database
$stmt = $conn->prepare("INSERT INTO users (name, phone, email, password) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $phone, $email, $hashedPassword);

if ($stmt->execute()) {
    http_response_code(201);
    echo "Sign-up successful!";
} else {
    http_response_code(500);
    echo "Error: " . $stmt->error;
}

// Close connections
$stmt->close();
$conn->close();
?>
