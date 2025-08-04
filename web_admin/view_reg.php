<?php
include('db.php');
if(isset($_GET['Enroll'])){
$alumni_det=mysqli_fetch_assoc(mysqli_query($con,"SELECT * FROM alumni where Enroll='".$_GET['Enroll']."'"));
}else{
$alumni_det=mysqli_fetch_assoc(mysqli_query($con,"SELECT * FROM alumni ORDER BY Enroll DESC LIMIT 1"));
}
?>



<!DOCTYPE html>
<html>
<head>
	<title>Alumni Registration Form</title>
	<link rel="icon" type="image/jpg" href="../img/logo.png">
	<meta charset="UTF-8"> 

	<style type="text/css">
		.alumni{width: 750px; margin: auto;border: 5px solid;background-color: #fff;}
		h2,h6{margin: 0;}
		.alumni_det p{width: 90%;margin: auto;font-family: arial;font-size: 15px;background-color: #ddd;margin-bottom: 8px;}
		.alumni_det p b{background-color: #fff;}
		.alumni_det p span{padding-left: 15px;}
		body{background-color: #ddd;}


		@media print{
			.displaynone{display: none;}
			body{background-color: #fff;}
		}
	</style>
</head>
<body>


	<div class="displaynone" style="margin: 0;"><center>
		<button onclick="window.print()"  class="displaynone" style="padding: 5px 10px;border:  2px solid;border-radius: 5px;padding: 5px 10px;border:  2px solid;border-radius: 5px;color:  #fff;background: #003d3e;">PRINT</button>
	</center><br></div>

	<div class="alumni">
		<div class="row">
				<table style="width: 100%;">
					<tr> 
						<td style="text-align: center;">
							<center><img src="../img/logo.png" style="height: 100px;width: 100px;position: relative;left: 20px;top: 5px;"></center>
						</td>
						<td style="text-align: center;">
							<h2 style="color: #8e3030;">LATE A.K. PATIL EDUCATION TRUST'S <br> ENGLISH MEDIUM SCHOOL (SELF-FINANCED)</h2>
							<h6>रजि .  शासन  निर्णय क्र . एस . एफ . एस . -१०१६ / प्र .क्र . १२३ - एस .एम . -२ दि . ०७/०९/२०१६</h6>
							<h6>Nilegoan, Nallasopara (W) Tal. Vasai, Dist. Palghar-401203. </h6>
						</td>
					</tr>
				</table>
		</div>
		<hr>
		<div class="row">
			<table style="width: 100%;">
				<tr>
					<td>
							<p style="padding: 10px;border: 1px solid #008000;font-size:  20px;color:  red;font-weight:  bold;font-family:  sans-serif;width: 50%;margin-left:  20px;margin-bottom: 10px;">Alumni Registration Id :: &nbsp;&nbsp;<?php echo $alumni_det['Enroll']; ?></p> 
							<p style="padding: 10px;background:  green;color:  #fff;font-weight:  bold;font-size:  20px;font-family:  sans-serif;width:  55%;margin-left: 20px;margin-bottom: 20px;margin-top: 10px;">ALUMNI REGISTRATION FORM</p>
					</td>
					<td>
						<img src="../student_img/<?php echo $alumni_det['Enroll']; ?>.jpg?nocahce=<?= uniqid(); ?>"  style="border-radius:5px;height: 120px;width: 110px;" alt="" />
					</td>
				</tr>
			</table>
		</div>

<hr>
		<div class="row alumni_det">
			<p><b>Student Full Name :&nbsp;&nbsp; </b><span><?php echo $alumni_det['full_name']; ?></span></p>

			<p><b>DOB :&nbsp;&nbsp; </b><span><?php echo $alumni_det['dob']; ?></span></p>

			<p><b>Gender :&nbsp;&nbsp; </b><span><?php echo $alumni_det['gender']; ?></span></p>

			<p><b>Address :&nbsp;&nbsp; </b><span><?php echo $alumni_det['present_add']; ?></span></p>

			<p><b>Phone No :&nbsp;&nbsp; </b><span><?php echo $alumni_det['phone_no']; ?></span></p>

			<p><b>Email Id :&nbsp;&nbsp; </b><span><?php echo $alumni_det['email_id']; ?></span></p>

			<p><b>Last class passed from RGV :&nbsp;&nbsp; </b><span><?php echo $alumni_det['last_class_passed']; ?></span></p>

			<p><b>Batch :&nbsp;&nbsp; </b><span><?php echo $alumni_det['batch']; ?></span></p>

			<p><b>Qualification :&nbsp;&nbsp; </b><span><?php echo $alumni_det['passed_std']; ?></span></p>

			<p><b>Marital Status :&nbsp;&nbsp; </b><span><?php echo $alumni_det['marital_status']; ?></span></p>

			<p><b>Your Current Interest / Hobbies :&nbsp;&nbsp; </b><span><?php echo $alumni_det['curr_interest']; ?></span></p>

			<p><b>Current Styding Details :&nbsp;&nbsp; </b><span><?php echo $alumni_det['studying_details']; ?></span></p>

			<p style="background-color: #fff;"><b>Current Working Details :&nbsp;&nbsp; </b></p>

			<p><b>Company Name :&nbsp;&nbsp; </b><span><?php echo $alumni_det['company_name']; ?></span></p>

			<p><b>Designation :&nbsp;&nbsp; </b><span><?php echo $alumni_det['designation']; ?></span></p>

			<p style="background-color: #fff;"><b>If you have any additional personal or professional information that you would like to tell the school, please write here. :&nbsp;&nbsp; </b> </p>
			<p><span><?php echo $alumni_det['tell_school']; ?></span></p></p>
		</div>

		<hr>

		<br><br><br>

		<p><b style="float:  right; padding-right:  50px; ">Signature</b></p>


<br><br>
	</div>		


</body>
</html>