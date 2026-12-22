<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, phone, password)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $phone, $password);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Registration Successful!";
    } else {
        $message = "Registration Failed: Email may already exist.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>JUI FASHION HOUSE - Registration</title>
</head>
<body>

<h2>Customer Registration</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST" action="">

    <input type="text" name="name" placeholder="Your Name" required>
    <br><br>

    <input type="email" name="email" placeholder="Your Email" required>
    <br><br>

    <input type="text" name="phone" placeholder="Phone Number">
    <br><br>

    <input type="password" name="password" placeholder="Password" required>
    <br><br>

    <button type="submit">Register</button>

</form>

</body>
</html>