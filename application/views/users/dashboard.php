<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Dashboard - <?php echo $user->first_name . ' ' . $user->last_name; ?></title>

	<!-- Bootstrap CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<!-- Font Awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

	<style>
		:root {
			--primary: #4361ee;
			--secondary: #3a0ca3;
			--success: #4cc9f0;
			--warning: #f72585;
			--info: #7209b7;
			--light: #f8f9fa;
			--dark: #212529;
			--sidebar-bg: #1e293b;
			--sidebar-text: #94a3b8;
			--sidebar-active: #4361ee;
		}

		body {
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
			background: #f5f7fb;
			min-height: 100vh;
		}

		.wrapper {
			display: flex;
			min-height: 100vh;
		}

		/* Sidebar Styles */
		.sidebar {
			width: 250px;
			background: var(--sidebar-bg);
			color: var(--sidebar-text);
			position: fixed;
			height: 100vh;
			overflow-y: auto;
			transition: all 0.3s;
			z-index: 1000;
		}

		.sidebar-brand {
			padding: 20px;
			text-align: center;
			border-bottom: 1px solid rgba(255, 255, 255, 0.1);
		}

		.sidebar-brand h3 {
			color: white;
			font-weight: 700;
			margin: 0;
			font-size: 1.5rem;
		}

		.sidebar-menu {
			padding: 20px 0;
		}

		.sidebar-menu ul {
			list-style: none;
			padding: 0;
			margin: 0;
		}

		.sidebar-menu li {
			margin-bottom: 5px;
		}

		.sidebar-menu a {
			display: flex;
			align-items: center;
			padding: 12px 20px;
			color: var(--sidebar-text);
			text-decoration: none;
			transition: all 0.3s;
			font-weight: 500;
		}

		.sidebar-menu a:hover {
			color: white;
			background: rgba(255, 255, 255, 0.05);
		}

		.sidebar-menu a.active {
			color: white;
			background: var(--sidebar-active);
			border-left: 4px solid white;
		}

		.sidebar-menu i {
			width: 25px;
			font-size: 18px;
			margin-right: 10px;
		}

		/* Main Content Styles */
		.main-content {
			flex: 1;
			margin-left: 250px;
			padding: 20px;
			min-height: 100vh;
		}

		.navbar-top {
			background: white;
			border-radius: 10px;
			padding: 15px 20px;
			margin-bottom: 25px;
			box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
			display: flex;
			justify-content: space-between;
			align-items: center;
		}

		.navbar-top .search-box {
			flex: 1;
			max-width: 400px;
		}

		.navbar-top .search-box input {
			border-radius: 20px;
			padding-left: 40px;
			border: 1px solid #e2e8f0;
		}

		.navbar-top .search-box i {
			position: absolute;
			left: 15px;
			top: 12px;
			color: #94a3b8;
		}

		.user-profile-dropdown img {
			width: 40px;
			height: 40px;
			border-radius: 50%;
			margin-right: 10px;
		}

		/* Alert Styles */
		.alert-section {
			margin-bottom: 25px;
		}

		.alert-info-custom {
			background: rgba(67, 97, 238, 0.1);
			border: 1px solid rgba(67, 97, 238, 0.2);
			color: var(--primary);
			border-radius: 10px;
			padding: 15px 20px;
			border-left: 4px solid var(--primary);
		}

		.alert-info-custom a {
			color: var(--primary) !important;
			font-weight: 600;
			text-decoration: none;
		}

		.alert-info-custom a:hover {
			text-decoration: underline;
		}

		/* Card Styles */
		.card-custom {
			background: white;
			border-radius: 10px;
			padding: 25px;
			box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
			margin-bottom: 25px;
			transition: transform 0.3s;
			border: none;
		}

		.card-custom:hover {
			transform: translateY(-3px);
			box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
		}

		.card-title {
			font-size: 14px;
			color: #6c757d;
			font-weight: 600;
			text-transform: uppercase;
			letter-spacing: 0.5px;
			margin-bottom: 10px;
		}

		.card-number {
			font-size: 32px;
			font-weight: 700;
			color: var(--dark);
			line-height: 1;
			margin-bottom: 15px;
		}

		.card-link {
			color: var(--primary);
			text-decoration: none;
			font-weight: 600;
			font-size: 14px;
			display: inline-flex;
			align-items: center;
		}

		.card-link:hover {
			color: var(--secondary);
		}

		.card-link i {
			margin-left: 5px;
			font-size: 12px;
			transition: transform 0.3s;
		}

		.card-link:hover i {
			transform: translateX(3px);
		}

		.card-icon {
			width: 60px;
			height: 60px;
			border-radius: 10px;
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 24px;
			margin-bottom: 15px;
		}

		/* Card Color Variants */
		.card-images {
			border-left: 4px solid #4361ee;
		}

		.card-images .card-icon {
			background: rgba(67, 97, 238, 0.1);
			color: #4361ee;
		}

		.card-skills {
			border-left: 4px solid #4cc9f0;
		}

		.card-skills .card-icon {
			background: rgba(76, 201, 240, 0.1);
			color: #4cc9f0;
		}

		.card-social {
			border-left: 4px solid #7209b7;
		}

		.card-social .card-icon {
			background: rgba(114, 9, 183, 0.1);
			color: #7209b7;
		}

		.card-specifications {
			border-left: 4px solid #f72585;
		}

		.card-specifications .card-icon {
			background: rgba(247, 37, 133, 0.1);
			color: #f72585;
		}

		/* Welcome Card */
		.welcome-card {
			background: linear-gradient(135deg, #4361ee, #3a0ca3);
			color: white;
			border-radius: 15px;
			padding: 30px;
			margin-bottom: 30px;
			box-shadow: 0 10px 30px rgba(67, 97, 238, 0.3);
		}

		.welcome-card h1 {
			font-weight: 700;
			margin-bottom: 10px;
			font-size: 2rem;
		}

		.welcome-card p {
			opacity: 0.9;
			margin-bottom: 20px;
		}

		.user-avatar {
			width: 80px;
			height: 80px;
			background: white;
			color: var(--primary);
			border-radius: 50%;
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 32px;
			font-weight: 700;
			margin: 0 auto;
		}

		/* Responsive */
		@media (max-width: 768px) {
			.sidebar {
				margin-left: -250px;
			}

			.main-content {
				margin-left: 0;
			}

			.sidebar.active {
				margin-left: 0;
			}

			.card-custom {
				padding: 20px;
			}

			.card-number {
				font-size: 28px;
			}
		}

		/* Toggle Button */
		.sidebar-toggle {
			display: none;
			background: var(--primary);
			color: white;
			border: none;
			border-radius: 5px;
			padding: 8px 12px;
			font-size: 20px;
			cursor: pointer;
		}

		@media (max-width: 768px) {
			.sidebar-toggle {
				display: block;
			}
		}
	</style>
</head>

<body>
	<div class="wrapper">
		 <nav class="sidebar">
            <div class="sidebar-brand">
                <h3><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h3>
            </div>

            <div class="sidebar-menu">
                <ul>
                    <li>
                        <a href="<?php echo base_url('dashboard'); ?>">
                            <i class="fas fa-home"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('user/auditions'); ?>" class="active">
                            <i class="fas fa-microphone-alt"></i>
                            <span>Available Auditions</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('user/Apply'); ?>">
                            <i class="fas fa-file-alt"></i>
                            <span>My Applications</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('user/profile'); ?>">
                            <i class="fas fa-user"></i>
                            <span>My Profile</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('user/settings'); ?>">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('user/logout'); ?>" class="text-danger">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

		<!-- Main Content -->
		<div class="main-content">
			<!-- Top Navbar -->
			<div class="navbar-top">
				<button class="sidebar-toggle" onclick="toggleSidebar()">
					<i class="fas fa-bars"></i>
				</button>

				<div class="search-box position-relative">
					<input type="text" class="form-control" placeholder="Search...">
					<i class="fas fa-search"></i>
				</div>

				<div class="dropdown">
					<a class="dropdown-toggle d-flex align-items-center text-decoration-none" href="#" role="button"
						data-bs-toggle="dropdown">
						<div class="user-avatar">
							<?php echo strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1)); ?>
						</div>
						<div>
							<strong><?php echo $user->first_name; ?></strong>
							<small class="text-muted d-block"><?php echo $user->email; ?></small>
						</div>
						<i class="fas fa-chevron-down ms-2"></i>
					</a>
					<ul class="dropdown-menu">
						<li><a class="dropdown-item" href="<?php echo base_url('user/profile'); ?>"><i
									class="fas fa-user me-2"></i>Profile</a></li>
						<li><a class="dropdown-item" href="<?php echo base_url('user/settings'); ?>"><i
									class="fas fa-cog me-2"></i>Settings</a></li>
						<li>
							<hr class="dropdown-divider">
						</li>
						<li><a class="dropdown-item text-danger" href="<?php echo base_url('user/logout'); ?>"><i
									class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
					</ul>
				</div>
			</div>

			<!-- Alert Section -->
			<div class="alert-section">
				<?php if (!$has_package): ?>
					<div class="alert-info-custom">
						<p class="mb-0">You haven't bought any package yet. <strong>To publish your profile</strong> please
							buy a package from <a href="<?php echo base_url('user/package'); ?>">here</a>.</p>
					</div>
				<?php endif; ?>
			</div>

			<!-- Welcome Card -->
			<div class="welcome-card">
				<div class="row align-items-center">
					<div class="col-md-8">
						<h1>Welcome back, <?php echo $user->first_name; ?>! 👋</h1>
						<p>Here's what's happening with your account today.</p>
						<div class="d-flex align-items-center">
							<div class="badge bg-white text-primary px-3 py-2 me-3">
								<i class="fas fa-check-circle me-2"></i>Session Active
							</div>
							<small>Last login: <?php echo date('F j, Y, g:i a'); ?></small>
						</div>
					</div>
					<div class="col-md-4 text-center">
						<div class="user-avatar">
							<?php echo strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1)); ?>
						</div>
						<h5 class="mt-3"><?php echo $user->first_name . ' ' . $user->last_name; ?></h5>
					</div>
				</div>
			</div>

			<!-- Stats Cards -->
			<div class="row">
				<div class="col-md-3">
					<div class="card-custom card-images">
						<div class="card-icon">
							<i class="fas fa-images"></i>
						</div>
						<div class="card-title">Total Images!</div>
						<div class="card-number"><?php echo $total_images; ?></div>
						<a href="<?php echo base_url('user/gallery'); ?>" class="card-link">
							View All <i class="fas fa-arrow-right"></i>
						</a>
					</div>
				</div>

				<div class="col-md-3">
					<div class="card-custom card-skills">
						<div class="card-icon">
							<i class="fas fa-code"></i>
						</div>
						<div class="card-title">Total Skills!</div>
						<div class="card-number"><?php echo $total_skills; ?></div>
						<a href="<?php echo base_url('user/skills'); ?>" class="card-link">
							View All <i class="fas fa-arrow-right"></i>
						</a>
					</div>
				</div>

				<div class="col-md-3">
					<div class="card-custom card-social">
						<div class="card-icon">
							<i class="fas fa-link"></i>
						</div>
						<div class="card-title">Total Social Links!</div>
						<div class="card-number"><?php echo $total_social_links; ?></div>
						<a href="<?php echo base_url('user/social'); ?>" class="card-link">
							View All <i class="fas fa-arrow-right"></i>
						</a>
					</div>
				</div>

				<div class="col-md-3">
					<div class="card-custom card-specifications">
						<div class="card-icon">
							<i class="fas fa-table"></i>
						</div>
						<div class="card-title">Total Specifications!</div>
						<div class="card-number"><?php echo $total_specifications; ?></div>
						<a href="<?php echo base_url('user/informations'); ?>" class="card-link">
							View All <i class="fas fa-arrow-right"></i>
						</a>
					</div>
				</div>
			</div>

			<!-- Quick Actions -->
			<div class="row mt-4">
				<div class="col-md-12">
					<div class="card-custom">
						<h4 class="mb-4"><i class="fas fa-bolt text-warning me-2"></i>Quick Actions</h4>
						<div class="row">
							<div class="col-md-3 col-sm-6 mb-3">
								<a href="<?php echo base_url('user/gallery/add'); ?>" class="btn btn-primary w-100">
									<i class="fas fa-plus me-2"></i>Add Image
								</a>
							</div>
							<div class="col-md-3 col-sm-6 mb-3">
								<a href="<?php echo base_url('user/profile/edit'); ?>" class="btn btn-success w-100">
									<i class="fas fa-edit me-2"></i>Edit Profile
								</a>
							</div>
							<div class="col-md-3 col-sm-6 mb-3">
								<a href="<?php echo base_url('user/skills/add'); ?>" class="btn btn-info w-100">
									<i class="fas fa-code me-2"></i>Add Skill
								</a>
							</div>
							<div class="col-md-3 col-sm-6 mb-3">
								<a href="<?php echo base_url('user/social/add'); ?>" class="btn btn-warning w-100">
									<i class="fas fa-share-alt me-2"></i>Share Profile
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Bootstrap JS -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

	<script>
		// Toggle sidebar on mobile
		function toggleSidebar() {
			const sidebar = document.querySelector('.sidebar');
			sidebar.classList.toggle('active');
		}

		// Animate number counters
		document.addEventListener('DOMContentLoaded', function () {
			// Animate card numbers
			const numberElements = document.querySelectorAll('.card-number');
			numberElements.forEach(element => {
				const finalValue = parseInt(element.textContent);
				let currentValue = 0;
				const increment = finalValue / 50;
				const timer = setInterval(() => {
					currentValue += increment;
					if (currentValue >= finalValue) {
						element.textContent = finalValue;
						clearInterval(timer);
					} else {
						element.textContent = Math.floor(currentValue);
					}
				}, 30);
			});

			// Add active class to current page link
			const currentPath = window.location.pathname;
			const sidebarLinks = document.querySelectorAll('.sidebar-menu a');
			sidebarLinks.forEach(link => {
				if (link.getAttribute('href') === currentPath) {
					link.classList.add('active');
				} else {
					link.classList.remove('active');
				}
			});
		});

		// Check session status
		function checkSession() {
			fetch('<?php echo base_url("user/check_session"); ?>', {
				credentials: 'include'
			})
				.then(response => response.json())
				.then(data => {
					console.log('Session status:', data);
				})
				.catch(error => {
					console.error('Session check failed:', error);
				});
		}

		// Auto-check session
		setTimeout(checkSession, 1000);
	</script>
</body>

</html>
