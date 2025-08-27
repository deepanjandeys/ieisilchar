<?php
include("includes/connect.php");
?>
<!DOCTYPE html>
<html lang="en">
   <meta charset="utf-8">
		<meta http-equiv="x-ua-compatible" content="ie=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="author" content="Softcell Technology" >
		<meta name="robots" content="index, follow" />
		<meta name="keywords" content="IEI, India, Assam, Silchar, Institution of Engineers India Silchar Centre, IEI Silchar Local Centre" />
		<meta name="description" content="The Institution of Engineers (India) is the national organization of engineers in India. The Institution of Engineers (India) has more than one million members in 15 engineering disciplines in 125 Centres or chapters in India and overseas. It is the world's largest multi-disciplinary engineering professional society in engineering and technology world." />
		<link href="index.php" rel="canonical" />
		
		<meta property="og:type" content="website" />
		<meta property="og:url" content="index.php"/>
		<meta property="og:title" content="IEI Silchar | IEI Silchar Local Centre"/>
		<meta property="og:image" content="https://ieisilchar.org/images/favlogo.png"/>
		<meta property="og:site_name" content="ieisilchar.org">
		<meta property="og:description" content="The Institution of Engineers (India) is the national organization of engineers in India. The Institution of Engineers (India) has more than one million members in 15 engineering disciplines in 125 Centres or chapters in India and overseas. It is the world's largest multi-disciplinary engineering professional society in engineering and technology world." />
		
		<!--====== Title ======-->
		<title>IEI Silchar | IEI Silchar Local Centre</title>

		<!-- Site Icons -->
		<link rel="shortcut icon" href="images/favicon.png" type="image/x-icon" />
		<link rel="apple-touch-icon" href="images/apple-touch-icon.png">

		<!-- Bootstrap CSS -->
		<link rel="stylesheet" href="css/bootstrap.min.css">
		<!-- Site CSS -->
		<link rel="stylesheet" href="style.css">
		<link rel="stylesheet" href="style2.css">
		<!-- ALL VERSION CSS -->
		<link rel="stylesheet" href="css/versions.css">
		<!-- Responsive CSS -->
		<link rel="stylesheet" href="css/responsive.css">
		<!-- Custom CSS -->
		<link rel="stylesheet" href="css/custom.css">

		<!-- Modernizer for Portfolio -->
		<script src="js/modernizer.js"></script>

		<!--[if lt IE 9]>
		  <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
		  <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
		<![endif]-->
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
		
		<?php 
		if(isset($_GET['id'])){
		if($_GET['id']==1){	
		?>
			<script type="text/javascript">

		$(document).ready(function () {
			// Handler for .ready() called.
			$('html, body').animate({
				scrollTop: $('#chairman').offset().top
			}, 'slow');
		});

		</script>
		<?php } elseif ($_GET['id']==2){	 ?>

		<script type="text/javascript">

		$(document).ready(function () {
			// Handler for .ready() called.
			$('html, body').animate({
				scrollTop: $('#secretary').offset().top
			}, 'slow');
		});

		</script>
		<?php } } ?>
	
		<link rel="shortcut icon" href="images/favicon.png" type="image/x-icon" />
		
		<script>
			document.onkeydown = function (e) {
			if (event.keyCode == 123) {
				return false;
			}
			if (e.ctrlKey && e.shiftKey && (e.keyCode == 'I'.charCodeAt(0) || e.keyCode == 'i'.charCodeAt(0))) {
				return false;
			}
			if (e.ctrlKey && e.shiftKey && (e.keyCode == 'C'.charCodeAt(0) || e.keyCode == 'c'.charCodeAt(0))) {
				return false;
			}
			if (e.ctrlKey && e.shiftKey && (e.keyCode == 'J'.charCodeAt(0) || e.keyCode == 'j'.charCodeAt(0))) {
				return false;
			}
			if (e.ctrlKey && (e.keyCode == 'U'.charCodeAt(0) || e.keyCode == 'u'.charCodeAt(0))) {
				return false;
			}
			if (e.ctrlKey && (e.keyCode == 'S'.charCodeAt(0) || e.keyCode == 's'.charCodeAt(0))) {
				return false;
			}
				}
		</script>
		
	</head>
	
	<body class="host_version" ondragstart="return false" onselectstart="return false" oncontextmenu="return false">

    <!-- LOADER -->
	<div id="preloader">
		<div class="loader-container">
			<div class="progress-br float shadow">
				<div class="progress__item"></div>
			</div>
		</div>
	</div>
	<!-- END LOADER -->	

    <!-- Start header -->
	<header class="top-navbar">
	<div class="stat-wrap header-top">
