<?php
 

session_start();

try {
    $pdo = new PDO('mysql:host=localhost;dbname=products', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

include 'views/header.php';
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PCFORGE</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="wrapper">
        <div class="main">
            <div class="inside-main">
                <h1>Build Your Own PC</h1>
                <h2>Make Your Dream Gaming Setup</h2>
                <div>
                    <img src="img\main.png" style="width: 70%; height: auto;">
                    <p style="margin-right: 20px;">Desktop 1</p>
                    <img src="img\1666138989-h5-elite-hero-white.png" style="width: 50%; height: auto;">
                    <p style="margin-right: 20px;">Desktop 2</p>
                </div>
            </div>
        </div>
        <div class="footer">
            <p>&copy; 2025 Mijn Website. Alle rechten voorbehouden.</p>
        </div>
    </div>
</body>

</html>
