<?php
include 'connect.php';

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$phone = $_POST['phone'];
$branch = $_POST['branch'];
$student_roll = $_POST['student_roll'];
$year = $_POST['year'];

$sql = "INSERT INTO students (name,email,password,phone,branch,student_roll,year)
VALUES ('$name','$email','$password','$phone','$branch','$student_roll','$year')";
if ($conn->query($sql)) {
    header("Location: student_login.html?registered=1");
    exit();
} else {
    echo "Error";
}
?>