<?php
include("includes/connect.php");
?>
<!DOCTYPE html>
<html lang="en">

    <!-- Basic -->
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
		
		<!--====== Favicon Icon ======-->
		

    <!-- Site Icons -->
    <link rel="shortcut icon" href="images/favicon.png" type="image/x-icon" />
    <link rel="apple-touch-icon" href="images/apple-touch-icon.png">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Site CSS -->
	
	 <link rel="stylesheet" href="css/css-plugin-collections.css">
	<link rel="stylesheet" href="css/pe-icon-7-stroke.css">
    <link rel="stylesheet" href="style.css">
	<link rel="stylesheet" href="style2.css">
    <!-- ALL VERSION CSS -->
    <link rel="stylesheet" href="css/versions.css">
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="css/responsive.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/custom.css">

	

<style>

.principal-Desk .imageBox img {
    width: 100% !important;
    height: 100% !important;
   
}


.enentSlider-wrap {
    max-height: 500px;
    overflow: hidden;
}

.our-team{
	margin-bottom:0px;
}

@media (max-width: 991.98px){
.navbar-brand {
width:80%;
}
}


</style>
<link rel="shortcut icon" href="images/favicon.png" type="image/x-icon" /></head>
<body class="host_version"> 

	<!-- Modal -->
	<div class="modal fade" id="login" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header tit-up">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title">Contact Form</h4>
			</div>
			<div class="modal-body customer-box">
				<!-- Nav tabs -->
				
				<!-- Tab panes -->
				<div class="tab-content">
					<div class="tab-pane active" id="Login">
						<form role="form" class="form-horizontal" action="form-process.php">
							<div class="form-group">
								<div class="col-sm-12">
									<input class="form-control" placeholder="Name" name="name" type="text">
								</div>
							</div>
							<div class="form-group">
								<div class="col-sm-12">
									<input class="form-control" id="email" placeholder="Email"  name="email" type="email">
								</div>
							</div>
							<div class="form-group">
								<div class="col-sm-12">
									<input class="form-control" id="mobile" placeholder="Mobile" name="mobile" type="email">
								</div>
							</div>
							<div class="form-group">
								<div class="col-sm-12">
									<input class="form-control" id="subject" placeholder="Subject" name="event" type="text">
								</div>
							</div>
							<div class="form-group">
								<div class="col-sm-12">
									 <textarea class="form-control" style="height:100px"  name="message" placeholder="Message"></textarea>
								</div>
							</div>
							<div class="row">							
								<div class="col-sm-10">
									<button type="button" class="btn btn-light btn-radius btn-brd grd1">
										Save &amp; Continue
									</button>
									<button type="button" data-dismiss="modal" aria-hidden="true" class="btn btn-light btn-radius btn-brd grd1">
										Cancel</button>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	  </div>
	</div>
	
