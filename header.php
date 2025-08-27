<nav class="navbar navbar-expand-lg navbar-light bg-light">
			<div class="container-fluid">
				
				<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbars-host" aria-controls="navbars-rs-food" aria-expanded="false" aria-label="Toggle navigation">
					<span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
				</button>
				<div class="collapse navbar-collapse" id="navbars-host">
					<ul class="navbar-nav ml-auto mr-auto">
						<li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
						<li class="nav-item dropdown">
							<a class="nav-link dropdown-toggle" href="#" id="dropdown-a" data-toggle="dropdown">About</a>
							<div class="dropdown-menu" aria-labelledby="dropdown-a">
								<a class="dropdown-item" href="about.php">About Us</a>
								<a class="dropdown-item" href="members.php">Our Members</a>
								<a class="dropdown-item" href="execbody.php">Executive Body </a>
								<a class="dropdown-item" href="pastexecbody.php">Past Chairman & Secretary </a>
							</div>
						</li>
						<li class="nav-item dropdown">
							<a class="nav-link dropdown-toggle" href="#" id="dropdown-a" data-toggle="dropdown">IE INDIA</a>
							<div class="dropdown-menu" aria-labelledby="dropdown-a">
								<?php
								$query = mysqli_query($con, "SELECT * FROM `headerattachment` where id='1'");
								$row = mysqli_fetch_array($query);
								?>
								<a class="dropdown-item" href="headerattachment/<?php echo $row['attachment'];?>" target="_blank">About IEI</a>
								<a class="dropdown-item" href="https://www.ieindia.org/webui/IEI-Network.aspx" target="_blank">IEI Network</a>
								<a class="dropdown-item" href="https://www.ieindia.org/webui/IEI-Activities.aspx" target="_blank">IEI Activities</a>
								<?php
									$query = mysqli_query($con, "SELECT * FROM `headerattachment` where id='11'");
									$row = mysqli_fetch_array($query);
								?>
								<a class="dropdown-item" href="headerattachment/<?php echo $row['attachment'];?>" target="_blank">IEI Academics</a>
								<div class="dropdownaa">
									<a class="dropdown-item" href="#">Royal Charters <i class="fa fa-caret-down"></i></a>
									<div class="dropdown-contentaa">
										<?php
										$query = mysqli_query($con, "SELECT * FROM `headerattachment` where id='2'");
										$row = mysqli_fetch_array($query);
										?>
										<a class="dropdown-item" href="headerattachment/<?php echo $row['attachment'];?>" target="_blank">Royal Charter 1935</a>
										<?php
										$query = mysqli_query($con, "SELECT * FROM `headerattachment` where id='3'");
										$row = mysqli_fetch_array($query);
										?>
										<a class="dropdown-item" href="headerattachment/<?php echo $row['attachment'];?>" target="_blank">Attorney General of India</a>
									</div>
								</div>
								<div class="dropdownaa">
									<a class="dropdown-item" href="#">IEI Arbitration <i class="fa fa-caret-down"></i></a>
									<div class="dropdown-contentaa">
										<?php
											$query = mysqli_query($con, "SELECT * FROM `headerattachment` where type='1'");
											if (mysqli_num_rows($query)) {
											while ($row = mysqli_fetch_array($query)) {
										?>
										<a class="dropdown-item" href="headerattachment/<?php echo $row['attachment'];?>" target="_blank"><?php echo $row['caption'];?></a>
											<?php } } ?>
									</div>
								</div>
								
								<div class="dropdownaa">
									<a class="dropdown-item" href="#">Bye-Laws & Regulations <i class="fa fa-caret-down"></i></a>
									<div class="dropdown-contentaa">
										<?php
										$query = mysqli_query($con, "SELECT * FROM `headerattachment` where id='4'");
										$row = mysqli_fetch_array($query);
										?>
										<a class="dropdown-item" href="headerattachment/<?php echo $row['attachment'];?>" target="_blank">Bye-Laws</a>
										<?php
										$query = mysqli_query($con, "SELECT * FROM `headerattachment` where id='5'");
										$row = mysqli_fetch_array($query);
										?>
										<a class="dropdown-item" href="headerattachment/<?php echo $row['attachment'];?>" target="_blank">Regulations</a>
									</div>
								</div>
								
								
							</div>
						</li>
						<li class="nav-item dropdown">
							<a class="nav-link dropdown-toggle" href="#" id="dropdown-a" data-toggle="dropdown">IEI Membership</a>
							<div class="dropdown-menu" aria-labelledby="dropdown-a">
								<?php
									$query = mysqli_query($con, "SELECT * FROM `headerattachment` where id='12'");
									$row = mysqli_fetch_array($query);
								?>
								<a class="dropdown-item" href="headerattachment/<?php echo $row['attachment'];?>" target="_blank">Membership</a>
								<a class="dropdown-item" href="https://www.ieindia.org/webui/iei-Memb.aspx#members-benefit" target="_blank">Membership Benefits</a>
								<a class="dropdown-item" href="https://www.ieindia.org/webui/IEI-Network.aspx#students-chapters" target="_blank">IEI Students Chapter</a>
								<a class="dropdown-item" href="https://www.ieindia.org/webui/IEI-RegistrationForMembApp.aspx" target="_blank">Apply Corporate Membership</a>
								<a class="dropdown-item" href="http://pe.ieindia.org/" target="_blank">Application for Professional Engineers</a>
								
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