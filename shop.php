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

// Fetch products from the database
$sql = "SELECT * FROM products ORDER BY id DESC"; // Assuming 'products' is your table
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-container">
            <input type="checkbox" name="" id="checkbox">
            <div class="hamburger-lines">
                <span class="line line1"></span>
                <span class="line line2"></span>
                <span class="line line3"></span>
            </div>
            <ul class="menu-items">
                <li><a href="index.html">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                
                <li><a href="contact.html">About</a></li>
                <li><a href="pro_upload.html">Upload</a></li>
		<li><a href="login1.html">Login</a></li>
                <li><a href="profile.php"><i class="fa-solid fa-user"></i></a><li>
            </ul>
            <div class="logo">
                <img src="crafthublogo2.jpg" alt="CraftHub Logo" class="logo-img">
            </div>
            <form class="search-bar" action="search_results.php" method="post">
                <input type="text" name="query" placeholder="Search..." aria-label="Search">
            </form>
        </div>
    </nav>

    <section id="sellers">
        <div class="seller container">
            <h2>Shop Products</h2>
            <div class="best-seller">
                <?php
                if ($result->num_rows > 0) {
                    // Display products
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="best-p1">';
                        echo '<img src="' . htmlspecialchars($row['image_path']) . '" alt="' . htmlspecialchars($row['product_name']) . '">';
                        echo '<div class="best-p1-txt">';
                        echo '<div class="name-of-p"><p>' . htmlspecialchars($row['product_name']) . '</p></div>';
                        echo '<div class="buy-now">';
                        echo '<button><a href="buy_now.php?id=' . $row['id'] . '" class="buy-now-btn">Buy Now</a></button>';
                        echo '</div>';
                        echo '</div></div>';
                    }
                } else {
                    echo '<p>No products available.</p>';
                }
                ?>
            </div>
        </div>
    </section>

    <?php $conn->close(); ?>
</body>
</html>
