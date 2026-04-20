<?php
session_start();
include 'connect.php';

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM students WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

if ($row = $result->fetch_assoc()) {
    $_SESSION['student_id'] = $row['student_id'];
    $_SESSION['email'] = $email;

    header("Location: student_dashboard.php");
    exit();
} else {
    header("Location: student_login.html?error=1");
exit();
}
?>