<div class="container">
<div class="row">
<div class="col-md-8">
<i class="fa fa-phone text-white"></i> <a href="tel:+913842238945">+91 3842238945</a>
<i class="fa fa-envelope-o text-white" style="margin-left:5px"></i> <a href="silcharlc@ieindia.org">silcharlc@ieindia.org</a>
</div>
<div class="col-md-4">
<i class="fa fa-clock-o text-white"></i> Mon-Sat 10:30 am to 05:00 pm </li>
</div>
</div>
</div>
</div>
<div class="container">
<div class="row">
<div class="col-md-8 col-sm-9 col-xs-10">
<a class="menuzord-brand pull-left flip" href="index.php">
<img src="images/logo1.png" style="width:100%">
</a>
</div>
</div>
</div>
		<?php include("header.php"); ?>
	</header>
	<!-- End header -->
	
	<div class="all-title-box">
		<div class="container text-center">
			<h1>About Us</h1>
		</div>
	</div>
	
    <div id="chairman" class="section lb">
        <div class="container">
            <div class="section-title row text-center">
                <div class="col-md-8 offset-md-2"></div>
            </div><!-- end title -->
        
            <div class="row align-items-center">
				<?php
					$select_category=mysqli_query($con,"SELECT * FROM `deskmaster` WHERE `id`='1'");
					$row=mysqli_fetch_array($select_category);?>
                        
					<h2>Chairman Desk</h2>
					<p style="text-align:justify"> <img src="desk/<?php echo $row['image'] ?>" alt="" class="img-fluid img-rounded" style="float:left;margin:10px;width:160px;height:180px;"><?php echo $row['description'] ?></p>
            </div>
			
		</div><!-- end container -->
    </div><!-- end section -->
			
	<div id="secretary" class="section lb">
        <div class="container">
			
			<div class="section-title row text-center">
                <div class="col-md-8 offset-md-2">
                    </div>
            </div><!-- end title -->
	
			<div class="row align-items-center">
				<?php
					$select_category=mysqli_query($con,"SELECT * FROM `deskmaster` WHERE `id`='2'");
					$row=mysqli_fetch_array($select_category);?>
                        
					<h2>Secretary Desk</h2>
					<p style="text-align:justify"> <img src="desk/<?php echo $row['image'] ?>" alt="" class="img-fluid img-rounded" style="float:left;margin:10px;width:160px;height:180px;"><?php echo $row['description'] ?></p>
            </div><!-- end row -->
			
		</div><!-- end container -->
    </div><!-- end section -->
			
			
	<div class="hmv-box">
		<div class="container">
			<div class="row">
				<div class="col-lg-4 col-md-6 col-12">
					<div class="inner-hmv">
						<div class="icon-box-hmv"><i class="flaticon-achievement"></i></div>
						<h3>Mission</h3>
						<div class="tr-pa">M</div>
						<p><?php
$select_category=mysqli_query($con,"SELECT * FROM `deskmaster` WHERE `id`='5'");
$row=mysqli_fetch_array($select_category); echo $row['description'] ?></p>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 col-12">
					<div class="inner-hmv">
						<div class="icon-box-hmv"><i class="flaticon-eye"></i></div>
						<h3>Vision</h3>
						<div class="tr-pa">V</div>
						<p><?php
$select_category=mysqli_query($con,"SELECT * FROM `deskmaster` WHERE `id`='4'");
$row=mysqli_fetch_array($select_category); echo $row['description'] ?></p>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 col-12">
					<div class="inner-hmv">
						<div class="icon-box-hmv"><i class="flaticon-history"></i></div>
						<h3>Our Objectives</h3>
						<div class="tr-pa">O</div>
						<p><?php
$select_category=mysqli_query($con,"SELECT * FROM `deskmaster` WHERE `id`='6'");
$row=mysqli_fetch_array($select_category); echo $row['description'] ?></p>
					</div>
				</div>
			</div>
		</div>
	</div>

  

    <div class="parallax section dbcolor">
        <div class="container">
            <div class="row logos">
                <div class="col-md-6 col-sm-6 col-xs-2 wow fadeInUp">
                    <a href="#"><img src="images/logo1.png" alt="" class="img-repsonsive"></a>
                </div>
                
                <div class="col-md-6 col-sm-6 col-xs-2 wow fadeInUp">
                    <a href="#"><img src="images/logo2.png" alt="" class="img-repsonsive"></a>
                </div>
            </div><!-- end row -->
        </div><!-- end container -->
    </div><!-- end section -->

    <div id="testimonials" class="parallax section db parallax-off" style="background-image:url('images/parallax_04.jpg');">
        <div class="container">
            <div class="section-title text-center">
                <h3>Testimonials</h3>
				<div class="big-tagline pt-3">
					<!--<a class="hover-btn-new log orange" href="#" data-toggle="modal" data-target="#login"><span>Write To Us</span></a>-->
				
				</div>
            </div><!-- end title -->
<div class="dtab pb-3" style="vertical-align: bottom;">
	<div class="container">
		<div class="row">
			<div class="col-md-12 col-sm-12 text-right">
				
			</div>
		</div><!-- end row -->
	</div><!-- end container -->
</div>
            <div class="row">
                <div class="col-md-12 col-sm-12">
                    <div class="testi-carousel owl-carousel owl-theme">
 <?php
