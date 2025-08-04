<?php
include('db.php');
if(isset($_GET['carrer_id'])){
$carrer_det=mysqli_fetch_assoc(mysqli_query($con,"SELECT * FROM carrer where carrer_id='".$_GET['carrer_id']."'"));
}else{
$carrer_det=mysqli_fetch_assoc(mysqli_query($con,"SELECT * FROM carrer ORDER BY carrer_id DESC LIMIT 1"));
}
?>



<!-- Name: <?php echo $carrer_det['name']; ?><br>
Address: <?php echo $carrer_det['address']; ?><br>
Contact no: <?php echo $carrer_det['contact_no']; ?><br>
Email id: <?php echo $carrer_det['email_id']; ?><br>
Qualification: <?php echo $carrer_det['qualification']; ?><br>
Experience: <?php echo $carrer_det['experience']; ?><br>
Reference: <?php echo $carrer_det['reference']; ?><br>
Section: <?php echo $carrer_det['section']; ?><br>
Subject Applying: <?php echo $carrer_det['subject_applying']; ?><br>
Current CTC: <?php echo $carrer_det['current_CTC']; ?><br>
Expected CTC: <?php echo $carrer_det['expected_CTC']; ?><br>
Resume Name: <?php echo $carrer_det['Resume_name']; ?><br> -->

<style>
		@media print{
		.goback{display: none;}
		.no-print{display: none;}
	}
</style>



<!-- <p style="margin-bottom: 0px;" class="goback">
	<a href="admission.php">GO BACK </a>
</p> -->


<p>
	<center style="font-size:  30px; color: #8e3030; font-weight:  bold; ">
		You have successfully submited your data, <br> We would be reverting you soon on your mail id.</center></p> 