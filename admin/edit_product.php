<?php
include 'includes/auth_check.php';
include 'includes/header.php';
include 'config/db.php';

$product_id = $_GET['id'] ?? null;
$message = '';

// --- Fetch all categories for the dropdown ---
$categories_result = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
// ---------------------------------------------

// Handle form submission for updating the product
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_to_update = $_POST['product_id'];
    $updated_name = $_POST['product_name'];
    $updated_price = $_POST['product_price'];
    $updated_description = $_POST['product_description'];
    $updated_category_id = $_POST['category_id']; // Get updated category ID

    // --- Update the SQL UPDATE query to include category_id ---
    $sql = "UPDATE products SET 
                name='$updated_name', 
                price='$updated_price', 
                description='$updated_description', 
                category_id='$updated_category_id' 
            WHERE id=$id_to_update";

    if (mysqli_query($conn, $sql)) {
        header("Location: view_products.php");
        exit();
    } else {
        $message = "<p class='alert alert-danger'>Error updating record: " . mysqli_error($conn) . "</p>";
    }
}

// Fetch the current product's details to populate the form
if ($product_id) {
    $sql = "SELECT * FROM products WHERE id = $product_id";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) == 1) {
        $product = mysqli_fetch_assoc($result);
    } else {
        $message = "<p class='alert alert-warning'>Product not found.</p>";
    }
} else {
    header("Location: view_products.php");
    exit();
}
?>

<h2>Edit Product</h2>

<?php echo $message; ?>

<form action="edit_product.php?id=<?php echo $product_id; ?>" method="POST" class="form-style" enctype="multipart/form-data">
    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

    <div class="form-group">
        <label for="category_id">Category:</label>
        <select id="category_id" name="category_id" required>
            <option value="">-- Select a Category --</option>
            <?php
            // Loop through all categories to create dropdown options
            while ($category = mysqli_fetch_assoc($categories_result)) {
                // Check if the current category in the loop is the product's category
                $selected = ($category['id'] == $product['category_id']) ? 'selected' : '';
                echo "<option value='" . $category['id'] . "' $selected>" . $category['name'] . "</option>";
            }
            ?>
        </select>
    </div>
    <div class="form-group">
        <label for="product_name">Product Name:</label>
        <input type="text" id="product_name" name="product_name" value="<?php echo $product['name']; ?>" required>
    </div>
    <div class="form-group">
        <label for="product_price">Price:</label>
        <input type="number" id="product_price" name="product_price" step="0.01" value="<?php echo $product['price']; ?>" required>
    </div>
    <div class="form-group">
        <label for="product_description">Description:</label>
        <textarea id="product_description" name="product_description" rows="4"><?php echo $product['description']; ?></textarea>
    </div>
    
    <button type="submit" class="btn btn-primary">Update Product</button>
</form>

<?php
include 'includes/footer.php';
?>