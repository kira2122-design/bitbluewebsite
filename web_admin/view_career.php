<?php
include('db.php');
if(isset($_GET['career_id'])){
$career_det=mysqli_fetch_assoc(mysqli_query($con,"SELECT * FROM career where career_id='".$_GET['career_id']."'"));
}else{
$career_det=mysqli_fetch_assoc(mysqli_query($con,"SELECT * FROM career ORDER BY career_id DESC LIMIT 1"));
}
?>




<meta charset="UTF-8"> 
<style>
.adm{border: 7px double #000;width: 800px;margin: auto;}
.adm_details{font-size: 18px; width: 80%;margin: auto;line-height: 2;}
h2,h4,h3{margin-top: 0px;margin-bottom: 0px;}
.prnt{background: #093b67; color:  #fff; padding:  9px 15px; border-radius:  10px; font-size:  16px; text-transform:  uppercase;}
.adm_details td{font-size: 20px;}

		@media print{
		.goback{display: none;}
		.no-print{display: none;}
		.adm{width: 95% !important;margin: auto;margin-top: 20px;}

	}
	@page{
			border: 5px solid #000; 
		}
</style>



<p style="margin-bottom: 0px;" class="goback">
	<a href="career.php">GO BACK </a>
</p>
	<p style="" class="no-print">
        <center><button onclick="window.print()"  class="btn btn-primary prnt goback" style=" ">
                	<span class="glyphicon glyphicon-print"></span>  Print
        </button></center>
            </p>


<div class="adm"> 

		<table style="width: 100%;">
		<tr> 
			<td style="text-align: center;">
				<img src="img/logo.png" style="height: 100px;width: 100px;position:  relative;left: 15px;">
			</td>
			<td style="text-align: center;">
				<h2 style="    color: #34378a;">Shri Raghubir High School & Jr. College</h2>
				<h4>Yadav Nagar, Boisar (East), Maharashtra 401501 . <br> 
				Contact No.  +91 80978 79774  Mail: shriraghubirhighschool@gmail.com</h4>
			</td>
		</tr>
	</table>
<hr>
	<h3><center>JOB APPLICATION</center></h3>
<hr>
 
	<div class="adm_details">
<p>
	<table>
		<tr><td><b>Name : </b>		</td><td>&nbsp;&nbsp;&nbsp;<?php echo $career_det['name']; ?></td></tr>
		<tr><td><b>Father Name : </b>		</td><td>&nbsp;&nbsp;&nbsp;<?php echo $career_det['fname']; ?></td></tr>
		<tr><td><b>Gender : </b>		</td><td>&nbsp;&nbsp;&nbsp;<?php echo $career_det['gender']; ?></td></tr>
		<tr><td><b>DOB : </b>		</td><td>&nbsp;&nbsp;&nbsp;<?php echo $career_det['dob']; ?></td></tr>
		<tr><td><b>Contact No : </b>		</td><td>&nbsp;&nbsp;&nbsp;<?php echo $career_det['phno']; ?></td></tr>
		<tr><td><b>Email : </b>		</td><td>&nbsp;&nbsp;&nbsp;<?php echo $career_det['email']; ?></td></tr>
		<tr><td><b>Qualification : </b>		</td><td>&nbsp;&nbsp;&nbsp;<?php echo $career_det['std']; ?></td></tr>
		<tr><td><b>Message : </b>		</td><td>&nbsp;&nbsp;&nbsp;<?php echo $career_det['msg']; ?></td></tr>
	</table>
</p> 
</div>
</div>