$brand = mysqli_query($con, "SELECT * FROM `testimonialmaster`");
 if (mysqli_num_rows($brand)) {
 while ($row = mysqli_fetch_array($brand)) {
 ?>		
                        <div class="testimonial clearfix">
							<div class="testi-meta">
                                <img src="images/tesati_01.png" alt="" class="img-fluid">
                                <h4></h4>
                            </div>
                            <div class="desc">
                                <h3><i class="fa fa-quote-left"></i> <?php echo $row['caption'] ?></h3>
                                <p class="lead"><?php echo $row['text'] ?></p>
                            </div>
                            <!-- end testi-meta -->
                        </div>
 <?php } } ?>	
                        <!-- end testimonial -->

                        
                        <!-- end testimonial -->

                       <!-- end testimonial -->
                    </div><!-- end carousel -->
                </div><!-- end col -->
            </div><!-- end row -->
        </div><!-- end container -->
    </div><!-- end section -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-4 col-xs-12">
                    <div class="clearfix">
                        <div class="widget-title">
                            <h3>About US</h3>
						</div>
						<img class="footlogo" src="images/logo1.png">
                        <p align="justify"> The Institution of Engineers (India) is the national organization of engineers in India. The Institution of Engineers (India) has more than one million members in 15 engineering disciplines in 125 Centres or chapters in India and overseas.</p>   
						<div class="footer-right">
							<ul class="footer-links-soi">
								<li><a href="#0"><i class="fa fa-facebook"></i></a></li>
								<li><a href="#0"><i class="fa fa-instagram"></i></a></li>
								<li><a href="#0"><i class="fa fa-youtube"></i></a></li>
								<!--<li><a href="#"><i class="fa fa-dribbble"></i></a></li>
								<li><a href="#"><i class="fa fa-pinterest"></i></a></li>-->
							</ul>
						</div>					
                    </div><!-- end clearfix -->
                </div><!-- end col -->

				<div class="col-lg-4 col-md-4 col-xs-12">
					<div class="clearfix">
						<div class="widget-title">
							<h3>Quick Links</h3>
						</div>
						<ul class="footer-links">
							<li><a href="index.php">Home</a></li>
							<li><a href="annualreport.php">Downloads</a></li>
							<li><a href="gallery.php">Photo Gallery</a></li>
							<li><a href="newsmediagallery.php">News &amp; Media Gallery</a></li>
							<li><a href="contact.php">Contact Us / Feedback</a></li>
						</ul><!-- end links -->
					</div><!-- end clearfix -->
				</div><!-- end col -->
				
                <div class="col-lg-4 col-md-4 col-xs-12">
                    <div class="clearfix">
                        <div class="widget-title">
                            <h3>Contact Details</h3>
                        </div>

                        <ul class="footer-links">
						<li><i class="fa fa-phone"></i> +91 03842-238945</li>
                            <li><a href="mailto:silcharlc@ieindia.org">
												<i class="fa fa-envelope-o"></i>
											silcharlc@ieindia.org</a></li>
											
                            <li><i class="fa fa-map-marker"></i> The Institution of Engineers (India), Silchar<br>
											&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Trunk Road, Silchar, Assam, India</li>
                           
						</ul><!-- end links -->
						<div class="footContent">
							<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14484.043512788392!2d92.7871097!3d24.8293016!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x8971471d0edea989!2sThe%20Institution%20of%20Engineers%20(India)!5e0!3m2!1sen!2sin!4v1612623981861!5m2!1sen!2sin" width="100%" height="130" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
							</div>
                    </div><!-- end clearfix -->
                </div><!-- end col -->
				
            </div><!-- end row -->
        </div><!-- end container -->
    </footer><!-- end footer -->

    <div class="copyrights" style="background-color:#eea412">
        <div class="container">
            <div class="footer-distributed">
                <div class="footer-center">     
										
                    <p class="footer-company-name">&copy; <script> document.write(new Date().getFullYear());</script> <a href="#"> All rights reserved to: IEI Silchar Centre |</a> Design by: <a href="https://softcelltechnology.com/" target="_blank">Softcell Technology</a></p>
                </div>
            </div>
        </div><!-- end container -->
    </div><!-- end copyrights -->

    <a href="#" id="scroll-to-top" class="dmtop global-radius"><i class="fa fa-angle-up"></i></a>

    <!-- ALL JS FILES -->
	 <script src="js/jquery.min.js"></script>
	  <script src="js/jquery-3.4.1.js"></script>
	 <script src="js/jquery-3.4.1.min.js"></script>

	<script src="js/slick.js" type="text/javascript"></script>
    <script src="js/all.js"></script>
	
    <!-- ALL PLUGINS -->
    <script src="js/custom.js"></script>
	<script src="js/owlcar.js"></script>
	<script src="js/custom2.js"></script>
	<script src="js/modernizer.js"></script>
	<script src="js/timeline.min.js"></script>
	<script>
		timeline(document.querySelectorAll('.timeline'), {
			forceVerticalMode: 700,
			mode: 'horizontal',
			verticalStartPosition: 'left',
			visibleItems: 4
		});
	</script>
</body>
</html>