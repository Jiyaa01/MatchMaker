<?php
    include_once 'connection.php';
?>
<!-- MENU POPUP -->
<div class="menu-pop menu-pop1">
	<span class="menu-pop-clo"><i class="fa fa-times" aria-hidden="true"></i></span>
	<div class="inn">
		<img src="images/logo-b.png" alt="" loading="lazy" class="logo-brand-only">
		<p><strong>Best Wedding Bliss</strong>  Uniting Souls, Creating Everlasting Love!" 💍❤️</p>
		<ul class="menu-pop-info">
			<li><a href="#!"><i class="fa fa-phone" aria-hidden="true"></i>+91 7990212140</a></li>
			<li><a href="#!"><i class="fa fa-whatsapp" aria-hidden="true"></i>+91 7990472366</a></li>
			<li><a href="#!"><i class="fa fa-envelope-o" aria-hidden="true"></i>weddingbliss2526@gmail.com</a></li>
			<li><a href="#!"><i class="fa fa-map-marker" aria-hidden="true"></i> 113,Raj Victoria, New Pal Lake Rd, opp. Raj Arcade, Near Galaxy Circle, Pal Gam-395009 Surat, Gujarat (India)</a></li>
		</ul>
		<div class="menu-pop-help">
			<h4>Support Team</h4>
			<div class="user-pro">
				<img src="member_profiles/<?php if(isset($_SESSION["user_profile"])){ echo $_SESSION["user_profile"];}?>" alt="" loading="lazy">
			</div>
			<div class="user-bio">
				<h5><?php if(isset($_SESSION["user_fname"]) && isset($_SESSION["user_lname"])){ echo $_SESSION["user_fname"]." ".$_SESSION["user_lname"];}?></h5>
				<!--<span>Senior personal advisor</span>
				<a href="enquiry.html" class="btn btn-primary btn-sm">Ask your doubts</a>-->
			</div>
		</div>
		<!--<div class="menu-pop-soci">
			<ul>
				<li><a href="#!"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
				<li><a href="#!"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
				<li><a href="#!"><i class="fa fa-whatsapp" aria-hidden="true"></i></a></li>
				<li><a href="#!"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
				<li><a href="#!"><i class="fa fa-youtube-play" aria-hidden="true"></i></a></li>
				<li><a href="#!"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
			</ul>
		</div>-->
	</div>
</div>
<!-- END -->

<!-- CONTACT EXPERT -->
<div class="menu-pop menu-pop2">
	<span class="menu-pop-clo"><i class="fa fa-times" aria-hidden="true"></i></span>
	<div class="inn">
		<?php
			if(isset($_SESSION["user_profile"]) && ($_SESSION["user_fname"])) {
		?>
				<div class="menu-pop-help">
					<div class="user-pro">
						<img src="member_profiles/<?php if(isset($_SESSION["user_profile"])){ echo $_SESSION["user_profile"];}?>" alt="" loading="lazy">
					</div>
					<div class="user-bio">
						<h5><?php if(isset($_SESSION["user_fname"]) && isset($_SESSION["user_lname"])){ echo $_SESSION["user_fname"]." ".$_SESSION["user_lname"];}?></h5><br>
						<a href="logout.php" class="btn btn-primary btn-sm">Sign out</a>
					</div>
				</div>
				<!--<div class="menu-pop-soci">
					<ul>
						<li><a href="#!"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
						<li><a href="#!"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
						<li><a href="#!"><i class="fa fa-whatsapp" aria-hidden="true"></i></a></li>
						<li><a href="#!"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
						<li><a href="#!"><i class="fa fa-youtube-play" aria-hidden="true"></i></a></li>
						<li><a href="#!"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
					</ul>
				</div>-->
		<?php
			}
		?>
		
		<!--<div class="late-news">
			<h4>Latest news</h4>
			<ul>
				<li>
					<div class="rel-pro-img">
						<img src="images/couples/1.jpg" alt="" loading="lazy">
					</div>
					<div class="rel-pro-con">
						<h5>Long established fact that a reader distracted</h5>
						<span class="ic-date">12 Dec 2023</span>
					</div>
					<a href="blog-detail.html" class="fclick"></a>
				</li>
				<li>
					<div class="rel-pro-img">
						<img src="images/couples/3.jpg" alt="" loading="lazy">
					</div>
					<div class="rel-pro-con">
						<h5>Long established fact that a reader distracted</h5>
						<span class="ic-date">12 Dec 2023</span>
					</div>
					<a href="blog-detail.html" class="fclick"></a>
				</li>
				<li>
					<div class="rel-pro-img">
						<img src="images/couples/4.jpg" alt="" loading="lazy">
					</div>
					<div class="rel-pro-con">
						<h5>Long established fact that a reader distracted</h5>
						<span class="ic-date">12 Dec 2023</span>
					</div>
					<a href="blog-detail.html" class="fclick"></a>
				</li>
			</ul>
		</div>-->

		<!-- HELP BOX -->
		<!--<div class="prof-rhs-help">
			<div class="inn">
				<h3>Tell us your Needs</h3>
				<p>Tell us what kind of service you are looking for.</p>
				<a href="enquiry.html">Register for free</a>
			</div>
		</div>-->
		<!-- END HELP BOX -->
	</div>
