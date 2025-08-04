<?php include('header.php') ?>

<style type="text/css">
	.bg{background-image: url("img/bg.jpg"); min-height: 200px; background-attachment: fixed; background-position: center; background-repeat: no-repeat; background-size: 100% 100%; border-bottom: 5px solid #00254e;}
	.comp_table td,th{border: 1px solid #ddd; padding: 5px 15px;}

</style>


<div class="bg"></div>



<div class="container">
	<div class="row">
		<div class="col-md-3 mob_hide"><br>
		<ul class="link_block">
				<li style="background: #00254e; "><center style="font-size: 17px;color:  #fff;">CO-CURRICULAR ACTIVITIES </center></li>
				<li><a href="academic_calender.php">Academic Calender</a></li>
	            <li><a href="academic_prog.php">Academic Program</a></li> 
	            <li class="act"><a href="curricular.php">Co-Curricular Activities</a></li>
			</ul><br>
		<?php include('file/news.php') ?></div>

		<div class="col-md-9"><br>
			<div class="block">
				<h4>Co-Curricular Activities</h4>
				<p>

				<table class="comp_table" style="width: 80%;margin: auto;">
					<tr><th>Activities</th><th>Various competitions</th></tr>
					<tr><td>Yoga</td><td>Fancy Dress for Pre-Primary</td></tr>
					<tr><td>Martial Arts</td><td>Elocution</td></tr>
					<tr><td>Art & Craft </td><td>Extempore</td></tr>
					<tr><td>Dance</td><td>Essay Writing</td></tr>
					<tr><td>Music</td><td>Singing</td></tr>
					<tr><td>Games (Indoor & Outdoor)</td><td>Dance</td></tr>
					<tr><td>Aerobics</td><td>Quiz</td></tr>
					<tr><td>Tie and Die</td><td>Debate etc.</td></tr>
					<tr><td>Chess</td><td></td></tr>
					<tr><td>Skating</td><td></td></tr>					
				</table>
			</div>
		</div>


		<div class="col-md-3 pc_hide"><br>
		<ul class="link_block">
				<li style="background: #00254e; "><center style="font-size: 17px;color:  #fff;">CO-CURRICULAR ACTIVITIES </center></li>
				<li><a href="academic_calender.php">Academic Calender</a></li>
	            <li><a href="academic_prog.php">Academic Program</a></li> 
	            <li class="act"><a href="curricular.php">Co-Curricular Activities</a></li>
			</ul><br>
		<?php include('file/news.php') ?></div>

		
	</div>
</div>




<br>
<?php include('footer.php') ?>