<?php 
 
include('../db.php'); 
$reqData = json_decode($_POST['data'],true);
$careerId = $reqData['careerId'];

$query = mysqli_query($con , " DELETE FROM career WHERE career_id = '{$careerId}' "); 
if($query){
	echo 'success';
}else{
	echo 'failed';
}
 