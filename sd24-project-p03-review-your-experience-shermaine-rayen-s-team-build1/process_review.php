<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize input
    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $full_name = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_STRING);
    $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
    $text = filter_input(INPUT_POST, 'text', FILTER_SANITIZE_STRING);

    if ($product_id && $full_name && $rating && $text && $rating >= 1 && $rating <= 5) {
        try {
            $db = new PDO('mysql:host=localhost;dbname=products', 'root', '');
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $db->prepare("INSERT INTO review (product_id, full_name, rating, text) VALUES (:product_id, :full_name, :rating, :text)");
            $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
            $stmt->bindParam(':full_name', $full_name, PDO::PARAM_STR);
            $stmt->bindParam(':rating', $rating, PDO::PARAM_INT);
            $stmt->bindParam(':text', $text, PDO::PARAM_STR);

            $stmt->execute();

            //redirect back to checkout.php with product_id to show the review
            header("Location: checkout.php");
            exit();
        } catch (PDOException $e) {
            //handle error (log it, show message, etc.)
            echo "Error: " . $e->getMessage();
            exit();
        }
    } else {
        
        echo "Invalid input. Please fill all fields correctly.";
        exit();
    }
} else {
    
    header("Location: products.php");
    exit();
}
?>
