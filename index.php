
<!DOCTYPE HTML>
<html>
<head>
<title>Smart Online Diagnostic Lab System | Home Page</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all">
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
<link href="css/homepage.css" rel="stylesheet" type="text/css" media="all" />
<!-- Font Awesome for footer icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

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
<body class="homepage">
	<div class="header" id="home">
  <div class="header-top">
    <div class="container-fluid">
      <!-- Logo -->
      <div class="logo">
        <a href="index.php">
          <img src="images/lab-icon.jpg.png" alt="Lab Icon" class="lab-icon" style="height:80px;"/>
          Smart<span>lab</span>
        </a>
      </div>

      <!-- Navigation Menu -->
      <div class="top-menu">
        <span class="menu"><img src="images/nav.png" alt="Menu"/> </span>
        <ul class="navbar-nav ml-auto">
          <li><a href="index.php">Home</a></li>
          <li><a href="#aboutus">About Us</a></li>
          <li><a href="#gallery">Gallery</a></li>

         <li class="login-dropdown">
  <a href="javascript:void(0)" class="login-trigger">
    Login <span class="arrow">▼</span>
  </a>

  <ul class="login-menu modern-login">
    <li>
      <a href="user/login.php" class="login-item">
        <i class="fa fa-user-circle"></i>
        <div>
          <strong>Patient Portal</strong>
          <span>View reports & history</span>
        </div>
      </a>
    </li>

    <li>
      <a href="employee/login.php" class="login-item">
        <i class="fa fa-users"></i>
        <div>
          <strong>Staff Login</strong>
          <span>Lab technicians & staff</span>
        </div>
      </a>
    </li>

    <li class="divider"></li>

    <li>
      <a href="admin/login.php" class="login-item">
        <i class="fa fa-shield"></i>
        <div>
          <strong>Admin Control</strong>
          <span>System management</span>
        </div>
      </a>
    </li>
  </ul>
</li>


          <li><a href="user/signup.php">Register</a></li>
          <li><a href="user/login.php" class="btn-cta">Book Test</a></li>
        </ul>
      </div>

      <div class="clearfix"></div>
    </div>
  </div>
</div>

			<div class="content">
									<!-- Modern hero section -->
									<section class="hero-modern transparent-bg">
										<div class="container">
											<div class="hero-row">
												<div class="hero-center">
													<a href="#features" class="hero-badge"><span class="hb-dot" aria-hidden="true" ></span ">Next-Gen Lab Management</a>
													<h1 class="hero-title">Precision<br/><span class="accent">Diagnostics</span><br/>At Your <span class="accent">Fingertips</span></h1>
													<p class="hero-desc" style="font-size:20px;">Streamline your laboratory operations with ODLMS. Secure patient portals, rapid reporting, and real-time analytics designed for modern healthcare.</p>
													<div class="hero-actions">
														<a href="user/login.php" class="btn-primary-hero" style="font-size:20px;">Get Started →</a>
</a>

													</div>
												</div>
											</div>
										</div>
									</section>
							<div class="about-section" id="aboutus">
				<div class="container">
					<h3>Welcome to Smart Online Diagnostic Laboratory</h3>
                         <p style="text-align:center; margin-top:10px;font-family:Arial; font-size:18px; color:rgb(100,100,100);">
                          A reliable and efficient platform for managing diagnostic tests, patients, and reports online.
                        </p>



					    <div class="about-grids">
							<div class="col-md-4 about-grid">
								<img src="images/p1.jpg" class="img-responsive" alt="">
								<h4>Easy Online Appointment</h4>
								<p style="text-align:center; margin-top:10px;font-family:Arial; font-size:18px; color:rgb(100,100,100);">Patients can book diagnostic tests online without visiting the laboratory physically, saving time and effort.</p>
							</div>
							<div class="col-md-4 about-grid">
								<img src="images/p2.jpg"  class="img-responsive" alt="">
								<h4>Digital Medical Report</h4>
								<p style="text-align:center; margin-top:10px;font-family:Arial; font-size:18px; color:rgb(100,100,100);">Test reports are uploaded by authorized staff and can be accessed securely by patients anytime.</p>
							</div>
							<div class="col-md-4 about-grid">
								<img src="images/p3.jpg"  class="img-responsive" alt="">
								<h4>Smart Laboratory Management</h4>
								<p style="text-align:center; margin-top:10px;font-family:Arial; font-size:18px; color:rgb(100,100,100);">The system helps administrators and employees manage appointments, tests, and patient records efficiently.</p>
							</div>
								<div class="clearfix"></div>
						</div>
					</div>
				</div>
		
	<!-- Features section (replaces gallery) -->
	<div class="features" id="features">
		<div class="highlight-text scroll-reveal">
			<p class="feature-highlight">
