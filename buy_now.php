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

// Get the product ID from the URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch product details from the database
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

// Check if the product exists
if ($result->num_rows === 0) {
    echo "<p>Product not found.</p>";
    exit;
}

$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
    <link rel="stylesheet" href="buy_now.css">
</head>
<body>
    <div class="product-details-container">
    <div class="product-image">
        <img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
    </div>
    <div class="product-info">
        <h1><?php echo htmlspecialchars($product['product_name']); ?></h1>
        <p><strong>Price:</strong> &#8377; <?php echo htmlspecialchars($product['price']); ?></p>
        <p><strong>Phone Number:</strong> <?php echo htmlspecialchars($product['phone']); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($product['address']); ?></p>
        <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        <p><strong>Date of Upload:</strong> <?php echo htmlspecialchars($product['date_of_upload']); ?></p>
        <button><a href="shop.php" class="back-btn">Back to Shop</a></button>
    </div>
</div>

</body>
</html>

<?php
$conn->close();
?>
