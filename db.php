<?php
$conn = new mysqli("localhost", "root", "", "college_gate2");

if ($conn->connect_error) {
    die("Database Connection Failed");
}
?>
