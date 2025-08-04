<?php include('header.php') ?>

<style type="text/css">
	.bg{background-image: url("img/bg.jpg"); min-height: 200px; background-attachment: fixed; background-position: center; background-repeat: no-repeat; background-size: 100% 100%; border-bottom: 5px solid #00254e;}

</style>


<div class="bg"></div>



<div class="container">
	<div class="row">
		<div class="col-md-3 mob_hide"><br>
		<ul class="link_block">
				<li style="background: #00254e; "><center style="font-size: 20px;color:  #fff;">Principal Message</center></li>
				<li><a href="history.php">Our History</a></li>
                <li><a href="about.php">About Us</a></li>
                <li class="act"><a href="principal.php">From the Principal</a></li>   
			</ul><br>
		<?php include('file/news.php') ?></div>
	<br>
		<div class="col-md-9">
			<div class="block">
				<h4>Principal Message</h4>
				<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Coming Soon..... </p>
			</div>
		</div>


	<div class="col-md-3 pc_hide"><br>
		<ul class="link_block">
				<li style="background: #00254e; "><center style="font-size: 20px;color:  #fff;">Principal Message</center></li>
				<li class="act" ><a href="history.php">Our History</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="principal.php">From the Principal</a></li>   
			</ul><br>
		<?php include('file/news.php') ?></div>




		</div>
	</div>





<br>
<?php include('footer.php') ?>