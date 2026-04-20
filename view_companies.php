<?php
include 'connect.php';

$sql = "SELECT companies.company_id, companies.company_name, companies.email, companies.location, 
COUNT(jobs.job_id) AS total_jobs
FROM companies
LEFT JOIN jobs ON companies.company_id = jobs.company_id
GROUP BY companies.company_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Companies</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2 style="text-align:center;">Registered Companies</h2>
<div style="text-align:center;">
    <a href="index.html">Home</a>
</div>

<table>
<tr>
    <th>Company Name</th>
    <th>Email</th>
    <th>Location</th>
    <th>Total Jobs</th>
</tr>

<?php
while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>
            <a href='company_jobs.php?id={$row['company_id']}'>
                {$row['company_name']}
            </a>
        </td>
        <td>{$row['email']}</td>
        <td>{$row['location']}</td>
        <td>{$row['total_jobs']}</td>
    </tr>";
}
?>

</table>

</body>
</html>