<?php
session_start();

// Database connection settings
$host = "localhost"; // Change if using a different host
$username = "root"; // Change to your database username
$password = ""; // Change to your database password
$database = "sign_in"; // Your actual database name

$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handling form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $isSignUp = isset($_POST["signup"]) && $_POST["signup"] === "1";

    if ($isSignUp) {
        // Registration logic
        $confirmPassword = trim($_POST["confirmPassword"]);
        if ($password !== $confirmPassword) {
            echo "<script>alert('Passwords do not match'); window.location.href='auth.html';</script>";
            exit;
        }
        
        // Hash the password for security
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $email, $hashedPassword);

        if ($stmt->execute()) {
            echo "<script>alert('Sign Up Successful'); window.location.href='index.html';</script>";
            exit;
        } else {
            echo "<script>alert('Error: User may already exist'); window.location.href='auth.html';</script>";
        }
        $stmt->close();
    } else {
        // Login logic
        $stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $stmt->bind_result($hashedPassword);
            $stmt->fetch();

            if (password_verify($password, $hashedPassword)) {
                $_SESSION["user"] = $email;
                echo "<script>alert('Sign In Successful'); window.location.href='index.html';</script>";
                exit;
            } else {
                echo "<script>alert('Invalid Password'); window.location.href='auth.html';</script>";
            }
        } else {
            echo "<script>alert('User Not Found'); window.location.href='auth.html';</script>";
        }
        $stmt->close();
    }
}

// Close database connection
$conn->close();
?>
