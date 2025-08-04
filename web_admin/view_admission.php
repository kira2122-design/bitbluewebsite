<?php
include('db.php');
if(isset($_GET['Enroll'])){
$admission_det=mysqli_fetch_assoc(mysqli_query($con,"SELECT * FROM admission where Enroll='".$_GET['Enroll']."'"));
}else{
$admission_det=mysqli_fetch_assoc(mysqli_query($con,"SELECT * FROM admission ORDER BY Enroll DESC LIMIT 1"));
}

$_trust = " ";
$_school_name = "GIRIJA MHATRE ENGLISH HIGH SCHOOL & JUNIOR COLLEGE OF SCIENCE, COMMERCE & ARTS";
$_school_logo = "logo";
$_school_udise = "";




?> 


<!DOCTYPE html>
<html>
<head>
	<title>Admission Form</title>
	<link rel="icon" type="image/jpg" href="../img/logo.png">
	<meta charset="UTF-8"> 

	<style type="text/css">
		.row{clear: both;}
		.form{background-image: url(../img/add_form.png); background-repeat: no-repeat; height: 1060px;
    width: 790px; margin: auto; background-size: 100% 100%;}
		.subform{height: 100px;}
		h2{margin-top: 0px;margin-bottom: 0px;color: #8e3030;position: relative; top: -10px;} 
		h5{margin-top: 0px;margin-bottom: 0px;color: #000;position: relative; top: -10px;} 
		h6{margin-top: 0px;margin-bottom: 0px;color: #000;position: relative; top: -10px;} 
		h3{color: #8e3030; margin: 0; top: -10px; position: relative;}
		.subform1{width: 30%; height: 890px; display: inline; float: left;}
		.subform2{width: 75%; height: 790px; font-family: "Helvetica Neue",Helvetica,Arial,sans-serif; font-size: 13px; color: #493865; left: 60px; font-weight: bold; position: relative;}
		.endform{height: 100px;border: 1px solid #fff0;}


		div.block-1 {position: relative;top: 95px; }
		div.blcok-1-1{position: relative; margin-left:60px; }
		.bg-img{background-image: url(../img/add_std.png) !important; background-size: cover; background-repeat: no-repeat !important; z-index: -999; height: 483.5px; width: 100%; margin-bottom: 1px; }
		div.block-2 {position: relative; top: 125px; left: 30px; line-height: 17px;width: 100%;}
		div.block-3 {position: relative; top: 200px; left: 30px; line-height: 17px;width: 100%;}
		div.block-4 {position: relative; top: 280px;left: 30px;line-height: 17px;width: 100%;}
		
		div.block-2 span , div.block-3 span , div.block-4 span {display:inline-block; }

		div.block-2 span.bb , div.block-3 span.bb , div.block-4 span.bb {
				border-bottom: 1px solid #000; padding-right:1%; position: relative; left: -5px; top:-5px; }

				body{background-color: #ddd;}

		@media print{
			.displaynone{display: none;}
			p{margin: 0 !important;}
			body{background-color: #fff;}
			.form{width: 98%;}
		}

	</style>
</head>
<body>

	<div class="displaynone" style="margin: 0;"><center>
		<a href="admission.php" class="displaynone">Go Back</a> &nbsp;&nbsp;&nbsp;&nbsp;
		<button onclick="window.print()"  class="displaynone" style="padding: 5px 10px;border:  2px solid;border-radius: 5px;padding: 5px 10px;border:  2px solid;border-radius: 5px;color:  #fff;background: #003d3e;">PRINT</button>
	</center></div>
	<br>
	<div class="form">

		<div class="row">
			<div class="subform">
				<table style="width: 100%;padding-top: 15px;">
		<tr> 
			<td style="text-align: center;">
				<center><img src="../img/<?= $_school_logo ?>.png" style="width: 100px;margin-left: 10px;">	
				<!-- <h6 style="margin:  0;top: 0; color:  #000; position:  relative; padding-left: 10px; ">U-DISE No. <?= $_school_udise ?></h6> -->
				</center>
			</td>
			<td style="text-align: center;">
				<h3><?=  $_trust ?></h3>
				<h3><?=  $_school_name ?></h3>
				<h5>Sane Guruji Marg, Behind Zilla Parishad Marathhi School, Juchandra, Naigoan (East), Thane.</h5>

			</td>
			<td style="width: 29%;">
				
			</td>
		</tr>
	</table>
			</div>
		</div>

		<div class="row">
			


			<div class="subform2">


			<div class="block-1">
				<table>
					<tr>
						<td>
							To, <br>
				The Principal of <br><?= $_school_name ?><br>
				Sir /  Madam, <br>
				<div class="blcok-1-1">
					Be Kind to admit  my son / daughter / ward in <br>
					<?php if($admission_det['std_type']=='SCHOOL'){ ?>
						Medium : <span class="display-block"><?php echo $admission_det['mdm']; ?>  </span>
						Standard :	<span class="display-block"><?php echo $admission_det['std']; ?>  </span><br>
						in our school. <br>
					<?php } ?>

					<?php if($admission_det['std_type']=='COLLEGE'){ ?>
						Class : <span class="display-block"><?php echo $admission_det['mdm']; ?> - <?php echo $admission_det['year']; ?> - <?php echo $admission_det['course']; ?> - <?php echo $admission_det['coursename']; ?>  </span><br>
						in our college. <br>
					<?php } ?>
					I shall abide all the rules and regulations prescribed and to<br> be prescribed by the school authorities.
						</td>
						<td>
							<div style="border-radius:5px;height: 120px;width: 110px;border: 2px solid #000;">
							<img src="../student_img/<?php echo $admission_det['Enroll']; ?>.jpg?nocahce=<?= uniqid(); ?>"  style="width: 100%;" alt="Student Image" />
							</div>
						</td>
					</tr>
				</table>
				
				

				</div>

				
			



<div class="clearfix"></div>
				<div class="block-2">
					

				<span style="width: 19%;">Enroll No:</span>
				<span class="bb"  style="width: 70%;">&nbsp;<?php echo $admission_det['Enroll']; ?></span>
				<!-- <span style="width: 15%;">Student ID:</span>
				<span class="bb" style="width: 25%;">&nbsp;<?php echo $admission_det['std_id']; ?></span> -->

				<br>

				<span   style="width: 19%;">Student Name:</span>
				<span class="bb"  style="width: 70%;">&nbsp;&nbsp;<?php echo $admission_det['last_name']; ?> &nbsp;<?php echo $admission_det['first_name']; ?> &nbsp;<?php echo $admission_det['father_name']; ?></span>

				<br>			

				<span style="width: 19%;">Religion:</span>
				<span class="bb"  style="width: 27.8%;">&nbsp;<?php echo $admission_det['gender']; ?></span>
				<span style="width: 15%;">Caste:</span>
				<span class="bb" style="width: 25%;">&nbsp;<?php echo $admission_det['caste']; ?></span>
				
				<br>				
				<span style="width: 19%;">Sub-Caste:</span>
				<span class="bb"  style="width: 27.8%;">&nbsp;<?php echo $admission_det['sub_caste']; ?></span>
				<span style="width: 15%;">DOB:</span>
				<span class="bb" style="width: 25%;">&nbsp;<?php echo $admission_det['dob']; ?></span>
				

				<br>
				<span   style="width: 19%;">In Words:</span>
				<span class="bb"  style="width: 70%;">&nbsp;<?php echo $admission_det['in_words_dob']; ?></span>


				<br>				
				<span style="width: 19%;">Birth Place</span>
				<span class="bb"  style="width: 27.8%;">&nbsp;<?php echo $admission_det['birth_place']; ?></span>
				<span style="width: 17%;">UID(Aadhar No)</span>
				<span class="bb" style="width: 23%;">&nbsp;<?php echo $admission_det['aadhar_num']; ?></span>

				<br>
				<span   style="width: 25%;">Last School Attended:</span>
				<span class="bb"  style="width: 64%;">&nbsp;<?php echo $admission_det['last_school']; ?></span>

				


				
			</div>


			<div class="block-3">

				<span   style="width: 19%;">Father Name:</span>
				<span class="bb"  style="width: 70%;">&nbsp;<?php echo  $admission_det['father_guardians_name'] ; ?></span>
				<br>

				<span style="width: 19%;">Qualification:</span>
				<span class="bb" style="width: 25%;">&nbsp;<?php echo $admission_det['father_qualification'] ;?></span>
				<span style="width: 19%;">Occupation:</span>
				<span class="bb"  style="width: 24%;">&nbsp; <?php echo $admission_det['father_occupation'] ; ?></span>
				<br>

				<span   style="width: 19%;">Office Address:</span>
				<span class="bb"  style="width: 70%;">&nbsp;<?php echo  $admission_det['father_office_address'] ; ?></span>
				<br>


				<span   style="width: 19%;">Mother Name:</span>
				<span class="bb"  style="width: 70%;">&nbsp;<?php echo $admission_det['mother_guardians_name']; ?></span>
				<br>


				<span style="width: 19%;">Qualification:</span>
				<span class="bb" style="width: 25%;">&nbsp;<?php  echo $admission_det['mother_qualification']; ?></span>
				<span style="width: 19%;">Occupation:</span>
				<span class="bb"  style="width: 24%;">&nbsp; <?php  echo $admission_det['mother_occupation']; ?></span>
				<br>

				<span   style="width: 19%;">Office Address:</span>
				<span class="bb"  style="width: 70%;">&nbsp;<?php echo  $admission_det['mother_office_address'] ; ?></span>
				<br>

				

			</div><!-- blcok - 3  end  -->




						<!-- blcok - 4  -->
				<div class="block-4">
				<span style="width: 35%;">Correspondence Address:</span>
				<span class="bb"  style="width: 55%;text-align: left;">&nbsp;<?php echo  $admission_det['address'] ; ?></span>

				<br>

				<span style="width: 15%;">State:</span>
				<span class="bb" style="width: 29%;">&nbsp;<?php echo $admission_det['state'] ;?></span>
				<span style="width: 15%;">District:</span>
				<span class="bb"  style="width: 29%;">&nbsp; <?php echo $admission_det['dist'] ; ?></span>

				<br>

				<span style="width: 20%;">Contact No.:</span>
				<span class="bb"  style="width: 70%;">&nbsp;<?php echo  $admission_det['contact_no']; ?></span>	

				<br>

				<span style="width: 20%;">Family Doctor:</span>
				<span class="bb" style="width: 29%;">&nbsp;<?php echo $admission_det['doc'] ;?></span>
				<span style="width: 15%;">Contact No:</span>
				<span class="bb"  style="width: 24%;">&nbsp; <?php echo $admission_det['doc_phno'] ; ?></span>	


			</div><!-- blcok - 4  end  -->
				





			</div>
		</div>

<!-- 		<div class="row">
			<div class="endform">
				<table style="width: 100%;text-align: center;margin-top:  65px;color: #fff;">
	<tr>
		<td><b>Parents's Name / Signature</b></td>
		<td><b>Head Clerk</b></td>
		<td><b>Head Mistress</b></td>
	</tr>
</table>
			</div>
		</div> -->
		
	</div>
</body>
</html>