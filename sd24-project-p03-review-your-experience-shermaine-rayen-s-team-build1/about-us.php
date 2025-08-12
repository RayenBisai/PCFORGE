<?php
session_start();
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="wrapper">
        <?php include 'views/header.php'; ?>
        <div class="main">
            <div class="main">
                <div class="inside-main">
                    <h1>Contact</h1>
                    <h2>Contact us here</h2>
                    <form action="contact.php" method="post">
                        <label for="name">Naam:</label><br>
                        <input type="text" id="name" name="name"><br><br>
                        <label for="email">E-mail:</label><br>
                        <input type="email" id="email" name="email"><br><br>
                        <label for="message">Bericht:</label><br>
                        <textarea id="message" name="message"></textarea><br><br>
                        <input type="submit" value="Verzenden">
                    </form>
                </div>
            </div>
        </div>
        <div class="footer">
            <p>&copy; 2025 Mijn Website. Alle rechten voorbehouden.</p>
        </div>
    </div>
</body>

</html>
