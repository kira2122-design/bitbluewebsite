
<?php require_once '../db.php';

$reqData =  json_decode($_POST['data'],true);
$id = $reqData['id'];

$query = mysqli_query($con , " SELECT * FROM `gallery` WHERE event_id ={$id}" ) ;

 
$imgSrcStr = "";

if($query && $query->num_rows > 0 )
{
	$result = mysqli_fetch_assoc($query);
	
	$imgLinkArr = explode(',',$result['image']);
	foreach ($imgLinkArr as $imgLink) {
		$fullPath = 'uploads/event/original/'.$imgLink;
		$imgSrcStr .= "<img src='{$fullPath}' class='img-thumbnail img-responsive col l4 view_event_model_img img_src'  />";
	}
}

?>

<section class="event-details-block">
<div class="row" style="width: 100%;">
<div class="col-sm-12 col-xs-12 ">
			<div class="form-group">
				<div class="input-group">
					<label class="control-label input-group-addon"> Gallery Title</label>
					<input type="text" class="form-control" value='<?=$result['e_Title']?>' readonly>
				</div>
			</div>
		</div>

		<!-- <div class="col-sm-12 col-xs-12">
			<div class="form-group">
				<div class="input-group">
					<label class="control-label input-group-addon"> Event For</label>
					<input type="text" class="form-control" value='<?=$result['event_for']?>' readonly>
				</div>
			</div>
		</div> -->
		</div>

<!-- 		<div class="row" style="width: 100%;">
		<div class="col-sm-12 col-xs-12 ">
			<div class="form-group">
				<div class="input-group">
					<label class="control-label input-group-addon"> Event Description</label>
					<textarea class="form-control" readonly> <?=$result['e_Details']?></textarea>
					
				</div>
			</div>
		</div>
</div>
	 -->

<style>
.l4 {width: 170px; height: 140px;} 
</style>




	<div class="row" style="padding: 15px;">
		
			<?= $imgSrcStr ?>

	</div>



<!--View Exam Details Modal-->
<div id="ViewEventModal" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body"  id="ViewEventModalBody" >
      </div>
      <div class="modal-footer">
        <!--<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
      </div>
    </div>
  </div>
</div>