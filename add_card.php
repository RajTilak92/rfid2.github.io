<?php
include "db.php";

$uid = $_POST['uid'];
$name = $_POST['name'];
$student_id = $_POST['student_id'];
$year = $_POST['year'];
$phone = $_POST['phone'];
$gender = $_POST['gender'];
$room = $_POST['room'];
$dept = $_POST['department'];
$branch = $_POST['branch'];

$conn->query("INSERT INTO students
(uid, name, student_id, year, phone_no, gender, room_no, department, branch, current_status)
VALUES
('$uid','$name','$student_id','$year','$phone','$gender','$room','$dept','$branch','Outside')");


echo "CARD ADDED";

?>
