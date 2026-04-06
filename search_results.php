<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection settings
$servername = "localhost"; // Change if necessary
$username = "root";        // Change if necessary
$password = "";            // Change if necessary
$dbname = "users";   // Change to match your database name

try {
    // Establish database connection
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Initialize variables
    $products = [];
    $searchQuery = "";

    // Check if the search form was submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['query'])) {
        // Retrieve and sanitize the search query
        $searchQuery = htmlspecialchars(trim($_POST['query']));

        // Prepare the SQL query to search for products
        $sql = "SELECT * FROM products WHERE product_name LIKE :query OR description LIKE :query";
        $stmt = $conn->prepare($sql);

        // Bind the search query with wildcards for partial matches
        $stmt->bindValue(':query', '%' . $searchQuery . '%');

        // Execute the query
        $stmt->execute();

        // Fetch all matching products
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    // Display error message if the database connection fails
    echo "Error: " . $e->getMessage();
    exit;
}

// Close the database connection
$conn = null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f9;
            color: #333;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .product-list {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .product-item {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            width: 300px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .product-item img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .product-item h2 {
            font-size: 1.5em;
            margin: 0 0 10px;
        }

        .product-item p {
            margin: 5px 0;
        }

        .no-results {
            text-align: center;
            font-size: 1.2em;
            color: #555;
        }
	
        /* Styling the back button */
        .back-button {
            display: inline-block;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
	   

        }

        .back-button:hover {
            background-color: #0056b3;
	    justify-content: center;
        }
        .button{
		display: flex;
            justify-content: center;
            align-items: center;
           
            margin: 0;
           
	}
    </style>
</head>
<body>
    <h1>Search Results</h1>

    <?php if (!empty($products)): ?>
        <div class="product-list">
            <?php foreach ($products as $product): ?>
                <div class="product-item">
                    <h2><?php echo htmlspecialchars($product['product_name']); ?></h2>
                    <p><?php echo htmlspecialchars($product['description']); ?></p>
                    <p>Price: ₹<?php echo htmlspecialchars($product['price']); ?></p>
		    <p>Phone: <?php echo htmlspecialchars($product['phone']); ?></p>
		    <p>Address:<?php echo htmlspecialchars($product['address']); ?></p>
                    <?php if (!empty($product['image_path'])): ?>
                        <img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                    <?php endif; ?>
		<div class="button">
			 <!-- Back Button -->
    			<a href="javascript:history.back()" class="back-button">Go Back</a>
		</div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        <p class="no-results">No products found matching: <strong><?php echo htmlspecialchars($searchQuery); ?></strong></p>
    <?php endif; ?>
</body>
</html>
