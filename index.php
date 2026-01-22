
<!DOCTYPE HTML>
<html>
<head>
<title>Smart Online Diagnostic Lab System | Home Page</title>
<link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all">
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />

<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<script src="js/jquery-1.8.3.min.js"></script>
<script src="js/modernizr.custom.97074.js"></script>
<!---- start-smoth-scrolling---->
<script type="text/javascript" src="js/move-top.js"></script>
<script type="text/javascript" src="js/easing.js"></script>
 <script type="text/javascript">
		jQuery(document).ready(function($) {
			$(".scroll").click(function(event){		
				event.preventDefault();
				$('html,body').animate({scrollTop:$(this.hash).offset().top},1200);
			});
		});
	</script>
<!---End-smoth-scrolling---->
<!--script-->
<script src="js/jquery.chocolat.js"></script>
		<link rel="stylesheet" href="css/chocolat.css" type="text/css" media="screen" charset="utf-8">
		<!--light-box-files -->
		<script type="text/javascript" charset="utf-8">
		$(function() {
			$('.gallery a').Chocolat();
		});
		</script>
<!--script-->

</head>
<body>
	<div class="header" id="home">
		<div class="header-top" style="position:fixed;top:0;width:100%;z-index:1000">
			<div class="container">
			   <div class="logo">
				  <a href="index.php">
    <img src="images/lab-icon.jpg.png" alt="Lab Icon" class="lab-icon">
    Smart<span>lab</span>
