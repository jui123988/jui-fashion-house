<?php
session_start();
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['product_name']);
    $category = trim($_POST['category']);
    $price = $_POST['price'];
    $description = trim($_POST['description']);
    $image = trim($_POST['image']);
    $stock = $_POST['stock'];

    $sql = "INSERT INTO products
            (product_name, category, price, description, image, stock)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssdssi",
        $name,
        $category,
        $price,
        $description,
        $image,
        $stock
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Product Added Successfully!";
    } else {
        $message = "Product Add Failed!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - JUI FASHION HOUSE</title>
</head>
<body>

    <h2>Add New Product</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <input type="text" name="product_name"
        placeholder="Product Name" required>
        <br><br>

        <input type="text" name="category"
        placeholder="Category" required>
        <br><br>

        <input type="number" name="price"
        placeholder="Price" step="0.01" min="0" required>
        <br><br>

        <textarea name="description"
        placeholder="Product Description"></textarea>
        <br><br>

        <input type="text" name="image"
        placeholder="Image URL">
        <br><br>

        <input type="number" name="stock"
        placeholder="Stock Quantity" min="0" required>
        <br><br>

        <button type="submit">Add Product</button>

    </form>

</body>
</html>