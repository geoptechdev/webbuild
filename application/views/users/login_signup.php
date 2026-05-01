<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo isset($title) ? $title : 'Login / Register'; ?></title>

	<!-- Bootstrap CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<style>
		:root {
			--primary: #4361ee;
			--secondary: #3a0ca3;
			--success: #4cc9f0;
			--light: #f8f9fa;
			--dark: #212529;
			--gray: #6c757d;
		}

		body {
			background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
			min-height: 100vh;
			display: flex;
			align-items: center;
			font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
		}

		.auth-container {
			width: 100%;
			max-width: 1000px;
			margin: 0 auto;
		}

		.auth-card {
			background: white;
			border-radius: 15px;
			box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
			overflow: hidden;
		}

		.auth-left {
			background: linear-gradient(135deg, var(--primary), var(--secondary));
			color: white;
			padding: 50px;
			display: flex;
			flex-direction: column;
			justify-content: center;
		}

		.auth-left h2 {
			font-weight: 700;
			margin-bottom: 20px;
		}

		.auth-left p {
			opacity: 0.9;
			margin-bottom: 30px;
		}

		.auth-right {
			padding: 50px;
		}

		.form-control {
			border: 2px solid #e9ecef;
			padding: 12px 15px;
			border-radius: 8px;
			transition: all 0.3s;
		}

		.form-control:focus {
			border-color: var(--primary);
			box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
		}

		.input-group-text {
			background: white;
			border: 2px solid #e9ecef;
			border-right: none;
			padding: 12px 15px;
		}

		.input-group .form-control {
			border-left: none;
		}

		.btn-primary {
			background: var(--primary);
			border: none;
			padding: 12px;
			font-weight: 600;
			border-radius: 8px;
			transition: all 0.3s;
		}

		.btn-primary:hover {
			background: var(--secondary);
			transform: translateY(-2px);
			box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
		}

		.nav-tabs {
			border: none;
			margin-bottom: 30px;
		}

		.nav-tabs .nav-link {
			border: none;
			color: var(--gray);
			font-weight: 600;
			padding: 10px 20px;
			margin-right: 10px;
			border-radius: 8px;
		}

		.nav-tabs .nav-link.active {
			background: var(--primary);
			color: white;
		}

		.captcha-box {
			background: #f8f9fa;
			border-radius: 8px;
			padding: 15px;
			display: flex;
			align-items: center;
			gap: 15px;
			margin-bottom: 20px;
		}

		.captcha-text {
			flex: 1;
			background: white;
			padding: 10px;
			border-radius: 5px;
			font-family: 'Courier New', monospace;
			font-size: 24px;
			font-weight: bold;
			letter-spacing: 5px;
			text-align: center;
			color: var(--primary);
			border: 1px solid #dee2e6;
		}

		.refresh-btn {
			width: 40px;
			height: 40px;
			border-radius: 50%;
			border: none;
			background: var(--primary);
			color: white;
			display: flex;
			align-items: center;
			justify-content: center;
			cursor: pointer;
			transition: all 0.3s;
		}

		.refresh-btn:hover {
			background: var(--secondary);
			transform: rotate(180deg);
		}

		.alert {
			border-radius: 8px;
			border: none;
		}

		.form-label {
			font-weight: 600;
			margin-bottom: 8px;
			color: var(--dark);
		}

		.password-toggle {
			position: absolute;
			right: 15px;
			top: 50%;
			transform: translateY(-50%);
			background: none;
			border: none;
			color: var(--gray);
			cursor: pointer;
			z-index: 10;
		}

		@media (max-width: 768px) {

			.auth-left,
			.auth-right {
				padding: 30px;
			}

			.auth-left {
				padding: 40px 30px;
				text-align: center;
			}
		}
	</style>
</head>

