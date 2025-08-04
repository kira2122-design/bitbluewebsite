<?php
require_once 'header.php';require_once 'db.php';
require_once 'DxUploadFiles.php';
if (!isset($_SESSION['maxfiles'])) {
	$_SESSION['maxfiles'] = ini_get('max_file_uploads');
	$_SESSION['postmax'] = DxUploadFiles::convertToBytes(ini_get('post_max_size'));
	$_SESSION['displaymax'] = DxUploadFiles::convertFromBytes($_SESSION['postmax']);
}
$maxFileSizeInBytes = 2048000;
$result = array();
if (isset($_POST['upload'])) {
	$destinationFolder = 'uploads/event/original';
	try {
		$upload = new DxUploadFiles($destinationFolder);
		$upload->setMaxFileSizeInBytes($maxFileSizeInBytes);
		$upload->allowAllFileTypes('dx');
		$upload->upload();
		$result = $upload->getMessage();
		$uploadFileNameArr = $upload->getUploadFileName();
		$uploadFileNamesStr = implode(',',$uploadFileNameArr);
	} catch (Exception $e) {
		$result[] = $e->getMessage();
	}
}
$error = error_get_last();
?>

<style>


.event-title{padding: 5px; background: #34495e; color:  #fff; font-size:  16px;line-height: 20px; text-align:  center; text-transform:uppercase; border-radius:  7px;cursor: pointer;}

@media print{.form-group{margin-bottom: -10px !important;} }
</style>

<div class="bs-example print">
	<div class="panel panel-default"  style=""   data-step="1" data-intro="This panel is use to create Event...! Studnets can check for events occurring in school with full details in Studnet Panel. ">
		<div class="panel-heading" style="text-align:left;font-size:20px;color: white;background-color: rgba(52,73,94,1);border-color: rgba(52,73,94,1);">Add Gallery</div>
		<div class="panel-body" style="border:  1px solid rgba(52,73,94,1); ">
			<div class="col-md-3 scroll-good hide_panel"  id="left"  style="height: auto;">
				
<?PHP
//$query=mysqli_query($con,"SELECT AD.Name,EX.event_id,EX.e_Title,EX.e_date,EX.e_Details, EX.image FROM event AS EX INNER JOIN admin_sch AS AD ON AD.unique_id=EX.unique_id where EX.event_for='school'");

$query=mysqli_query($con,"SELECT EX.event_id,EX.e_Title,EX.e_date,EX.e_Details, EX.image FROM gallery AS EX");


//var_dump($query);

$i=0;
if(mysqli_num_rows($query)!=0)
{
while($result=mysqli_fetch_assoc($query))
{
$m = date('M',strtotime($result['e_date']));
$d = date ('d',strtotime($result['e_date']));
$i++;
$id= $result['event_id'];
?>
<div class="row event-box" id="event_id_<?=$result['event_id']?>" data-event-list-id="<?=$result['event_id']?>"  onclick="getEventData(<?=$id?>)">
	<div class="col-sm-12 gutterless">
		<p class="event-title"><?=$result['e_Title']?></p>
	</div>
	</div>
<?php
}
} ?>
</div>
<div class="col-md-9 scroll-good "  id="right"   style="height: auto;">
<h5 class="empty-event-details">Click on an gallery to view details.</h5>
</div>
<div class="col-md-12">
<center><button class="btn btn-primary hide_panel add_sch_event"  data-toggle="modal" data-target="#myModal1"  onclick="showModal()" style=""><b>ADD GALLERY</b></button></center>
</div>

			
				
  <div class="modal fade" id="myModal1" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Add Gallery</h4>
        </div>
        <div class="modal-body">
		<div class="row">
			<div class="col-md-6 left-form">
				<form action="insert_Event.php" method="post" accept-charset="utf-8" enctype="multipart/form-data" ><br>
					
					<div class="col-md-12">
						<div class="form-group">
							<div class="input-group">
								<label class="control-label input-group-addon"><b style="color:red;">*&nbsp</b> Gallery Title</label>
								<input type="text" id="eTitle" name="eTitle" title="Enter Event title." class="form-control" required="required" placeholder="Enter Event Title">
								
							</div>
						</div>
					</div>
					
					<div class="col-md-12">
						<div class="form-group">
							<div class="input-group">
								<label class="control-label input-group-addon"><b style="color:red;">*&nbsp</b>Gallery<br>Description</label>
								<textarea id="eDetails" name="eDetails" title="Enter Event Details." class="form-control" required placeholder="Enter Event Details"></textarea>
							</div>
						</div>
					</div>
					
					<div class="col-md-12">
						<div class="form-group">
							<div class="input-group">
								<label class="control-label input-group-addon"><b style="color:red;">*&nbsp</b>Gallery For</label>
								<select class="form-control" id="eventFor" name="eventFor"  title="Enter Event Details." required placeholder="Enter Event Details">
									<option value="school">School</option>
									
									<option value="common">Both</option>
								</select>
							</div>
						</div>
					</div>
					
					<input type="hidden" name="MAX_FILE_SIZE" value="<?= $maxFileSizeInBytes ?>">
					<div class="col-md-12">
						<div class="form-group">
							<div class="input-group">
								<label class="control-label input-group-addon"><b style="color:red;">*&nbsp</b>Gallery Image</label>
								<input type="file" name="filename[]" id="filename" multiple
								data-maxfiles="<?= $_SESSION['maxfiles']; ?>"
								data-postmax="<?= $_SESSION['postmax']; ?>"
								data-displaymax="<?= $_SESSION['displaymax']; ?>" onchange="handleEventImages()"  class="form-control" >
							</div>
						</div>
					</div>
					
					
					<div class="col-md-12"><center>
						<button type="submit" class="btn btn-primary" name="upload" value="Upload File" style="margin-top: 10;" onclick="submitForm()"  >
						<i class="ion-android-send"></i>
						Submit
						</button>
					</center></div>
					
				</form>
			</div>
			<style >
				.w30{
					width: 125px ;height: 135px;
				}
			</style>
			
			<div class="col-md-6">
				<center>Image Preview Here</center>
				<section class="col " id="evt-img-prv-blk">
				</section>
			</div>
		</div>
<div class="row m12 text-center" style='display: none;'  id="event-loading-img-block">
	<img src="../img/loading.gif" style="max-width: 254px;" >
</div>
</div></div></div></div>
</div>
</div>
</div>
</div>
</div>
	
<script type="text/javascript">
var _localstorageStoreEventImg = [];
function hideDiv(){
// alert("hiii");
location.reload();
// document.querySelector('.modal').classList.add('hideDiv');
};
function showModal(){
document.querySelector('.modal').classList.remove('hideDiv');
// document.querySelector('.modal').classList.add('zzzzzzzzzzz');
};
var field = document.getElementById('filename');
field.addEventListener('change', countFiles, false);
function countFiles(e) {
if (this.files != undefined) {
var elems = this.form.elements,
submitButton,
len = this.files.length,
max = document.getElementsByName('MAX_FILE_SIZE')[0].value,
maxfiles = this.getAttribute('data-maxfiles'),
maxpost = this.getAttribute('data-postmax'),
displaymax = this.getAttribute('data-displaymax'),
filesize,
toobig = [],
total = 0,
message = '';
for (var i = 0; i < elems.length; i++) {
if (elems[i].type == 'submit') {
submitButton = elems[i];
break;
}
}
for (i = 0; i < len; i++) {
filesize = this.files[i].size;
if (filesize > max) {
toobig.push(this.files[i].name);
}
total += filesize;
}
if (toobig.length > 0) {
message = 'The following file(s) are too big:\n'
+ toobig.join('\n') + '\n\n';
}
if ( maxpost &&  total > maxpost) {
message += 'The combined total exceeds ' + displaymax + '\n\n';
}
if (maxfiles && len > maxfiles) {
message += 'You have selected more than ' + maxfiles + ' files';
}
if (message.length > 0) {
// submitButton.disabled = true;
// alert(message);
} else {
// submitButton.disabled = false;
}
}
}
function handleEventImages(){
// event.preventDefault();
var files = event.target.files;
var fileCounts = files.length;
// if(fileCounts > 5 ){
// alert('Max 5 Fils Allowed ');
// return;
// }
var fileCounter = 0;
var fileFlag =  true;
var fileReader = new FileReader();
fileReader.onload = function(evt){
var resultData = evt.target.result;
var randomNumber  = Math.floor(Math.random()*111) || Math.floor(Math.random()*111) ;
var img  =  new Image();
img.src=event.target.result;
img.classList = 'col w30';
//////// IMAGE RESIZE START ////////////
img.onload = function (imageEvent) {
// Resize the image
var canvas = document.createElement('canvas'),
max_size = 544,
width = 450,
height =  450;
if(this.width > 1000){
max_size = 544,
width = 750,
height =  750;
}
if (width > height) {
if (width > max_size) {
height *= max_size / width;
width = max_size;
}
} else {
if (height > max_size) {
width *= max_size / height;
height = max_size;
}
}
canvas.width = width;
canvas.height = height;
canvas.getContext('2d').drawImage(img, 0, 0, width, height);
var dataUrl = canvas.toDataURL('image/jpeg');
_localstorageStoreEventImg.push(dataUrl.replace('data:image/jpeg;base64,', ''));
//localStorage.setItem('dx-event_img'+parseInt(Math.random()*1111), dataUrl.replace('data:image/jpeg;base64,', ''));
}
//////// IMAGE RESIZE END ////////////
document.getElementById('evt-img-prv-blk').appendChild(img);
// document.getElementById('evt-img-prv-blk').innerHTML=img;
// localStorage[randomNumber] = event.target.result;
fileFlag = true;
readFile();

};
readFile();
function readFile(){
// Image 1 , 2,3
if(fileFlag){
if(fileCounter < fileCounts){
fileReader.readAsDataURL(files[fileCounter++]);
fileFlag = false;
}else{
return ;
} } } }
function validateData(){
var title = document.getElementById('eTitle').value,
detail = document.getElementById('eDetails').value;
if( title == '' && detail == ''){
event.preventDefault();
alert("check your inseted data");
return false;
}else{
return true;
}
}
function getEventData (id){
var id = id;
var CallBackFn = function(res){
document.getElementById('right').innerHTML= res;
};
newAjaxPost('db/getEvent.php',{id:id},CallBackFn,'txt');
}

function newAjaxPost(url,paramsObj,callBackFunction,responseType ,async){
var params = "data=" + JSON.stringify(paramsObj) ,
async = async || true ,
resType = responseType || 'txt' ;
var xhr = new XMLHttpRequest();
xhr.open("POST", url, async);
xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
xhr.onreadystatechange = function () {
if(xhr.readyState == 4 && xhr.status == 200) {
var resData = ( resType == 'txt' ? xhr.responseText : JSON.parse(xhr.responseText) );
callBackFunction(resData); // Call Back
}
};
xhr.send(params);
}
</script>







<script>
		$(document).on('click', '.view_event_model_img', function (event) {
		var imgsrc = this.src ; //document.querySelector() //document.getElementById('img_src').src;
		$.ajax({
        url: 'db/event_model.php',
        method: 'POST',
        datatype: 'json',
        data: {
                imgsrc: imgsrc
            },
        success: function (e) {
             $('#ViewEventModalBody').html(e);
            $('#ViewEventModal').modal('show');
        }
    });
	});














function submitForm(){
    event.preventDefault();
    var eTitle =   document.getElementById('eTitle').value;
    var eDetails =   document.getElementById('eDetails').value;
    var eventFor =  document.getElementById('eventFor').value;
    if(eTitle == "" || eDetails == ""){
        setTimeout(4000);
        swal("", "Please enter Details..!!", "error");
        return;
    }
    document.getElementById('event-loading-img-block').setAttribute('style','');
    var d = document.forms[0];
    var eventData = $(d).serialize();
    var imgArr = [];
    imgArr =_localstorageStoreEventImg;
    $.ajax({
        type: 'POST',
        datatype: 'json',
        url: 'insert_Event.php',
        data: {
            eTitle: eTitle,
            eDetails: eDetails,
            eventFor: eventFor,
            imgArr:imgArr
        },
        success: function (e) {

            _localstorageStoreEventImg = [];
            // alert("Event Added Success Fully ");
            window.location.reload();

        }
    });
}	








function deleteEvent(eventId){
    event.preventDefault();
    event.cancelBubble = true ; // cancel view Event Details
    var eventId = eventId;
    setTimeout(4000);
    swal({
        title: "Are you sure?",
        text: "You will not be able to recover this data !",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: 'btn-danger',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: "No, cancel it!",
        closeOnConfirm: false,
        closeOnCancel: false
    },
    function(isConfirm){
        if (isConfirm){
            $.ajax({
                type: 'POST',
                datatype: 'json',
                url: 'db/delete_gallery.php',
                data: {
                    eventId:eventId
                },
                success: function (e) {
        var status = e.trim();
        if(status == 'success'){
            document.getElementById('event_id_'+eventId).remove();
            document.getElementById('right').innerHTML = '<h5 class="empty-event-details">Click on an event to view details.</h5>';
        }else{
        alert('Error Occur ');
    } } });
    swal("Deleted!", "Your data has been deleted!", "success");
    } else {
    swal("Cancelled", "Your data has been safe :)", "error");
    } });  
}


</script>