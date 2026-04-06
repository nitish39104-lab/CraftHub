<?php
// Database connection settings
$servername = "localhost"; // Change if necessary
$username = "root";        // Change if necessary
$password = "";            // Change if necessary
$dbname = "users";         // Change to match your database name

try {
    // Enable error reporting for debugging
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    // Create a new database connection
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Retrieve and sanitize user inputs
        $username = htmlspecialchars(trim($_POST['username']));
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = htmlspecialchars(trim($_POST['password'])); // No hashing here
        $phone_number = htmlspecialchars(trim($_POST['phone_number']));
        $address = htmlspecialchars(trim($_POST['address']));

        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            die("Invalid email format.");
        }

        // Validate password length (optional)
        if (strlen($password) < 6) {
            die("Password must be at least 6 characters long.");
        }

        // Insert user details into the database
        $sql = "INSERT INTO users (username, email, password, phone_number, address) 
                VALUES (:username, :email, :password, :phone_number, :address)";
        $stmt = $conn->prepare($sql);

        // Bind parameters to prevent SQL injection
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password); // Plain text password
        $stmt->bindParam(':phone_number', $phone_number);
        $stmt->bindParam(':address', $address);

        // Execute the query
        if ($stmt->execute()) {
            echo "Signup successful! <a href='login1.html'>Login here</a>";
        } else {
            echo "Error: Could not execute the query.";
        }
    }
} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
}

// Close the database connection
$conn = null;
?>
