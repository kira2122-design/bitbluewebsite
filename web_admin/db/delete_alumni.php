<?php 
 
include('../db.php'); 
$reqData = json_decode($_POST['data'],true);
$alumniId = $reqData['alumniId'];

$query = mysqli_query($con , " DELETE FROM alumni WHERE Enroll = '{$alumniId}' "); 
if($query){
	echo 'success';
}else{
	echo 'failed';
}
 