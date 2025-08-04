<?php 

include('header.php'); 
include('db.php'); 

//error_reporting(1);

if(isset($_POST['submit']))
{
	$link_title   = trim($_POST['link_title']); 

	$link   = trim($_POST['link']);   
	if(strpos($link,'http') === false ){
		$link = 'http://'.$link; 
	}

	if($link_title){

		$query = mysqli_query($con ," SELECT * FROM upd_links 
			where link_title  LIKE '%".mysqli_real_escape_string($con , $link_title)."%' AND 
			link LIKE '%".mysqli_real_escape_string($con ,$link)."%'
			");

		if($query && $query->num_rows > 0){
		}
		else{		
			$upd_links="INSERT INTO `upd_links`(`link_title`,`link`) VALUES ('".mysqli_real_escape_string($con ,$link_title)."',
			'".mysqli_real_escape_string($con ,$link)."') ";
			$result=mysqli_query($con,$upd_links);
			$_POST=array();
		}		
	} 
} 

?>

<style type="text/css">
	@media screen and (max-width: 576px){
		.link_table td{font-size: 10px !important;}
	}
</style>

<div class="panel panel-primary">
	<div class="panel-heading">
		Update Important Links
	</div>
	<div class="panel-body">
		<form method="post" action="">
			<div class="row" style="margin: 80%;margin: auto;">
				<div class="col-sm-6"> 
					<div class="form-group">
						<div class="input-group">
							<label class="control-label  input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Enter link Title</label>
							<textarea class="form-control" name="link_title" id="link_title" required=""></textarea>
						</div></div></div>

						<div class="col-sm-6"> 
							<div class="form-group">
								<div class="input-group">
									<label class="control-label  input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Enter link</label>
									<textarea class="form-control" name="link" id="link" required=""></textarea>
								</div></div></div>

								<div class="col-sm-12"> 
									<center><button class="btn btn-primary" type="submit" name="submit">Add Link</button></center>
								</div>
							</div>
						</form>


					</div>
					
				</div>


				<div class="panel panel-primary">
					<div class="panel-heading">Imp Links List</div>
					<div class="panel-body">
						<div class="row table-responsive" >
						<table class="" style="width: 100%; margin: auto;overflow-x: scroll;">
							<tr>
								<th style="">Link Title</th>
								<th style="">Link</th>
								<th style="">Delete</th>
							</tr>

							<?php $query=mysqli_query($con," SELECT `link_title`, `link`,links_id from upd_links");
							if($query && $query->num_rows > 0){
								?>
								<?php while($result=mysqli_fetch_assoc($query)){ ?>
								<tr>
									<td> <?php echo nl2br($result['link_title']); ?> </td>
									<td> <?php echo nl2br($result['link']); ?> </td>
									<td>
										<button class="btn btn-danger btn-sm" data-newid ='<?= $result['links_id']  ?>'  onclick='deletelinks(this)'>
											<span class="glyphicon glyphicon-trash"></span>
										</button>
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

  					function deletelinks(obj){
  						var linksId = obj.dataset.newid;
  						if(linksId){
							// delete links 
							// make ajax call 

							var reqObj = {};

							reqObj.linksId =linksId;
							var CallBackFun = function(res){
								window.location.reload();
							};
			//ajax call 
			newAjaxPost('db/delete_links.php',reqObj,CallBackFun,'txt');


		}

	}



</script>



<?php include('footer.php'); ?>