<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo isset($title) ? $title : 'Virtual Talent'; ?></title>

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="<?php echo base_url('assets/front/css/bootstrap.min.css'); ?>">

	<!-- Font Awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

	<!-- Custom CSS -->
	<style>
		:root {
			--primary-color: #6a11cb;
			--secondary-color: #2575fc;
			--accent-color: #ff6b6b;
			--dark-color: #2c3e50;
			--light-color: #f8f9fa;
			--gray-color: #6c757d;
			--shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
			--transition: all 0.3s ease;
		}

		* {
			margin: 0;
			padding: 0;
			box-sizing: border-box;
		}

		body {
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
			line-height: 1.6;
			color: var(--dark-color);
			background-color: var(--light-color);
			overflow-x: hidden;
		}

		/* Navigation */
		.navbar {
			background: white;
			box-shadow: var(--shadow);
			padding: 1rem 0;
			position: sticky;
			top: 0;
			z-index: 1000;
			transition: var(--transition);
		}

		.navbar.scrolled {
			padding: 0.5rem 0;
			box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
		}

		.navbar-brand {
			font-size: 1.8rem;
			font-weight: 700;
			color: var(--primary-color);
			text-decoration: none;
			background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
			-webkit-background-clip: text;
			-webkit-text-fill-color: transparent;
		}

		.nav-link {
			color: var(--dark-color);
			font-weight: 500;
			margin: 0 15px;
			padding: 8px 0;
			position: relative;
			text-decoration: none;
			transition: var(--transition);
		}

		.nav-link:hover {
			color: var(--primary-color);
		}

		.nav-link::after {
			content: '';
			position: absolute;
			bottom: 0;
			left: 0;
			width: 0;
			height: 2px;
			background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
			transition: var(--transition);
		}

		.nav-link:hover::after {
			width: 100%;
		}

		.nav-link.active {
			color: var(--primary-color);
		}

		.nav-link.active::after {
			width: 100%;
		}

		.mybtn1 {
			background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
			color: white;
			padding: 10px 25px;
			border-radius: 50px;
			font-weight: 600;
			text-decoration: none;
			border: none;
			transition: var(--transition);
			box-shadow: 0 4px 15px rgba(106, 17, 203, 0.3);
		}

		.mybtn1:hover {
			transform: translateY(-2px);
			box-shadow: 0 6px 20px rgba(106, 17, 203, 0.4);
			color: white;
			text-decoration: none;
		}

		/* Hero Section */
		.hero {
			background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
			color: white;
			padding: 100px 0;
			position: relative;
			overflow: hidden;
		}

		.hero::before {
			content: '';
			position: absolute;
			top: 0;
			left: 0;
			right: 0;
			bottom: 0;
			background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none"><path d="M500,97C126.7,96.3,0.8,19.8,0,0v100l1000,0V1C1000,19.4,873.3,97.8,500,97z" fill="%23ffffff"></path></svg>');
			background-size: 100% 100px;
			background-position: bottom;
			background-repeat: no-repeat;
		}

		.hero-content {
			position: relative;
			z-index: 1;
			max-width: 800px;
			margin: 0 auto;
		}

		.hero h1 {
			font-size: 3.5rem;
			font-weight: 800;
			margin-bottom: 20px;
			line-height: 1.2;
		}

		.hero p {
			font-size: 1.2rem;
			opacity: 0.9;
			margin-bottom: 30px;
		}

		/* Search Section */
		.search-section {
			margin-top: -50px;
			position: relative;
			z-index: 2;
		}

		.search-box {
			background: white;
			padding: 40px;
			border-radius: 15px;
			box-shadow: var(--shadow);
			transition: var(--transition);
		}

		.search-box:hover {
			transform: translateY(-5px);
			box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
		}

		.form-control {
			height: 55px;
			border: 2px solid #e9ecef;
			border-radius: 10px;
			padding: 0 20px;
			font-size: 1rem;
			transition: var(--transition);
		}

		.form-control:focus {
			border-color: var(--primary-color);
			box-shadow: 0 0 0 0.2rem rgba(106, 17, 203, 0.1);
		}

		.form-control::placeholder {
			color: #adb5bd;
		}

		.btn-search {
			background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
			color: white;
			border: none;
			padding: 15px 30px;
			border-radius: 10px;
			font-weight: 600;
			font-size: 1rem;
			cursor: pointer;
			transition: var(--transition);
			height: 55px;
			width: 100%;
		}

		.btn-search:hover {
			transform: translateY(-2px);
			box-shadow: 0 5px 15px rgba(106, 17, 203, 0.3);
		}

		/* Section Styles */
		.section {
			padding: 80px 0;
		}

		.section-title {
			text-align: center;
			margin-bottom: 50px;
			position: relative;
		}

		.section-title h2 {
			font-size: 2.5rem;
			font-weight: 700;
			color: var(--dark-color);
			margin-bottom: 15px;
		}

		.section-title::after {
			content: '';
			display: block;
			width: 60px;
			height: 4px;
			background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
			margin: 10px auto;
			border-radius: 2px;
		}

		.section-title p {
			color: var(--gray-color);
			max-width: 600px;
			margin: 0 auto;
		}

		/* Model Cards */
		.model-card {
			background: white;
			border-radius: 15px;
			overflow: hidden;
			box-shadow: var(--shadow);
			transition: var(--transition);
			margin-bottom: 30px;
		}

		.model-card:hover {
			transform: translateY(-10px);
			box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
		}

		.model-img {
			height: 250px;
			background: linear-gradient(45deg, #f3f4f6, #e5e7eb);
			display: flex;
			align-items: center;
			justify-content: center;
			position: relative;
			overflow: hidden;
		}

		.model-img::before {
			content: '';
			position: absolute;
			top: 0;
			left: 0;
			right: 0;
			bottom: 0;
			background: linear-gradient(45deg, rgba(106, 17, 203, 0.1), rgba(37, 117, 252, 0.1));
		}

		.model-img i {
			font-size: 4rem;
			color: var(--primary-color);
			opacity: 0.7;
		}

		.model-content {
			padding: 25px;
		}

		.model-content h3 {
			font-size: 1.3rem;
			font-weight: 600;
			margin-bottom: 10px;
			color: var(--dark-color);
		}

		.model-content p {
			color: var(--gray-color);
			font-size: 0.95rem;
			margin-bottom: 20px;
		}

		.model-meta {
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding-top: 15px;
			border-top: 1px solid #e9ecef;
		}

		.model-rating {
			color: #ffc107;
		}

		.model-price {
			font-weight: 600;
			color: var(--primary-color);
			font-size: 1.1rem;
		}

		/* Footer */
		.footer {
			background: var(--dark-color);
			color: white;
			padding: 60px 0 20px;
		}

		.footer-content {
			text-align: center;
			margin-bottom: 40px;
		}

		.footer-logo {
			font-size: 2rem;
			font-weight: 700;
			color: white;
			margin-bottom: 20px;
			text-decoration: none;
			display: inline-block;
		}

		.footer-links {
			display: flex;
			justify-content: center;
			gap: 30px;
			margin-bottom: 30px;
			flex-wrap: wrap;
		}

		.footer-links a {
			color: #adb5bd;
			text-decoration: none;
			transition: var(--transition);
		}

		.footer-links a:hover {
			color: white;
		}

		.footer-social {
			display: flex;
			justify-content: center;
			gap: 20px;
			margin-bottom: 30px;
		}

		.footer-social a {
			width: 40px;
			height: 40px;
			background: rgba(255, 255, 255, 0.1);
			border-radius: 50%;
			display: flex;
			align-items: center;
			justify-content: center;
			color: white;
			text-decoration: none;
			transition: var(--transition);
		}

		.footer-social a:hover {
			background: var(--primary-color);
			transform: translateY(-3px);
		}

		.footer-bottom {
			text-align: center;
			padding-top: 20px;
			border-top: 1px solid rgba(255, 255, 255, 0.1);
			color: #adb5bd;
			font-size: 0.9rem;
		}

		/* Responsive Design */
		@media (max-width: 768px) {
			.hero h1 {
				font-size: 2.5rem;
			}

			.search-box {
				padding: 25px;
			}

			.section {
				padding: 60px 0;
			}

			.section-title h2 {
				font-size: 2rem;
			}

			.nav-menu {
				background: white;
				padding: 20px;
				border-radius: 10px;
				box-shadow: var(--shadow);
				margin-top: 10px;
			}
		}

		/* Animation Classes */
		.fade-in {
			animation: fadeIn 0.8s ease-out;
		}

		@keyframes fadeIn {
			from {
				opacity: 0;
				transform: translateY(20px);
			}

			to {
				opacity: 1;
				transform: translateY(0);
			}
		}

		/* Utility Classes */
		.container {
			max-width: 1200px;
			margin: 0 auto;
			padding: 0 15px;
		}

		.row {
			display: flex;
			flex-wrap: wrap;
			margin: 0 -15px;
		}

		.col {
			padding: 0 15px;
		}

		.text-center {
			text-align: center;
		}

		.mt-1 {
			margin-top: 0.5rem;
		}

		.mt-2 {
			margin-top: 1rem;
		}

		.mt-3 {
			margin-top: 1.5rem;
		}

		.mt-4 {
			margin-top: 2rem;
		}

		.mt-5 {
			margin-top: 3rem;
		}

		.mb-1 {
			margin-bottom: 0.5rem;
		}

		.mb-2 {
			margin-bottom: 1rem;
		}

		.mb-3 {
			margin-bottom: 1.5rem;
		}

		.mb-4 {
			margin-bottom: 2rem;
		}

		.mb-5 {
			margin-bottom: 3rem;
		}

		/* Grid System */
		.col-12 {
			width: 100%;
		}

		.col-md-6 {
			width: 50%;
		}

		.col-md-4 {
			width: 33.333%;
		}

		.col-md-3 {
			width: 25%;
		}

		@media (max-width: 768px) {

			.col-md-6,
			.col-md-4,
			.col-md-3 {
				width: 100%;
			}
		}
	</style>
</head>

<body>
	<!-- Navigation -->
	<nav class="navbar" id="navbar">
		<div class="container">
			<div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
				<a class="navbar-brand" href="<?php echo base_url(); ?>">Virtual Talent</a>

				<div class="nav-menu" style="display: flex; align-items: center;">
					<a class="nav-link <?php echo current_url() == base_url() ? 'active' : ''; ?>"
						href="<?php echo base_url(); ?>">Home</a>
					<a class="nav-link <?php echo strpos(current_url(), 'models') !== false ? 'active' : ''; ?>"
						href="<?php echo base_url('models'); ?>">All Models</a>
					<a class="nav-link <?php echo strpos(current_url(), 'featured') !== false ? 'active' : ''; ?>"
						href="<?php echo base_url('models/featured'); ?>">Featured Models</a>
					<a class="nav-link <?php echo strpos(current_url(), 'about') !== false ? 'active' : ''; ?>"
						href="<?php echo base_url('about'); ?>">About Us</a>
					<a class="nav-link <?php echo strpos(current_url(), 'blog') !== false ? 'active' : ''; ?>"
						href="<?php echo base_url('blog'); ?>">Blog</a>
					<a class="mybtn1" href="<?php echo base_url('login'); ?>">Login / Register</a>
				</div>
			</div>
		</div>
	</nav>

	<!-- Main Content -->
	<main>
		<?php
		if (isset($content)) {
			$this->load->view($content);
		} else {
			// Default home content

			?>
			<!-- Hero Section -->
			<section class="hero fade-in">
				<div class="container">
					<div class="hero-content">
						<h1>Virtual Talent</h1>
						<p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium,
							totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae
						</p>
					</div>
				</div>
			</section>

			<!-- Search Section -->
			<section class="search-section fade-in">
				<div class="container">
					<div class="search-box">
						<div class="row">
							<div class="col col-md-4">
								<input type="text" class="form-control" placeholder="Enter Category">
							</div>
							<div class="col col-md-4">
								<input type="text" class="form-control" placeholder="Enter Address">
							</div>
							<div class="col col-md-4">
								<button class="btn-search">
									<i class="fas fa-search"></i> Search
								</button>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- Featured Models Section -->
			<section class="section fade-in">
				<div class="container">
					<div class="section-title">
						<h2>Featured Models</h2>
						<p>Discover our top-rated models with exceptional talent and professionalism</p>
					</div>

					<div class="row">
						<?php for ($i = 1; $i <= 4; $i++): ?>
							<div class="col col-md-3">
								<div class="model-card">
									<div class="model-img">
										<i class="fas fa-user-circle"></i>
									</div>
									<div class="model-content">
										<h3>Model <?php echo $i; ?></h3>
										<p>Professional model with <?php echo $i * 2; ?> years of experience in fashion and
											commercial modeling.</p>
										<div class="model-meta">
											<div class="model-rating">
												<?php for ($j = 1; $j <= 5; $j++): ?>
													<i class="fas fa-star"></i>
												<?php endfor; ?>
											</div>
											<div class="model-price">$<?php echo ($i * 100); ?>/hr</div>
										</div>
									</div>
								</div>
							</div>
						<?php endfor; ?>
					</div>

					<div class="text-center mt-5">
						<a href="<?php echo base_url('frontend/models'); ?>" class="mybtn1">
							View All Models <i class="fas fa-arrow-right"></i>
						</a>
					</div>
				</div>
			</section>

			<!-- Statistics Section -->
			<section class="section"
				style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white;">
				<div class="container">
					<div class="row text-center">
						<div class="col col-md-3">
							<h3 style="font-size: 2.5rem; margin-bottom: 10px;">500+</h3>
							<p>Models</p>
						</div>
						<div class="col col-md-3">
							<h3 style="font-size: 2.5rem; margin-bottom: 10px;">1000+</h3>
							<p>Clients</p>
						</div>
						<div class="col col-md-3">
							<h3 style="font-size: 2.5rem; margin-bottom: 10px;">200+</h3>
							<p>Projects</p>
						</div>
						<div class="col col-md-3">
							<h3 style="font-size: 2.5rem; margin-bottom: 10px;">5.0</h3>
							<p>Rating</p>
						</div>
					</div>
				</div>
			</section>
			<?php
		}
		?>
	</main>

	<!-- Footer -->
	<footer class="footer">
		<div class="container">
			<div class="footer-content">
				<a href="<?php echo base_url(); ?>" class="footer-logo">Virtual Talent</a>
				<p style="max-width: 600px; margin: 0 auto 30px; color: #adb5bd;">
					Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium
				</p>

				<div class="footer-links">
					<a href="<?php echo base_url(); ?>">Home</a>
					<a href="<?php echo base_url('models'); ?>">Models</a>
					<a href="<?php echo base_url('models/featured'); ?>">Featured</a>
					<a href="<?php echo base_url('about'); ?>">About Us</a>
					<a href="<?php echo base_url('blog'); ?>">Blog</a>
					<a href="<?php echo base_url('login'); ?>">Login</a>
					<a href="<?php echo base_url('getPrivacy'); ?>">Privacy Policy</a>
				</div>

				<div class="footer-social">
					<a href="#"><i class="fab fa-facebook-f"></i></a>
					<a href="#"><i class="fab fa-twitter"></i></a>
					<a href="#"><i class="fab fa-instagram"></i></a>
					<a href="#"><i class="fab fa-linkedin-in"></i></a>
					<a href="#"><i class="fab fa-pinterest"></i></a>
				</div>
			</div>

			<div class="footer-bottom">
				<p>© <?php echo date('Y'); ?> Virtual Talent. All rights reserved. | UA-137437974-1</p>
			</div>
		</div>
	</footer>

	<!-- JavaScript -->
	<script src="<?php echo base_url('assets/front/js/jquery.js'); ?>"></script>
	<script src="<?php echo base_url('assets/front/js/bootstrap.min.js'); ?>"></script>

	<script>
		// Navbar scroll effect
		$(window).scroll(function () {
			if ($(window).scrollTop() > 50) {
				$('#navbar').addClass('scrolled');
			} else {
				$('#navbar').removeClass('scrolled');
			}
		});

		// Smooth scrolling for anchor links
		$('a[href^="#"]').on('click', function (event) {
			var target = $(this.getAttribute('href'));
			if (target.length) {
				event.preventDefault();
				$('html, body').stop().animate({
					scrollTop: target.offset().top - 70
				}, 1000);
			}
		});

		// Search form submission
		$('.btn-search').on('click', function () {
			var category = $(this).closest('.search-box').find('input[placeholder*="Category"]').val();
			var address = $(this).closest('.search-box').find('input[placeholder*="Address"]').val();

			if (category || address) {
				alert('Searching for models in ' + (category || 'all categories') +
					' located in ' + (address || 'all locations'));
			} else {
				alert('Please enter search criteria');
			}
		});

		// Model card hover effect
		$('.model-card').hover(
			function () {
				$(this).addClass('hover');
			},
			function () {
				$(this).removeClass('hover');
			}
		);

		// Active link highlighting
		$(document).ready(function () {
			var current = location.pathname;
			$('.nav-link').each(function () {
				var $this = $(this);
				if ($this.attr('href') === current) {
					$this.addClass('active');
				}
			});
		});
	</script>
</body>

</html>
