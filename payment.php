<?php
session_start();
require_once 'db/db.php';

if (!isset($_SESSION['username'])) {
    echo "<script>alert('Please login first!'); window.location.href='login.php';</script>";
    exit;
}

if (empty($_SESSION['cart'])) {
    echo "<script>alert('Your cart is empty!'); window.location.href='landing.php';</script>";
    exit;
}

$db = new Database();

// Calculate cart items and total
$cart_items = [];
$total = 0;
foreach ($_SESSION['cart'] as $product_id) {
    $sql = "SELECT * FROM products WHERE id = '$product_id'";
    $result = mysqli_query($db->conn, $sql);
    $row = mysqli_fetch_assoc($result);
    if ($row) {
        $cart_items[] = $row;
        $total += $row['price'];
    }
}

// Handle payment submission
if (isset($_POST['pay_now'])) {
    $username = $_SESSION['username'];
    $name = $_POST['fullname'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $pincode = $_POST['pincode'];
    $payment_method = $_POST['payment_method'];

    // Create orders table if it doesn't exist
    $create_table = "CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100),
        fullname VARCHAR(100),
        address VARCHAR(255),
        city VARCHAR(100),
        pincode VARCHAR(10),
        payment_method VARCHAR(50),
        items TEXT,
        total INT,
        order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    mysqli_query($db->conn, $create_table);

    // Store product names as comma-separated string
    $item_names = [];
    foreach ($cart_items as $item) {
        $item_names[] = $item['name'];
    }
    $items_str = implode(', ', $item_names);

    $sql = "INSERT INTO orders (username, fullname, address, city, pincode, payment_method, items, total) 
            VALUES ('$username', '$name', '$address', '$city', '$pincode', '$payment_method', '$items_str', '$total')";

    $result = mysqli_query($db->conn, $sql);

    if ($result) {
        $_SESSION['cart'] = [];
        echo "<script>alert('Payment successful! Your order has been placed.'); window.location.href='landing.php';</script>";
        exit;
    } else {
        echo "<script>alert('Payment failed! Please try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <link rel="stylesheet" href="./styles/payment.css">
</head>

<body class="payment-page">
    <div class="payment-container">
        <div class="order-summary">
            <h2>Order Summary</h2>
            <div class="order-items">
                <?php foreach ($cart_items as $item) { ?>
                    <div class="order-item">
                        <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                        <div class="item-details">
                            <h4><?php echo $item['name']; ?></h4>
                            <p class="item-price">₹<?php echo $item['price']; ?></p>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <div class="order-total">
                <span>Total</span>
                <span class="total-amount">₹<?php echo $total; ?></span>
            </div>
        </div>

        <div class="payment-form-section">
            <h2>Payment Details</h2>
            <form method="post" action="payment.php" id="payment-form">

                <div class="form-group">
                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label for="address">Delivery Address</label>
                    <textarea id="address" name="address" placeholder="Enter your full address" rows="3" required></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" placeholder="City" required>
                    </div>
                    <div class="form-group">
                        <label for="pincode">Pincode</label>
                        <input type="text" id="pincode" name="pincode" placeholder="Pincode" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Payment Method</label>
                    <div class="payment-methods">
                        <label class="method-option">
                            <input type="radio" name="payment_method" value="COD" checked>
                            <div class="method-card">
                                <span class="method-icon">📦</span>
                                <span>Cash on Delivery</span>
                            </div>
                        </label>
                        <label class="method-option">
                            <input type="radio" name="payment_method" value="UPI">
                            <div class="method-card">
                                <span class="method-icon">📱</span>
                                <span>UPI</span>
                            </div>
                        </label>
                        <label class="method-option">
                            <input type="radio" name="payment_method" value="Card">
                            <div class="method-card">
                                <span class="method-icon">💳</span>
                                <span>Credit/Debit Card</span>
                            </div>
                        </label>
                    </div>
                </div>

                <button type="submit" name="pay_now" class="pay-btn">
                    Pay ₹<?php echo $total; ?>
                </button>
            </form>
        </div>
    </div>

    <a href="product_cart.php" class="back-link">← Back to Cart</a>
</body>

</html>
