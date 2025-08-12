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
        <div class="head">
            <a href="index.php" class="link"><img class="img" src="img/111.png" alt='no image available'>
                <div class="buttons">
                    <button> <a href="Heir komt een video" class="link">Solutions</a></button>
                    <button> <a href="products.php" class="link">Products</a></button>
                    <button> <a href="about-us.php" class="link">Contact</a></button>
                    <button> <a href="index.php" class="link">Home</a></button>
                    <button class="sign-in">Sign in</button>
                    <button> <a href="register.php">Register</a></button>
                </div>
        </div>
        <div class="main">
            <div class="main">
                <div> 
                    <form action="register-handler.php" method="post">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" required><br><br>
                        
                        <label for="username">Username:</label>
                        <input type="text" id="username" name="username" required><br><br>
                        
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" required><br><br>
                        
                        <button type="submit"><a href="signin.php" class="link">Register</a></button>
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