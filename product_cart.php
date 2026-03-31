<?php
session_start();
require_once 'db/db.php';

if (!isset($_SESSION['username'])) {
    echo "<script>alert('Please login first!'); window.location.href='login.php';</script>";
    exit;
}

// remove item from cart
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    $key = array_search($remove_id, $_SESSION['cart']);
    if ($key !== false) {
        unset($_SESSION['cart'][$key]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    echo "<script>window.location.href='product_cart.php';</script>";
    exit;
}

$db = new Database();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart — ShopVault</title>
    <link rel="stylesheet" href="./styles/cart.css">
</head>

<body>
    <div class="cart-page">
        <div class="cart-header">
            <h1>🛒 My <span>Cart</span></h1>
            <a href="landing.php" class="back-btn">← Back to Shop</a>
        </div>

        <?php
        if (!empty($_SESSION['cart'])) {
            $total = 0;
            $item_count = 0;
        ?>
            <div class="cart-items">
                <?php
                foreach ($_SESSION['cart'] as $product_id) {
                    $sql = "SELECT * FROM products WHERE id = '$product_id'";
                    $result = mysqli_query($db->conn, $sql);
                    $row = mysqli_fetch_assoc($result);

                    if ($row) {
                        $total += $row['price'];
                        $item_count++;
                ?>
                        <div class="cart-item">
                            <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                            <div class="cart-item-info">
                                <h3><?php echo $row['name']; ?></h3>
                                <p class="item-price">₹<?php echo number_format($row['price']); ?></p>
                            </div>
                            <a href="product_cart.php?remove=<?php echo $row['id']; ?>" class="remove-btn">Remove</a>
                        </div>
                <?php
                    }
                }
                ?>
            </div>

            <div class="cart-summary">
                <div class="summary-row">
                    <span class="summary-label">Items (<?php echo $item_count; ?>)</span>
                    <span class="summary-value">₹<?php echo number_format($total); ?></span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Delivery</span>
                    <span class="summary-value" style="color: var(--accent);">Free</span>
                </div>
                <div class="summary-row total">
                    <span class="summary-label">Total</span>
                    <span class="summary-value">₹<?php echo number_format($total); ?></span>
                </div>
                <a href="payment.php" class="checkout-btn">Proceed to Payment →</a>
            </div>

        <?php } else { ?>
            <div class="empty-cart">
                <div class="empty-icon">🛒</div>
                <h2>Your cart is empty</h2>
                <p>Looks like you haven't added anything yet. Let's fix that!</p>
                <a href="landing.php" class="shop-btn">Start Shopping</a>
            </div>
        <?php } ?>
    </div>
</body>

</html>