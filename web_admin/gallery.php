<?php 

include('header.php'); 
include('db.php'); 

// error_reporting(1);
 
?>

<div class="panel panel-primary">
	<div class="panel-heading">
		Add Gallery List
	</div>
	<div class="panel-body">
		<form name="myform" action="" id = "upload_form" method="post" onsubmit="return false" enctype="multipart/form-data" >
			<div class="row" style="margin: 80%;margin: auto;">
				
				<div class="col-sm-6"> 
					<div class="form-group">
						<div class="input-group">
							<label class="control-label  input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b> Gallery Label</label>
							<!-- <textarea class="form-control" name="news" id="news" required=""></textarea> -->
							<input type="text" class="form-control" name="detail">
						</div>
					</div>
				</div>

				<div class="col-sm-6"> 
					<div class="form-group">
						<div class="input-group">
							<label class="control-label  input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Choose gallery Images</label>
							<!-- <textarea class="form-control" name="news_link" id="news_link" required=""></textarea> -->
							<div class="fancy-file-upload fancy-file-primary">
								<i class="fa fa-upload"></i>
			                    <input type="file" class="form-control" name="__files[]" onchange="jQuery(this).next('input').val(this.value);"  accept="image/jpeg, image/png" multiple="multiple" required>
			                </div>    
						</div>
					</div>
				</div>

				<div class="col-sm-12">
				    <input type ="hidden" name = "img_id" id="img_id" value="<?php echo isset($data['img_id'])?$data['img_id']:'';?>">
                    <input type ="hidden" name = "type" value="formadd"> 
					<center><input type="submit" class="btn btn-primary" id="formvalidate" data-form="formaddimg" name="submit" value="Add Gallery"></center>
				</div>
			</div>
		</form>

	</div>

</div>

		<div class="panel panel-primary">
			<div class="panel-heading">Gallery List</div>
			<div class="panel-body">
				<table style="width: 100%;margin: auto;">
					<tr>
						<th>Gallery Label</th>
						
						<th>Gallery Images</th>
						<th>Count</th>
						<th>Delete</th>
					</tr>

					<?php $query=mysqli_query($con,"SELECT * FROM imagelist");
					if($query && $query->num_rows > 0){
						?>
						<?php while($row=mysqli_fetch_assoc($query)){ 
                              $temp = array();
						      $row['picture']=trim($row['picture'], '/,');
						      $temp   = explode(',', $row['picture']);
						      $temp   = array_filter($temp);
						      // var_dump($temp);
						      // $cars=array("Volvo","BMW","Toyota");
						      $images=count($temp);
							?>
							<tr>
								<td style="text-align: left;padding-left: 5%;width: 135px;"> <?php echo $row['detail']; ?> </td>
								
								<td style="size:100px"> 
									
									<?php for($i=0;$i<$images;$i++)
                                        {
                                        $j=$i; ?>
                                    
                                      		<div class="col-sm-3">
                                      			<img class="img-responsive" src="upload/img/<?php echo $temp[$j]; ?>" id="imgclick" data-toggle="modal" data-target="#myModal" style="height:50px; width: 70px" > &nbsp &nbsp
                                      		</div>	
                                      		
                                      	
                                    <?php } ?> 
                                        
                                </td>
                                <td> <?php echo $images ?> </td>
								<td>
									<button class="delgalleryimages btn btn-danger btn-sm" data-newid ='<?= $row['id']  ?>' data-holidayid='%s' ><span class="glyphicon glyphicon-trash"></span></button>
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
                <script type="text/javascript">    
//configuration
var max_file_size 		= 209715200; //allowed file size. (1 MB = 1048576)  
var allowed_file_types 		= ['image/png', 'image/gif', 'image/jpeg', 'image/pjpeg']; //allowed file types
var result_output 		= '#output'; //ID of an element for response output
var my_form_id 			= '#upload_form'; //ID of an element for response output
var total_files_allowed 	= 100; //Number files allowed to upload



//on form submit
$(my_form_id).on( "submit", function(event) { 
	event.preventDefault();
	var proceed = true; //set proceed flag
	var error = [];	//errors
	var total_files_size = 0;
	var label=document.forms["myform"]["detail"].value;
	   //var picture=document.forms["myform"]["picture"].value;
    if(label=="")
    {
        alert("Label should not be empty");
        return false;
    }
	if(!window.File && window.FileReader && window.FileList && window.Blob){ //if browser doesn't supports File API
		error.push("Your browser does not support new File API! Please upgrade."); //push error text
	}else{
		var total_selected_files = this.elements['__files[]'].files.length; //number of files
		
		//limit number of files allowed
		if(total_selected_files > total_files_allowed){
			error.push( "You have selected "+total_selected_files+" file(s), " + total_files_allowed +" is maximum!"); //push error text
			proceed = false; //set proceed flag to false
		}
		 //iterate files in file input field
		$(this.elements['__files[]'].files).each(function(i, ifile){
			if(ifile.value !== ""){ //continue only if file(s) are selected
				if(allowed_file_types.indexOf(ifile.type) === -1){ //check unsupported file
					error.push( "<b>"+ ifile.name + "</b> is unsupported file type!"); //push error text
					proceed = false; //set proceed flag to false
				}

				total_files_size = total_files_size + ifile.size; //add file size to total size
			}
		});
		
		//if total file size is greater than max file size
		if(total_files_size > max_file_size){ 
			error.push( "You have "+total_selected_files+" file(s) with total size "+total_files_size+", Allowed size is " + max_file_size +", Try smaller file!"); //push error text
			proceed = false; //set proceed flag to false
		}
		
		var submit_btn  = $(this).find("input[type=submit]"); //form submit button	
		
		//if everything looks good, proceed with jQuery Ajax
		if(proceed){
			submit_btn.val("Please Wait...").prop( "disabled", true); //disable submit button
			var form_data = new FormData(this); //Creates new FormData object
			//var post_url = $(this).attr("action"); //get action URL of form
			
			//jQuery Ajax to Post form data
			$.ajax({
				url : 'db/process.php',
				type: "POST",
				data : form_data,
				contentType: false,
				cache: false,
				processData:false,
				mimeType:"multipart/form-data"
			}).done(function(res){ //
				//return false;
				alert('Image Added successfully');
				window.location.reload();

				$(my_form_id)[0].reset(); //reset form
				$(result_output).html(res); //output response from server
				submit_btn.val("Add Gallery").prop( "disabled", false); //enable submit button once ajax is done
			});
		}
	}
	
	$(result_output).html(""); //reset output 
	$(error).each(function(i){ //output any error to output element
		$(result_output).append('<div class="error">'+error[i]+"</div>");
	});
		
});
</script>

<?php include('footer.php'); ?>