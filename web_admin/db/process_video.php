<?php
include('../db.php');

$config["destination_folder"] = '../upload/video/';

if(!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    exit;
}

$videoPaths = array();

foreach ($_FILES['__files']['tmp_name'] as $key => $tempFilePath) {
    $fileName = $_FILES['__files']['name'][$key];
    $targetFilePath = $config["destination_folder"] . $fileName;

    move_uploaded_file($tempFilePath, $targetFilePath);

    $videoPaths[] =  $fileName;
}

$videoPathsString = implode(',', $videoPaths);
$detail = mysqli_real_escape_string($con, $_POST['detail']);

$qry2 = mysqli_query($con, "INSERT INTO videolist (video, detail) VALUES ('$videoPathsString', '$detail')");
?>
