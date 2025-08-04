<?php include('../db.php');

$reqData =  json_decode($_POST['data'],true);
$query = mysqli_query($con , " SELECT image FROM `gallery` " ) ; 
$imgSrcStr = "";

if($query && $query->num_rows > 0 )
{
	$result = mysqli_fetch_assoc($query);	
	$imgLinkArr = explode(',',$result['image']);
	foreach ($imgLinkArr as $imgLink) {
		$fullPath = 'web_admin/uploads/event/original/'.$imgLink;
		$imgSrcStr .= "<div class='col-sm-4'><img src='{$fullPath}' class='img-thumbnail img-responsive  img_src'  /></div>";
	}
}

?>

<section class="event-details-block">
<div class="row" style="">
			<?= $imgSrcStr ?>
	</div>
</section>