<body>
	<div class="container auth-container">
		<div class="auth-card">
			<div class="row g-0">
				<!-- Left Side (Info) -->
				<div class="col-lg-5 auth-left">
					<div>
						<h2>Welcome Back</h2>
						<p>Sign in to access your dashboard and manage your account.</p>
						<ul class="list-unstyled">
							<li class="mb-2">✓ Secure & encrypted login</li>
							<li class="mb-2">✓ Access from any device</li>
							<li class="mb-2">✓ 24/7 Customer support</li>
						</ul>
					</div>
				</div>

				<!-- Right Side (Forms) -->
				<div class="col-lg-7 auth-right">
					<!-- Messages -->
					<?php if (isset($success) && !empty($success)): ?>
						<div class="alert alert-success alert-dismissible fade show" role="alert">
							<?php echo $success; ?>
							<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
						</div>
					<?php endif; ?>

					<?php if (isset($error) && !empty($error)): ?>
						<div class="alert alert-danger alert-dismissible fade show" role="alert">
							<?php echo $error; ?>
							<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
						</div>
					<?php endif; ?>

					<?php if (isset($errors) && !empty($errors)): ?>
						<div class="alert alert-danger alert-dismissible fade show" role="alert">
							<?php echo $errors; ?>
							<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
						</div>
					<?php endif; ?>

					<!-- Tab Navigation -->
					<ul class="nav nav-tabs" id="authTab" role="tablist">
						<li class="nav-item" role="presentation">
							<button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login"
								type="button">
								Login
							</button>
						</li>
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register"
								type="button">
								Register
							</button>
						</li>

						<li class="nav-item" role="presentation">
							<a class="nav-link" href="admin_login/index">
								Admin Login
							</a>
						</li>

					</ul>

					<!-- Tab Content -->
					<!-- Tab Content -->
					<div class="tab-content mt-4" id="authTabContent">
						<!-- Login Form -->
						<div class="tab-pane fade show active" id="login" role="tabpanel">
							<form id="loginForm" action="<?php echo base_url('user/login'); ?>" method="POST">
								<div class="mb-3">
									<label class="form-label">Email Address</label>
									<div class="input-group">
										<span class="input-group-text">
											<i class="fas fa-envelope"></i>
										</span>
										<input type="email" name="email" class="form-control"
											placeholder="Enter your email" required>
									</div>
								</div>

								<div class="mb-3">
									<label class="form-label">Password</label>
									<div class="input-group">
										<span class="input-group-text">
											<i class="fas fa-lock"></i>
										</span>
										<input type="password" name="password" class="form-control"
											placeholder="Enter your password" required>
										<button type="button" class="password-toggle" onclick="togglePassword(this)">
											<i class="fas fa-eye"></i>
										</button>
									</div>
									<div class="form-check mt-2">
										<input class="form-check-input" type="checkbox" name="remember" id="remember">
										<label class="form-check-label" for="remember">Remember me</label>
									</div>
								</div>

								<div class="d-grid mb-3">
									<button type="submit" class="btn btn-primary btn-lg">Sign In</button>
								</div>

								<div class="text-center">
									<a href="<?php echo base_url('user/forgot-password'); ?>"
										class="text-decoration-none">
										Forgot password?
									</a>
								</div>
							</form>
						</div>

						<!-- Register Form -->
						<div class="tab-pane fade" id="register" role="tabpanel">
							<form id="registerForm" action="<?php echo base_url('user/register'); ?>" method="POST">
								<div class="row mb-3">
									<div class="col-md-6">
										<label class="form-label">First Name</label>
										<div class="input-group">
											<span class="input-group-text">
												<i class="fas fa-user"></i>
											</span>
											<input type="text" name="first_name" class="form-control"
												placeholder="First name" required>
										</div>
									</div>
									<div class="col-md-6">
										<label class="form-label">Last Name</label>
										<div class="input-group">
											<span class="input-group-text">
												<i class="fas fa-user"></i>
											</span>
											<input type="text" name="last_name" class="form-control"
												placeholder="Last name" required>
										</div>
									</div>
								</div>

								<div class="mb-3">
									<label class="form-label">Email Address</label>
									<div class="input-group">
										<span class="input-group-text">
											<i class="fas fa-envelope"></i>
										</span>
										<input type="email" name="email" class="form-control"
											placeholder="Enter your email" required>
									</div>
								</div>

								<div class="mb-3">
									<label class="form-label">Password</label>
									<div class="input-group">
										<span class="input-group-text">
											<i class="fas fa-lock"></i>
										</span>
										<input type="password" name="password" class="form-control"
											placeholder="Create password" required>
										<button type="button" class="password-toggle" onclick="togglePassword(this)">
											<i class="fas fa-eye"></i>
										</button>
									</div>
									<small class="text-muted">Minimum 6 characters</small>
								</div>

								<div class="mb-3">
									<label class="form-label">Confirm Password</label>
									<div class="input-group">
										<span class="input-group-text">
											<i class="fas fa-lock"></i>
										</span>
										<input type="password" name="confirm_password" class="form-control"
											placeholder="Confirm password" required>
										<button type="button" class="password-toggle" onclick="togglePassword(this)">
											<i class="fas fa-eye"></i>
										</button>
									</div>
								</div>

								<div class="mb-3">
									<label class="form-label">Captcha Code</label>
									<div class="captcha-box">
										<div class="captcha-text" id="captchaDisplay">
											<?php echo isset($captcha_code) ? $captcha_code : 'ABCD12'; ?>
										</div>
										<button type="button" class="refresh-btn" id="refreshCaptcha">
											<i class="fas fa-redo"></i>
										</button>
									</div>
									<input type="text" name="captcha" class="form-control"
										placeholder="Enter the code above" required>
								</div>

								<div class="d-grid">
									<button type="submit" class="btn btn-primary btn-lg">Create Account</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Font Awesome -->
	<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
	<!-- Bootstrap JS -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

	<!-- <script>
	// Toggle password visibility
	function togglePassword(btn) {
		const input = btn.closest('.input-group').querySelector('input');
		const icon = btn.querySelector('i');
		
		if (input.type === 'password') {
			input.type = 'text';
			icon.classList.remove('fa-eye');
			icon.classList.add('fa-eye-slash');
		} else {
			input.type = 'password';
			icon.classList.remove('fa-eye-slash');
			icon.classList.add('fa-eye');
		}
	}
	
	// Refresh captcha
	document.getElementById('refreshCaptcha')?.addEventListener('click', function() {
		fetch('<?php echo base_url("user/refresh_captcha"); ?>')
			.then(response => response.json())
			.then(data => {
				document.getElementById('captchaDisplay').textContent = data.captcha;
			})
			.catch(error => {
				console.error('Error refreshing captcha:', error);
			});
	});
	
	// Initialize when DOM is loaded
	document.addEventListener('DOMContentLoaded', function() {
		// Switch tabs based on URL hash
		const hash = window.location.hash;
		if (hash === '#register') {
			const registerTab = new bootstrap.Tab(document.getElementById('register-tab'));
			registerTab.show();
		}
		
		// Prevent default form submission
		const loginForm = document.getElementById('loginForm');
		const registerForm = document.getElementById('registerForm');
		
		if (loginForm) {
			loginForm.addEventListener('submit', handleLoginSubmit);
		}
		
		if (registerForm) {
			registerForm.addEventListener('submit', handleRegisterSubmit);
		}
	});
	
	// Handle login form submission
	function handleLoginSubmit(e) {
		e.preventDefault();
		const form = e.target;
		const submitBtn = form.querySelector('button[type="submit"]');
		const originalText = submitBtn.innerHTML;
		
		// Show loading state
		submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Signing in...';
		submitBtn.disabled = true;
		
		// Get form data
		const formData = new FormData(form);
		
		// Send AJAX request
		fetch('<?php echo base_url("user/login"); ?>', {
			method: 'POST',
			body: formData,
			headers: {
				'X-Requested-With': 'XMLHttpRequest'
			}
		})
		.then(response => response.json())
		.then(data => {
			// Reset button
			submitBtn.innerHTML = originalText;
			submitBtn.disabled = false;
			
			if (data.status) {
				// Success - show message and redirect
				showAlert(data.message, 'success');
				setTimeout(() => {
					window.location.href = data.redirect || '<?php echo base_url("user/dashboard"); ?>';
				}, 1500);
			} else {
				// Error - show message
				showAlert(data.message, 'danger');
			}
		})
		.catch(error => {
			// Reset button
			submitBtn.innerHTML = originalText;
			submitBtn.disabled = false;
			
			console.error('Login error:', error);
			showAlert('An error occurred. Please try again.', 'danger');
		});
	}
	
	// Handle register form submission
	function handleRegisterSubmit(e) {
		e.preventDefault();
		const form = e.target;
		
		// Check password match
		const password = form.querySelector('input[name="password"]').value;
		const confirmPassword = form.querySelector('input[name="confirm_password"]').value;
		
		if (password !== confirmPassword) {
			showAlert('Passwords do not match!', 'danger');
			return;
		}
		
		const submitBtn = form.querySelector('button[type="submit"]');
		const originalText = submitBtn.innerHTML;
		
		// Show loading state
		submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Creating account...';
		submitBtn.disabled = true;
		
		// Get form data
		const formData = new FormData(form);
		
		// Send AJAX request
		fetch('<?php echo base_url("user/register"); ?>', {
			method: 'POST',
			body: formData,
			headers: {
				'X-Requested-With': 'XMLHttpRequest'
			}
		})
		.then(response => response.json())
		.then(data => {
			// Reset button
			submitBtn.innerHTML = originalText;
			submitBtn.disabled = false;
			
			if (data.status) {
				// Success - show message and redirect
				showAlert(data.message, 'success');
				
				// Switch to login tab after 2 seconds
				setTimeout(() => {
					const loginTab = new bootstrap.Tab(document.getElementById('login-tab'));
					loginTab.show();
					
					// If redirect is provided
					if (data.redirect) {
						setTimeout(() => {
							window.location.href = data.redirect;
						}, 2000);
					}
				}, 1500);
			} else {
				// Error - show message
				showAlert(data.message, 'danger');
				
				// Refresh captcha on error
				document.getElementById('refreshCaptcha')?.click();
			}
		})
		.catch(error => {
			// Reset button
			submitBtn.innerHTML = originalText;
			submitBtn.disabled = false;
			
			console.error('Registration error:', error);
			showAlert('An error occurred. Please try again.', 'danger');
		});
	}
	
	// Show alert message
	function showAlert(message, type) {
		// Remove existing alerts
		const existingAlerts = document.querySelectorAll('.alert-dismissible:not(.alert-success):not(.alert-danger):not(.alert-info)');
		existingAlerts.forEach(alert => alert.remove());
		
		// Create alert element
		const alertDiv = document.createElement('div');
		alertDiv.className = `alert alert-${type} alert-dismissible fade show mt-3`;
		alertDiv.role = 'alert';
		alertDiv.innerHTML = `
			${message}
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		`;
		
		// Insert after tab content
		const tabContent = document.getElementById('authTabContent');
		if (tabContent) {
			tabContent.parentNode.insertBefore(alertDiv, tabContent);
		} else {
			// Fallback to auth-right
			const authRight = document.querySelector('.auth-right');
			if (authRight) {
				authRight.insertBefore(alertDiv, authRight.firstChild);
			}
		}
		
		// Auto remove after 5 seconds
		setTimeout(() => {
			if (alertDiv.parentNode) {
				const bsAlert = new bootstrap.Alert(alertDiv);
				bsAlert.close();
			}
		}, 5000);
	}
