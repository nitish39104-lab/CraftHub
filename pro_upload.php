<?php
// Database connection
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'users'; // Replace with your database name

$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate input fields
    $productName = isset($_POST['productName']) ? $conn->real_escape_string($_POST['productName']) : null;
    $price = isset($_POST['price']) ? $conn->real_escape_string($_POST['price']) : null;
    $phone = isset($_POST['phone']) ? $conn->real_escape_string($_POST['phone']) : null;
    $address = isset($_POST['address']) ? $conn->real_escape_string($_POST['address']) : null;
    $description = isset($_POST['description']) ? $conn->real_escape_string($_POST['description']) : null;
    $dateOfUpload = isset($_POST['dateOfUpload']) ? $conn->real_escape_string($_POST['dateOfUpload']) : null;
    $image = isset($_FILES['productImage']['name']) ? $_FILES['productImage']['name'] : null;

    // Check if all required fields are provided
    if ($productName && $price && $phone && $address && $description && $dateOfUpload && $image) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($image);

        // Save the uploaded file
        if (move_uploaded_file($_FILES['productImage']['tmp_name'], $target_file)) {
            // Insert product data into the database
            $sql = "INSERT INTO products (product_name, price, phone, address, description, date_of_upload, image_path) 
                    VALUES ('$productName', '$price', '$phone', '$address', '$description', '$dateOfUpload', '$target_file')";
            if ($conn->query($sql)) {
                echo '<div class="message success">Product uploaded successfully!<br>';
                echo '<a href="index.html">Go to Home</a></div>';
            } else {
                echo '<div class="message error">Error: ' . $conn->error . '</div>';
            }
        } else {
            echo '<div class="message error">Failed to upload image. Please try again.</div>';
        }
    } else {
        echo '<div class="message error">Please fill in all the fields and upload an image.</div>';
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Upload</title>
    <style>
        /* General styles for the messages */
        .message {
            font-family: 'Poppins', sans-serif;
            font-size: 1.2rem;
            padding: 15px;
            margin: 20px auto;
            max-width: 600px;
            text-align: center;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Success message styles */
        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        /* Error message styles */
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Home page link styles */
        .message a {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 20px;
            font-size: 1rem;
            color: #007bff;
            text-decoration: none;
            border: 1px solid #007bff;
            border-radius: 5px;
            background-color: #fff;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .message a:hover {
            background-color: #007bff;
            color: #fff;
        }
    </style>
</head>
<body>
</body>
</html>
