<?php
include "db.php";

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=entry_report.xls");

echo "S.No\tName\tStudent ID\tDepartment\tEntry Time\tExit Time\tStatus\n";

$query = "
SELECT 
    e.serial_no,
    s.name,
    s.student_id,
    s.department,
    e.entry_time,
    e.exit_time,
    e.status
FROM entry_log e
JOIN students s ON e.uid = s.uid
ORDER BY e.serial_no DESC
";

$data = $conn->query($query);

while ($row = $data->fetch_assoc()) {
    echo "{$row['serial_no']}\t{$row['name']}\t{$row['student_id']}\t{$row['department']}\t{$row['entry_time']}\t{$row['exit_time']}\t{$row['status']}\n";
}
?>
