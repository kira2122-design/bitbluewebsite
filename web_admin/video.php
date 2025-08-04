<?php 

include('header.php'); 
include('db.php'); 


if(isset($_GET['delete'])){
    $video_del = mysqli_query($con, "UPDATE videolist SET is_active=0 WHERE id='".$_GET['delete']."'");
    if($video_del) {
        echo '<script>alert("Video deleted successfully.");</script>';
        echo '<script>window.location.href = "video.php";</script>';
        exit;
    } else {
        echo '<script>alert("Error deleting video.");</script>';
    }
}

?>

<div class="panel panel-primary">
	<div class="panel-heading">
		Add Video
	</div>
	<div class="panel-body">
		<form name="myform" action="" id = "upload_form" method="post" onsubmit="return false" enctype="multipart/form-data" >
			<div class="row" style="margin: 80%;margin: auto;">
				
				<div class="col-sm-6"> 
					<div class="form-group">
						<div class="input-group">
							<label class="control-label  input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b> Video Label</label>
							<textarea class="form-control" name="detail" id="detail" required=""></textarea>
							<!-- <input type="text" class="form-control" name="detail"> -->
						</div>
					</div>
				</div>

				<div class="col-sm-6"> 
					<div class="form-group">
						<div class="input-group">
							<label class="control-label  input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Choose Videos</label>

							<div class="fancy-file-upload fancy-file-primary">
								<i class="fa fa-upload"></i>
			                    <input type="file" class="form-control" name="__files[]" onchange="jQuery(this).next('input').val(this.value);"  accept="video/mp4, 	video/ogg,video/webm" multiple="multiple" required>
			                </div>    
						</div>
					</div>
				</div>

				<div class="col-sm-12">
				    <input type ="hidden" name = "vid_id" id="vid_id" value="<?php echo isset($data['vid_id'])?$data['vid_id']:'';?>">
                    <input type ="hidden" name = "type" value="formadd"> 
					<center><input type="submit" class="btn btn-primary" id="formvalidate" data-form="formaddvid" name="submit" value="Add Video"></center>
				</div>
			</div>
		</form>

	</div>

</div>

		<div class="panel panel-primary">
			<div class="panel-heading">Video List</div>
			<div class="panel-body">
				<table style="width: 100%;margin: auto;">
					<tr>
						<th>Video Label</th>
						<th>Video</th>
						<th>Count</th>
						<th>Delete</th>
					</tr>

					<?php $query=mysqli_query($con,"SELECT * FROM videolist WHERE is_active = 1");
					if($query && $query->num_rows > 0){
						?>
						<?php while($row=mysqli_fetch_assoc($query)){ 
                              $temp = array();
						      $row['video']=trim($row['video'], '/,');
						      $temp   = explode(',', $row['video']);
						      $temp   = array_filter($temp);
						      // var_dump($temp);
						      // $cars=array("Volvo","BMW","Toyota");
						      $videos=count($temp);
							?>
							<tr>
								<td style="text-align: left;padding-left: 5%;width: 135px;"> <?php echo $row['detail']; ?> </td>
								
								<td style="size:100px"> 
									
									<?php for($i=0;$i<$videos;$i++)
                                        {
                                        $j=$i; ?>
                                    
                                      		<div class="col-sm-4">
    <video controls class="img-responsive" style="height:120px; width: 120px;">
        <source src="upload/video/<?php echo $temp[$j]; ?>" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    &nbsp;&nbsp;
</div>
	
                                      		
                                      	
                                    <?php } ?> 
                                        
                                </td>
                                <td> <?php echo $videos ?> </td>
								<td>
									<!-- <button class="delVideo btn btn-danger btn-sm" data-newid ='<?= $row['id']  ?>' ><span class="glyphicon glyphicon-trash"></span></button> -->
<a href="video.php?delete=<?= $row['id'] ?>" class="delVideo btn btn-danger btn-sm"><span class="glyphicon glyphicon-trash"></span></a>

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
  								callBackFunction(resData);
  							}
  						};

  						xhr.send(params);
  					}

  					function deleteNews(obj){
  						var newsId = obj.dataset.newid;
  						if(newsId){

							var reqObj = {};

							reqObj.newsId =newsId;
							var CallBackFun = function(res){
								window.location.reload();
						};

							newAjaxPost('db/delete_news.php',reqObj,CallBackFun,'txt');

						}

					}
					               
                </script>
                <script type="text/javascript">    

var max_file_size 		= 21474836480;
var allowed_file_types 		= ['video/mp4', 'video/webm', '	video/ogg'];
var result_output 		= '#output';
var my_form_id 			= '#upload_form';
var total_files_allowed 	= 100; 

$(my_form_id).on( "submit", function(event) { 
	event.preventDefault();
	var proceed = true; 
	var error = [];	
	var total_files_size = 0;
	var label=document.forms["myform"]["detail"].value;
    if(label=="")
    {
        alert("Label should not be empty");
        return false;
    }
	if(!window.File && window.FileReader && window.FileList && window.Blob){ 
		error.push("Your browser does not support new File API! Please upgrade.");
	}else{
		var total_selected_files = this.elements['__files[]'].files.length;

		if(total_selected_files > total_files_allowed){
			error.push( "You have selected "+total_selected_files+" file(s), " + total_files_allowed +" is maximum!");
			proceed = false;
		}

		$(this.elements['__files[]'].files).each(function(i, ifile){
			if(ifile.value !== ""){ 
				if(allowed_file_types.indexOf(ifile.type) === -1){
					error.push( "<b>"+ ifile.name + "</b> is unsupported file type!");
					proceed = false;
				}

				total_files_size = total_files_size + ifile.size;
			}
		});

		if(total_files_size > max_file_size){ 
			error.push( "You have "+total_selected_files+" file(s) with total size "+total_files_size+", Allowed size is " + max_file_size +", Try smaller file!");
			proceed = false;
		}
		
		var submit_btn  = $(this).find("input[type=submit]");

		if(proceed){
			submit_btn.val("Please Wait...").prop( "disabled", true);
			var form_data = new FormData(this);

			$.ajax({
				url : 'db/process_video.php',
				type: "POST",
				data : form_data,
				contentType: false,
				cache: false,
				processData:false,
				mimeType:"multipart/form-data"
			}).done(function(res){ //

				alert('Video Added successfully');
				window.location.reload();

				$(my_form_id)[0].reset();
				$(result_output).html(res);
				submit_btn.val("Add Video").prop( "disabled", false); 
			});
		}
	}
	
	$(result_output).html("");
	$(error).each(function(i){
		$(result_output).append('<div class="error">'+error[i]+"</div>");
	});
		
});
</script>

<?php include('footer.php'); ?>