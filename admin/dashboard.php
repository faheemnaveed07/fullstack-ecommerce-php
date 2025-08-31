<?php
include 'includes/auth_check.php';
include 'includes/header.php';
include 'config/db.php';

// --- Get Dynamic Stats from Database ---

// 1. Count Total Products
$product_query = "SELECT COUNT(*) as total_products FROM products";
$product_result = mysqli_query($conn, $product_query);
$product_count = mysqli_fetch_assoc($product_result)['total_products'];

// 2. Count Total Categories
$category_query = "SELECT COUNT(*) as total_categories FROM categories";
$category_result = mysqli_query($conn, $category_query);
$category_count = mysqli_fetch_assoc($category_result)['total_categories'];
// 3. Count Total Orders
$order_query = "SELECT COUNT(*) as total_orders FROM orders";
$order_result = mysqli_query($conn, $order_query);
$order_count = mysqli_fetch_assoc($order_result)['total_orders'];

// You can add more queries here later (e.g., for orders)

?>

<h2>Dashboard</h2>

<div class="dashboard-cards">
    <div class="card">
        <div class="card-icon" style="background-color: #e7f0ff;">
            <i class="fas fa-box" style="color: #0d6efd;"></i>
        </div>
        <h3>Total Products</h3>
        <p><?php echo $product_count; ?></p>
    </div>

    <div class="card">
        <div class="card-icon" style="background-color: #e8f3ee;">
            <i class="fas fa-tags" style="color: #198754;"></i>
        </div>
        <h3>Total Categories</h3>
        <p><?php echo $category_count; ?></p>
    </div>

    <div class="card">
        <div class="card-icon" style="background-color: #fff9e7;">
            <i class="fas fa-shopping-cart" style="color: #ffc107;"></i>
        </div>
        <h3>Total Orders</h3>
        <p><?php echo $order_count; ?></p>
    </div>
</div>

<?php
include 'includes/footer.php';
?>