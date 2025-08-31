<?php
include 'includes/auth_check.php';
include 'includes/header.php';
include 'config/db.php';

// --- Search & Pagination Logic Starts Here ---

$results_per_page = 10;

// 2. Updated SQL query to include stock_status
$sql = "SELECT 
            p.id, 
            p.name, 
            p.price, 
            p.stock_status,
            p.image, 
            c.name AS category_name 
        FROM 
            products AS p 
        LEFT JOIN 
            categories AS c ON p.category_id = c.id";

$search_term = '';
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_term = mysqli_real_escape_string($conn, $_GET['search']);
    $sql .= " WHERE p.name LIKE '%$search_term%'";
}

$total_result_query = mysqli_query($conn, $sql);
$number_of_results = mysqli_num_rows($total_result_query);
$number_of_pages = ceil($number_of_results / $results_per_page);

if (!isset($_GET['page'])) {
    $page = 1;
} else {
    $page = $_GET['page'];
}

$this_page_first_result = ($page - 1) * $results_per_page;
$sql .= " ORDER BY p.id DESC LIMIT " . $this_page_first_result . "," . $results_per_page;
$result = mysqli_query($conn, $sql);

// --- Search & Pagination Logic Ends Here ---
?>

<h2>View Products</h2>

<form action="view_products.php" method="GET" class="form-style" style="max-width: 100%; margin-bottom: 20px; padding: 15px;">
    <div class="form-group" style="display: flex; gap: 10px; margin-bottom: 0;">
        <input type="text" name="search" placeholder="Search by product name..." value="<?php echo htmlspecialchars($search_term); ?>" style="flex-grow: 1;">
        <button type="submit" class="btn btn-primary">Search</button>
    </div>
</form>

<table class="product-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Status</th> <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>";
                if (!empty($row['image'])) {
                    echo "<img src='uploads/" . $row['image'] . "' alt='" . $row['name'] . "' class='product-image-thumbnail'>";
                } else {
                    echo "No Image";
                }
                echo "</td>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . ($row['category_name'] ?? 'N/A') . "</td>";
                echo "<td>$" . number_format($row['price'], 2) . "</td>";
                
                // === Display the stock status badge ===
                echo "<td>";
                if ($row['stock_status'] == 'In Stock') {
                    echo "<span class='status-badge status-in-stock'>In Stock</span>";
                } else {
                    echo "<span class='status-badge status-out-of-stock'>Out of Stock</span>";
                }
                echo "</td>";
                // ===================================

                echo "<td>
                        <a href='edit_product.php?id=" . $row['id'] . "' class='action-btn btn-success'>Edit</a>
                        <a href='delete_product.php?id=" . $row['id'] . "' onclick=\"return confirm('Are you sure?');\" class='action-btn btn-danger'>Delete</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No products found.</td></tr>"; // Colspan updated to 7
        }
        ?>
    </tbody>
</table>

<div class="pagination">
    <?php
    for ($page_loop = 1; $page_loop <= $number_of_pages; $page_loop++) {
        $search_param = (!empty($search_term)) ? '&search=' . urlencode($search_term) : '';
        if ($page_loop == $page) {
            echo '<a href="view_products.php?page=' . $page_loop . $search_param . '" class="active">' . $page_loop . '</a> ';
        } else {
            echo '<a href="view_products.php?page=' . $page_loop . $search_param . '">' . $page_loop . '</a> ';
        }
    }
    ?>
</div>

<?php
include 'includes/footer.php';
?>