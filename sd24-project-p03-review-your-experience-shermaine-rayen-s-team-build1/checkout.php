<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve product details from POST request
    $productImage = $_POST['product_image']; 
    $productName = $_POST['product_name']; 
    $productPrice = $_POST['product_price']; 
} else {
    // Redirect back to products page if accessed directly
    header("Location: products.php");
    exit();
}
?>


<?php 
$db = new PDO('mysql:host=localhost;dbname=products', 'root', '');
$product_id = $_POST['product_id'];
$query = $db->prepare("SELECT * FROM review WHERE product_id = :product_id");
$query->bindParam(':product_id', $product_id, PDO::PARAM_INT);
$query->execute();

$reviews = $query->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="wrapper">
    <?php include 'views/header.php'; ?>
    <h1>Checkout</h1>
    <div class="container">
        <div class="row justify-content-start">
            <div class="col-md-6">
                <div class="product-details">
                    <img src="<?php echo $productImage; ?>" alt="<?php echo $productName; ?>" class="img-sql">
                    <h2><?php echo $productName; ?></h2>
                    <p>Price: $<?php echo $productPrice; ?></p>
                </div>
                <form action="process_checkout.php" method="POST" class="mb-4 p-3 border rounded">
                    <h3>Enter Your Details</h3>
                    <div class="mb-3">
                        <label for="name" class="form-label">Name:</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email:</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label">Address:</label>
                        <input type="text" id="address" name="address" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Order</button>
                </form>

                <form action="process_review.php" method="POST" class="mb-4 p-3 border rounded">
                    <h3>Write a Review</h3>
                    <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product_id); ?>">
                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full Name:</label>
                        <input type="text" id="full_name" name="full_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="rating" class="form-label">Rating:</label>
                        <select id="rating" name="rating" class="form-select" required>
                            <option value="" selected disabled>Select rating</option>
                            <option value="1">1 - Poor</option>
                            <option value="2">2 - Fair</option>
                            <option value="3">3 - Good</option>
                            <option value="4">4 - Very Good</option>
                            <option value="5">5 - Excellent</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="text" class="form-label">Review:</label>
                        <textarea id="text" name="text" class="form-control" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Submit Review</button>
                </form>

                <?php 
                    foreach ($reviews as $review) {
                        echo '<div class="card mb-3">';
                        echo '<div class="card-body">';
                        echo '<h5 class="card-title">' . htmlspecialchars($review['full_name']) . '</h5>';
                        echo '<h6 class="card-subtitle mb-2 text-muted">Rating: ' . htmlspecialchars($review['rating']) . '</h6>';
                        echo '<p class="card-text">' . htmlspecialchars($review['text']) . '</p>';
                        echo '</div>';
                        echo '</div>';
                    }
                ?>
            </div>
        </div>
    </div>
</div>
<div class="footer">
        <p>&copy; 2025 Mijn Website.</p>
    </div>
</body>
</html>
