<?php 
 
include('../db.php'); 
$reqData = json_decode($_POST['data'],true);
$contactusId = $reqData['contactusId'];

$query = mysqli_query($con , " DELETE FROM contact WHERE contact_id = '{$contactusId}' "); 
if($query){
	echo 'success';
}else{
	echo 'failed';
}
 