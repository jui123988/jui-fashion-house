<?php
include 'db.php';

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    $sql = "DELETE FROM products WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: view_products.php");
        exit();
    } else {
        echo "Product Delete Failed!";
    }

    mysqli_stmt_close($stmt);

} else {
    echo "Product ID Not Found!";
}
?>