<?php 

include('header.php'); 
include('db.php'); 

// error_reporting(1);

if(isset($_POST['submit']))
{
	$news   = trim($_POST['news']); 

	$news_link   = trim($_POST['news_link']);   
	if(strpos($news_link,'http') === false ){
		$news_link = 'http://'.$news_link; 
	}


	if($news){

		$query = mysqli_query($con ," SELECT * FROM upd_news 
		where news  LIKE '%".mysqli_real_escape_string($con , $news)."%' AND 
			news_link LIKE '%".mysqli_real_escape_string($con ,$news_link)."%'
		  ");

		if($query && $query->num_rows > 0){
		}
		else{		
		$upd_news="INSERT INTO `upd_news`(`news`,`news_link`) VALUES ('".mysqli_real_escape_string($con ,$news)."',
		'".mysqli_real_escape_string($con ,$news_link)."') ";
		$result=mysqli_query($con,$upd_news);
		$_POST=array();
		}		
	} 
} 
?>


<div class="panel panel-primary">
	<div class="panel-heading">
		Add News List
	</div>
	<div class="panel-body">
		<form method="post" action="">
			<div class="row" style="margin: 80%;margin: auto;">
				<div class="col-sm-6"> 
					<div class="form-group">
						<div class="input-group">
							<label class="control-label  input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Enter News</label>
							<textarea class="form-control" name="news" id="news" required=""></textarea>
						</div></div></div>

				<div class="col-sm-6"> 
					<div class="form-group">
						<div class="input-group">
							<label class="control-label  input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Enter News Link</label>
							<textarea class="form-control" name="news_link" id="news_link" required=""></textarea>
						</div></div></div>

						<div class="col-sm-12"> 
							<center><button class="btn btn-primary" type="submit" name="submit">Add News</button></center>
						</div>
					</div>
				</form>


			</div>

		</div>




		<div class="panel panel-primary">
			<div class="panel-heading">News List</div>
			<div class="panel-body">
				<table style="width: 100%;margin: auto;">
					<tr>
						<th>News Title</th>
						<th>News Link</th>
						<th>Delete</th>
					</tr>

					<?php $query=mysqli_query($con," SELECT `news`,`news_link` , news_id  from upd_news");
					if($query && $query->num_rows > 0){
						?>
						<?php while($result=mysqli_fetch_assoc($query)){

							?>
							<tr>
								<td style="text-align: left;padding-left: 5%;"> <?php echo nl2br($result['news']) ; ?> </td>
								<td> <?php echo nl2br($result['news_link']) ; ?> </td>
								<td>
									<button class="btn btn-danger btn-sm" data-newid ='<?= $result['news_id']  ?>'  onclick='deleteNews(this)'><span class="glyphicon glyphicon-trash"></span></button>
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

  					function deleteNews(obj){
  						var newsId = obj.dataset.newid;
  						if(newsId){
							// delete news 
							// make ajax call 

							var reqObj = {};

							reqObj.newsId =newsId;
							var CallBackFun = function(res){
								window.location.reload();
							};
			//ajax call 
			newAjaxPost('db/delete_news.php',reqObj,CallBackFun,'txt');


		}

	}



</script>


<?php include('footer.php'); ?>