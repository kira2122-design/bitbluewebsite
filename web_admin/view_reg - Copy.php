<?php
include('db.php');
if(isset($_GET['Enroll'])){
$alumni_det=mysqli_fetch_assoc(mysqli_query($con,"SELECT * FROM alumni where Enroll='".$_GET['Enroll']."'"));
}else{
$alumni_det=mysqli_fetch_assoc(mysqli_query($con,"SELECT * FROM alumni ORDER BY Enroll DESC LIMIT 1"));
}
?>


<meta charset="UTF-8"> 
<style>
.alumni{border: 7px solid #000;width: 800px;margin: auto;}
	.alumni_details{font-size: 16px; width: 80%;margin: auto;line-height: 2;}
	.alumni_details p{font-size: 16px;}
	.sb_details{border: 1px solid #ddd;}.sb_details th {border: 1px solid #ddd;}.sb_details{border: 1px solid #ddd;text-align: center;width: 50%;}
	.prnt{background: #093b67; color:  #fff; padding:  9px 15px; border-radius:  10px; font-size:  16px; text-transform:  uppercase;}
	h2,h6{margin-top: 0px;margin-bottom: 0px;color: #000;}

	@media print{
		.alumni{width: 95% !important;margin: auto;margin-top: 20px;}
		.goback{display: none;}
		.no-print{display: none;}
		.displaynone{display: none;}
	}
</style>


	<div class="displaynone" style="margin: 0;"><center>
		
		<button onclick="window.print()"  class="displaynone" style="padding: 5px 10px;border:  2px solid;border-radius: 5px;">PRINT</button>
	</center><br></div>





<div class="alumni"  style="">  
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

	<div class="alumni_details">

<h3 style="margin: 5px;"><center><u>ALUMNI REGISTRATION FORM</u></center></h3>

<h4 style="margin-bottom: 2px;text-align: left;margin: 0px;">A. Personal Information</h4>
	<center><img src="../student_img/<?php echo $alumni_det['Enroll']; ?>.jpg?nocahce=<?= uniqid(); ?>"  style="border-radius:5px;height: 100px;width: 100px;" alt="" /></center>

	<p style="margin-top: 0;margin-bottom: 0px; ">
		<b>Student Full Name: </b><span>&nbsp;&nbsp;<?php echo $alumni_det['full_name']; ?></span>
	</p>

	<div class="clearfix"></div>

	<div>
		<p style="margin-top: 0;margin-bottom: 0px; width: 50%;display: inline;float: left;">
			<b>DOB: </b><span>&nbsp;&nbsp;<?php echo $alumni_det['dob']; ?></span>	
		</p>
		<p style="margin-top: 0;margin-bottom: 0px; width: 50%;display: inline;">
			<b>Gender: </b><span>&nbsp;&nbsp;<?php echo $alumni_det['gender']; ?></span>
		</p>
	</div>
	<div class="clearfix"></div>

	<div>
		<p style="margin-top: 0;margin-bottom: 0px; width: 100%;display: inline;float: left;">
			<b>Present Address: </b><span>&nbsp;&nbsp;<?php echo $alumni_det['present_add']; ?></span>	
		</p>
	</div>
	<div class="clearfix"></div>

	<div>
		<p style="margin-top: 0;margin-bottom: 0px; width: 100%;display: inline;">
			<b>Phone No: </b><span>&nbsp;&nbsp;<?php echo $alumni_det['phone_no']; ?></span>
		</p>
	</div>
	<div class="clearfix"></div>

	<div>
		<p style="margin-top: 0;margin-bottom: 0px; width: 100%;display: inline;">
			<b>Email Id: </b><span>&nbsp;&nbsp;<?php echo $alumni_det['email_id']; ?></span>
		</p>
	</div>
	<div class="clearfix"></div>

	<div>
		<p style="margin-top: 0;margin-bottom: 0px; width: 100%;display: inline;">
			<b>Last school passed from RGV: </b><span>&nbsp;&nbsp;<?php echo $alumni_det['last_class_passed']; ?></span>
		</p>
	</div>

			<div class="clearfix"></div>

	<div>
		<p style="margin-top: 0;margin-bottom: 0px; width: 100%;display: inline;">
			<b>Batch: </b><span>&nbsp;&nbsp;<?php echo $alumni_det['batch']; ?></span>
		</p>
	</div>

	<div class="clearfix"></div>

	<div>
		<p style="margin-top: 0;margin-bottom: 0px; width: 100%;display: inline;">
			<b>Qualification: </b><span>&nbsp;&nbsp;<?php echo $alumni_det['passed_std']; ?></span>
		</p>
	</div>
	<div class="clearfix"></div>

	<div>
		<p style="margin-top: 0;margin-bottom: 0px; width: 100%;display: inline;">
			<b>Marital Status: </b><span>&nbsp;&nbsp;<?php echo $alumni_det['marital_status']; ?></span>
		</p>
	</div>
	<div class="clearfix"></div>

	<div>
		<p style="margin-top: 0;margin-bottom: 0px; width: 100%;display: inline;">
			<b>Your Current Interest / Hobbies: </b><span>&nbsp;&nbsp;<?php echo $alumni_det['curr_interest']; ?></span>
		</p>
	</div>
	


<hr>
	<h4 style="margin-bottom: 2px;text-align: left;">B. Personal Information</h4>

	<table style="width: 100%;" class="sb_details">
	<tr>
		<th>Name</th>
		<th>Age</th>
		<th>School Name</th>
		<th>Standard</th>
	</tr>
	<tr>
		<td><?php echo $admission_det['siblings_name1']; ?></td>
		<td><?php echo $admission_det['siblings_std1']; ?></td>		
	</tr>
	<tr>
		<td><?php echo $admission_det['siblings_name2']; ?></td>
		<td><?php echo $admission_det['siblings_std2']; ?></td>
	</tr>
	<tr>
		<td><?php echo $admission_det['siblings_name3']; ?></td>
		<td><?php echo $admission_det['siblings_std3']; ?></td>
	</tr>
</table>



<hr>
	<h4 style="margin-bottom: 2px;text-align: left;">C. Current Styding Details</h4>
	<div>
		<p style="margin-top: 0;margin-bottom: 0px; width: 100%;display: inline;">
			<span>&nbsp;&nbsp;<?php echo $alumni_det['studying_details']; ?></span>
		</p>
	</div>


<hr>

	<h4 style="margin-bottom: 2px;text-align: left;">D. Current Working Details</h4>
	<div>
		<p style="margin-top: 0;margin-bottom: 0px; width: 50%;display: inline;float: left;">
			<b>Company Name: </b><span>&nbsp;&nbsp;<?php echo $alumni_det['company_name']; ?></span>	
		</p>
		<p style="margin-top: 0;margin-bottom: 0px; width: 50%;display: inline;">
			<b>Designation: </b><span>&nbsp;&nbsp;<?php echo $alumni_det['designation']; ?></span>
		</p>
	</div>
	<hr>
	


	<div>
		<p style="margin-top: 0;margin-bottom: 0px; width: 100%;display: inline;">
			<b>If you have any additional personal or professional information that you would like to tell the school, please write here.</b><br>
			<span><?php echo $alumni_det['tell_school']; ?></span>
		</p>
	</div>
	<div class="clearfix"></div>


	</div>












<div class="clearfix"></div><br>
</div>
