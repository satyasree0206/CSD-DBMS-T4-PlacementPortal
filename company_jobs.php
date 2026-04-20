<?php
include 'connect.php';

$company_id = $_GET['id'];

// ✅ Updated Query (JOIN to get company location)
$sql = "SELECT jobs.job_id, jobs.job_title, jobs.location AS job_location, 
companies.location AS company_location
FROM jobs
JOIN companies ON jobs.company_id = companies.company_id
WHERE jobs.company_id='$company_id'";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2 style="text-align:center;">Company Jobs</h2>
<div style="text-align:center;">
    <a href="index.html">Home</a>
</div>

<table>
<tr>
    <th>Job Role</th>
    <th>Job Location</th>
    <th>Company Location</th>
    <th>Applicants</th>
</tr>

<?php
while($row = $result->fetch_assoc()) {

    $job_id = $row['job_id'];

    // Count applicants
    $count_sql = "SELECT COUNT(*) AS total FROM applications WHERE job_id='$job_id'";
    $count_result = $conn->query($count_sql);
    $count = $count_result->fetch_assoc()['total'];

    echo "<tr>
        <td>{$row['job_title']}</td>
        <td>{$row['job_location']}</td>
        <td>{$row['company_location']}</td>
        <td><a href='view_applicants.php?id={$job_id}'>$count</a></td>
    </tr>";
}
?>

</table>

</body>
</html>