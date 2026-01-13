<?php
date_default_timezone_set("Asia/Kolkata");

$folder = "photos/";
if (!file_exists($folder)) {
    mkdir($folder, 0777, true);
}

$filename = "IMG_" . date("Ymd_His") . ".jpg";
$filePath = $folder . $filename;

$data = file_get_contents("php://input");

if (file_put_contents($filePath, $data)) {
    echo "SUCCESS";
} else {
    echo "FAILED";
}
?>
