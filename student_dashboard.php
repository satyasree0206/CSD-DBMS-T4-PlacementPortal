<?php
session_start();
include 'connect.php';

$result = $conn->query("
SELECT jobs.job_id, jobs.job_title, jobs.location, companies.company_name
FROM jobs
JOIN companies ON jobs.company_id = companies.company_id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Welcome -->
<h2 style="text-align:center;">Welcome <?php echo $_SESSION['email']; ?></h2>
<div style="text-align:center;">
    <a href="index.html">Home</a>
</div>
<div style="text-align:center; margin-bottom:20px;">
    <a href="logout.php">Logout</a>
</div>

<!-- Job Table -->
<table>
<tr>
    <th>Company</th>
    <th>Job Role</th>
    <th>Location</th>
    <th>Action</th>
</tr>

<?php
while($row = $result->fetch_assoc()) {
    echo '<tr>
        <td>'.$row['company_name'].'</td>
        <td>'.$row['job_title'].'</td>
        <td>'.$row['location'].'</td>
        <td>
        <a href="job_details.php?id='.$row['job_id'].'">View Details</a>
        <a href="apply_form.php?id='.$row['job_id'].'">Apply</a></td>
    </tr>';
}
?>

</table>

</body>
</html>