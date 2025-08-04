<?php include('header.php') ?>

<style type="text/css">
	.bg{background-image: url("img/bg.jpg"); min-height: 200px; background-attachment: fixed; background-position: center; background-repeat: no-repeat; background-size: 100% 100%; border-bottom: 5px solid #00254e;}

	.cont_form{}
	.cont_form label{background-color: #00254e;color: #fff;border-color: #00254e;}
</style>


<div class="bg"></div>



<div class="container">
	<div class="row"><br>
		<div class="col-md-3 mob_hide">
			<?php include('right_block.php') ?>
		</div>

		<div class="col-md-9"><br>
			<div class="block">
				
<br>
					<form action="sendemail.php" class="form-horizontal cont_form" method="post" id="contform" target="_BLANK">
						<div class="row">

							<div class="col-md-1"></div>

					<div class="col-md-5">
						<div class="form-group">
							<div class="input-group">
								<label class="control-label input-group-addon"><b style="color:red;font-size: 14px;">*</b>First Name</label>
								<input id="fname" name="fname" type="text" placeholder="First Name" class="form-control" required>
					</div> </div> </div>

					<div class="col-md-1"></div>

					<div class="col-md-5">
						<div class="form-group">
							<div class="input-group">
								<label class="control-label input-group-addon"><b style="color:red;font-size: 14px;">*</b>Last Name</label>
								<input id="lname" name="lname" type="text" placeholder="Last Name" class="form-control" required>
					</div> </div> </div>

					<div class="col-md-1"></div>

					<div class="col-md-5">
						<div class="form-group">
							<div class="input-group">
								<label class="control-label input-group-addon"><b style="color:red;font-size: 14px;">*</b>Email Id</label>
								<input id="email" name="email" type="text" placeholder="Email Address" class="form-control" required>
					</div> </div> </div>

					<div class="col-md-1"></div>

					<div class="col-md-5">
						<div class="form-group">
							<div class="input-group">
								<label class="control-label input-group-addon"><b style="color:red;font-size: 14px;">*</b>Phone No.</label>
								<input id="phone" name="phone" type="text" placeholder="Phone" class="form-control" required>
					</div> </div> </div>
											
					<div class="col-md-1"></div>

					<div class="col-md-11">
						<div class="form-group">
							<div class="input-group">
								<label class="control-label input-group-addon"><b style="color:red;font-size: 14px;">*</b>Subject</label>
								<input id="subject" name="subject" type="text" placeholder="Subject" class="form-control" required>
					</div> </div> </div>

					<div class="col-md-1"></div>							
											
					<div class="col-md-11">
						<div class="form-group">
							<div class="input-group">
								<label class="control-label input-group-addon"><b style="color:red;font-size: 14px;">*</b>Message</label>
								<textarea class="form-control" id="message" name="message" placeholder="Enter your message for us here. We will get back to you within 2  days." rows="3" required></textarea>
							</div>
						</div>				
					</div>

				 	<div class="form-group">
						<div class="col-md-12 text-center">
							<button type="submit" id="send_email" value="SEND" class="btn btn-primary" onclick="send_cont()" style="">Send</button>
					</div> </div> </div>

				</form>
			</div>
		</div>

		<div class="col-md-3 pc_hide">
			<?php include('right_block.php') ?>
		</div>
	</div>
</div>




<br>
<?php include('footer.php') ?>