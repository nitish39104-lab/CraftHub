<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "users";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Validate the form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $productName = $_POST['productName'];
        $price = $_POST['price'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $description = $_POST['description'];
        $dateOfUpload = $_POST['dateOfUpload'];

        // Check if the file was uploaded
        if (!isset($_FILES['productImage']) || $_FILES['productImage']['error'] != UPLOAD_ERR_OK) {
            die("Error: File upload failed. Please try again.");
        }

        $file = $_FILES['productImage'];

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
        $fileType = mime_content_type($file['tmp_name']);
        $targetDir = "uploads/";
        $targetFile = $targetDir . basename($file['name']);

        // Validate file type
        if (!in_array($fileType, $allowedTypes)) {
            die("Invalid file type. Only JPG, JPEG, PNG, and GIF files are allowed.");
        }

        // Create upload directory if not exists
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $targetFile)) {
            die("Error: Failed to save uploaded file.");
        }

        // Insert product details into the database
        $sql = "INSERT INTO products (product_name, price, phone, address, description, date_of_upload, image_path) 
                VALUES (:product_name, :price, :phone, :address, :description, :date_of_upload, :image_path)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':product_name' => $productName,
            ':price' => $price,
            ':phone' => $phone,
            ':address' => $address,
            ':description' => $description,
            ':date_of_upload' => $dateOfUpload,
            ':image_path' => $targetFile
        ]);

        echo "Product uploaded successfully! <a href='index.html'>Go to Home</a>";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
