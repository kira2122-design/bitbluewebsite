<?php include('header.php');
  include('db.php') ?>


<style>
    .event-title{padding: 5px; background: #34495e; color:  #fff !important; font-size:  16px;line-height: 20px; text-align:  center; text-transform:uppercase; border-radius:  7px;cursor: pointer;}
</style> 

<div class="block">
	<div class="main_head">Online Admission</div>
</div>
<div class="data">
		<div class="row" style="">
			<div class="col-md-3 scroll-good hide_panel"  id="left"  style="height: auto;">
		


<?PHP $query=mysqli_query($con,"SELECT EX.event_id,EX.e_Title,EX.e_date,EX.e_Details, EX.image FROM event AS EX"); $i=0; if(mysqli_num_rows($query)!=0) {while($result=mysqli_fetch_assoc($query)) {$m = date('M',strtotime($result['e_date'])); $d = date ('d',strtotime($result['e_date'])); $i++; $id= $result['event_id']; ?>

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
<h5 class="empty-event-details">Click on an album to view Photo.</h5>
</div>


			
</div>
</div>
</div>
	
<script type="text/javascript">
var _localstorageStoreEventImg = [];
function hideDiv(){

location.reload();

};
function showModal(){
document.querySelector('.modal').classList.remove('hideDiv');

};
var field = document.getElementById('filename');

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


} else {

}
}
}
function handleEventImages(){

var files = event.target.files;
var fileCounts = files.length;




var fileCounter = 0;
var fileFlag =  true;
var fileReader = new FileReader();
fileReader.onload = function(evt){
var resultData = evt.target.result;
var randomNumber  = Math.floor(Math.random()*111) || Math.floor(Math.random()*111) ;
var img  =  new Image();
img.src=event.target.result;
img.classList = 'col w30';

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


function getEventDataall (id){
var id = id;
var CallBackFn = function(res){
document.getElementById('right').innerHTML= res;
};
newAjaxPost('db/all.php',{id:id},CallBackFn,'txt');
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
            document.getElementById('right').innerHTML = '<h5 class="empty-event-details">Click on an gallery to view details.</h5>';
        }else{
        alert('Error Occur ');
    } } });
    swal("Deleted!", "Your data has been deleted!", "success");
    } else {
    swal("Cancelled", "Your data has been safe :)", "error");
    } });  
}


</script>