<?php
session_start();
include 'db.php';

$message = "";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cart = json_decode($_POST['cart_data'], true);

    if (empty($cart) || !is_array($cart)) {
        $message = "Your Cart is Empty!";
    } else {

        mysqli_begin_transaction($conn);

        try {
            $total_amount = 0;
            $items = [];

            foreach ($cart as $item) {
                $name = $item['name'];

                $stmt = mysqli_prepare(
                    $conn,
                    "SELECT id, price FROM products WHERE product_name = ?"
                );

                mysqli_stmt_bind_param($stmt, "s", $name);
                mysqli_stmt_execute($stmt);

                $result = mysqli_stmt_get_result($stmt);
                $product = mysqli_fetch_assoc($result);

                mysqli_stmt_close($stmt);

                if (!$product) {
                    throw new Exception($name . " Database-e paoa jayni. Admin theke product add korte hobe.");
                }

                $items[] = [
                    'product_id' => $product['id'],
                    'price' => $product['price']
                ];

                $total_amount += $product['price'];
            }

            $user_id = $_SESSION['user_id'];

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO orders (user_id, total_amount) VALUES (?, ?)"
            );

            mysqli_stmt_bind_param($stmt, "id", $user_id, $total_amount);
            mysqli_stmt_execute($stmt);

            $order_id = mysqli_insert_id($conn);
            mysqli_stmt_close($stmt);

            foreach ($items as $item) {
                $stmt = mysqli_prepare(
                    $conn,
                    "INSERT INTO order_items (order_id, product_id, quantity, price)
                     VALUES (?, ?, 1, ?)"
                );

                mysqli_stmt_bind_param(
                    $stmt,
                    "iid",
                    $order_id,
                    $item['product_id'],
                    $item['price']
                );

                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }

            mysqli_commit($conn);

            $message = "Order Placed Successfully! Order ID: " . $order_id;

        } catch (Exception $e) {
            mysqli_rollback($conn);
            $message = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout - JUI FASHION HOUSE</title>
</head>
<body>

<h1>JUI FASHION HOUSE</h1>
<h2>Checkout</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST" id="checkoutForm">
    <input type="hidden" name="cart_data" id="cartData">
    <button type="submit">Place Order</button>
</form>

<script>
const cart = JSON.parse(localStorage.getItem("checkoutCart") || "[]");

document.getElementById("cartData").value = JSON.stringify(cart);
</script>

</body>
</html>