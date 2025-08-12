<?php
session_start();
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Categories</title>
    <link rel="stylesheet" href="css/style.css" />
</head>

<body>
    <div class="wrapper">
        <?php include 'views/header.php'; ?>

        <h1 style="text-align:center; margin-top: 20px;">Product Categories</h1>

        <div class="category-grid">
            <a href="products.php?category=CPU" class="category-card">
                <img src="img/R5.png" alt="CPU" />
                <h2>CPU</h2>
            </a>
            <a href="products.php?category=GPU" class="category-card">
                <img src="img/Geforce3070.png" alt="GPU" />
                <h2>GPU</h2>
            </a>
            <a href="products.php?category=Case" class="category-card">
                <img src="img/Black.png" alt="Case" />
                <h2>Case</h2>
            </a>
            <a href="products.php?category=Motherboard" class="category-card">
                <img src="img/m1.png" alt="Motherboard" />
                <h2>Motherboard</h2>
            </a>
        </div>

        <div class="footer">
            <p>&copy; 2025 Mijn Website. Alle rechten voorbehouden.</p>
        </div>
    </div>
</body>

</html>
