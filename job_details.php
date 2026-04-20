<?php
include 'connect.php';

$job_id = $_GET['id'];

$sql = "SELECT jobs.job_title, jobs.description, jobs.salary, jobs.location,
jobs.min_cgpa, jobs.required_branch,
companies.company_name, companies.location AS company_location
FROM jobs
JOIN companies ON jobs.company_id = companies.company_id
WHERE jobs.job_id='$job_id'";

$result = $conn->query($sql);
$row = $result->fetch_assoc();
session_start();

$student_id = $_SESSION['student_id'];

$student_sql = "SELECT * FROM students WHERE student_id='$student_id'";
$student_result = $conn->query($student_sql);
$student = $student_result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
<h2>Job Details</h2>

<p><strong>Company:</strong> <?php echo $row['company_name']; ?></p>
<p><strong>Company Location:</strong> <?php echo $row['company_location']; ?></p>

<p><strong>Job Role:</strong> <?php echo $row['job_title']; ?></p>
<p><strong>Description:</strong> <?php echo $row['description']; ?></p>
<p><strong>Salary:</strong> <?php echo $row['salary']; ?></p>
<p><strong>Job Location:</strong> <?php echo $row['location']; ?></p>
<p><strong>Eligibility Criteria:</strong></p>
<p>Minimum CGPA: <?php echo $row['min_cgpa']; ?></p>



<br>

<a href="apply_form.php?id=<?php echo $job_id; ?>">Apply Now</a>

</div>

</body>
</html>