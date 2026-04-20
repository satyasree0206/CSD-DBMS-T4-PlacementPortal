<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['company_id'])) {
    header("Location: company_login.html");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
<h2>Company Dashboard</h2>

<a href="post_job.php">Post New Job</a>

</div>

</body>
</html>