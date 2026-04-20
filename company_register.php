<?php
include 'connect.php';

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$location = $_POST['location'];

$sql = "INSERT INTO companies (company_name,email,password,location)
VALUES ('$name','$email','$password','$location')";

if ($conn->query($sql)) {
    header("Location: company_login.html?registered=1");
    exit();
} else {
    header("Location: company_register.html?error=1");
    exit();
}
?>