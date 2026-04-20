<?php
session_start();
include 'connect.php';

$job_id = $_GET['id'];
$student_id = $_SESSION['student_id'];

// Get student details
$sql = "SELECT * FROM students WHERE student_id='$student_id'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
<h2>Apply for Job</h2>
<div id="message"></div>
<form action="apply_job.php" method="post" enctype="multipart/form-data">

<input type="hidden" name="job_id" value="<?php echo $job_id; ?>">

<!-- Student Details -->
<input type="text" value="<?php echo $row['name']; ?>" disabled>
<input type="email" value="<?php echo $row['email']; ?>" disabled>
<input type="text" value="<?php echo $row['branch']; ?>" disabled>

<!-- Resume Upload -->
<label>Upload Resume</label>
<input type="file" name="resume" required>

<input type="submit" value="Submit Application">

</form>
<script>
const params = new URLSearchParams(window.location.search);
const msg = document.getElementById("message");

if (params.get("status") === "success") {
    msg.innerHTML = "<p style='color:green;'>Applied Successfully!</p>";
}

if (params.get("status") === "exists") {
    msg.innerHTML = "<p style='color:red;'>You already applied for this job!</p>";
}

if (params.get("status") === "error") {
    msg.innerHTML = "<p style='color:red;'>Something went wrong!</p>";
}
</script>
</div>

</body>
</html>