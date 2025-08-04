<?php
include('../db.php');

$id=$_COOKIE['Id'];
$query=mysqli_query($con,"INSERT INTO event( unique_id, e_Title, e_date, e_Details, image) VALUES ($id,
'".$_POST['eventTitle']."','".date("Y-m-d")."','".$_POST['eventDesc']."','".$_POST['eventImage']."')");


$arry['status']="Added";
echo json_encode($arry);
exit;


?>