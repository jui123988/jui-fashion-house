<?php
include 'db.php';

$sql = "SELECT orders.id, users.name, users.email,
               orders.total_amount, orders.order_status,
               orders.order_date
        FROM orders
        LEFT JOIN users ON orders.user_id = users.id
        ORDER BY orders.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Orders - JUI FASHION HOUSE</title>
</head>
<body>

<h1>JUI FASHION HOUSE</h1>
<h2>Customer Orders</h2>

<?php if (mysqli_num_rows($result) > 0) { ?>

    <?php while ($order = mysqli_fetch_assoc($result)) { ?>

        <div>
            <h3>Order ID: <?php echo $order['id']; ?></h3>
            <p>Customer: <?php echo htmlspecialchars($order['name'] ?? 'Guest'); ?></p>
            <p>Email: <?php echo htmlspecialchars($order['email'] ?? ''); ?></p>
            <p>Total Amount: ৳<?php echo $order['total_amount']; ?></p>
            <p>Status: <?php echo htmlspecialchars($order['order_status']); ?></p>
            <p>Date: <?php echo $order['order_date']; ?></p>
            <hr>
        </div>

    <?php } ?>

<?php } else { ?>

    <p>No Orders Found!</p>

<?php } ?>

</body>
</html>