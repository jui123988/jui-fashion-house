<?php
include 'db.php';

$message = "";
$product = null;

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = (int) $_POST['id'];
    $name = trim($_POST['product_name']);
    $category = trim($_POST['category']);
    $price = $_POST['price'];
    $description = trim($_POST['description']);
    $image = trim($_POST['image']);
    $stock = (int) $_POST['stock'];

    $sql = "UPDATE products
            SET product_name=?, category=?, price=?,
                description=?, image=?, stock=?
            WHERE id=?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "ssdssii",
        $name, $category, $price,
        $description, $image, $stock, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: view_products.php");
        exit();
    } else {
        $message = "Product Update Failed!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product - JUI FASHION HOUSE</title>
</head>
<body>

<h2>Edit Product</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<?php if ($product) { ?>

<form method="POST">

    <input type="hidden" name="id"
    value="<?php echo $product['id']; ?>">

    <input type="text" name="product_name"
    value="<?php echo htmlspecialchars($product['product_name']); ?>"
    required>
    <br><br>

    <input type="text" name="category"
    value="<?php echo htmlspecialchars($product['category']); ?>"
    required>
    <br><br>

    <input type="number" name="price"
    value="<?php echo $product['price']; ?>"
    step="0.01" min="0" required>
    <br><br>

    <textarea name="description"><?php
    echo htmlspecialchars($product['description'] ?? '');
    ?></textarea>
    <br><br>

    <input type="text" name="image"
    value="<?php echo htmlspecialchars($product['image'] ?? ''); ?>">
    <br><br>

    <input type="number" name="stock"
    value="<?php echo $product['stock']; ?>"
    min="0" required>
    <br><br>

    <button type="submit">Update Product</button>

</form>

<?php } else { ?>

<p>Product Not Found!</p>

<?php } ?>

</body>
</html>