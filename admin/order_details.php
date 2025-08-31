<?php
include 'includes/auth_check.php';
include 'includes/header.php';
include 'config/db.php';

// Check if an order ID is provided in the URL
if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit();
}

$order_id = $_GET['id'];

// --- Handle Status Update Form Submission ---
if (isset($_POST['update_status'])) {
    $new_status = mysqli_real_escape_string($conn, $_POST['order_status']);
    $update_sql = "UPDATE orders SET order_status = '$new_status' WHERE id = $order_id";
    if (mysqli_query($conn, $update_sql)) {
        // Refresh the page to show the new status by redirecting
        header("Location: order_details.php?id=" . $order_id);
        exit();
    }
}
// -----------------------------------------

// --- 1. Fetch the main order details ---
$order_sql = "SELECT * FROM orders WHERE id = $order_id";
$order_result = mysqli_query($conn, $order_sql);
$order = mysqli_fetch_assoc($order_result);

// --- 2. Fetch the items for this order ---
$items_sql = "SELECT oi.*, p.name as product_name 
              FROM order_items as oi
              JOIN products as p ON oi.product_id = p.id
              WHERE oi.order_id = $order_id";
$items_result = mysqli_query($conn, $items_sql);

?>

<h2>Order Details: #<?php echo $order['id']; ?></h2>

<div class="card" style="text-align: left; margin-bottom: 30px;">
    <h3>Customer Information</h3>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($order['customer_email']); ?></p>
    <p><strong>Shipping Address:</strong> <?php echo htmlspecialchars($order['customer_address']); ?></p>
    <hr style="margin: 15px 0;">
    <h3>Order Summary</h3>
    <p><strong>Order Date:</strong> <?php echo date('F j, Y, g:i a', strtotime($order['order_date'])); ?></p>
    <p><strong>Order Status:</strong> <?php echo htmlspecialchars($order['order_status']); ?></p>
    <p><strong>Total Price:</strong> $<?php echo number_format($order['total_price'], 2); ?></p>
</div>

<div class="card" style="text-align: left; margin-bottom: 30px;">
    <h3>Update Order Status</h3>
    <form action="order_details.php?id=<?php echo $order_id; ?>" method="POST" class="form-style" style="box-shadow: none; padding: 0; max-width: 100%;">
        <div class="form-group" style="display: flex; gap: 15px; align-items: center;">
            <select name="order_status" style="flex-grow: 1;">
                <option value="Pending" <?php if($order['order_status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                <option value="Shipped" <?php if($order['order_status'] == 'Shipped') echo 'selected'; ?>>Shipped</option>
                <option value="Delivered" <?php if($order['order_status'] == 'Delivered') echo 'selected'; ?>>Delivered</option>
                <option value="Cancelled" <?php if($order['order_status'] == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
            </select>
            <button type="submit" name="update_status" class="btn btn-primary">Update</button>
        </div>
    </form>
</div>

<h3>Products in this Order</h3>
<table class="product-table">
    <thead>
        <tr>
            <th>Product Name</th>
            <th>Quantity</th>
            <th>Price per Item</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (mysqli_num_rows($items_result) > 0) {
            while($item = mysqli_fetch_assoc($items_result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($item['product_name']) . "</td>";
                echo "<td>" . $item['quantity'] . "</td>";
                echo "<td>$" . number_format($item['price'], 2) . "</td>";
                echo "<td>$" . number_format($item['price'] * $item['quantity'], 2) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No items found for this order.</td></tr>";
        }
        ?>
    </tbody>
</table>


<?php
include 'includes/footer.php';
?>