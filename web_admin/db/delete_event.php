<?php 
 
include('../db.php'); 
$reqData = json_decode($_POST['data'],true);
$eventId = $reqData['eventId'];

$query = mysqli_query($con , " DELETE FROM upd_event WHERE event_id = '{$eventId}' "); 
if($query){
	echo 'success';
}else{
	echo 'failed';
}
 