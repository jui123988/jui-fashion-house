<?php
include 'db.php';

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products - JUI FASHION HOUSE</title>
</head>
<body>

<h1>JUI FASHION HOUSE</h1>
<h2>All Products</h2>

<?php if (mysqli_num_rows($result) > 0) { ?>

    <?php while ($product = mysqli_fetch_assoc($result)) { ?>

        <div>
            <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>

            <p>Category: <?php echo htmlspecialchars($product['category']); ?></p>

            <p>Price: ৳<?php echo htmlspecialchars($product['price']); ?></p>

            <p>Description: <?php echo htmlspecialchars($product['description'] ?? ''); ?></p>

            <p>Stock: <?php echo htmlspecialchars($product['stock']); ?></p>

            <?php if (!empty($product['image'])) { ?>
                <img src="<?php echo htmlspecialchars($product['image']); ?>"
                     width="150" alt="Product Image">
            <?php } ?>

            <br><br>

            <a href="edit_product.php?id=<?php echo $product['id']; ?>">
                <button type="button">Edit Product</button>
            </a>

            <a href="delete_product.php?id=<?php echo $product['id']; ?>"
               onclick="return confirm('Are you sure you want to delete this product?');">
                <button type="button">Delete Product</button>
            </a>

            <hr>
        </div>

    <?php } ?>

<?php } else { ?>

    <p>No Products Found!</p>

<?php } ?>

</body>
</html>