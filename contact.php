<!doctype html>
<html lang="en">
  
	<head>
		
		<!-- Required meta tags -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		
		<title>Contact Us &mdash; SmartIQ Educational Services</title>
		
		<!-- Favicon icons -->
		<link rel="icon" type="image/png" href="images/favicon.png?v=2">
		<link rel="shortcut icon" type="image/png" href="images/favicon.png?v=2">
		<link rel="apple-touch-icon" href="images/favicon.png?v=2">

		<!-- All CSS -->
		<link rel="stylesheet" href="css/bootstrap.min.css">
		<link rel="stylesheet" href="css/themify-icons.css">
		<link rel="stylesheet" href="css/fontawesome.min.css">
		<link rel="stylesheet" href="css/owl.carousel.min.css">
		<link rel="stylesheet" href="css/style.css">

	</head>
	  
	<body>

		<!-- Preloader -->
		<div id="preloader">
			<div id="status"></div>
		</div>
		
		<!-- Header start -->
		<?php require_once("inc/header.php");?>
		<!-- Header end -->

		<!-- Page feature start -->
		<section class="page-feature">
			<div class="container text-center">
				<h2>Keep In Touch</h2>
				<p>We'd love to help you start exceeding your goals.</p>
				<div class="breadcrumb">
					<a href="index.php">HOME</a>
					<span> / </span>
					<span>CONTACT</span>
				</div>
			</div>
		</section>
		<!-- Page feature end -->

		<!-- Contact section start -->
		<section class="contact">
			<div class="container">
				<div class="row">
					<div class="col-lg-7 col-md-9 m-auto text-center">
						<div class="sec-heading">
							<span class="tagline">Contact us</span>
							<h3 class="sec-title">Drop Us A Message</h3>
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-8">            
						<form id="contactForm" action="send_mail.php" method="POST">
							<div id="contact-alert"></div>
							
							<!-- Honeypot protection for spambots -->
							<input type="text" name="hp_check" style="display:none !important;" tabindex="-1" autocomplete="off">

							<div class="row">
								<div class="form-group col-sm-6">
									<input type="text" class="form-control" name="f_name" id="f_name" placeholder="First Name *" required>
								</div>
								
								<div class="form-group col-sm-6">
									<input type="text" class="form-control" name="l_name" id="l_name" placeholder="Last Name *" required>
								</div>
								
								<div class="form-group col-sm-6">
									<input type="email" class="form-control" name="email" id="email" placeholder="Email *" required>
								</div>
								
								<div class="form-group col-sm-6">
									<input type="tel" class="form-control" name="phone" id="phone" placeholder="Mobile *" required>
								</div>
							</div>    
							
							<div class="form-group">
								<textarea name="message" class="form-control" id="message" placeholder="Your Message *" rows="5" required></textarea>
							</div>              
							<button type="submit" id="submitBtn" class="btn btn-default">
								<span class="btn-text">send message</span>
							</button>
						</form>
					</div>
				  
					<div class="col-md-4">
						<aside class="sidebar">
							<div class="widget contact-info">
								<h3 class="widget-title2">Get In Touch</h3>
								<p>Call or Email Us & we will be happy to assist you!</p>
								
								<div>
									<h6>Call Us</h6>
									<a href="tel:+919353763876">(+91) 93537 63876</a> / <a href="tel:+919398154989">(+91) 93981 54989</a>
								</div>
								
								<div>
									<h6>Email Us</h6>
									<a href="mailto:info@smartiqedutech.com">info@smartiqedutech.com</a>
								</div> 

								<div>
									<h6>Find Us</h6>
									<span>No: 29/1, 1<sup>st</sup> Floor, Team8 Plaza, Police Station Road, Basavanagudi, Bengaluru, Karnataka - 560 004.</span>
								</div>																
							</div>
						</aside>
					</div>
				</div>
			</div>
		</section>
		<!-- Contact section end -->

		<!-- Footer start -->
		<footer class="footer">
			<div class="foo-top">
				<div class="container">
					<div class="row">
						<div class="col-md-4 col-sm-6">
							<div class="widget widget-navigation">
							
								<!-- Site logo -->
								<a href="index.php" class="logo"><img src="images/logo.png" title="SMART IQ EDUCATIONAL SERVICES" alt="SMART IQ Logo"></a>				
								<p><span style="color:#90488a;font-weight:600;">SmartIQ Educational Services Pvt. Ltd.</span> started with a vision to offer Quality & Affordable Education. Our Online & Offline study formats are formulated by our renowned subject experts & designed strictly based on the latest syllabus pattern as designed by the Governing body.</p>
							</div>
						</div>
						
						<div class="col-md-2 col-sm-6">
							<div class="widget widget-navigation">
								<h4 class="widget-title">Quick Links</h4>
								<ul>                  
									<li><i class="fa fa-angle-double-right"></i><a href="index.php">Home</a></li>
									<li><i class="fa fa-angle-double-right"></i><a href="about.php">About Us</a></li>
									<li><i class="fa fa-angle-double-right"></i><a href="gallery.php">Gallery</a></li>
									<li><i class="fa fa-angle-double-right"></i><a href="demo.php">Demo</a></li>
									<li><i class="fa fa-angle-double-right"></i><a href="contact.php">Contact Us</a></li>
								</ul>
							</div>
						</div>
						
						<div class="col-md-3 col-sm-6">
							<div class="widget widget-navigation">
								<h4 class="widget-title">Explore Services</h4>
								<ul>
									<li><i class="fa fa-angle-double-right"></i><a href="digital-content.php">Digital Content</a></li>
									<li><i class="fa fa-angle-double-right"></i><a href="smartiq-meet.php">SmartIQ Meet</a></li>
									<li><i class="fa fa-angle-double-right"></i><a href="smart-pro.php">Smart Pro</a></li>
									<li><i class="fa fa-angle-double-right"></i><a href="lms.php">Learning Management System (LMS)</a></li>
									<li><i class="fa fa-angle-double-right"></i><a href="code-stem.php">Code Stem</a></li>
									<li><i class="fa fa-angle-double-right"></i><a href="digital-classroom.php">Digital Classroom Solutions</a></li>
									<li><i class="fa fa-angle-double-right"></i><a href="prajalp.php">Prajalp Language Lab</a></li>
									<li><i class="fa fa-angle-double-right"></i><a href="digital-library.php">Digital Library</a></li>
									<li><i class="fa fa-angle-double-right"></i><a href="smart-bot.php">Smart BOT</a></li>
								</ul>
							</div>
						</div>
						
						<div class="col-md-3 col-sm-6">
							<div class="widget widget-navigation">
								<h4 class="widget-title">Get In Touch</h4>
								<ul>
									<li>
										<i class="fa fa-map-marker-alt"></i> 
										<p class="para">No: 29/1, 1<sup>st</sup> Floor, Team8 Plaza, Police Station Road, Basavanagudi, Bengaluru, Karnataka - 560 004.</p>
									</li>
									
									<li>
										<i class="fa fa-phone-alt"></i> 
										<a href="tel:+919353763876">(+91) 93537 63876</a><br>
										<a href="tel:+919398154989">(+91) 93981 54989</a>
									</li>
									
									<li>
										<i class="fa fa-envelope"></i> 
										<a href="mailto:info@smartiqedutech.com">info@smartiqedutech.com</a>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		  

			<div class="foo-btm">
				<div class="container">
					<p class="copyright">&copy; <?php echo date('Y'); ?> <span style="color:#90488a;font-weight:600;">SMARTIQ EDUCATIONAL SERVICES PVT. LTD</span>. All Rights Reserved.</p>
				</div>
			</div>
		 
		</footer>
		<!-- Footer end -->


		<!-- JS -->
		<script src="js/jquery-3.3.1.min.js"></script>
		<script src="js/jquery-ui.min.js"></script>
		<script src="js/bootstrap.min.js"></script>
		<script src="js/owl.carousel.min.js"></script>
		
		<script src="js/scripts.js"></script>
	
	</body>

</html>
