<?php
// Start session
session_start();

// Database configuration
$servername = "localhost"; // Change to your database host if necessary
$username = "root";        // Change to your database username
$password = "";            // Change to your database password
$dbname = "users";         // Change to your database name

// Establish database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form data is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inputUsername = $_POST['username'];
    $inputPassword = $_POST['password'];

    // Prevent SQL injection
    $inputUsername = $conn->real_escape_string($inputUsername);
    $inputPassword = $conn->real_escape_string($inputPassword);

    // Retrieve user details from the database
    $sql = "SELECT * FROM users WHERE username = '$inputUsername'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Fetch user details
        $user = $result->fetch_assoc();
	 $_SESSION['isLoggedIn'] = true; // Set session variable
        $hashedPassword = $user['password'];

        // Verify the password
        if ($inputPassword === $hashedPassword) {
            // Login successful

            // Store user details in the session
            $_SESSION['id'] = $user['id'];
            $_SESSION['name'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['gender'] = $user['gender'];
            $_SESSION['phone_number'] = $user['phone_number'];
            $_SESSION['address'] = $user['address'];
            $_SESSION['created_at'] = $user['created_at'];

            // Redirect based on your needs
            echo "Login successful! Redirecting...";
            header("Location: index.html"); // Redirect to profile page
            exit();
        } else {
            // Incorrect password
            echo "Invalid username or password.";
        }
    } else {
        // No matching user found
        echo "Invalid username or password.";
    }
}

// Close database connection
$conn->close();
?>