<div id="preloader-active">
        <div class="preloader1 d-flex align-items-center justify-content-center">
            <div class="preloader1-inner position-relative">
                <div class="preloader1-img pere-text">
                    <img src="images/logo.png" alt="">
                </div>
            </div>
        </div>
    </div>
	
    <!-- LOADER -->
	<!-- <div id="preloader">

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
		<nav class="navbar navbar-expand-lg navbar-light bg-light">
			<div class="container-fluid">
				
				<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbars-host" aria-controls="navbars-rs-food" aria-expanded="false" aria-label="Toggle navigation">
					<span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
				</button>
				<div class="collapse navbar-collapse" id="navbars-host">
					<ul class="navbar-nav ml-auto mr-auto">
						<li class="nav-item active"><a class="nav-link" href="index.php">Home</a></li>
						<li class="nav-item dropdown">
							<a class="nav-link dropdown-toggle" href="#" id="dropdown-a" data-toggle="dropdown">About</a>
							<div class="dropdown-menu" aria-labelledby="dropdown-a">
								<a class="dropdown-item" href="about.php">About Us</a>
								<a class="dropdown-item" href="members.php">Our Members</a>
								<a class="dropdown-item" href="execbody.php">Executive Body </a>
								<a class="dropdown-item" href="pastexecbody.php">Past Chairman & Secretary </a>
							</div>
						</li>
						<li class="nav-item"><a class="nav-link" href="activities.php">Activities</a></li>
						<li class="nav-item"><a class="nav-link" href="annualreport.php">Downloads</a></li>
						<li class="nav-item"><a class="nav-link" href="bulletin.php">Bulletin Board</a></li>
						<li class="nav-item dropdown">
							<a class="nav-link dropdown-toggle" href="#" id="dropdown-a" data-toggle="dropdown">Gallery</a>
							<div class="dropdown-menu" aria-labelledby="dropdown-a">
								<a class="dropdown-item" href="gallery.php">Photo Gallery</a>
								<a class="dropdown-item" href="newsmediagallery.php">News &amp; Media Gallery</a>
							</div>
						</li>
						<li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
						<li class="nav-item"><a class="nav-link" href="admin/">Sign In</a></li>
					</ul>
				</div>
			</div>
		</nav>
	</header>
	<!-- End header -->
	
	<div id="carouselExampleControls" class="carousel slide bs-slider box-slider" data-ride="carousel" data-pause="hover" data-interval="false" >
		<!-- Indicators -->
		<ol class="carousel-indicators">
		<?php

                $brand = mysqli_query($con, "SELECT * FROM `bannermaster` limit 1");
                if (mysqli_num_rows($brand)) {
                  $row = mysqli_fetch_array($brand);
                ?>
			<li data-target="#carouselExampleControls" data-slide-to="0" class="active"></li>
			<?php }  ?>
			
			<?php

                $brand = mysqli_query($con, "SELECT * FROM `bannermaster` where id!='$row[id]'");
                if (mysqli_num_rows($brand)) {$i=1;
                  while ($row = mysqli_fetch_array($brand)) {
                ?>
			<li data-target="#carouselExampleControls" data-slide-to="<?php echo $i;?>"></li>
			<?php $i++;}  }?>
		</ol>
		<div class="carousel-inner" role="listbox">
		<?php

                $brand = mysqli_query($con, "SELECT * FROM `bannermaster` limit 1");
                if (mysqli_num_rows($brand)) {
                  $row = mysqli_fetch_array($brand);
                ?>
			<div class="carousel-item active">
				<div id="home" class="first-section" style="background-image:url('banner/<?php echo $row['image'] ?>');">
					
				</div><!-- end section -->
			</div>
			<?php }  ?>
			
			<?php

                $brand = mysqli_query($con, "SELECT * FROM `bannermaster` where id!='$row[id]'");
                if (mysqli_num_rows($brand)) {
                  while ($row = mysqli_fetch_array($brand)) {
                ?>
			<div class="carousel-item">
				<div id="home" class="first-section" style="background-image:url('banner/<?php echo $row['image'] ?>');">
					
				</div><!-- end section -->
			</div>
			<?php }  }?>
			<!-- Left Control -->
			<a class="new-effect carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
				<span class="fa fa-angle-left" aria-hidden="true"></span>
				<span class="sr-only">Previous</span>
			</a>

			<!-- Right Control -->
			<a class="new-effect carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
				<span class="fa fa-angle-right" aria-hidden="true"></span>
				<span class="sr-only">Next</span>
			</a>
		</div>
	</div>
	
   
<section class="clearfix bannerWrap os-animation" data-os-animation="fadeIn" data-os-animation-delay=".5s">
    <div class="container">
      <div class="clearfix innerBox">
        <div class="clearfix row">
          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-8 homeBanner-wrap">
		  
            <div id="homeBanner" class="carousel slide carousel-fade" data-ride="carousel">
			
              <ol class="carousel-indicators">
			  <?php

                $brand = mysqli_query($con, "SELECT * FROM `slidermaster` limit 1");
                if (mysqli_num_rows($brand)) {
                  $row = mysqli_fetch_array($brand);
                ?>
			                   <li data-target="#homeBanner" data-slide-to="0" class="active"></li>
						<?php }  ?>	
						<?php

                $brand = mysqli_query($con, "SELECT * FROM `slidermaster` where id!='$row[id]'");
                if (mysqli_num_rows($brand)) {$i=1;
                  while ($row = mysqli_fetch_array($brand)) {
                ?>
				                <li data-target="#homeBanner" data-slide-to="<?php echo $i;?>" ></li>
				<?php $i++;}  }?>
				              
              </ol>
			  
              <div class="carousel-inner">
 <?php
