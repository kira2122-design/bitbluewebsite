<?php 

include('header.php'); 
include('db.php');  

//error_reporting(1);




if(isset($_POST['submit']))
{
	$event   = trim($_POST['event']); 
	$event_date   = trim($_POST['event_date']);   
	if($event){

		$query = mysqli_query($con ," SELECT * FROM upd_event 
		where event  LIKE '%".mysqli_real_escape_string($con , $event)."%' AND 
			event_date LIKE '%".mysqli_real_escape_string($con ,$event_date)."%'
		  ");

		if($query && $query->num_rows > 0){
		}
		else{		
		$upd_event="INSERT INTO `upd_event`(`event`,`event_date`) VALUES ('".mysqli_real_escape_string($con ,$event)."',
		'".mysqli_real_escape_string($con ,$event_date)."') ";
		$result=mysqli_query($con,$upd_event);
		$_POST=array();
		}		
	} 
} 
?>


<div class="panel panel-primary">
	<div class="panel-heading">
		Add Event
	</div>
	<div class="panel-body">
		<form method="post" action="">
			<div class="row" style="margin: 80%;margin: auto;">
				<div class="col-sm-6"> 
					<div class="form-group">
						<div class="input-group">
							<label class="control-label  input-group-addon">Enter Event</label>
							<textarea class="form-control" name="event" id="event"></textarea>
						</div></div></div>


			<div class="col-sm-6"> 
		            <div class="form-group">
		                <div class="input-group">
		                    <label class="control-label  input-group-addon">Event Date</label>
		                    <input type="date" name="event_date"  id="event_date" class="form-control">
		        </div></div></div>

			<div class="col-sm-12"> 
				<center><button class="btn btn-primary" type="submit" name="submit">Add Event</button></center>
			</div>
			</div>
		</form>


			</div>
	
</div>


<div class="panel panel-primary">
	<div class="panel-heading">Event List</div>
	<div class="panel-body">
		<table style="width: 80%;margin: auto;">
			<tr>
				<th>Event Title</th>
				<th>Event Date</th>
				<th>Delete</th>
			</tr>

			<?php $query=mysqli_query($con," SELECT `event`,`event_date`,event_id from upd_event");
				if($query && $query->num_rows > 0){
			?>
			<?php while($result=mysqli_fetch_assoc($query)){ ?>
				<tr>
					<td><?php echo nl2br($result['event']); ?> </td>
					<td><?php echo nl2br($result['event_date'] !='' ?  date('d/m/Y',strtotime($result[event_date])):'' ); ?></td>
					<td>
						<button class="btn btn-danger" data-newid ='<?= $result['event_id']  ?>'  onclick='deleteevent(this)'>Delete</button>
					</td>
				</tr>
			 <?php } }else{ ?>
			    <tr>
			        <td colspan="5">NO DATA</td>			            
			    </tr>
			<?php } ?>
		</table>
	</div>
</div>





				<script type="text/javascript">

					  // New Ajax Post Method 
					  function newAjaxPost(url,paramsObj,callBackFunction,responseType ,async){

					  	var params = "data=" + JSON.stringify(paramsObj) ,  
					  	async = async || true ,
					  	resType = responseType || 'json' ;

					  	var xhr = new XMLHttpRequest();
					  	xhr.open("POST", url, async);
					  	xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
					  	xhr.onreadystatechange = function () {
					  		if(xhr.readyState == 4 && xhr.status == 200) {
					  			var resData = ( resType == 'json' ? JSON.parse(xhr.responseText) : xhr.responseText );
  								callBackFunction(resData); // Call Back 
  							}
  						};

  						xhr.send(params);
  					}

  					function deleteevent(obj){
  						var eventId = obj.dataset.newid;
  						if(eventId){
							// delete event 
							// make ajax call 

							var reqObj = {};

							reqObj.eventId =eventId;
							var CallBackFun = function(res){
								window.location.reload();
							};
			//ajax call 
			newAjaxPost('db/delete_event.php',reqObj,CallBackFun,'txt');


		}

	}



</script>



<?php include('footer.php'); ?>