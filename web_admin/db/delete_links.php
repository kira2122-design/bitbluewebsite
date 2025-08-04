<?php 
 
include('../db.php'); 
$reqData = json_decode($_POST['data'],true);
$linksId = $reqData['linksId'];

$query = mysqli_query($con , " DELETE FROM upd_links WHERE links_id = '{$linksId}' "); 
if($query){
	echo 'success';
}else{
	echo 'failed';
}
 