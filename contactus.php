	<?php include('header.php') ?>

	<style type="text/css">
		/* .cont_block{background: #00000070;width: 100%;color: #fff;padding: 10px;}
	.g-recaptcha{
	    margin-left:15px;
	} */
	</style>

	<!-- <script src=
        "https://www.google.com/recaptcha/api.js" async defer>
    </script>
     -->
	<script>
		function enableBtn() {
			document.getElementById("submit_details").disabled = false;
		}
	</script>

	<div class="block">
		<div class="main_head">Contact Us</div>
	</div>
	<div style="background-image: url('img/cont.jpg');background-position: center;background-size: 100% 100%;background-repeat: no-repeat;">
		<div class="row">
			<div class="col-sm-12">

				<div class="cont_block">
					<br>
					<center><img src="img/logo.png" style="width:80px;"></center>
					<p style="color: #fff;text-align: center;">Please fill the form below for more information, consultation. </p>

					<form action="db/insert_contact.php" id="contactForm" class="form-horizontal" method="post">
						<div class="row" style="padding: 10px;">
							<div class="col-sm-6">
								<input id="fname" name="fname" type="text" placeholder="Full Name" class="form-control" required><br>
							</div>
							<div class="col-sm-6">
								<input id="email" name="email" type="text" placeholder="Email Address" class="form-control" required><span class="email-error text-danger"></span><br>
							</div>
							<div class="col-sm-6">
								<input id="phone" name="phno" type="text" placeholder="Phone" class="form-control" required><span class="phone-error text-danger"></span><br>
							</div>
							<div class="col-sm-6">
								<input id="subject" name="subject" type="text" placeholder="Subject" class="form-control" required><br>
							</div>
							<div class="col-md-12">
								<textarea class="form-control" id="message" name="msg" placeholder="Enter your message for us here. We will get back to you within 2  days." rows="2" style="width: 100%;overflow: hidden;" required></textarea> <br>
							</div>
							<div class="g-recaptcha" data-callback="enableBtn" data-sitekey="6Le204MjAAAAAOHHtm7pKOOhG_OWHcNS1NCEDPBk">
							</div><br>

							<div class="col-md-12 text-center">
								<button type="submit" class="btn btn-primary" style="background-color: #00254e; border-color: #00254e;" id="submit_details">Submit</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>

	</div>
	<div class="data" style="border: 2px solid;">
		<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3764.332264116856!2d72.87249241490552!3d19.35476058692855!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7afa2038e715d%3A0xcd5a804e2409245f!2sGirija+Mhatre+English+High+School+and+Junior+College!5e0!3m2!1sen!2sin!4v1528693093047" width="100%" height="200" frameborder="0" style="border:0" allowfullscreen></iframe>
	</div>

	<div class="data" style="font-size: 20px;">
		<div class="head">Address</div>
		<p style="padding-left: 10%;font-size: 15px;margin: 0px;"> Sane Guruji Marg, Behind Zilla Parishad Marathhi School, Juchandra, Naigoan (East), Thane.</p>

		<div class="head">Phone No.:</div>
		<p style="padding-left: 10%;font-size: 15px;margin: 0px;"> +91-9272506749</p>

		<div class="head">Office Hours</div>
		<p style="padding-left: 10%;font-size: 15px;margin: 0px;"> Mon to Fri 9.00am to 5.00pm <br> Sat 9.00 am to 12.00pm</p>


		<div class="head">Working Days</div>
		<p style="padding-left: 10%;font-size: 15px;margin: 0px;"> Monday to Saturday (Except national & bank holidays and school holidays)</p>


	</div>

	<?php include('footer.php') ?>
	<script>
		$(document).ready(function() {
			$("#contactForm").submit(function() {
				let email = $('#email').val();
				let phone = $('#phone').val();
				let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
				let phoneRegex = /^\d{10}$/;

				if (!phoneRegex.test(phone)) {
					$('.phone-error').text('Enter 10-digit number');
					return false;
				} else {
					$('.phone-error').text('')
				}
				if (!emailRegex.test(email)) {
					$('.email-error').text('Invalid email address');
					return false;
				} else {
					$('.email-error').text('')
				}

			});
		});
	</script>