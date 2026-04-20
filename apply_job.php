<?php
session_start();
include 'connect.php';

$job_id = $_POST['job_id'];
$student_id = $_SESSION['student_id'];

// Upload resume
$resume = $_FILES['resume']['name'];
$temp = $_FILES['resume']['tmp_name'];

move_uploaded_file($temp, "uploads/" . $resume);

// Check duplicate
$check = "SELECT * FROM applications 
WHERE student_id='$student_id' AND job_id='$job_id'";
$res = $conn->query($check);

if ($res->num_rows > 0) {
    header("Location: apply_form.php?id=$job_id&status=exists");
    exit();
} else {

    $sql = "INSERT INTO applications 
    (student_id, job_id, status, resume)
    VALUES 
    ('$student_id','$job_id','Applied','$resume')";

    if ($conn->query($sql)) {
        header("Location: apply_form.php?id=$job_id&status=success");
        exit();
    } else {
        header("Location: apply_form.php?id=$job_id&status=error");
        exit();
    }
}
?>