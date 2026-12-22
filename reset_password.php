<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $new_password = $_POST['new_password'];

    if (strlen($new_password) < 6) {
        $message = "Password must be at least 6 characters!";
    } else {

        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        $sql = "UPDATE users SET password = ? WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "ss", $hashed_password, $email);

        if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
            $message = "Password Changed Successfully!";
        } else {
            $message = "Email Not Found or Password Unchanged!";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body>

<h2>Set New Password</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">
    <input type="email" name="email"
           placeholder="Registered Email" required>
    <br><br>

    <input type="password" name="new_password"
           placeholder="New Password (Minimum 6 characters)"
           required>
    <br><br>

    <button type="submit">Change Password</button>
</form>

</body>
</html>