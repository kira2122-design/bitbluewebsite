<?php 
 
include('../db.php'); 
$reqData = json_decode($_POST['data'],true);
$udaanId = $reqData['udaanId'];

$query = mysqli_query($con , " DELETE FROM udaan WHERE registration_id = '{$udaanId}' "); 
if($query){
	echo 'success';
}else{
	echo 'failed';
}
 