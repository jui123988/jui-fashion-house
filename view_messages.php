<?php
include 'db.php';

$sql = "SELECT * FROM contact_messages ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Messages</title>
</head>
<body>

<h1>JUI FASHION HOUSE</h1>
<h2>Customer Messages</h2>

<?php if (mysqli_num_rows($result) > 0) { ?>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <div>
            <h3><?php echo htmlspecialchars($row['customer_name']); ?></h3>
            <p>Email: <?php echo htmlspecialchars($row['email']); ?></p>
            <p>Message: <?php echo htmlspecialchars($row['message']); ?></p>
            <p>Date: <?php echo htmlspecialchars($row['created_at']); ?></p>
            <hr>
        </div>

    <?php } ?>

<?php } else { ?>

    <p>No Messages Found!</p>

<?php } ?>

</body>
</html>