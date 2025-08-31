<?php
include 'includes/auth_check.php';
include 'includes/header.php';
include 'config/db.php';

$message = "";

// --- New: Fetch categories for the dropdown ---
$categories_result = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
// ---------------------------------------------

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_description = $_POST['product_description'];
    $category_id = $_POST['category_id'];
    $stock_status = $_POST['stock_status']; // Get the selected stock status

    $image_name = '';
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        $target_dir = "uploads/";
        $image_name = basename($_FILES["product_image"]["name"]);
        $target_file = $target_dir . $image_name;
        move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file);
    }

    // --- Updated the SQL INSERT query to include stock_status ---
    $sql = "INSERT INTO products (category_id, name, price, stock_status, description, image) VALUES ('$category_id', '$product_name', '$product_price', '$stock_status', '$product_description', '$image_name')";

    if (mysqli_query($conn, $sql)) {
        $message = "<p class='alert alert-success'>Product added successfully!</p>";
    } else {
        $message = "<p class='alert alert-danger'>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<h2>Add New Product</h2>

<?php echo $message; ?>

<form action="add_product.php" method="POST" class="form-style" enctype="multipart/form-data">

    <div class="form-group">
        <label for="category_id">Category:</label>
        <select id="category_id" name="category_id" required>
            <option value="">-- Select a Category --</option>
            <?php
            // Use a while loop to create dropdown options from the database
            while ($category = mysqli_fetch_assoc($categories_result)) {
                echo "<option value='" . $category['id'] . "'>" . $category['name'] . "</option>";
            }
            ?>
        </select>
    </div>

    <div class="form-group">
        <label for="product_name">Product Name:</label>
        <input type="text" id="product_name" name="product_name" required>
    </div>

    <div class="form-group">
        <label for="product_price">Price:</label>
        <input type="number" id="product_price" name="product_price" step="0.01" required>
    </div>

    <div class="form-group">
        <label>Stock Status:</label>
        <div style="display: flex; gap: 20px;">
            <label for="in_stock" style="font-weight: normal;"><input type="radio" id="in_stock" name="stock_status" value="In Stock" checked> In Stock</label>
            <label for="out_of_stock" style="font-weight: normal;"><input type="radio" id="out_of_stock" name="stock_status" value="Out of Stock"> Out of Stock</label>
        </div>
    </div>

    <div class="form-group">
        <label for="product_image">Product Image:</label>
        <input type="file" id="product_image" name="product_image" accept="image/png, image/jpeg, image/jpg" required>
    </div>
    
    <div class="form-group">
        <label for="product_description">Description:</label>
        <textarea id="product_description" name="product_description" rows="4"></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Add Product</button>
</form>

<?php
include 'includes/footer.php';
?>