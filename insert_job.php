<?php
session_start();
include 'connect.php';

$company_id = $_SESSION['company_id'];

$title = $_POST['job_title'];
$desc = $_POST['description'];
$salary = $_POST['salary'];
$location = $_POST['location'];
$cgpa = $_POST['cgpa'];

$sql = "INSERT INTO jobs (company_id, job_title, description, salary, location, min_cgpa)
VALUES ('$company_id','$title','$desc','$salary','$location','$cgpa')";

if ($conn->query($sql)) {
    header("Location: post_job.php?status=success");
    exit();
} else {
    header("Location: post_job.php?status=error");
    exit();
}
?>