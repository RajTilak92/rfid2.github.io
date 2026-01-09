<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include "db.php";

/* DATE FILTER */
$where = "";
if (!empty($_GET['date'])) {
    $date = $_GET['date'];
    $where = "WHERE DATE(e.entry_time)='$date'";
}

/* DAILY COUNTS */
$today = date("Y-m-d");

$entryToday = $conn->query(
    "SELECT COUNT(*) c FROM entry_log WHERE DATE(entry_time)='$today'"
)->fetch_assoc()['c'];

$exitToday = $conn->query(
    "SELECT COUNT(*) c FROM entry_log WHERE DATE(exit_time)='$today'"
)->fetch_assoc()['c'];

$insideNow = $conn->query(
    "SELECT COUNT(*) c FROM students WHERE current_status='Inside'"
)->fetch_assoc()['c'];

/* DATA */
$data = $conn->query("
SELECT e.serial_no, s.name, s.student_id, s.department,
       e.entry_time, e.exit_time, e.status
FROM entry_log e
JOIN students s ON e.uid=s.uid
$where
ORDER BY e.serial_no DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
<meta http-equiv="refresh" content="60">
</head>

<body>
<div class="container">
<h2>College Gate Entry–Exit Dashboard</h2>

<div style="display:flex; gap:15px;">
    <div class="counter">📥 Entries Today: <b><?= $entryToday ?></b></div>
    <div class="counter">📤 Exits Today: <b><?= $exitToday ?></b></div>
    <div class="counter">🏫 Inside Now: <b><?= $insideNow ?></b></div>
</div>

<form method="GET">
    <input type="date" name="date">
    <button>Filter</button>
    <a class="button" href="dashboard.php">Reset</a>
</form>

<table>
<tr>
<th>S.No</th><th>Name</th><th>ID</th><th>Dept</th>
<th>Entry</th><th>Exit</th><th>Status</th>
</tr>

<?php while($r=$data->fetch_assoc()) { ?>
<tr>
<td><?= $r['serial_no'] ?></td>
<td><?= $r['name'] ?></td>
<td><?= $r['student_id'] ?></td>
<td><?= $r['department'] ?></td>
<td><?= $r['entry_time'] ?></td>
<td><?= $r['exit_time'] ?></td>
<td class="status-<?= $r['status'] ?>"><?= $r['status'] ?></td>
</tr>
<?php } ?>

</table>

<br>
<a class="button" href="add_card.html">➕ Add Student</a>
<a class="button" href="logout.php">🚪 Logout</a>

</div>
</body>
</html>