</script> -->
	<script>
		// Toggle password visibility
		function togglePassword(btn) {
			const input = btn.closest('.input-group').querySelector('input');
			const icon = btn.querySelector('i');

			if (input.type === 'password') {
				input.type = 'text';
				icon.classList.remove('fa-eye');
				icon.classList.add('fa-eye-slash');
			} else {
				input.type = 'password';
				icon.classList.remove('fa-eye-slash');
				icon.classList.add('fa-eye');
			}
		}

		// Refresh captcha
		document.getElementById('refreshCaptcha')?.addEventListener('click', function () {
			console.log('Refreshing captcha...');
			fetch('<?php echo base_url("user/refresh_captcha"); ?>')
				.then(response => response.json())
				.then(data => {
					console.log('Captcha response:', data);
					document.getElementById('captchaDisplay').textContent = data.captcha;
				})
				.catch(error => {
					console.error('Error refreshing captcha:', error);
				});
		});

		// Initialize when DOM is loaded
		document.addEventListener('DOMContentLoaded', function () {
			console.log('=== PAGE LOADED ===');

			// Switch tabs based on URL hash
			const hash = window.location.hash;
			console.log('URL hash:', hash);
			if (hash === '#register') {
				const registerTab = new bootstrap.Tab(document.getElementById('register-tab'));
				registerTab.show();
				console.log('Switched to register tab');
			}

			// Get forms
			const loginForm = document.querySelector('#loginForm');
			const registerForm = document.querySelector('#registerForm');

			console.log('Login form:', loginForm);
			console.log('Register form:', registerForm);

			if (loginForm) {
				console.log('Attaching login form handler');
				loginForm.addEventListener('submit', function (e) {
					console.log('Login form submit triggered');
					e.preventDefault();
					handleLoginSubmit(e);
				});
			}

			if (registerForm) {
				console.log('Attaching register form handler');
				registerForm.addEventListener('submit', function (e) {
					console.log('Register form submit triggered');
					e.preventDefault();

					// Check password match
					const password = registerForm.querySelector('input[name="password"]').value;
					const confirmPassword = registerForm.querySelector('input[name="confirm_password"]').value;

					console.log('Password:', password);
					console.log('Confirm password:', confirmPassword);

					if (password !== confirmPassword) {
						alert('Passwords do not match!');
						return;
					}

					handleRegisterSubmit(e);
				});
			}

			// Test AJAX call
			console.log('Base URL:', '<?php echo base_url(); ?>');
			console.log('Login URL:', '<?php echo base_url("user/login"); ?>');
			console.log('Dashboard URL:', '<?php echo base_url("user/dashboard"); ?>');
		});

		// Handle login form submission
		function handleLoginSubmit(e) {
			console.log('=== LOGIN FORM SUBMIT ===');
			const form = e.target;
			const submitBtn = form.querySelector('button[type="submit"]');
			const originalText = submitBtn.innerHTML;

			// Show loading state
			submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Signing in...';
			submitBtn.disabled = true;

			// Get form data
			const formData = new FormData(form);
			console.log('Form data:', Object.fromEntries(formData));

			// Send AJAX request
			console.log('Sending AJAX request to:', '<?php echo base_url("user/login"); ?>');

			fetch('<?php echo base_url("user/login"); ?>', {
				method: 'POST',
				body: formData,
				headers: {
					'X-Requested-With': 'XMLHttpRequest'
				}
			})
				.then(response => {
					console.log('Response received, status:', response.status);
					console.log('Response headers:', response.headers);
					return response.json();
				})
				.then(data => {
					console.log('=== LOGIN RESPONSE ===');
					console.log('Full response:', data);
					console.log('Status:', data.status);
					console.log('Message:', data.message);
					console.log('Redirect URL:', data.redirect);

					// Reset button
					submitBtn.innerHTML = originalText;
					submitBtn.disabled = false;

					if (data.status === true || data.status === 'true') {
						// Success - show message and redirect
						console.log('Login successful! Redirecting to:', data.redirect);

						// Show alert
						const alertDiv = document.createElement('div');
						alertDiv.className = 'alert alert-success alert-dismissible fade show mt-3';
						alertDiv.innerHTML = `
					${data.message}
					<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
				`;

						const tabContent = document.getElementById('authTabContent');
						if (tabContent) {
							tabContent.parentNode.insertBefore(alertDiv, tabContent);
						}

						// Redirect after 1 second
						setTimeout(() => {
							console.log('Executing redirect to:', data.redirect);
							window.location.href = data.redirect;
						}, 1000);

					} else {
						// Error - show message
						console.log('Login failed:', data.message);
						alert('Error: ' + data.message);
					}
				})
				.catch(error => {
					console.error('=== LOGIN ERROR ===');
					console.error('Full error:', error);

					// Reset button
					submitBtn.innerHTML = originalText;
					submitBtn.disabled = false;

					alert('Network error. Please check console for details.');
				});
		}

		// Handle register form submission
		function handleRegisterSubmit(e) {
			console.log('=== REGISTER FORM SUBMIT ===');
			const form = e.target;
			const submitBtn = form.querySelector('button[type="submit"]');
			const originalText = submitBtn.innerHTML;

			// Show loading state
			submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Creating account...';
			submitBtn.disabled = true;

			// Get form data
			const formData = new FormData(form);

			// Send AJAX request
			fetch('<?php echo base_url("user/register"); ?>', {
				method: 'POST',
				body: formData,
				headers: {
					'X-Requested-With': 'XMLHttpRequest'
				}
			})
				.then(response => response.json())
				.then(data => {
					console.log('Register response:', data);

					// Reset button
					submitBtn.innerHTML = originalText;
					submitBtn.disabled = false;

					if (data.status) {
						// Success - show message and redirect
						alert(data.message);
						setTimeout(() => {
							const loginTab = new bootstrap.Tab(document.getElementById('login-tab'));
							loginTab.show();

							if (data.redirect) {
								setTimeout(() => {
									window.location.href = data.redirect;
								}, 2000);
							}
						}, 1500);
					} else {
						// Error - show message
						alert('Error: ' + data.message);
						document.getElementById('refreshCaptcha')?.click();
					}
				})
				.catch(error => {
					// Reset button
					submitBtn.innerHTML = originalText;
					submitBtn.disabled = false;

					console.error('Registration error:', error);
					alert('An error occurred. Please try again.');
				});
		}
	</script>



</body>

</html>