We combine advanced technology with medical expertise to deliver diagnostic excellence you can trust.
</p>

			<div class="features-grid">
				<div class="col-md-4 feature-card-animate" style="flex:1 1 30%;min-width:400px;">
						<div class="feature-card">
							<div class="feature-icon">
								<!-- Doctor SVG -->
								<svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4z" fill="#1179f0"/><path d="M4 20c0-3.31 2.69-6 6-6h4c3.31 0 6 2.69 6 6v1H4v-1z" fill="#6fb3ff"/></svg>
							</div>
							<h4>Expert Medical Staff</h4>
							<p>Our team of board-certified pathologists and technicians ensures every test is analyzed with precision and care.</p>
						</div>
				</div>
				<div class="col-md-4 feature-card-animate" style="flex:1 1 30%;min-width:400px;">
					<div class="feature-card">
						<div class="feature-icon">
							<!-- Microscope SVG -->
							<svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 10a2 2 0 1 0-4 0 2 2 0 0 0 4 0z" fill="#5706f8"/><path d="M21 19h-2l-3-4-1 1v2H9v-2L8 15 5 19H3v2h18v-2z" fill="#534486"/></svg>
						</div>
						<h4>Advanced Technology</h4>
						<p>Equipped with the latest automated diagnostic analyzers to provide faster, more accurate results.</p>
					</div>
				</div>
				<div class="col-md-4 feature-card-animate" style="flex:1 1 30%;min-width:400px;">
					<div class="feature-card">
						<div class="feature-icon">
							<!-- Bolt SVG -->
							<svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13 2L3 14h7l-1 8 10-12h-7l1-8z" fill="#ffd166"/></svg>
						</div>
						<h4>Rapid Reporting</h4>
						<p>Access your reports instantly via our secure patient portal as soon as they are ready. No more waiting.</p>
										</div> <!-- feature-card -->
				</div> <!-- feature-card-animate -->

			</div> <!-- features-grid -->
		</div> <!-- highlight-text -->
	</div> <!-- features -->


<div class="container">
    <div class="row stats-section">

        <div class="col-md-4 stat-box">
            <h2>12000</h2>
            <p>Patients Served</p>
        </div>

        <div class="col-md-4 stat-box">
            <h2>35000</h2>
            <p>Tests Conducted</p>
        </div>

        <div class="col-md-4 stat-box">
            <h2>85</h2>
            <p>Partner Labs</p>
        </div>

    </div>
