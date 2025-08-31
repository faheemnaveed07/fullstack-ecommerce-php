<?php
// Database connection file include karein
include 'config/db.php';

// Check karein ke URL mein 'id' hai ya nahi
if (isset($_GET['id'])) {
    
    // URL se product ki ID hasil karein
    $product_id = $_GET['id'];

    // Product ko delete karne ke liye SQL query
    $sql = "DELETE FROM products WHERE id = $product_id";

    // Query run karein
    if (mysqli_query($conn, $sql)) {
        // Agar delete ho jaye to wapis view_products.php par bhej dein
        header("Location: view_products.php");
        exit(); // Script ko yahin rok dein
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }

} else {
    // Agar URL mein ID na ho to
    echo "No product ID specified.";
}
?>