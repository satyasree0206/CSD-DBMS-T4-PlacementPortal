<?php
include 'connect.php';

$job_id = $_GET['id'];

$sql = "SELECT students.name, students.email, applications.status
FROM applications
JOIN students ON applications.student_id = students.student_id
WHERE applications.job_id = '$job_id'";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2 style="text-align:center;">Applicants</h2>
<div style="text-align:center;">
    <a href="index.html">Home</a>
</div>

<table>
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Status</th>
    
</tr>

<?php
while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['status']}</td>
        
    </tr>";
}
?>

</table>

</body>
</html>