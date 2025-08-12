<?php
session_start();

$db = new PDO('mysql:host=localhost;dbname=products', 'root', '');

$category = isset($_GET['category']) ? $_GET['category'] : '';
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;

// Handle add product form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!$isAdmin) {
        die('Unauthorized access.');
    }

    if ($_POST['action'] === 'add') {
        $name = $_POST['name'] ?? '';
        $price = $_POST['price'] ?? '';
        $description = $_POST['description'] ?? '';
        $image = $_POST['image'] ?? '';

        $stmt = $db->prepare("INSERT INTO components (Naam, Prijs, Beschrijfing, image) VALUES (:name, :price, :description, :image)");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':image', $image);
        $stmt->execute();

        header('Location: products.php?admin=1');
        exit;
    } elseif ($_POST['action'] === 'edit') {
        $id = $_POST['id'] ?? '';
        $name = $_POST['name'] ?? '';
        $price = $_POST['price'] ?? '';
        $description = $_POST['description'] ?? '';
        $image = $_POST['image'] ?? '';

        $stmt = $db->prepare("UPDATE components SET Naam = :name, Prijs = :price, Beschrijfing = :description, image = :image WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':image', $image);
        $stmt->execute();

        header('Location: products.php?admin=1');
        exit;
    }
}

$query = $db->prepare("SELECT * FROM components");
$query->execute();

$allProducts = $query->fetchAll();

if ($category) {
    $filteredProducts = array_filter($allProducts, function($product) use ($category) {
        $desc = strtolower($product['Beschrijfing']);
        $name = strtolower($product['Naam']);
        $cat = strtolower($category);
        if ($cat === 'cpu') {
            return strpos($desc, 'ryzen') !== false || strpos($desc, 'cpu') !== false || strpos($name, 'ryzen') !== false;
        } elseif ($cat === 'gpu') {
            return strpos($desc, 'nvidia') !== false || strpos($desc, 'gpu') !== false || strpos($name, 'geforce') !== false;
        } elseif ($cat === 'case') {
            return strpos($desc, 'case') !== false || strpos($name, 'case') !== false;
} elseif ($cat === 'motherboard') {
    $image = strtolower($product['image']);
    return strpos($desc, 'motherboard') !== false || strpos($name, 'motherboard') !== false || strpos($image, 'm') === 0;
}
        return false;
    });
} else {
    $filteredProducts = $allProducts;
}