</div>
<!-- END -->

<!-- MAIN MENU -->
<div class="hom-top">
	<div class="container">
		<div class="row">
			<div class="hom-nav">
				<!-- LOGO -->
				<div class="logo">
					<span class="menu desk-menu">
						<i></i><i></i><i></i>
					</span>
					<a href="index.php" class="logo-brand"><img src="images/logo-b.png" alt="" loading="lazy" class="ic-logo"></a>
				</div>

				<!-- EXPLORE MENU -->
				<div class="bl">
					<ul>
						<li><a href="index.php">Home</a></li>
						<li><a href="about.php">About</a></li>
						<li><a href="faq.php">Faq</a></li>
						<!--
						<li class="smenu-pare">
							<span class="smenu">All pages</span>
							<div class="smenu-open smenu-multi">
								<div class="container">
									<div class="row">
										<div class="multi-col">
											<div class="inn">
												<h4>Page sets 1</h4>
												<ul>
													<li><a href="all_profiles.php">All profiles</a></li>
													<li><a href="profile_details.php">Profile details</a></li>
													<li><a href="wedding.html">Wedding</a></li>
													<li><a href="wedding-video.html">Wedding video</a></li>
													<li><a href="services.html">Our Services</a></li>
												</ul>
											</div>
										</div>
										<div class="multi-col">
											<div class="inn">
												<h4>Page sets 2</h4>
												<ul>
													<li><a href="plans.php">Pricing plans</a></li>
													<li><a href="login.php">Login</a></li>
													<li><a href="sign_up.html">Sign-up</a></li>
													<li><a href="photo-gallery.html">Photo gallery</a></li>
													<li><a href="photo-gallery-1.html">Photo gallery 1</a></li>
												</ul>
											</div>
										</div>
										<div class="multi-col">
											<div class="inn">
												<h4>Page sets 3</h4>
												<ul>
													<li><a href="contact.html">Contact</a></li>
													<li><a href="about.php">About</a></li>
													<li><a href="blog.html">Blog</a></li>
													<li><a href="blog-detail.html">Blog detail</a></li>
												</ul>
											</div>
										</div>
										<div class="multi-col">
											<div class="inn">
												<h4>Page sets 4</h4>
												<ul>
													<li><a href="enquiry.html">Ask your doubts</a></li>
													<li><a href="make-reservation.html">Make Reservation</a></li>
													<li><a href="faq.php">FAQ</a></li>
													<li><a href="coming-soon.html" target="_blank">Coming soon</a>
													</li>
													<li><a href="404.html">404</a></li>
												</ul>
											</div>
										</div>
										<div class="multi-col full">
											<div class="inn">
												<h4>User dashboard pages</h4>
									<ul>
										<li><a href="user_dashboard.php">Dashboard</a></li>
										<li><a href="user_profile.php">My profile</a></li>
										<li><a href="user_interests.php">Interests</a></li>
										<li><a href="user_chat.php">Chat lists</a></li>
										<li><a href="user_plan.php">My plan details</a></li>
										<li><a href="user_setting.php">Profile settings</a></li>
										<li><a href="user_profile_edit.php">Edit full profile</a></li>
										<li><a href="login.php">Sign in</a></li>
									</ul>
											</div>
										</div>
									</div>
								</div>
							</div>
						</li>						
                        -->
						<!--<li class="smenu-pare">
							<span class="smenu">Top pages</span>
							<div class="smenu-open smenu-single">
								<ul>
									<li><a href="all_profiles.php">All profiles</a></li>
									<li><a href="profile_details.php">Profile details</a></li>
									<li><a href="wedding.html">Wedding</a></li>
									<li><a href="blog.html">Blog</a></li>
									<li><a href="blog-detail.html">Blog detail</a></li>
									<li><a href="about.php">About</a></li>
									<li><a href="contact.html">Contact</a></li>
									<li><a href="photo-gallery.html">Photo gallery</a></li>
									<li><a href="photo-gallery-1.html">Photo gallery 1</a></li>
									<li><a href="login.php">Login</a></li>
									<li><a href="logout.php">Sign-up</a></li>
									<li><a href="plans.php">Pricing plans</a></li>
								</ul>
							</div>
						</li>-->
						<?php if(isset($_SESSION["member_id"])) {?>
						<li><a href="all_profiles.php">All-Profile</a></li>
							
						<li class="smenu-pare">
							<span class="smenu">Dashboard</span>
							<div class="smenu-open smenu-single">
								<ul>
									<li><a href="user_dashboard.php">Dashboard</a></li>
									<li><a href="user_profile.php">My profile</a></li>
									<li><a href="user_interests.php">Interests</a></li>
									<!--<li><a href="user_chat.php">Chat lists</a></li>-->
									<li><a href="user_plan.php">My plan details</a></li>
									<!--<li><a href="user_setting.php">Profile settings</a></li>-->
									<li><a href="user_profile_edit.php">Edit full profile</a></li>
									
								</ul>
							</div>
						</li>
						<?php } ?>
					</ul>
				</div>
				<?php if(isset($_SESSION["member_id"])) {?>
				<!-- USER PROFILE -->
				<div class="al">
					<div class="head-pro">
						<img src="member_profiles/<?php if(isset($_SESSION["user_profile"])){ echo $_SESSION["user_profile"];}?>" alt="" loading="lazy">
						<!--<b>Advisor</b>--><br>
						<h4 style="top: -5px;position: relative;"><?php if(isset($_SESSION["user_fname"]) && isset($_SESSION["user_lname"])){ echo $_SESSION["user_fname"]." ".$_SESSION["user_lname"];}?></h4>
						<span class="fclick"></span>
					</div>
				</div>
				<?php } else { ?>
				   <div class="al">
                        <div class="head-pro">
                            <img src="images/profiles/1.jpg" alt="" loading="lazy">
                            <b></b><br>
                            <a href="login.php"><h4 style="top: -5px;position: relative;">Sign Up</h4></a>
                            <!--<span class="fclick"></span>-->
                        </div>
                    </div>
                <?php } ?>
				<!--MOBILE MENU-->
				<div class="mob-menu">
					<div class="mob-me-ic">
						<span class="ser-open mobile-ser">
							<img src="images/icon/search.svg" alt="">
						</span>
						<span class="mobile-exprt" data-mob="dashbord">
							<img src="images/icon/users.svg" alt="">
						</span>
						<span class="mobile-menu" data-mob="mobile">
							<img src="images/icon/menu.svg" alt="">
						</span>
					</div>
				</div>
				<!--END MOBILE MENU-->
			</div>
		</div>
	</div>
