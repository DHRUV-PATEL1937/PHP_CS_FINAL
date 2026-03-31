<?php
require_once 'db/db.php';
$db = new Database();

// Final verified Unsplash photo IDs from direct browsing
$fixes = [
    // 4. USB Cable - white USB cable on white background
    4  => 'https://images.unsplash.com/photo-1639675960002-2f414c58ed79?w=600&auto=format&fit=crop&q=80',
    // 11. Webcam - webcam device on monitor
    11 => 'https://images.unsplash.com/photo-1762681290673-ba1ad4ea0875?w=600&auto=format&fit=crop&q=80',
];

echo "<h2>Final Fix — USB Cable &amp; Webcam...</h2>";
foreach ($fixes as $id => $image) {
    $sql = "UPDATE products SET image = '" . mysqli_real_escape_string($db->conn, $image) . "' WHERE id = $id";
    if (mysqli_query($db->conn, $sql)) {
        echo "<p style='color:green;'>✅ Product $id fixed</p>";
    } else {
        echo "<p style='color:red;'>❌ Product $id failed: " . mysqli_error($db->conn) . "</p>";
    }
}
echo "<hr><p><a href='landing.php'>Go to Landing Page →</a></p>";
?>