</a>

				</div>
				<div class="top-menu">
					<span class="menu"><img src="images/nav.png" alt=""/> </span>
						<ul>
						<li><a href="index.php" class="active scroll">home</a></li>
						<li><a href="#aboutus" class="scroll">about us</a></li>
						<li><a href="#gallery" class="scroll">gallery</a></li>
						<li><a href="admin/login.php">Admin</a></li>
						<li><a href="user/login.php">User</a></li>
						<li><a href="employee/login.php">Employee</a></li>
					</ul>
				</div>
					 <!--script-nav-->
						 <script>
						 $("span.menu").click(function(){
						 $(".top-menu ul").slideToggle("slow" , function(){
						 });
						 });
						 </script>
		 
						<div class="clearfix"></div>
			</div>
		</div>
	</div>
	<div class="content">
			<div class="about-section" id="aboutus">
				<div class="container">
					<h3>Welcome to Smart Online Diagnostic Laboratory</h3>
                         <p style="text-align:center; margin-top:10px;">
                          A reliable and efficient platform for managing diagnostic tests, patients, and reports online.
                        </p>
						<div style="text-align:center; margin-top:20px;">
                        <a href="user/login.php" class="btn btn-primary btn-lg">
                        Book Diagnostic Test
                        </a>
                        </div>


					    <div class="about-grids">
							<div class="col-md-4 about-grid">
								<img src="images/p1.jpg" class="img-responsive" alt="">
								<h4>Easy Online Appointment</h4>
								<p>Patients can book diagnostic tests online without visiting the laboratory physically, saving time and effort.</p>
							</div>
							<div class="col-md-4 about-grid">
								<img src="images/p2.jpg"  class="img-responsive" alt="">
								<h4>Digital Medical Report</h4>
								<p>Test reports are uploaded by authorized staff and can be accessed securely by patients anytime.</p>
							</div>
							<div class="col-md-4 about-grid">
								<img src="images/p3.jpg"  class="img-responsive" alt="">
								<h4>Smart Laboratory Management</h4>
								<p>The system helps administrators and employees manage appointments, tests, and patient records efficiently.</p>
							</div>
								<div class="clearfix"></div>
						</div>
					</div>
				</div>
		
	<div class="gallery" id="gallery">
		<div class="container">
			<h3> Laboratory Gallery</h3>
			<div class="gallery-grids">
			<section>
				<ul id="da-thumbs" class="da-thumbs">
					<li>
						<a href="images/g1.jpg" rel="title" class="b-link-stripe b-animate-go  thickbox">
							<img src="images/g1.jpg" alt="" />
							<div>
								<h5>project</h5>
								<span>non suscipit leo fringilla non suscipit leo fringilla molestie</span>
							</div>
						</a>
					</li>
					<li>
						<a href="images/g2.jpg" rel="title" class="b-link-stripe b-animate-go  thickbox">
							<img src="images/g2.jpg" alt="" />
							<div>
								<h5>project</h5>
								<span>non suscipit leo fringilla non suscipit leo fringilla molestie</span>
							</div>
						</a>
					</li>
					<li>
						<a href="images/g3.jpg" rel="title" class="b-link-stripe b-animate-go  thickbox">
							<img src="images/g3.jpg" alt="" />
							<div>
								<h5>project</h5>
								<span>non suscipit leo fringilla non suscipit leo fringilla molestie</span>
							</div>
						</a>
					</li>
					<li>
						<a href="images/g4.jpg" rel="title" class="b-link-stripe b-animate-go  thickbox">
							<img src="images/g4.jpg" alt="" />
							<div>
								<h5>project</h5>
								<span>non suscipit leo fringilla non suscipit leo fringilla molestie</span>
							</div>
						</a>
					</li>
					<li>	
						<a href="images/g5.jpg" rel="title" class="b-link-stripe b-animate-go  thickbox">
							<img src="images/g5.jpg" alt="" />
							<div>
								<h5>project</h5>
								<span>non suscipit leo fringilla non suscipit leo fringilla molestie</span>
							</div>
						</a>
					</li>
					<li>
						<a href="images/g6.jpg" rel="title" class="b-link-stripe b-animate-go  thickbox">
							<img src="images/g6.jpg" alt="" />
							<div>
								<h5>project</h5>
								<span>non suscipit leo fringilla non suscipit leo fringilla molestie</span>
							</div>
						</a>
					</li>
					<li>
						<a href="images/g7.jpg" rel="title" class="b-link-stripe b-animate-go  thickbox">
							<img src="images/g7.jpg" alt="" />
							<div>
								<h5>project</h5>
								<span>non suscipit leo fringilla non suscipit leo fringilla molestie</span>
							</div>
						</a>
					</li>
					<li>
						<a href="images/g8.jpg" rel="title" class="b-link-stripe b-animate-go  thickbox">
							<img src="images/g8.jpg" alt="" />
							<div>
								<h5>project</h5>
								<span>non suscipit leo fringilla non suscipit leo fringilla molestie</span>
							</div>
						</a>
					</li>
					<li>
						<a href="images/g9.jpg" rel="title" class="b-link-stripe b-animate-go  thickbox">
							<img src="images/g9.jpg" alt="" />
							<div>
								<h5>project</h5>
								<span>non suscipit leo fringilla non suscipit leo fringilla molestie</span>
							</div>
						</a>
					</li>
					<div class="clearfix"> </div>
				</ul>
			</section>
			<script type="text/javascript" src="js/jquery.hoverdir.js"></script>	
		<script type="text/javascript">
			$(function() {
			
				$(' #da-thumbs > li ').each( function() { $(this).hoverdir(); } );

			});
		</script>
        </div>
	</div>
</div>
<!--//gallery-->


	<div class="footer-section"  style="background-color:black;">
						<div class="container">
							<div class="footer-bottom"  style="color:white">
						<h1>Smart Online Diagnostic Lab Management System</h1>
                        <h3>© 2025 | Final Year BSc Computer Science Project</h3>

						<h3>A web-based solution for diagnostic test booking, report management, and lab administration</h3>
									</div>
							<script type="text/javascript">
						$(document).ready(function() {
							/*
							var defaults = {
					  			containerID: 'toTop', // fading element id
								containerHoverID: 'toTopHover', // fading element hover id
								scrollSpeed: 1200,
								easingType: 'linear' 
					 		};
							*/
							
							$().UItoTop({ easingType: 'easeOutQuart' });
							
						});
					</script>
				<a href="#" id="toTop" style="display: block;"> <span id="toTopHover" style="opacity: 1;"> </span></a>
				</div>
			</div>
</body>
</html>