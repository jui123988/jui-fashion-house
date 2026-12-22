<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JUI FASHION HOUSE - Dashboard</title>
</head>
<body>

    <h1>JUI FASHION HOUSE</h1>

    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>

    <p>You have successfully logged in.</p>

    <a href="index.php">Go to Home</a>

    <br><br>

    <a href="logout.php">Logout</a>

</body>
</html>