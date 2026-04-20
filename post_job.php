<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
<h2>Post Job</h2>
<div id="message"></div>
<form action="insert_job.php" method="post">

<input type="text" name="job_title" placeholder="Job Title" required>

<textarea name="description" placeholder="Job Description" required></textarea>

<input type="text" name="salary" placeholder="Salary">

<input type="text" name="location" placeholder="Location">

<input type="text" name="cgpa" placeholder="Minimum CGPA">

<input type="submit" value="Post Job">

</form>

<div style="text-align:center;">
    <a href="index.html">Home</a>
</div>

<script>
const params = new URLSearchParams(window.location.search);
const msg = document.getElementById("message");

if (params.get("status") === "success") {
    msg.innerHTML = "<p style='color:green;'>Job Posted Successfully!</p>";
}

if (params.get("status") === "error") {
    msg.innerHTML = "<p style='color:red;'>Error posting job!</p>";
}
</script>
</div>

</body>
</html>