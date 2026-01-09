<?php
include "db.php";

$uid = $_GET['uid'];
$time = date("Y-m-d H:i:s");

$student = $conn->query("SELECT * FROM students WHERE uid='$uid'");
if ($student->num_rows == 0) {
    echo "NEW";
    exit();
}

$s = $student->fetch_assoc();

if ($s['current_status'] == "Outside") {

    // ENTRY → always INSERT new row
    $conn->query("INSERT INTO entry_log (uid, entry_time, status)
                  VALUES ('$uid','$time','Inside')");

    $conn->query("UPDATE students SET current_status='Inside' WHERE uid='$uid'");
    echo "ENTRY";

} else {

    // EXIT → close last open entry
    $conn->query("UPDATE entry_log 
                  SET exit_time='$time', status='Outside'
                  WHERE uid='$uid' AND exit_time IS NULL
                  ORDER BY serial_no DESC LIMIT 1");

    $conn->query("UPDATE students SET current_status='Outside' WHERE uid='$uid'");
    echo "EXIT";
}
?>
