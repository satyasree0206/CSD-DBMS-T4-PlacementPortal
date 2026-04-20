<?php
session_start();
include 'connect.php';

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM companies WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    $_SESSION['company_id'] = $row['company_id'];

    header("Location: company_dashboard.php");
    exit();
} else {
    header("Location: company_login.html?error=1");
    exit();
}
?>