$brand = mysqli_query($con, "SELECT * FROM `slidermaster` limit 1");
 if (mysqli_num_rows($brand)) {
$row = mysqli_fetch_array($brand);
?>
<div class="carousel-item active">
	<ul class="clearfix nav nav-tabs" role="tablist" style="margin-right:-5px">
		<li role="presentation" style="width:100%"><a href="#tab1" class="active" aria-controls="tab1" role="tab" data-toggle="tab"><?php echo $row['text'] ?></a></li>
	</ul>
	<img class="d-block w-100" src="slider/<?php echo $row['image'] ?>" alt="First slide" width="1151" height="500">
</div>
<?php }  ?>
<?php

                $brand = mysqli_query($con, "SELECT * FROM `slidermaster` where id!='$row[id]'");
                if (mysqli_num_rows($brand)) {
                  while ($row = mysqli_fetch_array($brand)) {
                ?>
				<div class="carousel-item">
				<ul class="clearfix nav nav-tabs" role="tablist" style="margin-right:-5px">
		<li role="presentation" style="width:100%"><a href="#tab1" class="active" aria-controls="tab1" role="tab" data-toggle="tab"><?php echo $row['text'] ?></a></li>
	</ul>
                  <img class="d-block w-100" src="slider/<?php echo $row['image'] ?>" alt="First slide" width="1151" height="500">
                </div>		                
<?php }  } ?>
              </div>              
            </div>
          </div>
		  
          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-4">
            <div class="clearfix tabWrap">
              <!-- Nav tabs -->
              <ul class="clearfix nav nav-tabs" role="tablist">
                <li role="presentation" style="width:100%"><a href="#tab1" class="active" aria-controls="tab1" role="tab" data-toggle="tab"><i class="fa fa-bullhorn"></i>Bulletin Board</a></li>
              </ul>
              <!-- Tab panes -->
              <div class="tab-content">
                <div role="tabpanel" class="tab-pane active" id="tab1">
                  <div class="clearfix enentSlider-wrap">
				  <marquee direction="up" scrollamount="5" height="380px" scrolldelay="10" onmouseover="this.stop()" onmouseout="this.start()">
                    <ul class="clearfix enentSlider">
					   <?php

                $brand = mysqli_query($con, "SELECT DISTINCT(date) FROM `noticemaster`");
                if (mysqli_num_rows($brand)) {
                  while ($row = mysqli_fetch_array($brand)) {
                ?>
					   <li style="padding:40px 30px 15px 10px">
                        <p style="font-size:18px"><?php $date=date_create($row['date']);echo date_format($date,"d-M-y"); ?></p>
                      </li>
					  
						<?php

                $brandnotice = mysqli_query($con, "SELECT * FROM `noticemaster` where date='$row[date]'");
                if (mysqli_num_rows($brandnotice)) {
                  while ($rownotice = mysqli_fetch_array($brandnotice)) {
                ?>
					   <li style="padding:20px 40px 15px 10px">
							<span>
								<span style="font-size:14px;letter-spacing:1px;font-weight:400"><?php echo $rownotice['text']; ?></span>
							</span>
                        <?php if($rownotice['pdf']!=''){ ?>
							<a href="notice/<?php echo $rownotice['pdf']; ?>" target="_blank" style="float:right;font-size:20px">
								<i class="fa fa-download" style="color: #ba1007;"></i>
							</a>
						<?php } ?>
						</li>
					   <?php }  } ?> 
					   
					   
					   <?php }  } ?>                     
                    </ul>
                  </div>
				  </marquee>
                  <a href="bulletin.php" class="btn btn-green">View All</a>
                </div>
                
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  
  <section class="clearfix spacer os-animation" data-os-animation="fadeIn" data-os-animation-delay=".5s">
    <div class="container">
      <div class="clearfix row">
        <div class="col-xs-12 col-sm-12 col-md-6 d-block d-md-none">
          <div class="title-wrap">
            <h1 class="pageTitle">Welcome to <span>IEI Silchar</span></h1>
          </div>
