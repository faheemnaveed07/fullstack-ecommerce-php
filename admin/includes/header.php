<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="wrapper">
        <aside class="sidebar">
            <div class="logo">Admin Panel</div>
<nav>
    <ul>
        <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="categories.php"><i class="fas fa-tags"></i> Categories</a></li> 
        <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
        <li><a href="add_product.php"><i class="fas fa-plus-circle"></i> Add Product</a></li>
        <li><a href="view_products.php"><i class="fas fa-list"></i> View Products</a></li>
    </ul>
</nav>
        </aside>

        <div class="main-area">
            <header class="header">
                <h1>Dashboard</h1>
                <a href="logout.php" class="sign-out">Sign out</a>
            </header>
            <div class="content">