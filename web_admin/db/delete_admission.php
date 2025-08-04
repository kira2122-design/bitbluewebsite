<?php 
 
include('../db.php'); 
$reqData = json_decode($_POST['data'],true);
$stdId = $reqData['stdId'];

$query = mysqli_query($con , " DELETE FROM admission WHERE Enroll = '{$stdId}' "); 
if($query){
	echo 'success';
}else{
	echo 'failed';
}
  