<h1 style="overflow: auto; position: fixed; height: 0pt; width: 0pt;"></h1>
                 <div class="clearfix entry" style="text-align:justify;">
             <p  align="justify"> 
<?php
$select_category=mysqli_query($con,"SELECT * FROM `deskmaster` WHERE `id`='3'");
$row=mysqli_fetch_array($select_category); echo $row['description'] ?>
			 </p>
             </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-3">
		 
		<div class="clearfix widget">
		
            <h3 class="widgetTitle"><i class="fa fa-edit"></i>Chairman Desk</h3>
            <div class="clearfix widget-box principal-Desk">
              <figure class="imageBox">
<?php
$select_category=mysqli_query($con,"SELECT * FROM `deskmaster` WHERE `id`='1'");
$row=mysqli_fetch_array($select_category);?>
                <a href="#"><img src="desk/<?php echo $row['image'] ?>" alt="" width="175" height="175"></a>
              </figure>
              <div class="textBox">
                <h3 class="title" style="color:white;font-weight:bold;"><?php echo $row['name'] ?></h3>
                <p style="text-align:justify;overflow:hidden;height:175px"><?php echo $row['description'] ?></p>
                <a href="about.php?id=1" style="color:yellow">Read More >></a>
<p style="overflow: auto; position: fixed; height: 0pt; width: 0pt"> 

</p>
              </div>
            </div>
          </div>
          
        </div>
        <div class="col-xs-12 col-sm-12 col-md-6 d-none d-md-block">
          <div>
            <h1 style="font-weight: 600;text-transform: uppercase;letter-spacing: 1px;">Welcome to <span style="color:#181DB8">Institution of Engineers</span></h1>
          </div>
          <div class="clearfix entry">
             <p  align="justify">
			  <p  align="justify" style="font-size:15px;color:#343a40"> The Institution of Engineers (India) is the national organization of engineers in India. The Institution of Engineers (India) has more than one million members in 15 engineering disciplines in 125 Centres or chapters in India and overseas. It is the world's largest multi-disciplinary engineering professional society in engineering and technology world. The Institution of Engineers (India) was established in 1920 in Kolkata, West Bengal and is acclaimed to have pioneered non-formal education in engineering. The Institution of Engineers (India) conducts an examination of its associate membership. This examination is considered to be on par with B.E. / B.Tech. When contemplated as an eligibility qualification to write competitive examinations like the Indian Civil Service, Indian Engineering Services, GATE, etc., and for employment in Government, public and private sectors in India. This qualification is recognized by the Ministry of HRD, government of India, as equivalent to B.E./B.Tech. The Institution of Engineers (India) was incorporated by Royal Charter in 1935. </p> 
<?php
$select_category=mysqli_query($con,"SELECT * FROM `deskmaster` WHERE `id`='3'");
$row=mysqli_fetch_array($select_category); echo $row['description'] ?>
			 </p>
			 </p>
           
          </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-3 sidebar-right">
          <div class="clearfix widget">
            <h3 class="widgetTitle"><i class="fa fa-edit"></i>Secretary Desk</h3>
            <div class="clearfix widget-box principal-Desk">
              <figure class="imageBox">
<?php
$select_category=mysqli_query($con,"SELECT * FROM `deskmaster` WHERE `id`='2'");
$row=mysqli_fetch_array($select_category);?>
                <a href="#"><img src="desk/<?php echo $row['image'] ?>" alt="" width="175" height="175"></a>
              </figure>
              <div class="textBox">
                <h3 class="title" style="color:white;font-weight:bold;"><?php echo $row['name'] ?></h3>
                <p style="text-align:justify;overflow:hidden;height:175px"><?php echo $row['description'] ?></p>
                <a href="about.php?id=2" style="color:yellow">Read More >></a>
<p style="overflow: auto; position: fixed; height: 0pt; width: 0pt"> 

