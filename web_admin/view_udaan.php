<?php
include('db.php');
if(isset($_GET['registration_id'])){
$udaan_det=mysqli_fetch_assoc(mysqli_query($con,"SELECT * FROM udaan where registration_id='".$_GET['registration_id']."'"));
}else{
$udaan_det=mysqli_fetch_assoc(mysqli_query($con,"SELECT * FROM udaan ORDER BY registration_id DESC LIMIT 1"));
}
?>

 

<!DOCTYPE html>
<html>
<head>
	<title>Admission Form</title>
	<link rel="icon" type="image/jpg" href="../img/logo.png">
	<meta charset="UTF-8"> 

	<style type="text/css">
		.udaan{width: 750px; margin: auto;height: auto;border: 10px double #000;background-color: #fff;}
		#border{-webkit-border-image: url(../img/border.png) 30 stretch;  -o-border-image: url(../img/border.png) 30 stretch;border-image: url(../img/border.png) 30 stretch;}
		h2,h6{margin-top: 0px;margin-bottom: 0px;color: #000;}
		hr{border-color: #000;}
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

	<div class="udaan" id="border">
		<div class="">
		<table style="width: 100%;">
		<tr> 
			<td style="text-align: center;">
				<center><img src="../img/logo.png" style="height: 100px;width: 100px;"></center>
			</td>
			<td style="text-align: center;">
				<h2 style="color: #902b2b;">LATE A.K. PATIL EDUCATION TRUST'S <br> ENGLISH MEDIUM SCHOOL (SELF-FINANCED)</h2>
				<h6>रजि .  शासन  निर्णय क्र . एस . एफ . एस . -१०१६ / प्र .क्र . १२३ - एस .एम . -२ दि . ०७/०९/२०१६</h6>
				<h6>Nilegoan, Nallasopara (W) Tal. Vasai, Dist. Palghar-401203. </h6>
			</td>
		</tr>
	</table>
		<hr>	

		<div class="udaan_details">
			<h3><center style="background-color: #003d3e; color:  #fff; width: 60%; margin:  auto; padding:  10px; border-radius:  5px; ">UDAAN FEST 2017-18 PARTICIPATION FORM</center></h3>

			<table style="width: 80%;margin: auto;">
			<tr> <td colspan="2"><b>School Name & Address : </b> &nbsp;&nbsp;&nbsp;<?php echo $udaan_det['school_name']; ?></td></tr>
			<tr><td colspan="2"><b>School Contact No. : </b> &nbsp;&nbsp;&nbsp;<?php echo $udaan_det['sch_contact_no']; ?></td></tr>
			<tr><td colspan="2"><b>Student Name : </b> &nbsp;&nbsp;&nbsp;<?php echo $udaan_det['student_name']; ?></td></tr>
			<tr><td colspan="2"><b>Student Contact No. : </b> &nbsp;&nbsp;&nbsp;<?php echo $udaan_det['student_contact_number']; ?></td></tr>
			<tr><td><b>Birth Date : </b> &nbsp;&nbsp;&nbsp;<?php echo $udaan_det['dob']; ?></td>
			<td><b>Age : </b> &nbsp;&nbsp;&nbsp;<?php echo $udaan_det['age']; ?></td></tr>
			<tr><td><b>Cultural Activity : </b> &nbsp;&nbsp;&nbsp;<?php echo $udaan_det['cultural_activity']; ?></td>
			<td><b>Topic Name : </b> &nbsp;&nbsp;&nbsp;<?php echo $udaan_det['topic_name']; ?></td></tr>
			<tr><td><b>Sport Events : </b> &nbsp;&nbsp;&nbsp;<?php echo $udaan_det['sports_event']; ?></td>
			<td><b>Project Name : </b> &nbsp;&nbsp;&nbsp;<?php echo $udaan_det['project_name']; ?></td></tr>
			</table>

			<hr>
			<br><br><br>
			<p style="text-align: right;padding-right: 50px;"><b>Signature</b></p>
		</div>	
	</div>
	</div>


</body>
</html>