</div>



	<!-- Gallery cards (individual boxes) -->
	<section class="gallery-section" id="gallery">
	  <div class="container">
	    <h3 style="margin-top:2em;margin-bottom:5px;text-align:center;background:linear-gradient(90deg,#5aa0ff,#b06cff); -webkit-background-clip:text; background-clip:text; color:transparent;font-size:5em;">Gallery</h3>
	    <p style="text-align:center;color:rgba(255,255,255,0.65);margin-bottom:24px;font-size:1.2em;font-weight:700;">A snapshot of our labs, facilities and patient care areas.</p>
	    <div class="gallery-grid">
			<div class="gallery-card">
				<a href="images/g1.jpg" class="lightbox-trigger" data-caption="Central Laboratory - Core testing and sample processing unit."><img src="images/g1.jpg" alt="gallery1"></a>
				<div class="card-body"><h5 style="font-size:1.2em;font-weight:700;text-align:center;">Central Laboratory</h5><p style="text-align:center;">Core testing and sample processing unit.</p></div>
			</div>
			<div class="gallery-card">
				<a href="images/g2.jpg" class="lightbox-trigger" data-caption="Microscopy Unit - Precision microscopy and analysis."><img src="images/g2.jpg" alt="gallery2"></a>
				<div class="card-body"><h5 style="font-size:1.2em;font-weight:700;text-align:center;">Microscopy Unit</h5><p style="text-align:center;">Precision microscopy and analysis.</p></div>
			</div>
			<div class="gallery-card">
				<a href="images/g3.jpg" class="lightbox-trigger" data-caption="Patient Lounge - Comfortable waiting area for patients."><img src="images/g3.jpg" alt="gallery3"></a>
				<div class="card-body"><h5 style="font-size:1.2em;font-weight:700;text-align:center;">Patient Lounge</h5><p style="text-align:center;">Comfortable waiting area for patients.</p></div>
			</div>
			<div class="gallery-card">
				<a href="images/g4.jpg" class="lightbox-trigger" data-caption="Diagnostic Tech - Automated analyzers and workstations."><img src="images/g4.jpg" alt="gallery4"></a>
				<div class="card-body"><h5 style="font-size:1.2em;font-weight:700;text-align:center;">Diagnostic Tech</h5><p style="text-align:center;">Automated analyzers and workstations.</p></div>
			</div>
			<div class="gallery-card">
				<a href="images/g5.jpg" class="lightbox-trigger" data-caption="Research Wing - Ongoing R&D and clinical studies."><img src="images/g5.jpg" alt="gallery5"></a>
				<div class="card-body"><h5 style="font-size:1.2em;font-weight:700;text-align:center;">Research Wing</h5><p style="text-align:center;">Ongoing R&D and clinical studies.</p></div>
			</div>
			<div class="gallery-card">
				<a href="images/g6.jpg" class="lightbox-trigger" data-caption="Sample Prep - Sample preparation and storage."><img src="images/g6.jpg" alt="gallery6"></a>
				<div class="card-body"><h5 style="font-size:1.2em;font-weight:700;text-align:center;">Sample Prep</h5><p style="text-align:center;">Sample preparation and storage.</p></div>
			</div>
	    </div>
	  </div>
	</section>

	<!-- Facility showcase (below gallery) -->
	<section class="facility-section">
	  <div class="container">
	    <h2 style="text-align:center;color:#fff;margin-bottom:8px;">World-Class Facility</h2>
	    <p style="text-align:center;color:rgba(255,255,255,0.65);margin-bottom:28px;">A glimpse into our state-of-the-art diagnostic ecosystem designed for precision and comfort.</p>
	    <div class="facility-inner">
	      <div class="facility-left">
	        <img src="images/g1.jpg" alt="Central Laboratory">
	      </div>
	      <div class="facility-right">
	        <div class="small-card"><img src="images/g2.jpg" alt="Microscopy"><div class="facility-caption">Microscopy Unit</div></div>
	        <div class="small-card"><img src="images/g3.jpg" alt="Patient Lounge"><div class="facility-caption">Patient Lounge</div></div>
	        <div class="small-card"><img src="images/g4.jpg" alt="Diagnostic Tech"><div class="facility-caption">Diagnostic Tech</div></div>
	        <div class="small-card"><img src="images/g5.jpg" alt="Research Wing"><div class="facility-caption">Research Wing</div></div>
	      </div>
	    </div>
	  </div>
	</section>