</div>
<!-- END -->

<!-- EXPLORE MENU POPUP -->
<div class="mob-me-all mobile_menu">
	<div class="mob-me-clo"><img src="images/icon/close.svg" alt=""></div>
	<div class="mv-bus">
		<h4><i class="fa fa-globe" aria-hidden="true"></i> EXPLORE CATEGORY</h4>
		<ul>
			<li><a href="all_profiles.php">Browse profiles</a></li>
			<li><a href="wedding.html">Wedding page</a></li>
			<li><a href="services.html">All Services</a></li>
			<li><a href="plans.php">Join Now</a></li>
		</ul>
		<h4><i class="fa fa-align-center" aria-hidden="true"></i> All Pages</h4>
		<ul>
			<li><a href="all_profiles.php">All profiles</a></li>
			<li><a href="profile_details.php">Profile details</a></li>
			<li><a href="wedding.html">Wedding</a></li>
			<li><a href="wedding-video.html">Wedding video</a></li>
			<li><a href="services.html">Our Services</a></li>
			<li><a href="plans.php">Pricing plans</a></li>
			<li><a href="login.php">Login</a></li>
			<li><a href="logout.php">Sign-up</a></li>
			<li><a href="photo-gallery.html">Photo gallery</a></li>
			<li><a href="photo-gallery-1.html">Photo gallery 1</a></li>
			<li><a href="contact.html">Contact</a></li>
			<li><a href="about.php">About</a></li>
			<li><a href="blog.html">Blog</a></li>
			<li><a href="blog-detail.html">Blog detail</a></li>
			<li><a href="enquiry.html">Ask your doubts</a></li>
			<li><a href="make-reservation.html">Make Reservation</a></li>
			<li><a href="faq.php">FAQ</a></li>
			<li><a href="coming-soon.html" target="_blank">Coming soon</a></li>
			<li><a href="404.html">404</a></li>
		</ul>
		<div class="menu-pop-help">
			<h4>Support Team</h4>
			<div class="user-pro">
				<img src="member_profiles/<?php if(isset($_SESSION["user_profile"])){ echo $_SESSION["user_profile"];}?>" alt="" loading="lazy">
			</div>
			<div class="user-bio">
				<h5><?php if(isset($_SESSION["user_fname"]) && isset($_SESSION["user_lname"])){ echo $_SESSION["user_fname"]." ".$_SESSION["user_lname"];}?></h5>
				<!--<span>Senior personal advisor</span>-->
				<!--<a href="enquiry.html" class="btn btn-primary btn-sm">Ask your doubts</a>-->
			</div>
		</div>
		<!--<div class="menu-pop-soci">
			<ul>
				<li><a href="#!"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
				<li><a href="#!"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
				<li><a href="#!"><i class="fa fa-whatsapp" aria-hidden="true"></i></a></li>
				<li><a href="#!"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
				<li><a href="#!"><i class="fa fa-youtube-play" aria-hidden="true"></i></a></li>
				<li><a href="#!"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
			</ul>
		</div>-->
		<div class="late-news">
			<h4>Latest news</h4>
			<ul>
				<li>
					<div class="rel-pro-img">
						<img src="images/couples/1.jpg" alt="" loading="lazy">
					</div>
					<div class="rel-pro-con">
						<h5>Long established fact that a reader distracted</h5>
						<span class="ic-date">12 Dec 2023</span>
					</div>
					<a href="blog-detail.html" class="fclick"></a>
				</li>
				<li>
					<div class="rel-pro-img">
						<img src="images/couples/3.jpg" alt="" loading="lazy">
					</div>
					<div class="rel-pro-con">
						<h5>Long established fact that a reader distracted</h5>
						<span class="ic-date">12 Dec 2023</span>
					</div>
					<a href="blog-detail.html" class="fclick"></a>
				</li>
				<li>
					<div class="rel-pro-img">
						<img src="images/couples/4.jpg" alt="" loading="lazy">
					</div>
					<div class="rel-pro-con">
						<h5>Long established fact that a reader distracted</h5>
						<span class="ic-date">12 Dec 2023</span>
					</div>
					<a href="blog-detail.html" class="fclick"></a>
				</li>
			</ul>
		</div>
		<div class="prof-rhs-help">
			<div class="inn">
				<h3>Tell us your Needs</h3>
				<p>Tell us what kind of service you are looking for.</p>
				<a href="enquiry.html">Register for free</a>
			</div>
		</div>
	</div>
</div>
<!-- END MOBILE MENU POPUP -->

<!-- MOBILE USER PROFILE MENU POPUP -->
<div class="mob-me-all dashbord_menu">
	<div class="mob-me-clo"><img src="images/icon/close.svg" alt=""></div>
	<div class="mv-bus">
		<div class="head-pro">
			<img src="member_profiles/<?php if(isset($_SESSION["user_profile"])){ echo $_SESSION["user_profile"];}?>" alt="" loading="lazy">
			<b>user profile</b><br>
			<h4><?php if(isset($_SESSION["user_fname"]) && isset($_SESSION["user_lname"])){ echo $_SESSION["user_fname"]." ".$_SESSION["user_lname"];}?></h4>
		</div>
		<ul>
			<li><a href="login.php">Login</a></li>
			<li><a href="logout.php">Sign-up</a></li>
			<li><a href="plans.php">Pricing plans</a></li>
			<li><a href="all_profiles.php">Browse profiles</a></li>
		</ul>
	</div>
</div>
<!-- END USER PROFILE MENU POPUP -->