$products = $filteredProducts;
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="wrapper">
        <?php include 'views/header.php'; ?>

        <?php if ($isAdmin): ?>
        <div class="container my-4">
            <h2>Add New Product</h2>
            <form method="post" action="products.php">
                <input type="hidden" name="action" value="add" />
                <div class="mb-3">
                    <label for="name" class="form-label">Product Name</label>
                    <input type="text" id="name" name="name" class="form-control" required />
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label">Price</label>
                    <input type="text" id="price" name="price" class="form-control" required />
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">Image Filename</label>
                    <input type="text" id="image" name="image" class="form-control" required />
                    <small class="form-text text-muted">Enter the image filename located in the img/ folder.</small>
                </div>
                <button type="submit" class="btn btn-success">Add Product</button>
            </form>
        </div>
        <?php endif; ?>

        <div class="product-grid" style="display: flex; justify-content: center;">
            <main class="mains" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; max-width: 900px; width: 100%;">
                <?php
                foreach ($products as $component) {
                    $imagePath = 'img/' . $component['image'];
                    $productId = $component['id'];
                    $productName = $component['Naam'];
                    $productPrice = $component['Prijs'];
                    $description = $component['Beschrijfing'];

                   
                    $specs = '';
                    switch (strtolower($productName)) {
                        case 'geforce rtx 3070':
                            $specs = '<ul><li>CUDA Cores: 5888</li><li>Base Clock: 1500 MHz</li><li>Memory: 8GB GDDR6</li></ul>';
                            break;
                        case 'geforce rtx 5090':
                            $specs = '<ul><li>CUDA Cores: 16384</li><li>Base Clock: 1700 MHz</li><li>Memory: 24GB GDDR6X</li></ul>';
                            break;
                        case 'geforce rtx 4060':
                            $specs = '<ul><li>CUDA Cores: 3072</li><li>Base Clock: 1830 MHz</li><li>Memory: 8GB GDDR6</li></ul>';
                            break;
                        case 'ryzen 9 9900x':
                            $specs = '<ul><li>Cores: 12</li><li>Threads: 24</li><li>Base Clock: 3.5 GHz</li></ul>';
                            break;
                        case 'ryzen 7 3800x':
                            $specs = '<ul><li>Cores: 8</li><li>Threads: 16</li><li>Base Clock: 3.9 GHz</li></ul>';
                            break;
                        case 'ryzen 5 5600x':
                            $specs = '<ul><li>Cores: 6</li><li>Threads: 12</li><li>Base Clock: 3.7 GHz</li></ul>';
                            break;
                        case 'black pc case':
                        case 'white pc case':
                        case 'blue pc case':
                            $specs = '<ul><li>Type: Mid Tower</li><li>Material: Steel & Plastic</li><li>Cooling: 3x Fans Included</li></ul>';
                            break;
                        default:
                            $specs = '<p>Specs not available.</p>';
                    }

                    echo '<div class="product-box">';
                    echo '<img class="img-sql" src= "' . $imagePath . '" alt="Component">';
                    echo '<div class="product-info" style="color: black;">'; 
                    echo '<p>' . $productName . '</p>';
                    echo '<p>' . $productPrice . '</p>';

                    echo '<button class="btn btn-primary mb-2" type="button" data-bs-toggle="collapse" data-bs-target="#specs' . $productId . '" aria-expanded="false" aria-controls="specs' . $productId . '">Show Specs</button>';
                    echo '<div class="collapse" id="specs' . $productId . '">' . $specs . '</div>';

                    if ($isAdmin) {
                        echo '<button class="btn btn-warning mb-2" type="button" data-bs-toggle="collapse" data-bs-target="#editForm' . $productId . '" aria-expanded="false" aria-controls="editForm' . $productId . '">Edit Product</button>';
                        echo '<div class="collapse" id="editForm' . $productId . '">';
                        echo '<form method="post" action="products.php">';
                        echo '<input type="hidden" name="action" value="edit" />';
                        echo '<input type="hidden" name="id" value="' . $productId . '" />';
                        echo '<div class="mb-3">';
                        echo '<label for="name' . $productId . '" class="form-label">Product Name</label>';
                        echo '<input type="text" id="name' . $productId . '" name="name" class="form-control" value="' . htmlspecialchars($productName) . '" required />';
                        echo '</div>';
                        echo '<div class="mb-3">';
                        echo '<label for="price' . $productId . '" class="form-label">Price</label>';
                        echo '<input type="text" id="price' . $productId . '" name="price" class="form-control" value="' . htmlspecialchars($productPrice) . '" required />';
                        echo '</div>';
                        echo '<div class="mb-3">';
                        echo '<label for="description' . $productId . '" class="form-label">Description</label>';
                        echo '<textarea id="description' . $productId . '" name="description" class="form-control" required>' . htmlspecialchars($description) . '</textarea>';
                        echo '</div>';
                        echo '<div class="mb-3">';
                        echo '<label for="image' . $productId . '" class="form-label">Image Filename</label>';
                        echo '<input type="text" id="image' . $productId . '" name="image" class="form-control" value="' . htmlspecialchars($component['image']) . '" required />';
                        echo '<small class="form-text text-muted">Enter the image filename located in the img/ folder.</small>';
                        echo '</div>';
                        echo '<button type="submit" class="btn btn-success">Save Changes</button>';
                        echo '</form>';
                        echo '</div>';
                    }

                    echo '<p> ⭐⭐⭐⭐⭐ <p>';
                    echo '<form action="checkout.php" method="post">';
                    echo '<input type="hidden" name="product_id" value="' . $productId . '">';
                    echo '<input type="hidden" name="product_image" value="' . $imagePath . '">';
                    echo '<input type="hidden" name="product_name" value="' . $productName . '">';
                    echo '<input type="hidden" name="product_price" value="' . $productPrice . '">';
                    echo '<button class="buy-btn" type="submit">Buy Now</button>';
                    echo '</form>';
                    echo '</div>'; 
                    echo '</div>'; 
                }
                ?>
            </main>
        </div> 
        <div class="footer ">
            <p>&copy; 2025 Mijn Website. Alle rechten voorbehouden.</p>
        </div>
    </div>
    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
