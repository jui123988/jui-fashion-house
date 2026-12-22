<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['customer_name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    $sql = "INSERT INTO contact_messages
        (customer_name, email, customer_email, message)
        VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $email, $message);

    if (mysqli_stmt_execute($stmt)) {
        echo "Message Sent Successfully!";
    } else {
        echo "Message Sending Failed!";
    }

    mysqli_stmt_close($stmt);

} else {
    echo "Invalid Request!";
}
?>