</p>
              </div>
            </div>
          </div>
        </div>
		</div>
		 </div>
  </section>
  
		<section class="clearfix spacer os-animation" data-os-animation="fadeIn" data-os-animation-delay="1s">
    <div class="container pb-3 pt-3">
		 <div class="clearfix row">
		 <div class="col-xs-12 col-sm-12 col-md-3">
		<div class="clearfix widget" style="height:100px;overflow:hidden;border-bottom-color:white">
            <h3 class="widgetTitle"><i class="fa fa-eye"></i>Vision</h3>
            <div class="clearfix widget-box">
              <p><?php
$select_category=mysqli_query($con,"SELECT * FROM `deskmaster` WHERE `id`='4'");
$row=mysqli_fetch_array($select_category); echo $row['description'] ?></p>
            </div>
          </div>
		  <div class="clearfix widget" style="height:30px;border-top-color:white">
            <div class="clearfix widget-box" style="padding-top:0px">
			<a href="about.php" >Read more >></a>
            </div>
          </div>
		  </div>
		   <div class="col-xs-12 col-sm-12 col-md-6 ">
          <div class="clearfix widget" style="height:100px;overflow:hidden;border-bottom-color:white">
            <h3 class="widgetTitle"><i class="fa fa-send"></i>Mission</h3>
            <div class="clearfix widget-box">
              <p><?php
$select_category=mysqli_query($con,"SELECT * FROM `deskmaster` WHERE `id`='5'");
$row=mysqli_fetch_array($select_category); echo $row['description'] ?></p>
				
            </div>
          </div>
		  <div class="clearfix widget" style="height:30px;border-top-color:white">
            <div class="clearfix widget-box" style="padding-top:0px">
				<a href="about.php" >Read more >></a>
            </div>
          </div>
		  </div>
		   <div class="col-xs-12 col-sm-12 col-md-3 sidebar-right">
          <div class="clearfix widget" style="height:100px;overflow:hidden;border-bottom-color:white">
            <h3 class="widgetTitle"><i class="fa fa-file-text-o"></i>Our Objectives</h3>
            <div class="clearfix widget-box">
              <p><?php
$select_category=mysqli_query($con,"SELECT * FROM `deskmaster` WHERE `id`='6'");
$row=mysqli_fetch_array($select_category); echo $row['description'] ?></p>
            </div>
          </div>
		  <div class="clearfix widget" style="height:30px;border-top-color:white">
            <div class="clearfix widget-box" style="padding-top:0px">
			<a href="about.php" >Read more >></a>
            </div>
          </div>
		   </div>
		  
      </div>
    </div>
  </section>
  
  <section class="section lb page-section">
		<div class="container">
			 <div class="section-title row text-center">
                <div class="col-md-8 offset-md-2">
                    <h3>Gallery</h3>
                </div>
			</div><!-- end title -->

			<div class="owl-carousel-4col" data-nav="true">
 <?php
$brand = mysqli_query($con, "SELECT * FROM `photogallerymaster`");
 if (mysqli_num_rows($brand)) {
 while ($row = mysqli_fetch_array($brand)) {
 ?>
				<div class="our-team">
					<div class="team-img">
						<img class="img-fullwidth" alt="" src="photogallery/<?php echo $row['image'] ?>">
						<div class="social">
							<ul class="styled-icons icon-bordered icon-circled icon-sm">
								<li><a href="gallery.php"><i class="fa fa-link"></i></a></li>
								<li><a data-rel="prettyPhoto" href="photogallery/<?php echo $row['image'] ?>"><i class="fa fa-arrows"></i></a>
								</li>
							</ul>
						</div>
					</div>
				</div>
 <?php } } ?>	
			</div>
		</div>
	</section>
  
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
						<img class="footlogo"  src="images/logo1.png">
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
							<li><a href="newsmediagallery.php">News & Media Gallery</a></li>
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
							<iframe
								src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14484.043512788392!2d92.7871097!3d24.8293016!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x8971471d0edea989!2sThe%20Institution%20of%20Engineers%20(India)!5e0!3m2!1sen!2sin!4v1612623981861!5m2!1sen!2sin"
								width="100%" height="130"  frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false"
								tabindex="0"></iframe>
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
		
		 $(window).on('load', function () {
      $('#preloader-active').delay(600).fadeOut('slow');
      $('body').delay(600).css({
        'overflow': 'visible'
      });
    });
	</script>
</body>
</html>