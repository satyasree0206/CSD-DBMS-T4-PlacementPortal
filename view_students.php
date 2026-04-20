<?php
include 'connect.php';

$sql = "SELECT students.name, students.email, jobs.job_title, companies.company_name, applications.status,applications.resume
FROM applications
JOIN students ON applications.student_id = students.student_id
JOIN jobs ON applications.job_id = jobs.job_id
JOIN companies ON jobs.company_id = companies.company_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Applications</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2 style="text-align:center;">Student Applications</h2>
<div style="text-align:center;">
    <a href="index.html">Home</a>
</div>

<table>
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Job</th>
    <th>Company</th>
    <th>Status</th>
    <th>resume</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['job_title']; ?></td>
    <td><?php echo $row['company_name']; ?></td>
    <td><?php echo $row['status']; ?></td>
    
    <td>
        <?php if (!empty($row['resume'])) { ?>
            <a href="uploads/<?php echo $row['resume']; ?>" target="_blank">View</a>
        <?php } else { ?>
            No File
        <?php } ?>
    </td>
</tr>
<?php } ?>

  

</table>

</body>
</html>