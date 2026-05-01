<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $title; ?> - Music Audition System</title>

	<!-- Bootstrap 5 CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

	<!-- Font Awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

	<!-- Google Fonts -->
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
		rel="stylesheet">

	<style>
		* {
			margin: 0;
			padding: 0;
			box-sizing: border-box;
		}

		body {
			font-family: 'Poppins', sans-serif;
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 20px;
		}

		.login-container {
			width: 100%;
			max-width: 420px;
		}

		.login-card {
			background: rgba(255, 255, 255, 0.98);
			border-radius: 15px;
			box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
			padding: 40px;
			position: relative;
			overflow: hidden;
			border: 1px solid rgba(255, 255, 255, 0.3);
		}

		.login-card::before {
			content: '';
			position: absolute;
			top: 0;
			left: 0;
			width: 100%;
			height: 4px;
			background: linear-gradient(90deg, #667eea, #764ba2);
		}

		.logo-section {
			text-align: center;
			margin-bottom: 30px;
		}

		.logo-icon {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			width: 60px;
			height: 60px;
			background: linear-gradient(135deg, #667eea, #764ba2);
			border-radius: 12px;
			margin-bottom: 15px;
			box-shadow: 0 8px 16px rgba(102, 126, 234, 0.3);
		}

		.logo-icon i {
			font-size: 26px;
			color: white;
		}

		.logo-section h1 {
			font-size: 24px;
			font-weight: 700;
			color: #333;
			margin-bottom: 5px;
		}

		.logo-section p {
			color: #666;
			font-size: 14px;
			opacity: 0.8;
		}

		.alert-container {
			margin-bottom: 25px;
		}

		.alert {
			border-radius: 10px;
			border: none;
			padding: 12px 15px;
			font-size: 14px;
			margin-bottom: 10px;
		}

		.alert-danger {
			background: linear-gradient(135deg, #ff6b6b, #ee5a52);
			color: white;
		}

		.alert-success {
			background: linear-gradient(135deg, #4cd964, #5ac8fa);
			color: white;
		}

		.form-group {
			margin-bottom: 20px;
		}

		.form-label {
			display: block;
			margin-bottom: 8px;
			font-weight: 500;
			color: #555;
			font-size: 14px;
		}

		.input-group {
			position: relative;
		}

		.form-control {
			width: 100%;
			padding: 12px 45px 12px 15px;
			border: 2px solid #e1e5e9;
			border-radius: 10px;
			font-size: 15px;
			font-family: 'Poppins', sans-serif;
			background: #f8f9fa;
			transition: all 0.3s ease;
			color: #333;
		}

		.form-control:focus {
			border-color: #667eea;
			box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
			outline: none;
			background: white;
		}

		.input-icon {
			position: absolute;
			right: 15px;
			top: 50%;
			transform: translateY(-50%);
			color: #999;
			font-size: 16px;
			pointer-events: none;
		}

		.options-row {
			display: flex;
			justify-content: space-between;
			align-items: center;
			margin-bottom: 25px;
			font-size: 14px;
		}

		.remember-me {
			display: flex;
			align-items: center;
			gap: 8px;
			color: #666;
		}

		.form-check-input {
			width: 16px;
			height: 16px;
			border-radius: 4px;
			border: 2px solid #ddd;
			cursor: pointer;
		}

		.form-check-input:checked {
			background-color: #667eea;
			border-color: #667eea;
		}

		.forgot-link {
			color: #667eea;
			text-decoration: none;
			font-weight: 500;
			transition: all 0.3s;
		}

		.forgot-link:hover {
			color: #764ba2;
			text-decoration: underline;
		}

		.login-btn {
			width: 100%;
			padding: 14px;
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			color: white;
			border: none;
			border-radius: 10px;
			font-size: 16px;
			font-weight: 600;
			cursor: pointer;
			transition: all 0.3s ease;
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 10px;
		}

		.login-btn:hover {
			transform: translateY(-2px);
			box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
		}

		.login-btn:disabled {
			opacity: 0.7;
			cursor: not-allowed;
			transform: none !important;
			box-shadow: none !important;
		}

		.login-btn i {
			font-size: 16px;
		}

		.footer-text {
			text-align: center;
			margin-top: 25px;
			padding-top: 20px;
			border-top: 1px solid #eee;
			color: #888;
			font-size: 13px;
		}

		.footer-text a {
			color: #667eea;
			text-decoration: none;
			font-weight: 500;
		}

		@media (max-width: 480px) {
			.login-card {
				padding: 30px 20px;
			}

			.logo-section h1 {
				font-size: 22px;
			}
		}
	</style>
</head>

<body>
	<div class="login-container">
		<div class="login-card">
			<!-- Logo Section -->
			<div class="logo-section">
				<div class="logo-icon">
					<i class="fas fa-lock"></i>
				</div>
				<h1>Admin Login</h1>
				<p>Music Audition System Control Panel</p>
			</div>

			<!-- Alert Messages -->
			<div class="alert-container">
				<?php if ($this->session->flashdata('error')): ?>
					<div class="alert alert-danger alert-dismissible fade show" role="alert">
						<i class="fas fa-exclamation-circle me-2"></i>
						<?php echo $this->session->flashdata('error'); ?>
						<button type="button" class="btn-close" onclick="this.parentElement.style.display='none'"></button>
					</div>
				<?php endif; ?>

				<?php if ($this->session->flashdata('success')): ?>
					<div class="alert alert-success alert-dismissible fade show" role="alert">
						<i class="fas fa-check-circle me-2"></i>
						<?php echo $this->session->flashdata('success'); ?>
						<button type="button" class="btn-close" onclick="this.parentElement.style.display='none'"></button>
					</div>
				<?php endif; ?>
			</div>

			<!-- Login Form -->
			<form id="loginForm" action="<?php echo base_url('admin/login_submit'); ?>" method="POST">
				<!-- Email Field -->
				<div class="form-group">
					<label class="form-label">Email Address</label>
					<div class="input-group">
						<input type="email" name="email" class="form-control" placeholder="Enter your email" required
							autofocus>
						<span class="input-icon">
							<i class="fas fa-envelope"></i>
						</span>
					</div>
				</div>

				<!-- Password Field -->
				<div class="form-group">
					<label class="form-label">Password</label>
					<div class="input-group">
						<input type="password" name="password" class="form-control" placeholder="Enter your password"
							required>
						<span class="input-icon">
							<i class="fas fa-key"></i>
						</span>
					</div>
				</div>

				<!-- Options -->
				<div class="options-row">
					<div class="remember-me">
						<input type="checkbox" id="remember" name="remember" class="form-check-input">
						<label for="remember" class="form-check-label">
							Remember me
						</label>
					</div>
					<a href="<?php echo base_url('admin/forgot'); ?>" class="forgot-link">
						Forgot Password?
					</a>
				</div>

				<!-- Submit Button -->
				<button type="submit" class="login-btn" id="loginBtn">
					<i class="fas fa-sign-in-alt"></i> Sign In
				</button>
			</form>

			<!-- Footer -->
			<div class="footer-text">
				<p>© <?php echo date('Y'); ?> Music Audition System. Admin Portal</p>
			</div>
		</div>
	</div>

	<!-- Bootstrap 5 JS Bundle -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

	<!-- jQuery -->
	<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

	<script>
		$(document).ready(function () {
			// Handle form submission
			$('#loginForm').submit(function (e) {
				e.preventDefault();

				const form = $(this);
				const submitBtn = $('#loginBtn');
				const originalText = submitBtn.html();

				// Show loading state
				submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Authenticating...');
				submitBtn.prop('disabled', true);

				// Submit via AJAX
				$.ajax({
					url: form.attr('action'),
					type: 'POST',
					data: form.serialize(),
					dataType: 'json',

					success: function (response) {

						// Remove existing alerts
						$('.alert').remove();

						// ✅ SUCCESS CASE
		if (response.status === true) {

    $('.alert').remove();

    const successAlert = `
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            ${response.message}
        </div>
    `;

    $('.alert-container').prepend(successAlert);

    submitBtn.html('<i class="fas fa-check"></i> Logged In');
    submitBtn.prop('disabled', true);

    setTimeout(() => {
        window.location.href = "<?= base_url('admin/dashboard') ?>";
    }, 1200);

    return;
}

						// ❌ ERROR CASE
						let errorMessage = response.message || 'Some error occurred';

						const errorAlert = `
			<div class="alert alert-danger alert-dismissible fade show" role="alert">
				<i class="fas fa-exclamation-circle me-2"></i>
				${errorMessage}
				<button type="button" class="btn-close" onclick="this.parentElement.style.display='none'"></button>
			</div>
		`;

						$('.alert-container').prepend(errorAlert);

						submitBtn.html(originalText);
						submitBtn.prop('disabled', false);
					},

					error: function () {

						$('.alert').remove();

						const errorAlert = `
			<div class="alert alert-danger alert-dismissible fade show" role="alert">
				<i class="fas fa-exclamation-circle me-2"></i>
				Network error. Please try again.
				<button type="button" class="btn-close" onclick="this.parentElement.style.display='none'"></button>
			</div>
		`;

						$('.alert-container').prepend(errorAlert);

						submitBtn.html(originalText);
						submitBtn.prop('disabled', false);
					}
				});


			});

			// Auto-hide alerts after 8 seconds
			setTimeout(function () {
				$('.alert').fadeOut('slow');
			}, 8000);

			// Close alert on button click
			$(document).on('click', '.btn-close', function () {
				$(this).closest('.alert').fadeOut('slow');
			});

			// Enter key support
			$(document).keypress(function (e) {
				if (e.which === 13) {
					if (!$('#loginBtn').prop('disabled')) {
						$('#loginForm').submit();
					}
				}
			});
		});
	</script>
</body>

</html>
