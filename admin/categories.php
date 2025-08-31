<?php
include 'includes/auth_check.php';
include 'includes/header.php';
include 'config/db.php';

$message = '';

// Handle adding a new category
if (isset($_POST['add_category'])) {
    $category_name = $_POST['category_name'];
    if (!empty($category_name)) {
        $sql = "INSERT INTO categories (name) VALUES ('$category_name')";
        if (mysqli_query($conn, $sql)) {
            $message = "<p class='alert alert-success'>Category added successfully!</p>";
        } else {
            $message = "<p class='alert alert-danger'>Error: This category might already exist.</p>";
        }
    }
}

// Handle deleting a category
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql = "DELETE FROM categories WHERE id = $delete_id";
    if (mysqli_query($conn, $sql)) {
        header("Location: categories.php"); // Redirect to refresh the page
        exit();
    }
}

// Fetch all categories to display in the table
$categories_result = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
?>

<h2>Manage Categories</h2>

<?php echo $message; ?>

<form action="categories.php" method="POST" class="form-style" style="max-width: 100%; margin-bottom: 30px;">
    <div class="form-group" style="display: flex; gap: 15px; align-items: flex-end;">
        <div style="flex-grow: 1;">
            <label for="category_name">New Category Name:</label>
            <input type="text" id="category_name" name="category_name" required>
        </div>
        <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
    </div>
</form>

<table class="product-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Category Name</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (mysqli_num_rows($categories_result) > 0) {
            while($row = mysqli_fetch_assoc($categories_result)) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>
                        <a href='categories.php?delete_id=" . $row['id'] . "' onclick=\"return confirm('Are you sure?');\" class='action-btn btn-danger'>Delete</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No categories found.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
include 'includes/footer.php';
?>