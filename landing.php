<?php
session_start();
require_once 'db/db.php';

if (!isset($_SESSION['username'])) {
    echo "<script>alert('Please login first!'); window.location.href='login.php';</script>";
    exit;
}

$name = $_SESSION['name'];

// add to cart logic
if (isset($_GET['add'])) {
    $product_id = $_GET['add'];
    $_SESSION['cart'][] = $product_id;
    echo "<script>alert('Added to cart!'); window.location.href='landing.php';</script>";
    exit;
}

// cart count
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

// fetch all products from db
$db = new Database();
$sql = "SELECT * FROM products";
$result = mysqli_query($db->conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopVault — Premium Store</title>
    <link rel="stylesheet" href="./styles/landing.css">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div>
            <div class="brand">Shop<span>Vault</span></div>
            <p class="greeting">Hello, <strong><?php echo $name; ?></strong></p>
        </div>
        <div class="nav-actions">
            <a href="product_cart.php" class="nav-btn cart-btn">
                🛒 Cart<?php if ($cart_count > 0) echo " ($cart_count)"; ?>
            </a>
            <a href="logout.php" class="nav-btn">Logout</a>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <img src="https://i.pinimg.com/1200x/30/61/78/3061785066c7fceb6aea9a52751cac4e.jpg" alt="Hero Banner">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h2>Just Do It.</h2>
            <p>Discover the latest products at unbeatable prices</p>
            <a href="#products" class="scroll-cta">Shop Now ↓</a>
        </div>
    </section>

    <!-- Products -->
    <section id="products">
        <div class="section-header">
            <h2>Featured Products</h2>
            <p>Handpicked for you</p>
        </div>

        <div class="products-grid">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="product-card">
                    <div class="card-image">
                        <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                    </div>
                    <div class="card-body">
                        <h3><?php echo $row['name']; ?></h3>
                        <p class="price">₹<?php echo number_format($row['price']); ?></p>
                        <a href="landing.php?add=<?php echo $row['id']; ?>" class="add-to-cart-btn">
                            Add to Cart
                        </a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>
</body>

</html>