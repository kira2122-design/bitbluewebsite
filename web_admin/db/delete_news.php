<?php 
 
include('../db.php'); 
$reqData = json_decode($_POST['data'],true);
$newsId = $reqData['newsId'];

$query = mysqli_query($con , " DELETE FROM upd_news WHERE news_id = '{$newsId}' "); 
if($query){
	echo 'success';
}else{
	echo 'failed';
}
 