<?php
include 'includes/auth_check.php';
include 'includes/header.php';
include 'config/db.php';

// Fetch all orders from the database
$sql = "SELECT * FROM orders ORDER BY order_date DESC";
$result = mysqli_query($conn, $sql);
?>

<h2>Manage Orders</h2>

<table class="product-table">
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Customer Name</th>
            <th>Total Price</th>
            <th>Order Status</th>
            <th>Order Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>#" . $row['id'] . "</td>";
                echo "<td>" . $row['customer_name'] . "</td>";
                echo "<td>$" . number_format($row['total_price'], 2) . "</td>";
                echo "<td>" . $row['order_status'] . "</td>";
                echo "<td>" . date('F j, Y, g:i a', strtotime($row['order_date'])) . "</td>";
                echo "<td>
                        <a href='order_details.php?id=" . $row['id'] . "' class='action-btn btn-primary'>View Details</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No orders found.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
include 'includes/footer.php';
?>