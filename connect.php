<?php
$conn = new mysqli("localhost", "root", "", "placement_portal");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>