</div>
<!--//gallery-->


	<footer class="site-footer">
	  <div class="container">
	    <div class="footer-grid">
	      <div class="footer-col footer-brand">
	        <a href="index.php" style="display:flex;align-items:center;gap:10px;text-decoration:none;color:#fff;font-weight:700;">
	          <img src="images/lab-icon.jpg.png" alt="logo" style="height:36px;">
	          <span style="font-size:18px;">Smart <span style="color:#57a0ff">lab</span></span>
	        </a>
	        <p>Advanced diagnostic services powered by cutting-edge technology and medical expertise. Dedicated to accuracy and patient care.</p>
	        <div class="social-icons">
	          <a href="#" aria-label="twitter"><i class="fa fa-twitter"></i></a>
	          <a href="#" aria-label="facebook"><i class="fa fa-facebook-f"></i></a>
	          <a href="#" aria-label="linkedin"><i class="fa fa-linkedin"></i></a>
	          <a href="#" aria-label="instagram"><i class="fa fa-instagram"></i></a>
	        </div>
	      </div>
			<div class="footer-col">
				<h4>Quick Links</h4>
				<a href="index.php">Home</a>
				<a href="#aboutus">About Us</a>
				<a href="#gallery">Our Facility</a>
				<a href="admin/login.php">Admin Portal</a>
			</div>
			<div class="footer-col">
				<h4>Patient Care</h4>
				<a href="user/login.php">Patient Login</a>
				<a href="user/appointment.php">Book an Appointment</a>
				<a href="user/manage-test.php">Test Menu</a>
				<a href="#">Privacy Policy</a>
			</div>
			<div class="footer-col footer-contact">
				<h4>Contact Us</h4>
				<div class="contact-item"><i class="fa fa-map-marker"></i><div><a href="#">123 Medical Plaza, Science City, NY 10010</a></div></div>
				<div class="contact-item"><i class="fa fa-phone"></i><div><a href="tel:+15551234567">+1 (555) 123-4567</a></div></div>
				<div class="contact-item"><i class="fa fa-envelope"></i><div><a href="mailto:support@smartlab.example">support@smartlab.example</a></div></div>
				<div class="contact-item"><i class="fa fa-clock-o"></i><div>Mon - Sat: 8:00 AM - 8:00 PM</div></div>
			</div>
	    </div>
	    <div class="footer-bottom">
	      <small>© 2025 Smart lab — All rights reserved.Designed with care
		  </small>
	    </div>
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

				<script>
				// mobile condensed contact toggle
				jQuery(document).ready(function($){
				  $('.condensed-toggle').on('click', function(e){
				    e.stopPropagation();
				    $('.condensed-menu').toggleClass('open');
				  });
				  $(document).on('click', function(){ $('.condensed-menu').removeClass('open'); });
				});
				</script>
		
			<script>
			// Trigger entrance animation for the hero ornament
			(function(){
			  function animateOrnament(){
			    try{
			      var el=document.querySelector('.hero-ornament');
			      if(!el) return;
			      setTimeout(function(){ el.classList.add('animate'); }, 160);
			    }catch(e){console.error(e)}
			  }
			  if(document.readyState==='complete' || document.readyState==='interactive') animateOrnament();
			  else document.addEventListener('DOMContentLoaded', animateOrnament);
			})();
			</script>
			<script>
document.addEventListener("DOMContentLoaded", function () {
  const elements = document.querySelectorAll(".scroll-reveal");

  elements.forEach(el => el.classList.add("reveal"));

  function onScroll() {
    elements.forEach(el => {
      const top = el.getBoundingClientRect().top;
      if (top < window.innerHeight - 100) {
        el.classList.add("show");
      }
    });
  }

  window.addEventListener("scroll", onScroll);
  onScroll(); // run once on load
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const el = document.querySelector(".feature-highlight");
  if (!el) return;

  const observer = new IntersectionObserver(
    entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add("show");
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.4 }
  );

  observer.observe(el);
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const cards = document.querySelectorAll(".feature-card-animate");

  const observer = new IntersectionObserver(
    entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          cards.forEach((card, index) => {
            setTimeout(() => {
              card.classList.add("show");
            }, index * 250); // delay between cards
          });
          observer.disconnect();
        }
      });
    },
    { threshold: 0.3 }
  );

  if (cards.length > 0) {
    observer.observe(cards[0]);
  }
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const counters = document.querySelectorAll(".counter");

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const counter = entry.target;
        const target = +counter.dataset.target;
        let current = 0;
        const step = Math.ceil(target / 80);

        const update = () => {
          current += step;
          if (current >= target) {
            counter.innerText = target;
          } else {
            counter.innerText = current;
            requestAnimationFrame(update);
          }
        };
        update();
        observer.unobserve(counter);
      }
    });
  }, { threshold: 0.6 });

  counters.forEach(c => observer.observe(c));
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const header = document.querySelector(".header");
  if (!header) return;

  const headerHeight = header.offsetHeight;

  window.addEventListener("scroll", function () {
    if (window.scrollY > headerHeight) {
      header.classList.add("sticky");
      document.body.style.paddingTop = headerHeight + "px";
    } else {
      header.classList.remove("sticky");
      document.body.style.paddingTop = "0px";
    }
  });
});
</script>
<script>
  $("span.menu").click(function(){
    $(".top-menu ul").slideToggle("slow");
  });
</script>

		</body>
</html>