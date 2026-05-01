<!doctype html>
<html lang="en" dir="ltr">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title><?php echo $title; ?> - Admin Panel</title>

	<!-- Bootstrap CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

	<!-- Font Awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

	<!-- jQuery -->
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

	<!-- Custom CSS -->
	<style>
		:root {
			--sidebar-width: 250px;
			--sidebar-bg: #1e293b;
			--sidebar-color: #ffffff;
			--sidebar-hover: #334155;
			--header-height: 70px;
		}

		body {
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
			background-color: #f8fafc;
			margin: 0;
			padding: 0;
			overflow-x: hidden;
		}

		/* Sidebar */
		#sidebar {
			position: fixed;
			top: 0;
			left: 0;
			width: var(--sidebar-width);
			height: 100vh;
			background: var(--sidebar-bg);
			color: var(--sidebar-color);
			transition: all 0.3s;
			z-index: 1000;
			overflow-y: auto;
		}

		.sidebar-header {
			padding: 20px;
			background: rgba(0, 0, 0, 0.2);
			border-bottom: 1px solid rgba(255, 255, 255, 0.1);
			position: sticky;
			top: 0;
			z-index: 10;
		}

		.sidebar-header h4 {
			margin: 0;
			font-weight: 600;
		}

		.sidebar-menu {
			padding: 20px 0;
		}

		.nav-item {
			margin: 5px 0;
		}

		.nav-link {
			color: rgba(255, 255, 255, 0.8);
			padding: 12px 20px;
			border-radius: 0;
			transition: all 0.3s;
			font-weight: 500;
		}

		.nav-link:hover,
		.nav-link.active {
			background: var(--sidebar-hover);
			color: white;
			padding-left: 25px;
		}

		.nav-link i {
			width: 20px;
			margin-right: 10px;
		}

		/* Main Content */
		#content {
			margin-left: var(--sidebar-width);
			padding: 20px;
			transition: all 0.3s;
			min-height: 100vh;
		}

		/* Top Bar */
		.top-bar {
			background: white;
			padding: 15px 20px;
			border-radius: 10px;
			box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
			margin-bottom: 20px;
			display: flex;
			justify-content: space-between;
			align-items: center;
		}

		.page-title h4 {
			margin: 0;
			color: #333;
			font-weight: 600;
		}

		.page-title p {
			margin: 0;
			color: #666;
			font-size: 14px;
		}

		.user-info {
			display: flex;
			align-items: center;
			gap: 10px;
		}

		.user-avatar {
			width: 40px;
			height: 40px;
			border-radius: 50%;
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			display: flex;
			align-items: center;
			justify-content: center;
			color: white;
			font-weight: 600;
		}

		/* Stats Cards */
		.stats-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
			gap: 20px;
			margin-bottom: 30px;
		}

		.stat-card {
			background: white;
			border-radius: 12px;
			padding: 20px;
			box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
			transition: transform 0.3s;
		}

		.stat-card:hover {
			transform: translateY(-5px);
		}

		.stat-card .icon {
			width: 60px;
			height: 60px;
			border-radius: 12px;
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 24px;
			color: white;
			margin-bottom: 15px;
		}

		.bg1 .icon {
			background: linear-gradient(135deg, #667eea, #764ba2);
		}

		.bg2 .icon {
			background: linear-gradient(135deg, #f093fb, #f5576c);
		}

		.bg3 .icon {
			background: linear-gradient(135deg, #4facfe, #00f2fe);
		}

		.bg4 .icon {
			background: linear-gradient(135deg, #43e97b, #38f9d7);
		}

		.bg5 .icon {
			background: linear-gradient(135deg, #fa709a, #fee140);
		}

		.bg6 .icon {
			background: linear-gradient(135deg, #30cfd0, #330867);
		}

		.bg7 .icon {
			background: linear-gradient(135deg, #a8edea, #fed6e3);
		}

		.stat-card h5 {
			color: #666;
			font-size: 14px;
			margin: 0 0 5px 0;
		}

		.stat-card .number {
			font-size: 28px;
			font-weight: 700;
			color: #333;
			margin: 0 0 10px 0;
		}

		.stat-card .link {
			color: #667eea;
			text-decoration: none;
			font-size: 14px;
			font-weight: 500;
		}

		.stat-card .link:hover {
			text-decoration: underline;
		}

		/* Tables */
		.table-container {
			background: white;
			border-radius: 12px;
			padding: 20px;
			box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
			overflow-x: auto;
		}

		.table-container h5 {
			margin-bottom: 20px;
			color: #333;
			font-weight: 600;
		}

		.table-container .table {
			margin-bottom: 0;
		}

		.table-container .table thead th {
			border-bottom: 2px solid #dee2e6;
			background-color: #f8f9fa;
			font-weight: 600;
			color: #495057;
		}

		.table-container .table tbody tr:hover {
			background-color: #f8f9fa;
		}

		/* Action Buttons */
		.btn-action {
			padding: 5px 10px;
			margin: 0 2px;
			border-radius: 4px;
			font-size: 12px;
		}

		.btn-view {
			background-color: #28a745;
			color: white;
		}

		.btn-edit {
			background-color: #007bff;
			color: white;
		}

		.btn-delete {
			background-color: #dc3545;
			color: white;
		}

		.btn-status {
			padding: 4px 8px;
			border-radius: 20px;
			font-size: 12px;
			font-weight: 500;
		}

		.status-active {
			background-color: #d4edda;
			color: #155724;
		}

		.status-pending {
			background-color: #fff3cd;
			color: #856404;
		}

		.status-inactive {
			background-color: #f8d7da;
			color: #721c24;
		}

		.status-completed {
			background-color: #cce5ff;
			color: #004085;
		}

		.status-cancelled {
			background-color: #f8f9fa;
			color: #6c757d;
			border: 1px solid #dee2e6;
		}

		/* Forms */
		.form-container {
			background: white;
			border-radius: 12px;
			padding: 30px;
			box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
		}

		.form-container .form-label {
			font-weight: 600;
			color: #333;
		}

		/* Cards Layout */
		.card-grid {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
			gap: 20px;
		}

		.card-item {
			background: white;
			border-radius: 12px;
			padding: 20px;
			box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
		}

		/* Empty State */
		.empty-state {
			text-align: center;
			padding: 40px 20px;
		}

		.empty-state i {
			font-size: 48px;
			color: #dee2e6;
			margin-bottom: 20px;
		}

		.empty-state h5 {
			color: #6c757d;
			margin-bottom: 10px;
		}

		.empty-state p {
			color: #adb5bd;
		}

		/* Responsive */
		@media (max-width: 768px) {
			#sidebar {
				margin-left: calc(-1 * var(--sidebar-width));
			}

			#sidebar.active {
				margin-left: 0;
			}

			#content {
				margin-left: 0;
				padding: 15px;
			}

			.sidebar-toggle {
				display: block !important;
			}

			.top-bar {
				padding: 12px 15px;
			}

			.stats-grid {
				grid-template-columns: 1fr;
			}
		}

		.sidebar-toggle {
			display: none;
			background: none;
			border: none;
			color: #333;
			font-size: 20px;
			cursor: pointer;
		}

		/* Alert Messages */
		.alert-container {
			margin-bottom: 20px;
		}

		/* Audition Specific Styles */
		.audition-details .info-card {
			background: #f8f9fa;
			border-left: 4px solid #007bff;
			padding: 15px;
			border-radius: 5px;
			margin-bottom: 15px;
		}

		.audition-details .info-card h6 {
			color: #495057;
			margin-bottom: 8px;
			font-weight: 600;
		}

		.audition-details .description-box {
			background: #f8f9fa;
			padding: 15px;
			border-radius: 5px;
			border: 1px solid #dee2e6;
			white-space: pre-line;
		}

		.audition-details .requirements-list {
			list-style: none;
			padding-left: 0;
			margin-bottom: 0;
		}

		.audition-details .requirements-list li {
			padding: 8px 0;
			padding-left: 25px;
			position: relative;
			border-bottom: 1px solid #eee;
		}

		.audition-details .requirements-list li:before {
			content: "✓";
			position: absolute;
			left: 0;
			color: #28a745;
			font-weight: bold;
		}

		.audition-details .requirements-list li:last-child {
			border-bottom: none;
		}
	</style>
</head>

<body>
	<!-- Sidebar -->
	<div id="sidebar">
		<div class="sidebar-header">
			<h4><i class="fas fa-music me-2"></i>Admin Panel</h4>
		</div>

		<div class="sidebar-menu">
			<ul class="nav flex-column">
				<li class="nav-item">
					<a class="nav-link <?php echo ($page == 'dashboard') ? 'active' : ''; ?>"
						href="<?php echo base_url('admin/dashboard'); ?>">
						<i class="fas fa-tachometer-alt"></i> Dashboard
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link <?php echo ($page == 'users' || $page == 'user_create' || $page == 'user_view' || $page == 'user_edit') ? 'active' : ''; ?>"
						href="<?php echo base_url('admin/user-index'); ?>">
						<i class="fas fa-users"></i> Users
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link <?php echo ($title == 'Applications') ? 'active' : ''; ?>"
						href="<?php echo base_url('admin/music-audition-index'); ?>">
						<i class="fas fa-music"></i> Applications
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link <?php echo ($page == 'auditions' || $page == 'audition_create') ? 'active' : ''; ?>"
						href="<?php echo base_url('admin/auditions'); ?>">
						<i class="fas fa-guitar"></i> Auditions
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link <?php echo ($title == 'Manage Plans') ? 'active' : ''; ?>"
						href="<?php echo base_url('admin/plan-index'); ?>">
						<i class="fas fa-tasks"></i> Plans
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link <?php echo ($title == 'Manage Blogs') ? 'active' : ''; ?>"
						href="<?php echo base_url('admin/blog-index'); ?>">
						<i class="fas fa-newspaper"></i> Blogs
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link <?php echo ($title == 'Manage Categories') ? 'active' : ''; ?>"
						href="<?php echo base_url('admin/cat-index'); ?>">
						<i class="fas fa-tags"></i> Categories
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link <?php echo ($title == 'Manage Testimonials') ? 'active' : ''; ?>"
						href="<?php echo base_url('admin/tstm-index'); ?>">
						<i class="fas fa-star"></i> Testimonials
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link <?php echo ($title == 'Social Settings') ? 'active' : ''; ?>"
						href="<?php echo base_url('admin/gs-socialsetting'); ?>">
						<i class="fas fa-cog"></i> Settings
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link <?php echo ($page == 'static_pages' || $page == 'edit_static_page' || $page == 'create_static_page') ? 'active' : ''; ?>"
						href="<?php echo base_url('admin/static-pages'); ?>">
						<i class="fas fa-file-alt"></i> Static Pages
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link <?php echo ($title == 'Portfolio Categories') ? 'active' : ''; ?>"
						href="<?php echo base_url('admin/portfolio_categories'); ?>">
						<i class="fas fa-folder-open"></i> Portfolio Categories
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link <?php echo ($title == 'Portfolio Media') ? 'active' : ''; ?>"
						href="<?php echo base_url('admin/portfolio_media'); ?>">
						<i class="fas fa-photo-video"></i> Portfolio Media
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link text-danger" href="<?php echo base_url('admin/logout'); ?>">
						<i class="fas fa-sign-out-alt"></i> Logout
					</a>
				</li>

			</ul>
		</div>
	</div>

	<!-- Main Content -->
	<div id="content">
		<!-- Flash Messages -->
		<?php if($this->session->flashdata('success')): ?>
			<div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
				<i class="fas fa-check-circle me-2"></i> <?= $this->session->flashdata('success') ?>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
		<?php endif; ?>
		<?php if($this->session->flashdata('error')): ?>
			<div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
				<i class="fas fa-exclamation-circle me-2"></i> <?= $this->session->flashdata('error') ?>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
		<?php endif; ?>
		<!-- Top Bar -->
		<div class="top-bar">
			<button class="sidebar-toggle d-md-none" id="sidebarToggle">
				<i class="fas fa-bars"></i>
			</button>

			<div class="page-title">
				<h4><?php echo $title; ?></h4>
				<p>Welcome back, <?php echo $this->session->userdata('admin_name'); ?></p>
			</div>

			<div class="user-info">
				<div class="user-avatar">
					<?php echo strtoupper(substr($this->session->userdata('admin_name'), 0, 1)); ?>
				</div>
				<div>
					<div class="fw-bold"><?php echo $this->session->userdata('admin_name'); ?></div>
					<div class="small text-muted"><?php echo $this->session->userdata('admin_role'); ?></div>
				</div>
			</div>
		</div>

		<!-- Alert Messages -->
		<div class="alert-container">
			<?php if ($this->session->flashdata('success')): ?>
				<div class="alert alert-success alert-dismissible fade show" role="alert">
					<?php echo $this->session->flashdata('success'); ?>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
			<?php endif; ?>

			<?php if ($this->session->flashdata('error')): ?>
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<?php echo $this->session->flashdata('error'); ?>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
			<?php endif; ?>
		</div>

		<!-- Content Area -->
		<div class="content-area">
			<?php if ($page === 'dashboard'): ?>
				<div class="stats-grid">
					<div class="stat-card bg1">
						<div class="icon"><i class="fas fa-users"></i></div>
						<h5>Total Users</h5>
						<p class="number"><?= isset($total_users) ? $total_users : '0' ?></p>
						<a href="<?= base_url('admin/user-index') ?>" class="link">View All <i
								class="fas fa-arrow-right ms-1"></i></a>
					</div>

					<div class="stat-card bg2">
						<div class="icon"><i class="fas fa-music"></i></div>
						<h5>Applications</h5>
						<p class="number"><?= isset($total_auditions) ? $total_auditions : '0' ?></p>
						<a href="<?= base_url('admin/music-audition-index') ?>" class="link">View All <i
								class="fas fa-arrow-right ms-1"></i></a>
					</div>

					<div class="stat-card bg3">
						<div class="icon"><i class="fas fa-guitar"></i></div>
						<h5>Auditions Form</h5>
						<p class="number"><?= isset($total_application) ? $total_application : '0' ?></p>
						<a href="<?= base_url('admin/auditions') ?>" class="link">View All <i
								class="fas fa-arrow-right ms-1"></i></a>
					</div>

					<div class="stat-card bg4">
						<div class="icon"><i class="fas fa-tasks"></i></div>
						<h5>Plans</h5>
						<p class="number"><?= isset($total_plans) ? $total_plans : '0' ?></p>
						<a href="<?= base_url('admin/plan-index') ?>" class="link">View All <i
								class="fas fa-arrow-right ms-1"></i></a>
					</div>

					<div class="stat-card bg5">
						<div class="icon"><i class="fas fa-newspaper"></i></div>
						<h5>Blogs</h5>
						<p class="number"><?= isset($total_blogs) ? $total_blogs : '0' ?></p>
						<a href="<?= base_url('admin/blog-index') ?>" class="link">View All <i
								class="fas fa-arrow-right ms-1"></i></a>
					</div>

					<div class="stat-card bg6">
						<div class="icon"><i class="fas fa-tags"></i></div>
						<h5>Categories</h5>
						<p class="number"><?= isset($total_categories) ? $total_categories : '0' ?></p>
						<a href="<?= base_url('admin/cat-index') ?>" class="link">View All <i
								class="fas fa-arrow-right ms-1"></i></a>
					</div>

					<div class="stat-card bg7">
						<div class="icon"><i class="fas fa-star"></i></div>
						<h5>Testimonials</h5>
						<p class="number"><?= isset($total_testimonials) ? $total_testimonials : '0' ?></p>
						<a href="<?= base_url('admin/tstm-index') ?>" class="link">View All <i
								class="fas fa-arrow-right ms-1"></i></a>
					</div>
				</div>

			<?php elseif ($page === 'users'): ?>
				<div class="table-container">
					<div class="d-flex justify-content-between align-items-center mb-4">
						<h5>Users Management</h5>
						<div>
							<a href="<?= site_url('admin/user-create') ?>" class="btn btn-primary">
								<i class="fas fa-plus me-1"></i> Add New User
							</a>
							<!-- <button type="button" class="btn btn-success" data-bs-toggle="modal"
								data-bs-target="#bulkActionModal">
								<i class="fas fa-cogs me-1"></i> Bulk Actions
							</button> -->
							<button class="btn btn-info" onclick="window.location.reload()">
								<i class="fas fa-sync-alt me-1"></i> Refresh
							</button>
						</div>
					</div>

					<!-- Search and Filter -->
					<div class="row mb-3">
						<div class="col-md-8">
							<div class="input-group">
								<input type="text" class="form-control" id="searchInput" placeholder="Search users...">
								<button class="btn btn-outline-secondary" type="button" id="searchButton">
									<i class="fas fa-search"></i>
								</button>
							</div>
						</div>
						<div class="col-md-4">
							<select class="form-control" id="statusFilter">
								<option value="">All Status</option>
								<option value="active">Active</option>
								<option value="inactive">Inactive</option>
							</select>
						</div>
					</div>

					<?php if (isset($users) && !empty($users)): ?>
						<form id="bulkActionForm" action="<?= site_url('admin/user-bulk_action') ?>" method="POST">
							<div class="table-responsive">
								<table class="table table-hover">
									<thead>
										<tr>
											<th width="50">
												<input type="checkbox" id="selectAll" class="form-check-input">
											</th>
											<th>ID</th>
											<th>Name</th>
											<th>Email</th>
											<th>Phone</th>
											<th>Status</th>
											<th>Created At</th>
											<th>Actions</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($users as $user): ?>
											<tr class="user-row" data-status="<?= $user->status ?>">
												<td>
													<input type="checkbox" name="user_ids[]" value="<?= $user->id ?>"
														class="form-check-input user-checkbox">
												</td>
												<td><?= $user->id ?></td>
												<td>
													<div class="d-flex align-items-center">
														<div>
															<strong><?= htmlspecialchars($user->first_name) ?></strong>
														</div>
													</div>
												</td>
												<td><?= htmlspecialchars($user->email) ?></td>
												<td><?= isset($user->phone) ? $user->phone : 'N/A' ?></td>
												<td>
													<span
														class="btn-status <?= ($user->status == 'active') ? 'status-active' : 'status-inactive' ?>">
														<?= ucfirst($user->status) ?>
													</span>
												</td>
												<td><?= isset($user->created_at) ? date('d M Y', strtotime($user->created_at)) : 'N/A' ?>
												</td>
												<td>
													<div class="btn-group" role="group">
														<a href="<?= site_url('admin/user-view/' . $user->id) ?>"
															class="btn btn-sm btn-info" title="View">
															<i class="fas fa-eye"></i>
														</a>
														<a href="<?= site_url('admin/user-edit/' . $user->id) ?>"
															class="btn btn-sm btn-warning" title="Edit">
															<i class="fas fa-edit"></i>
														</a>
														<a href="<?= site_url('admin/user-delete/' . $user->id) ?>"
															class="btn btn-sm btn-danger" title="Delete"
															onclick="return confirm('Are you sure you want to delete <?= htmlspecialchars(addslashes($user->first_name)) ?>? This action cannot be undone.')">
															<i class="fas fa-trash"></i>
														</a>
													</div>
												</td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>

							<!-- Bulk Action Input -->
							<input type="hidden" name="action" id="bulkActionInput">
						</form>
					<?php else: ?>
						<div class="empty-state">
							<i class="fas fa-users"></i>
							<h5>No Users Found</h5>
							<p>There are no users registered yet.</p>
							<a href="<?= site_url('admin/user-create') ?>" class="btn btn-primary mt-3">
								<i class="fas fa-plus me-1"></i> Create First User
							</a>
						</div>
					<?php endif; ?>
				</div>

				<!-- Bulk Action Modal -->
				<div class="modal fade" id="bulkActionModal" tabindex="-1" aria-hidden="true">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Bulk Actions</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
							</div>
							<div class="modal-body">
								<div class="mb-3">
									<label class="form-label">Select Action</label>
									<select class="form-control" id="bulkActionSelect" required>
										<option value="">-- Choose Action --</option>
										<option value="activate">Activate Selected</option>
										<option value="deactivate">Deactivate Selected</option>
										<option value="delete">Delete Selected</option>
									</select>
								</div>
								<div class="alert alert-warning d-none" id="bulkActionWarning">
									<i class="fas fa-exclamation-triangle me-2"></i>
									<span id="warningText"></span>
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
								<button type="button" class="btn btn-primary" onclick="submitBulkAction()">Apply
									Action</button>
							</div>
						</div>
					</div>
				</div>

				<script>
					document.addEventListener('DOMContentLoaded', function() {
						// Select all checkbox
						document.getElementById('selectAll').addEventListener('change', function() {
							const checkboxes = document.querySelectorAll('.user-checkbox');
							checkboxes.forEach(checkbox => {
								checkbox.checked = this.checked;
							});
						});

						// Search functionality
						document.getElementById('searchButton').addEventListener('click', searchUsers);
						document.getElementById('searchInput').addEventListener('keyup', function(e) {
							if (e.key === 'Enter') searchUsers();
						});

						// Status filter
						document.getElementById('statusFilter').addEventListener('change', filterUsers);

						// Bulk action warning
						document.getElementById('bulkActionSelect').addEventListener('change', function() {
							const warningDiv = document.getElementById('bulkActionWarning');
							const warningText = document.getElementById('warningText');

							switch (this.value) {
								case 'delete':
									warningText.textContent = 'This will permanently delete all selected users. This action cannot be undone.';
									warningDiv.classList.remove('d-none');
									break;
								case 'activate':
								case 'deactivate':
									warningText.textContent = 'This will change the status of all selected users.';
									warningDiv.classList.remove('d-none');
									break;
								default:
									warningDiv.classList.add('d-none');
							}
						});
					});

					function searchUsers() {
						const searchTerm = document.getElementById('searchInput').value.toLowerCase();
						const rows = document.querySelectorAll('.user-row');

						rows.forEach(row => {
							const name = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
							const email = row.querySelector('td:nth-child(4)').textContent.toLowerCase();
							const phone = row.querySelector('td:nth-child(5)').textContent.toLowerCase();

							if (name.includes(searchTerm) || email.includes(searchTerm) || phone.includes(searchTerm)) {
								row.style.display = '';
							} else {
								row.style.display = 'none';
							}
						});
					}

					function filterUsers() {
						const status = document.getElementById('statusFilter').value;
						const rows = document.querySelectorAll('.user-row');

						rows.forEach(row => {
							const rowStatus = row.getAttribute('data-status');

							if (status === '' || rowStatus === status) {
								row.style.display = '';
							} else {
								row.style.display = 'none';
							}
						});
					}

					function submitBulkAction() {
						const selectedCheckboxes = document.querySelectorAll('.user-checkbox:checked');
						const action = document.getElementById('bulkActionSelect').value;

						if (selectedCheckboxes.length === 0) {
							alert('Please select at least one user.');
							return;
						}

						if (!action) {
							alert('Please select an action.');
							return;
						}

						// Confirm delete action
						if (action === 'delete' && !confirm('Are you sure you want to delete selected users? This action cannot be undone.')) {
							return;
						}

						// Set the action value and submit form
						document.getElementById('bulkActionInput').value = action;
						document.getElementById('bulkActionForm').submit();
					}
				</script>

			<?php elseif ($page === 'user_create'): ?>
				<div class="content-area">
					<div class="d-flex justify-content-between align-items-center mb-4">
						<div>
							<h4 class="mb-0">Create New User</h4>
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb mb-0">
									<li class="breadcrumb-item"><a href="<?= site_url('admin/dashboard') ?>">Dashboard</a>
									</li>
									<li class="breadcrumb-item"><a href="<?= site_url('admin/user-index') ?>">Users</a></li>
									<li class="breadcrumb-item active">Create</li>
								</ol>
							</nav>
						</div>
						<a href="<?= site_url('admin/user-index') ?>" class="btn btn-secondary">
							<i class="fas fa-arrow-left me-1"></i> Back to Users
						</a>
					</div>

					<div class="form-container">
						<!-- Display flash messages -->
						<?php if ($this->session->flashdata('success')): ?>
							<?= $this->session->flashdata('success') ?>
						<?php endif; ?>

						<?php if ($this->session->flashdata('error')): ?>
							<?= $this->session->flashdata('error') ?>
						<?php endif; ?>

						<form action="<?= site_url('admin/user-store') ?>" method="POST" autocomplete="off">
							<div class="row">
								<div class="col-md-6 mb-3">
									<label class="form-label">Full Name *</label>
									<input type="text" class="form-control" name="first_name" required
										value="<?= set_value('first_name') ?>">
									<?php echo form_error('first_name', '<div class="text-danger mt-1"><small>', '</small></div>'); ?>
								</div>

								<div class="col-md-6 mb-3">
									<label class="form-label">Email Address *</label>
									<input type="email" class="form-control" name="email" required
										value="<?= set_value('email') ?>">
									<?php echo form_error('email', '<div class="text-danger mt-1"><small>', '</small></div>'); ?>
								</div>

								<div class="col-md-6 mb-3">
									<label class="form-label">Phone Number</label>
									<input type="tel" class="form-control" name="phone" value="<?= set_value('phone') ?>">
									<?php echo form_error('phone', '<div class="text-danger mt-1"><small>', '</small></div>'); ?>
								</div>

								<div class="col-md-6 mb-3">
									<label class="form-label">Status *</label>
									<select class="form-control" name="status" required>
										<option value="">Select Status</option>
										<option value="active" <?= set_select('status', 'active') ?>>Active</option>
										<option value="inactive" <?= set_select('status', 'inactive') ?>>Inactive</option>
									</select>
									<?php echo form_error('status', '<div class="text-danger mt-1"><small>', '</small></div>'); ?>
								</div>

								<div class="col-md-6 mb-3">
									<label class="form-label">Password *</label>
									<input type="password" class="form-control" name="password" required>
									<?php echo form_error('password', '<div class="text-danger mt-1"><small>', '</small></div>'); ?>
								</div>

								<div class="col-md-6 mb-3">
									<label class="form-label">Confirm Password *</label>
									<input type="password" class="form-control" name="confirm_password" required>
									<?php echo form_error('confirm_password', '<div class="text-danger mt-1"><small>', '</small></div>'); ?>
								</div>
							</div>

							<div class="mt-4">
								<button type="submit" class="btn btn-primary">
									<i class="fas fa-save me-1"></i> Create User
								</button>
								<a href="<?= site_url('admin/user-index') ?>" class="btn btn-secondary">
									<i class="fas fa-times me-1"></i> Cancel
								</a>
							</div>
						</form>
					</div>
				</div>



			<?php elseif ($page === 'user_view'): ?>
				<div class="content-area">
					<div class="d-flex justify-content-between align-items-center mb-4">
						<div>
							<h4 class="mb-0">User Details</h4>
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb mb-0">
									<li class="breadcrumb-item"><a href="<?= site_url('admin/dashboard') ?>">Dashboard</a>
									</li>
									<li class="breadcrumb-item"><a href="<?= site_url('admin/user-index') ?>">Users</a></li>
									<li class="breadcrumb-item active">Details</li>
								</ol>
							</nav>
						</div>
						<a href="<?= site_url('admin/user-index') ?>" class="btn btn-secondary">
							<i class="fas fa-arrow-left me-1"></i> Back to Users
						</a>
					</div>

					<div class="row">
						<div class="col-md-4">
							<div class="card-item text-center">
								<h5><?= htmlspecialchars($user->first_name) ?></h5>
								<p class="text-muted"><?= htmlspecialchars($user->email) ?></p>
								<span
									class="btn-status <?= ($user->status == 'active') ? 'status-active' : 'status-inactive' ?>">
									<?= ucfirst($user->status) ?>
								</span>
							</div>
						</div>

						<div class="col-md-8">
							<div class="card-item">
								<h6 class="mb-3">User Information</h6>
								<table class="table table-borderless">
									<tr>
										<th width="200">ID</th>
										<td><?= $user->id ?></td>
									</tr>
									<tr>
										<th>Full Name</th>
										<td><?= htmlspecialchars($user->first_name) ?></td>
									</tr>
									<tr>
										<th>Email</th>
										<td><?= htmlspecialchars($user->email) ?></td>
									</tr>
									<tr>
										<th>Phone</th>
										<td><?= isset($user->phone) ? $user->phone : 'N/A' ?></td>
									</tr>
									<tr>
										<th>Status</th>
										<td>
											<span
												class="btn-status <?= ($user->status == 'active') ? 'status-active' : 'status-inactive' ?>">
												<?= ucfirst($user->status) ?>
											</span>
										</td>
									</tr>
									<tr>
										<th>Created At</th>
										<td><?= isset($user->created_at) ? date('d M Y, h:i A', strtotime($user->created_at)) : 'N/A' ?>
										</td>
									</tr>
									<tr>
										<th>Updated At</th>
										<td><?= isset($user->updated_at) ? date('d M Y, h:i A', strtotime($user->updated_at)) : 'N/A' ?>
										</td>
									</tr>
								</table>

								<div class="mt-4">
									<a href="<?= site_url('admin/user-edit/' . $user->id) ?>" class="btn btn-warning">
										<i class="fas fa-edit me-1"></i> Edit User
									</a>
									<a href="<?= site_url('admin/user-index') ?>" class="btn btn-secondary">
										<i class="fas fa-arrow-left me-1"></i> Back to List
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>

			<?php elseif ($page === 'user_edit'): ?>
				<div class="content-area">
					<div class="d-flex justify-content-between align-items-center mb-4">
						<div>
							<h4 class="mb-0">Edit User - <?= htmlspecialchars($user->first_name) ?></h4>
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb mb-0">
									<li class="breadcrumb-item"><a href="<?= site_url('admin/dashboard') ?>">Dashboard</a>
									</li>
									<li class="breadcrumb-item"><a href="<?= site_url('admin/user-index') ?>">Users</a></li>
									<li class="breadcrumb-item active">Edit</li>
								</ol>
							</nav>
						</div>
						<a href="<?= site_url('admin/user-index') ?>" class="btn btn-secondary">
							<i class="fas fa-arrow-left me-1"></i> Back to Users
						</a>
					</div>

					<div class="form-container">
						<?php if ($this->session->flashdata('error')): ?>
							<div class="alert alert-danger">
								<?= $this->session->flashdata('error') ?>
							</div>
						<?php endif; ?>

						<?php if ($this->session->flashdata('success')): ?>
							<div class="alert alert-success">
								<?= $this->session->flashdata('success') ?>
							</div>
						<?php endif; ?>


						<form action="<?= site_url('admin/user-update/' . $user->id) ?>" method="POST">
							<div class="row">
								<div class="col-md-6 mb-3">
									<label class="form-label">Full Name *</label>
									<input type="text" class="form-control" name="first_name" required
										value="<?= set_value('first_name', $user->first_name) ?>">
									<?php echo form_error('first_name', '<div class="text-danger">', '</div>'); ?>
								</div>
								<div class="col-md-6 mb-3">
									<label class="form-label">Email Address *</label>
									<input type="email" class="form-control" name="email" required
										value="<?= set_value('email', $user->email) ?>">
									<?php echo form_error('email', '<div class="text-danger">', '</div>'); ?>
								</div>
								<div class="col-md-6 mb-3">
									<label class="form-label">Phone Number</label>
									<input type="tel" class="form-control" name="phone"
										value="<?= set_value('phone', $user->phone) ?>">
									<?php echo form_error('phone', '<div class="text-danger">', '</div>'); ?>
								</div>
								<div class="col-md-6 mb-3">
									<label class="form-label">Status *</label>
									<select class="form-control" name="status" required>
										<option value="active" <?= set_select('status', 'active', $user->status == 'active') ?>>Active</option>
										<option value="inactive" <?= set_select('status', 'inactive', $user->status == 'inactive') ?>>Inactive</option>
									</select>
									<?php echo form_error('status', '<div class="text-danger">', '</div>'); ?>
								</div>
								<div class="col-md-6 mb-3">
									<label class="form-label">New Password (Leave blank to keep current)</label>
									<input type="password" class="form-control" name="password">
									<?php echo form_error('password', '<div class="text-danger">', '</div>'); ?>
								</div>
								<div class="col-md-6 mb-3">
									<label class="form-label">Confirm Password</label>
									<input type="password" class="form-control" name="confirm_password">
									<?php echo form_error('confirm_password', '<div class="text-danger">', '</div>'); ?>
								</div>
							</div>

							<div class="mt-4">
								<button type="submit" class="btn btn-primary">
									<i class="fas fa-save me-1"></i> Update User
								</button>
								<a href="<?= site_url('admin/user-view/' . $user->id) ?>" class="btn btn-info">
									<i class="fas fa-eye me-1"></i> View Details
								</a>
								<a href="<?= site_url('admin/user-index') ?>" class="btn btn-secondary">
									<i class="fas fa-times me-1"></i> Cancel
								</a>
							</div>
						</form>
					</div>
				</div>

			<?php elseif ($page === 'auditions'): ?>
				<div class="table-container">
					<div class="d-flex justify-content-between align-items-center mb-4">
						<h5>Audition Management</h5>
						<div>
							<button class="btn btn-primary" onclick="createAudition()">
								<i class="fas fa-plus me-1"></i> Create Audition
							</button>
							<button class="btn btn-success" onclick="loadAuditions()">
								<i class="fas fa-sync-alt me-1"></i> Refresh
							</button>
						</div>
					</div>

					<!-- Stats Cards -->
					<div class="row mb-4">
						<div class="col-md-3">
							<div class="card stat-card bg-primary text-white">
								<div class="card-body">
									<div class="d-flex justify-content-between align-items-center">
										<div>
											<h6 class="card-title">Total Auditions</h6>
											<h3 id="totalAuditions">0</h3>
										</div>
										<i class="fas fa-music fa-2x"></i>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-3">
							<div class="card stat-card bg-success text-white">
								<div class="card-body">
									<div class="d-flex justify-content-between align-items-center">
										<div>
											<h6 class="card-title">Active Auditions</h6>
											<h3 id="activeAuditions">0</h3>
										</div>
										<i class="fas fa-play-circle fa-2x"></i>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-3">
							<div class="card stat-card bg-warning text-white">
								<div class="card-body">
									<div class="d-flex justify-content-between align-items-center">
										<div>
											<h6 class="card-title">Paid Auditions</h6>
											<h3 id="paidAuditions">0</h3>
										</div>
										<i class="fas fa-credit-card fa-2x"></i>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-3">
							<div class="card stat-card bg-info text-white">
								<div class="card-body">
									<div class="d-flex justify-content-between align-items-center">
										<div>
											<h6 class="card-title">Upcoming</h6>
											<h3 id="upcomingAuditions">0</h3>
										</div>
										<i class="fas fa-calendar-alt fa-2x"></i>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- Search and Filter -->
					<div class="card mb-4">
						<div class="card-body">
							<div class="row">
								<div class="col-md-3">
									<div class="input-group">
										<input type="text" class="form-control" id="auditionSearchInput"
											placeholder="Search auditions...">
										<button class="btn btn-outline-secondary" type="button" onclick="searchAuditions()">
											<i class="fas fa-search"></i>
										</button>
									</div>
								</div>
								<div class="col-md-2">
									<select class="form-control" id="auditionStatusFilter" onchange="filterAuditions()">
										<option value="">All Status</option>
										<option value="active">Active</option>
										<option value="inactive">Inactive</option>
										<option value="completed">Completed</option>
										<option value="cancelled">Cancelled</option>
									</select>
								</div>
								<div class="col-md-2">
									<select class="form-control" id="auditionTypeFilter" onchange="filterAuditions()">
										<option value="">All Types</option>
										<option value="free">Free</option>
										<option value="paid">Paid</option>
									</select>
								</div>
								<div class="col-md-2">
									<select class="form-control" id="auditionInstrumentFilter" onchange="filterAuditions()">
										<option value="">All Instruments</option>
										<option value="Acting">Acting</option>
										<option value="Dancing">Dancing</option>
										<option value="Signing">Signing</option>
										<option value="Music">Music</option>
										<option value="Other">Other</option>
									</select>
								</div>
								<div class="col-md-3">
									<div class="input-group">
										<input type="date" class="form-control" id="dateRangeStart" placeholder="From Date">
										<input type="date" class="form-control" id="dateRangeEnd" placeholder="To Date">
										<button class="btn btn-outline-secondary" type="button"
											onclick="filterByDateRange()">
											<i class="fas fa-filter"></i>
										</button>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- Auditions List -->
					<div id="auditions-container">
						<div class="text-center py-5">
							<div class="spinner-border text-primary" role="status">
								<span class="visually-hidden">Loading...</span>
							</div>
							<p class="mt-2">Loading auditions...</p>
						</div>
					</div>
				</div>

				<!-- Modal for Create/Edit Audition -->
				<div class="modal fade" id="auditionModal" tabindex="-1" aria-hidden="true">
					<div class="modal-dialog modal-lg">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title" id="modalTitle">Create New Audition</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
							</div>
							<div class="modal-body">
								<form id="auditionForm" method="POST" action="<?= site_url('admin/audition-store') ?>">
									<input type="hidden" id="audition_id" name="audition_id">

									<div class="row">
										<div class="col-md-6 mb-3">
											<label class="form-label">Title *</label>
											<input type="text" class="form-control" name="title" id="title" required>
										</div>
										<div class="col-md-6 mb-3">
											<label class="form-label">Instrument *</label>
											<select class="form-control" name="instrument" id="instrument" required>
												<option value="">Select Type</option>
												<option value="Acting">Acting</option>
												<option value="Dancing">Dancing</option>
												<option value="Signing">Signing</option>
												<option value="Music">Music</option>
												<option value="Other">Other</option>
											</select>
										</div>

										<div class="col-md-12 mb-3">
											<label class="form-label">Description *</label>
											<textarea class="form-control" name="description" id="description" rows="3"
												required></textarea>
										</div>

										<div class="col-md-6 mb-3">
											<label class="form-label">Location *</label>
											<input type="text" class="form-control" name="location" id="location" required>
										</div>
										<div class="col-md-6 mb-3">
											<label class="form-label">Max Participants</label>
											<input type="number" class="form-control" name="max_participants"
												id="max_participants" min="1">
										</div>

										<div class="col-md-6 mb-3">
											<label class="form-label">Audition Date *</label>
											<input type="datetime-local" class="form-control" name="audition_date"
												id="audition_date" required>
										</div>
										<div class="col-md-6 mb-3">
											<label class="form-label">Application Deadline *</label>
											<input type="datetime-local" class="form-control" name="deadline" id="deadline"
												required>
										</div>

										<!-- Price Section -->
										<div class="col-md-12 mb-3">
											<div class="card">
												<div class="card-header bg-light">
													<h6 class="mb-0"><i class="fas fa-money-bill-wave me-2"></i>Audition Fee
													</h6>
												</div>
												<div class="card-body">
													<div class="row">
														<div class="col-md-4 mb-3">
															<label class="form-label">Audition Type *</label>
															<select class="form-control" name="audition_type"
																id="audition_type" onchange="togglePriceField()" required>
																<option value="free">Free</option>
																<option value="paid">Paid</option>
															</select>
														</div>
														<div class="col-md-4 mb-3">
															<label class="form-label">Price (RS)</label>
															<div class="input-group" id="priceFieldContainer"
																style="display: none;">
																<span class="input-group-text">₹</span>
																<input type="number" class="form-control" name="price"
																	id="price" min="0" step="0.01" placeholder="0.00">
															</div>
															<div id="freeBadgeContainer">
																<span class="badge bg-success">Free Audition</span>
															</div>
														</div>
														<div class="col-md-4 mb-3">
															<label class="form-label">Currency</label>
															<select class="form-control" name="currency" id="currency">
																<option value="INR">INR (₹)</option>
															</select>
														</div>
													</div>
													<div class="alert alert-info mb-0">
														<small>
															<i class="fas fa-info-circle me-1"></i>
															Free auditions: No payment required. Paid auditions:
															Participants must pay to register.
														</small>
													</div>
												</div>
											</div>
										</div>

										<!-- Instructions Section -->
										<div class="col-md-12 mb-3">
											<div class="card">
												<div class="card-header bg-light">
													<h6 class="mb-0"><i class="fas fa-list-alt me-2"></i>Instructions &
														Requirements</h6>
												</div>
												<div class="card-body">
													<div class="row">
														<div class="col-md-6 mb-3">
															<label class="form-label">Requirements *</label>
															<textarea class="form-control" name="requirements"
																id="requirements" rows="3" required
																placeholder="1. Age 18+&#10;2. Own instrument&#10;3. 2 years experience"></textarea>
															<small class="text-muted">List requirements one per line</small>
														</div>
														<div class="col-md-6 mb-3">
															<label class="form-label">Instructions for Participants</label>
															<textarea class="form-control" name="instructions"
																id="instructions" rows="3"
																placeholder="1. Arrive 30 minutes early&#10;2. Bring ID proof&#10;3. Prepare 2 pieces"></textarea>
															<small class="text-muted">Step-by-step instructions</small>
														</div>
														<div class="col-md-12">
															<label class="form-label">Additional Information</label>
															<textarea class="form-control" name="additional_info"
																id="additional_info" rows="2"
																placeholder="Judging criteria, prizes, etc."></textarea>
														</div>
													</div>
												</div>
											</div>
										</div>

										<!-- Contact & Links -->
										<div class="col-md-12 mb-3">
											<div class="card">
												<div class="card-header bg-light">
													<h6 class="mb-0"><i class="fas fa-link me-2"></i>Contact & Links</h6>
												</div>
												<div class="card-body">
													<div class="row">
														<div class="col-md-6 mb-3">
															<label class="form-label">Contact Person</label>
															<input type="text" class="form-control" name="contact_person"
																id="contact_person">
														</div>
														<div class="col-md-6 mb-3">
															<label class="form-label">Contact Email</label>
															<input type="email" class="form-control" name="contact_email"
																id="contact_email">
														</div>
														<div class="col-md-6 mb-3">
															<label class="form-label">Contact Phone</label>
															<input type="tel" class="form-control" name="contact_phone"
																id="contact_phone">
														</div>
														<div class="col-md-6 mb-3">
															<label class="form-label">Website/Registration Link</label>
															<input type="url" class="form-control" name="registration_link"
																id="registration_link">
														</div>
													</div>
												</div>
											</div>
										</div>

										<div class="col-md-6 mb-3">
											<label class="form-label">Status *</label>
											<select class="form-control" name="status" id="status" required>
												<option value="active">Active</option>
												<option value="inactive">Inactive</option>
												<option value="completed">Completed</option>
												<option value="cancelled">Cancelled</option>
											</select>
										</div>
										<div class="col-md-6 mb-3">
											<label class="form-label">Visibility</label>
											<select class="form-control" name="visibility" id="visibility">
												<option value="public">Public</option>
												<option value="private">Private (Invite Only)</option>
												<option value="draft">Draft</option>
											</select>
										</div>
									</div>
								</form>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
								<button type="button" class="btn btn-primary" onclick="saveAudition()">
									<i class="fas fa-save me-1"></i> Save Audition
								</button>
							</div>
						</div>
					</div>
				</div>

				<!-- Modal for View Audition Details -->
				<div class="modal fade" id="viewAuditionModal" tabindex="-1" aria-hidden="true">
					<div class="modal-dialog modal-lg">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Audition Details</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
							</div>
							<div class="modal-body">
								<div id="auditionDetailsContent">
									<div class="text-center py-5">
										<div class="spinner-border text-primary" role="status">
											<span class="visually-hidden">Loading...</span>
										</div>
										<p class="mt-2">Loading audition details...</p>
									</div>
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
								<button type="button" class="btn btn-warning" id="editFromViewBtn"
									onclick="editAuditionFromView()">
									<i class="fas fa-edit me-1"></i> Edit
								</button>
								<button type="button" class="btn btn-success" id="copyLinkBtn" onclick="copyAuditionLink()">
									<i class="fas fa-link me-1"></i> Copy Link
								</button>
							</div>
						</div>
					</div>
				</div>

				<!-- Modal for Bulk Actions -->
				<div class="modal fade" id="bulkActionModal" tabindex="-1" aria-hidden="true">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Bulk Actions</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
							</div>
							<div class="modal-body">
								<div class="mb-3">
									<label class="form-label">Select Action</label>
									<select class="form-control" id="bulkActionSelect">
										<option value="">Choose action...</option>
										<option value="activate">Activate Selected</option>
										<option value="deactivate">Deactivate Selected</option>
										<option value="delete">Delete Selected</option>
										<option value="change_type">Change to Paid/Free</option>
										<option value="change_status">Change Status</option>
									</select>
								</div>
								<div id="bulkActionExtraFields" style="display: none;">
									<!-- Dynamic fields will appear here -->
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
								<button type="button" class="btn btn-primary" onclick="applyBulkAction()">
									Apply Action
								</button>
							</div>
						</div>
					</div>
				</div>

				<style>
					.btn-status {
						padding: 4px 12px;
						border-radius: 20px;
						font-size: 12px;
						font-weight: 600;
						display: inline-block;
					}

					.status-active {
						background-color: #d4edda;
						color: #155724;
						border: 1px solid #c3e6cb;
					}

					.status-inactive {
						background-color: #e2e3e5;
						color: #383d41;
						border: 1px solid #d6d8db;
					}

					.status-completed {
						background-color: #d1ecf1;
						color: #0c5460;
						border: 1px solid #bee5eb;
					}

					.status-cancelled {
						background-color: #f8d7da;
						color: #721c24;
						border: 1px solid #f5c6cb;
					}

					.badge-free {
						background-color: #28a745;
						color: white;
					}

					.badge-paid {
						background-color: #17a2b8;
						color: white;
					}

					.price-tag {
						font-weight: bold;
						color: #28a745;
					}

					.empty-state {
						text-align: center;
						padding: 60px 20px;
						background-color: #f8f9fa;
						border-radius: 8px;
						border: 2px dashed #dee2e6;
					}

					.empty-state i {
						font-size: 64px;
						color: #6c757d;
						margin-bottom: 20px;
					}

					.audition-details .info-card {
						background: #f8f9fa;
						padding: 15px;
						border-radius: 8px;
						margin-bottom: 15px;
						border-left: 4px solid #007bff;
					}

					.audition-details .description-box {
						background: #f8f9fa;
						padding: 15px;
						border-radius: 8px;
						border: 1px solid #dee2e6;
					}

					.requirements-list {
						list-style-type: none;
						padding-left: 0;
					}

					.requirements-list li {
						padding: 8px 0;
						border-bottom: 1px solid #eee;
					}

					.requirements-list li:before {
						content: "✓";
						color: #28a745;
						font-weight: bold;
						margin-right: 10px;
					}

					.audition-row:hover {
						background-color: #f8f9fa;
					}

					.table th {
						background-color: #f8f9fa;
						border-bottom: 2px solid #dee2e6;
					}

					.stat-card {
						border-radius: 10px;
						box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
						transition: transform 0.3s;
					}

					.stat-card:hover {
						transform: translateY(-5px);
					}

					.instructions-box {
						background: #fff3cd;
						border-left: 4px solid #ffc107;
						padding: 15px;
						border-radius: 4px;
						margin-bottom: 15px;
					}

					.bulk-select {
						width: 20px;
					}

					.bulk-actions-bar {
						background: #f8f9fa;
						padding: 10px;
						border-radius: 5px;
						margin-bottom: 15px;
						display: none;
					}

					.action-buttons {
						display: flex;
						gap: 5px;
					}

					.action-buttons .btn {
						padding: 4px 8px;
					}
				</style>

				<script>
					// Global variables
					let currentViewAuditionId = null;
					let allAuditions = [];
					let selectedAuditions = new Set();

					// Load auditions on page load
					document.addEventListener('DOMContentLoaded', function() {
						loadAuditions();

						// Set default dates
						const now = new Date();
						const nextWeek = new Date(now.getTime() + 7 * 24 * 60 * 60 * 1000);
						const nextMonth = new Date(now.getTime() + 30 * 24 * 60 * 60 * 1000);

						// Format for datetime-local input
						const formatDateTimeLocal = (date) => {
							const year = date.getFullYear();
							const month = String(date.getMonth() + 1).padStart(2, '0');
							const day = String(date.getDate()).padStart(2, '0');
							const hours = String(date.getHours()).padStart(2, '0');
							const minutes = String(date.getMinutes()).padStart(2, '0');

							return `${year}-${month}-${day}T${hours}:${minutes}`;
						};

						document.getElementById('audition_date').min = formatDateTimeLocal(now);
						document.getElementById('deadline').min = formatDateTimeLocal(now);

						document.getElementById('deadline').value = formatDateTimeLocal(nextWeek);
						document.getElementById('audition_date').value = formatDateTimeLocal(nextMonth);

						// Set date range inputs
						const startDate = new Date();
						startDate.setMonth(startDate.getMonth() - 1);
						document.getElementById('dateRangeStart').valueAsDate = startDate;
						document.getElementById('dateRangeEnd').valueAsDate = new Date();

						// Initialize price field toggle
						togglePriceField();
					});

					function loadAuditions() {
						const container = document.getElementById('auditions-container');
						container.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Loading auditions...</p>
            </div>
        `;

						// Use absolute URL to avoid issues
						const apiUrl = '<?= site_url("admin/api_auditions") ?>';
						console.log('Fetching auditions from:', apiUrl);

						fetch(apiUrl)
							.then(response => {
								if (!response.ok) {
									throw new Error(`HTTP error! status: ${response.status}`);
								}
								return response.json();
							})
							.then(data => {
								console.log('Auditions data:', data);
								if (data.status === 'success') {
									allAuditions = data.data;
									displayAuditions(allAuditions);
									updateStats(allAuditions);
								} else {
									container.innerHTML = `
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Error loading auditions: ${data.message || 'Unknown error'}
                        </div>
                    `;
								}
							})
							.catch(error => {
								console.error('Error loading auditions:', error);
								container.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Error loading auditions: ${error.message}
                    </div>
                `;
							});
					}

					function updateStats(auditions) {
						const total = auditions.length;
						const active = auditions.filter(a => (a.status || '').toLowerCase() === 'active').length;
						const paid = auditions.filter(a => (a.audition_type || '').toLowerCase() === 'paid').length;

						// Count upcoming auditions (audition_date is in future)
						const today = new Date();
						const upcoming = auditions.filter(a => {
							if (!a.audition_date) return false;
							const auditionDate = new Date(a.audition_date);
							return auditionDate > today;
						}).length;

						document.getElementById('totalAuditions').textContent = total;
						document.getElementById('activeAuditions').textContent = active;
						document.getElementById('paidAuditions').textContent = paid;
						document.getElementById('upcomingAuditions').textContent = upcoming;
					}

					function displayAuditions(auditions) {
						const container = document.getElementById('auditions-container');

						if (!auditions || auditions.length === 0) {
							container.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-music"></i>
                    <h5>No Auditions Found</h5>
                    <p>There are no auditions created yet.</p>
                    <button class="btn btn-primary mt-3" onclick="createAudition()">
                        <i class="fas fa-plus me-1"></i> Create First Audition
                    </button>
                </div>
            `;
							return;
						}

						// Clear selected auditions
						selectedAuditions.clear();
						updateBulkActionsBar();

						let html = `
            <!-- Bulk Actions Bar -->
            <div id="bulkActionsBar" class="bulk-actions-bar">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span id="selectedCount">0</span> audition(s) selected
                    </div>
                    <div>
                        <button class="btn btn-sm btn-primary me-2" onclick="openBulkActionModal()">
                            <i class="fas fa-tasks me-1"></i> Bulk Actions
                        </button>
                        <button class="btn btn-sm btn-secondary" onclick="clearSelection()">
                            <i class="fas fa-times me-1"></i> Clear
                        </button>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th class="bulk-select">
                                <input type="checkbox" id="selectAll" onchange="toggleSelectAll(this)">
                            </th>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Instrument</th>
                            <th>Type</th>
                            <th>Price</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

						auditions.forEach(audition => {
							const statusClass = getStatusClass(audition.status || audition.effective_status);
							const isPaid = (audition.audition_type || '').toLowerCase() === 'paid';
							const typeBadge = isPaid ?
								`<span class="badge badge-paid">PAID</span>` :
								`<span class="badge badge-free">FREE</span>`;

							const priceDisplay = isPaid ?
								`<span class="price-tag">${audition.currency || '$'} ${parseFloat(audition.price || 0).toFixed(2)}</span>` :
								`<span class="text-muted">Free</span>`;

							html += `
                <tr class="audition-row" 
                    data-id="${audition.id}"
                    data-status="${(audition.status || '').toLowerCase()}" 
                    data-type="${(audition.audition_type || '').toLowerCase()}"
                    data-title="${(audition.title || '').toLowerCase()}" 
                    data-instrument="${(audition.instrument || '').toLowerCase()}" 
                    data-location="${(audition.location || '').toLowerCase()}"
                    data-date="${audition.audition_date || ''}">
                    <td class="bulk-select">
                        <input type="checkbox" class="audition-checkbox" 
                            onchange="toggleAuditionSelection(${audition.id}, this)" 
                            id="audition_${audition.id}">
                    </td>
                    <td>${audition.id || 'N/A'}</td>
                    <td>
                        <strong>${audition.title || 'Untitled'}</strong>
                        ${audition.max_participants ? `<br><small class="text-muted">Max: ${audition.max_participants}</small>` : ''}
                    </td>
                    <td>${audition.instrument || 'N/A'}</td>
                    <td>${typeBadge}</td>
                    <td>${priceDisplay}</td>
                    <td>
                        ${audition.audition_date ? formatDate(audition.audition_date) : 'N/A'}
                    </td>
                    <td>
                        <span class="btn-status ${statusClass}">
                            ${audition.status || 'Unknown'}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-sm btn-info" onclick="viewAudition(${audition.id})" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-warning" onclick="editAudition(${audition.id})" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteAudition(${audition.id}, '${audition.title}')" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
						});

						html += `
                    </tbody>
                </table>
            </div>
        `;

						container.innerHTML = html;
					}

					function formatDate(dateString) {
						if (!dateString) return 'N/A';
						try {
							const date = new Date(dateString);
							return date.toLocaleDateString();
						} catch (e) {
							return dateString;
						}
					}

					function getStatusClass(status) {
						if (!status) return 'status-inactive';

						switch (status.toLowerCase()) {
							case 'active':
								return 'status-active';
							case 'inactive':
								return 'status-inactive';
							case 'completed':
								return 'status-completed';
							case 'cancelled':
								return 'status-cancelled';
							case 'expired':
								return 'status-cancelled';
							default:
								return 'status-inactive';
						}
					}

					function viewAudition(id) {
						currentViewAuditionId = id;
						const modal = new bootstrap.Modal(document.getElementById('viewAuditionModal'));
						const contentDiv = document.getElementById('auditionDetailsContent');

						contentDiv.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Loading audition details...</p>
            </div>
        `;

						fetch(`<?= site_url("admin/api_get_audition/") ?>${id}`)
							.then(response => response.json())
							.then(data => {
								if (data.status === 'success') {
									const audition = data.data;
									const statusClass = getStatusClass(audition.status);
									const isPaid = (audition.audition_type || '').toLowerCase() === 'paid';

									// Format requirements as list
									let requirementsList = '';
									if (audition.requirements) {
										const requirements = audition.requirements.split('\n').filter(r => r.trim());
										requirementsList = requirements.map(req => `<li>${req.trim()}</li>`).join('');
									}

									// Format instructions as list
									let instructionsList = '';
									if (audition.instructions) {
										const instructions = audition.instructions.split('\n').filter(i => i.trim());
										instructionsList = instructions.map(inst => `<li>${inst.trim()}</li>`).join('');
									}

									contentDiv.innerHTML = `
                        <div class="audition-details">
                            <div class="text-center mb-4">
                                <h4>${audition.title || 'Untitled Audition'}</h4>
                                <div class="d-flex justify-content-center gap-2 mt-2 flex-wrap">
                                    <span class="btn-status ${statusClass}">
                                        ${(audition.status || 'Unknown').charAt(0).toUpperCase() + (audition.status || '').slice(1)}
                                    </span>
                                    ${isPaid ? 
                                        `<span class="badge badge-paid">PAID - ${audition.currency || '$'} ${parseFloat(audition.price || 0).toFixed(2)}</span>` : 
                                        `<span class="badge badge-free">FREE</span>`
                                    }
                                    <span class="badge bg-primary">${audition.instrument || 'N/A'}</span>
                                    ${audition.visibility === 'private' ? '<span class="badge bg-warning">Private</span>' : ''}
                                    ${audition.visibility === 'draft' ? '<span class="badge bg-secondary">Draft</span>' : ''}
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="info-card">
                                        <h6><i class="fas fa-map-marker-alt text-primary me-2"></i>Location</h6>
                                        <p class="mb-0">${audition.location || 'Not specified'}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-card">
                                        <h6><i class="fas fa-users text-primary me-2"></i>Participants</h6>
                                        <p class="mb-0">${audition.current_participants || 0} / ${audition.max_participants || 'No limit'}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="info-card">
                                        <h6><i class="fas fa-calendar-day text-primary me-2"></i>Audition Date & Time</h6>
                                        <p class="mb-0">${audition.audition_datetime ? formatDateTimeDisplay(audition.audition_datetime) : 'Not set'}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-card">
                                        <h6><i class="fas fa-clock text-primary me-2"></i>Application Deadline</h6>
                                        <p class="mb-0">${audition.deadline_datetime ? formatDateTimeDisplay(audition.deadline_datetime) : 'Not set'}</p>
                                    </div>
                                </div>
                            </div>
                            
                            ${audition.contact_person || audition.contact_email || audition.contact_phone || audition.registration_link ? `
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="info-card">
                                        <h6><i class="fas fa-address-book text-primary me-2"></i>Contact Information</h6>
                                        <div class="row">
                                            ${audition.contact_person ? `<div class="col-md-3"><strong>Contact:</strong><br>${audition.contact_person}</div>` : ''}
                                            ${audition.contact_email ? `<div class="col-md-3"><strong>Email:</strong><br><a href="mailto:${audition.contact_email}">${audition.contact_email}</a></div>` : ''}
                                            ${audition.contact_phone ? `<div class="col-md-3"><strong>Phone:</strong><br><a href="tel:${audition.contact_phone}">${audition.contact_phone}</a></div>` : ''}
                                            ${audition.registration_link ? `<div class="col-md-3"><strong>Registration:</strong><br><a href="${audition.registration_link}" target="_blank">Link</a></div>` : ''}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            ` : ''}
                            
                            <div class="mb-4">
                                <h6><i class="fas fa-file-alt text-primary me-2"></i>Description</h6>
                                <div class="description-box">
                                    ${audition.description || 'No description provided.'}
                                </div>
                            </div>
                            
                            ${audition.additional_info ? `
                            <div class="mb-4">
                                <h6><i class="fas fa-info-circle text-primary me-2"></i>Additional Information</h6>
                                <div class="description-box">
                                    ${audition.additional_info}
                                </div>
                            </div>
                            ` : ''}
                            
                            <div class="mb-4">
                                <h6><i class="fas fa-clipboard-check text-primary me-2"></i>Requirements</h6>
                                <ul class="requirements-list">
                                    ${requirementsList || '<li>No requirements specified</li>'}
                                </ul>
                            </div>
                            
                            ${instructionsList ? `
                            <div class="mb-4">
                                <h6><i class="fas fa-list-ol text-primary me-2"></i>Instructions for Participants</h6>
                                <div class="instructions-box">
                                    <ul class="requirements-list">
                                        ${instructionsList}
                                    </ul>
                                </div>
                            </div>
                            ` : ''}
                            
                            <div class="info-card">
                                <h6><i class="fas fa-info-circle text-primary me-2"></i>Additional Information</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <small class="text-muted">Created: ${audition.created_at || 'N/A'}</small>
                                    </div>
                                    <div class="col-md-6">
                                        <small class="text-muted">Last Updated: ${audition.updated_at || 'N/A'}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;

									// Store audition data for copy link
									window.currentAuditionData = audition;
								} else {
									contentDiv.innerHTML = `
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Error loading audition details: ${data.message || 'Unknown error'}
                        </div>
                    `;
								}
							})
							.catch(error => {
								console.error('Error fetching audition details:', error);
								contentDiv.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Error: ${error.message}
                    </div>
                `;
							});

						modal.show();
					}

					function formatDateTimeDisplay(datetimeString) {
						if (!datetimeString) return 'N/A';
						try {
							const date = new Date(datetimeString);
							return date.toLocaleString();
						} catch (e) {
							return datetimeString;
						}
					}

					function copyAuditionLink() {
						if (!window.currentAuditionData) {
							alert('No audition data available');
							return;
						}

						const auditionId = window.currentAuditionData.id;
						const link = `${window.location.origin}/auditions/view/${auditionId}`;

						navigator.clipboard.writeText(link).then(() => {
							const btn = document.getElementById('copyLinkBtn');
							const originalHtml = btn.innerHTML;
							btn.innerHTML = '<i class="fas fa-check me-1"></i> Copied!';
							btn.classList.remove('btn-success');
							btn.classList.add('btn-success', 'disabled');

							setTimeout(() => {
								btn.innerHTML = originalHtml;
								btn.classList.remove('disabled');
							}, 2000);
						}).catch(err => {
							console.error('Failed to copy link: ', err);
							alert('Failed to copy link. Please copy manually.');
						});
					}

					// Price field toggle
					function togglePriceField() {
						const typeElement = document.getElementById('audition_type');
						if (!typeElement) return;

						const type = typeElement.value;
						const priceField = document.getElementById('priceFieldContainer');
						const freeBadge = document.getElementById('freeBadgeContainer');
						const priceInput = document.getElementById('price');

						if (priceField && freeBadge && priceInput) {
							if (type === 'paid') {
								priceField.style.display = 'flex';
								freeBadge.style.display = 'none';
								priceInput.required = true;
							} else {
								priceField.style.display = 'none';
								freeBadge.style.display = 'block';
								priceInput.required = false;
								priceInput.value = '0';
							}
						}
					}

					function searchAuditions() {
						const searchTerm = document.getElementById('auditionSearchInput').value.toLowerCase().trim();
						const rows = document.querySelectorAll('.audition-row');

						if (!searchTerm) {
							rows.forEach(row => row.style.display = '');
							return;
						}

						rows.forEach(row => {
							const title = row.getAttribute('data-title') || '';
							const instrument = row.getAttribute('data-instrument') || '';
							const location = row.getAttribute('data-location') || '';

							if (title.includes(searchTerm) || instrument.includes(searchTerm) || location.includes(searchTerm)) {
								row.style.display = '';
							} else {
								row.style.display = 'none';
							}
						});
					}

					function filterAuditions() {
						const status = document.getElementById('auditionStatusFilter').value.toLowerCase();
						const type = document.getElementById('auditionTypeFilter').value.toLowerCase();
						const instrument = document.getElementById('auditionInstrumentFilter').value.toLowerCase();
						const rows = document.querySelectorAll('.audition-row');

						rows.forEach(row => {
							const rowStatus = row.getAttribute('data-status') || '';
							const rowType = row.getAttribute('data-type') || '';
							const rowInstrument = row.getAttribute('data-instrument') || '';
							let show = true;

							if (status && rowStatus !== status) show = false;
							if (type && rowType !== type) show = false;
							if (instrument && rowInstrument !== instrument) show = false;

							row.style.display = show ? '' : 'none';
						});
					}

					function filterByDateRange() {
						const startDate = document.getElementById('dateRangeStart').value;
						const endDate = document.getElementById('dateRangeEnd').value;
						const rows = document.querySelectorAll('.audition-row');

						if (!startDate || !endDate) {
							alert('Please select both start and end dates');
							return;
						}

						const start = new Date(startDate);
						const end = new Date(endDate);
						end.setHours(23, 59, 59, 999);

						rows.forEach(row => {
							const rowDateStr = row.getAttribute('data-date');
							if (!rowDateStr) {
								row.style.display = 'none';
								return;
							}

							const rowDate = new Date(rowDateStr);
							if (rowDate >= start && rowDate <= end) {
								row.style.display = '';
							} else {
								row.style.display = 'none';
							}
						});
					}

					function createAudition() {
						document.getElementById('modalTitle').textContent = 'Create New Audition';
						document.getElementById('auditionForm').reset();
						document.getElementById('audition_id').value = '';
						// document.getElementById('auditionForm').action = '<?= site_url("admin/api_audition_store") ?>';

						// Set default dates
						const now = new Date();
						const nextWeek = new Date(now.getTime() + 7 * 24 * 60 * 60 * 1000);
						const nextMonth = new Date(now.getTime() + 30 * 24 * 60 * 60 * 1000);

						const formatDateTimeLocal = (date) => {
							const year = date.getFullYear();
							const month = String(date.getMonth() + 1).padStart(2, '0');
							const day = String(date.getDate()).padStart(2, '0');
							const hours = String(date.getHours()).padStart(2, '0');
							const minutes = String(date.getMinutes()).padStart(2, '0');

							return `${year}-${month}-${day}T${hours}:${minutes}`;
						};

						document.getElementById('deadline').value = formatDateTimeLocal(nextWeek);
						document.getElementById('audition_date').value = formatDateTimeLocal(nextMonth);

						// Set min dates
						document.getElementById('audition_date').min = formatDateTimeLocal(now);
						document.getElementById('deadline').min = formatDateTimeLocal(now);

						// Set audition type to free by default
						document.getElementById('audition_type').value = 'free';
						togglePriceField();

						const modal = new bootstrap.Modal(document.getElementById('auditionModal'));
						modal.show();
					}

					function editAudition(id) {
						fetch(`<?= site_url("admin/api_get_audition/") ?>${id}`)
							.then(response => response.json())
							.then(data => {
								if (data.status === 'success') {
									const audition = data.data;

									document.getElementById('modalTitle').textContent = 'Edit Audition';
									document.getElementById('audition_id').value = audition.id;
									document.getElementById('title').value = audition.title;
									document.getElementById('instrument').value = audition.instrument;
									document.getElementById('description').value = audition.description;
									document.getElementById('location').value = audition.location;
									document.getElementById('max_participants').value = audition.max_participants || '';

									// Set datetime values
									document.getElementById('audition_date').value = audition.audition_datetime || '';
									document.getElementById('deadline').value = audition.deadline_datetime || '';

									document.getElementById('requirements').value = audition.requirements;
									document.getElementById('instructions').value = audition.instructions || '';
									document.getElementById('additional_info').value = audition.additional_info || '';
									document.getElementById('contact_person').value = audition.contact_person || '';
									document.getElementById('contact_email').value = audition.contact_email || '';
									document.getElementById('contact_phone').value = audition.contact_phone || '';
									document.getElementById('registration_link').value = audition.registration_link || '';
									document.getElementById('audition_type').value = audition.audition_type || 'free';
									document.getElementById('price').value = audition.price || '0';
									document.getElementById('currency').value = audition.currency || 'INR';
									document.getElementById('status').value = audition.status;
									document.getElementById('visibility').value = audition.visibility || 'public';

									// Toggle price field
									togglePriceField();

									const modal = new bootstrap.Modal(document.getElementById('auditionModal'));
									modal.show();
								} else {
									alert('Error: ' + (data.message || 'Failed to load audition details'));
								}
							})
							.catch(error => {
								console.error('Error fetching audition:', error);
								alert('Network error: ' + error.message);
							});
					}

					function saveAudition() {
						try {
							const form = document.getElementById('auditionForm');
							if (!form) {
								alert('Form not found!');
								return;
							}

							const auditionId = document.getElementById('audition_id')?.value;

							// Validate dates
							const auditionDateInput = document.getElementById('audition_date');
							const deadlineInput = document.getElementById('deadline');

							if (!auditionDateInput || !deadlineInput) {
								alert('Date inputs not found!');
								return;
							}

							const auditionDate = new Date(auditionDateInput.value);
							const deadlineDate = new Date(deadlineInput.value);
							const now = new Date();

							if (auditionDate < now) {
								alert('Audition date cannot be in the past!');
								return;
							}

							if (deadlineDate < now) {
								alert('Deadline cannot be in the past!');
								return;
							}

							if (deadlineDate > auditionDate) {
								alert('Deadline cannot be after the audition date!');
								return;
							}

							// Validate price for paid auditions
							const auditionType = document.getElementById('audition_type').value;
							if (auditionType === 'paid') {
								const price = parseFloat(document.getElementById('price').value);
								if (isNaN(price) || price <= 0) {
									alert('Please enter a valid price for paid auditions');
									return;
								}
							}

							// Validate required fields
							const requiredFields = ['title', 'instrument', 'description', 'location', 'audition_date', 'deadline', 'requirements'];
							for (const fieldName of requiredFields) {
								const field = document.getElementById(fieldName);
								if (field && !field.value.trim()) {
									alert(`Please fill in the ${fieldName.replace('_', ' ')} field`);
									field.focus();
									return;
								}
							}

							// Show loading state
							const saveBtn = document.querySelector('#auditionModal .btn-primary');
							if (saveBtn) {
								const originalText = saveBtn.innerHTML;
								saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Saving...';
								saveBtn.disabled = true;
							}

							if (auditionId) {
								// For updates, use AJAX
								const formData = new FormData(form);

								// Construct URL properly
								const updateUrl = `<?= site_url('admin/api_update_audition') ?>/${auditionId}`;
								console.log('Update URL:', updateUrl);

								fetch(updateUrl, {
										method: 'POST',
										body: formData,
										headers: {
											'X-Requested-With': 'XMLHttpRequest'
										}
									})
									.then(response => {
										if (!response.ok) {
											throw new Error(`HTTP error! status: ${response.status}`);
										}
										return response.json();
									})
									.then(data => {
										// Reset button
										if (saveBtn) {
											saveBtn.innerHTML = '<i class="fas fa-save me-1"></i> Save Audition';
											saveBtn.disabled = false;
										}

										if (data.status === 'success') {
											alert('Audition updated successfully!');

											// Close modal
											const modalElement = document.getElementById('auditionModal');
											if (modalElement) {
												const modal = bootstrap.Modal.getInstance(modalElement);
												if (modal) {
													modal.hide();
												}
											}

											// Reload auditions
											loadAuditions();
										} else {
											alert('Error: ' + (data.message || 'Failed to update audition'));
										}
									})
									.catch(error => {
										console.error('Error updating audition:', error);
										// Reset button
										if (saveBtn) {
											saveBtn.innerHTML = '<i class="fas fa-save me-1"></i> Save Audition';
											saveBtn.disabled = false;
										}
										alert('Network error: ' + error.message);
									});
							} else {
								// For creation, use the normal form submission
								// This will redirect to the audition-store endpoint
								form.submit();
							}

						} catch (error) {
							console.error('Error in saveAudition:', error);
							alert('Error: ' + error.message);

							// Reset button if it exists
							const saveBtn = document.querySelector('#auditionModal .btn-primary');
							if (saveBtn) {
								saveBtn.innerHTML = '<i class="fas fa-save me-1"></i> Save Audition';
								saveBtn.disabled = false;
							}
						}
					}

					function deleteAudition(id, title) {
						if (confirm(`Are you sure you want to delete the audition "${title || 'this audition'}"? This action cannot be undone.`)) {
							fetch(`<?= site_url("admin/api_delete_audition/") ?>${id}`, {
									method: 'DELETE',
									headers: {
										'X-Requested-With': 'XMLHttpRequest'
									}
								})
								.then(response => response.json())
								.then(data => {
									if (data.status === 'success') {
										alert(data.message || 'Audition deleted successfully!');
										loadAuditions();
									} else {
										alert('Error: ' + (data.message || 'Failed to delete audition'));
									}
								})
								.catch(error => {
									console.error('Error deleting audition:', error);
									alert('Network error: ' + error.message);
								});
						}
					}

					// Bulk selection functions
					function toggleSelectAll(checkbox) {
						const checkboxes = document.querySelectorAll('.audition-checkbox');
						checkboxes.forEach(cb => {
							cb.checked = checkbox.checked;
							const id = parseInt(cb.id.replace('audition_', ''));
							if (checkbox.checked) {
								selectedAuditions.add(id);
							} else {
								selectedAuditions.delete(id);
							}
						});
						updateBulkActionsBar();
					}

					function toggleAuditionSelection(id, checkbox) {
						if (checkbox.checked) {
							selectedAuditions.add(id);
						} else {
							selectedAuditions.delete(id);
						}
						updateBulkActionsBar();

						// Update select all checkbox
						const selectAll = document.getElementById('selectAll');
						if (selectAll) {
							const totalCheckboxes = document.querySelectorAll('.audition-checkbox').length;
							selectAll.checked = selectedAuditions.size === totalCheckboxes;
							selectAll.indeterminate = selectedAuditions.size > 0 && selectedAuditions.size < totalCheckboxes;
						}
					}

					function updateBulkActionsBar() {
						const bar = document.getElementById('bulkActionsBar');
						const countSpan = document.getElementById('selectedCount');

						if (selectedAuditions.size > 0) {
							if (bar) bar.style.display = 'block';
							if (countSpan) countSpan.textContent = selectedAuditions.size;
						} else {
							if (bar) bar.style.display = 'none';
						}
					}

					function clearSelection() {
						selectedAuditions.clear();
						const checkboxes = document.querySelectorAll('.audition-checkbox');
						checkboxes.forEach(cb => cb.checked = false);
						const selectAll = document.getElementById('selectAll');
						if (selectAll) {
							selectAll.checked = false;
							selectAll.indeterminate = false;
						}
						updateBulkActionsBar();
					}

					function openBulkActionModal() {
						if (selectedAuditions.size === 0) {
							alert('Please select at least one audition');
							return;
						}

						const modal = new bootstrap.Modal(document.getElementById('bulkActionModal'));

						// Add change event listener to show extra fields
						const bulkActionSelect = document.getElementById('bulkActionSelect');
						bulkActionSelect.value = '';
						const extraFields = document.getElementById('bulkActionExtraFields');
						extraFields.innerHTML = '';
						extraFields.style.display = 'none';

						bulkActionSelect.addEventListener('change', function() {
							const extraFields = document.getElementById('bulkActionExtraFields');
							const action = this.value;

							let html = '';
							switch (action) {
								case 'change_type':
									html = `
                        <div class="mb-3">
                            <label class="form-label">Change to:</label>
                            <select class="form-control" id="bulkAuditionType">
                                <option value="free">Free</option>
                                <option value="paid">Paid</option>
                            </select>
                        </div>
                        <div class="mb-3" id="bulkPriceField" style="display: none;">
                            <label class="form-label">Price (₹):</label>
                            <input type="number" class="form-control" id="bulkPrice" min="0" step="0.01" placeholder="0.00">
                        </div>
                    `;
									break;
								case 'change_status':
									html = `
                        <div class="mb-3">
                            <label class="form-label">Change status to:</label>
                            <select class="form-control" id="bulkStatus">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                    `;
									break;
								default:
									html = '';
							}

							extraFields.innerHTML = html;
							extraFields.style.display = html ? 'block' : 'none';

							// Re-attach event listener for bulk audition type change
							if (action === 'change_type') {
								const bulkAuditionType = document.getElementById('bulkAuditionType');
								if (bulkAuditionType) {
									bulkAuditionType.addEventListener('change', function() {
										const bulkPriceField = document.getElementById('bulkPriceField');
										if (bulkPriceField) {
											bulkPriceField.style.display = this.value === 'paid' ? 'block' : 'none';
										}
									});
								}
							}
						});

						modal.show();
					}

					function applyBulkAction() {
						const action = document.getElementById('bulkActionSelect').value;
						if (!action) {
							alert('Please select an action');
							return;
						}

						const auditionIds = Array.from(selectedAuditions);
						const formData = new FormData();
						formData.append('audition_ids', JSON.stringify(auditionIds));
						formData.append('action', action);

						switch (action) {
							case 'change_type':
								const bulkAuditionType = document.getElementById('bulkAuditionType');
								if (bulkAuditionType) {
									formData.append('audition_type', bulkAuditionType.value);
									if (bulkAuditionType.value === 'paid') {
										const bulkPrice = document.getElementById('bulkPrice');
										if (bulkPrice) {
											formData.append('price', bulkPrice.value);
										}
									}
								}
								break;
							case 'change_status':
								const bulkStatus = document.getElementById('bulkStatus');
								if (bulkStatus) {
									formData.append('status', bulkStatus.value);
								}
								break;
						}

						fetch('<?= site_url("admin/api_bulk_action_auditions") ?>', {
								method: 'POST',
								body: formData,
								headers: {
									'X-Requested-With': 'XMLHttpRequest'
								}
							})
							.then(response => response.json())
							.then(data => {
								if (data.status === 'success') {
									alert(data.message || 'Bulk action applied successfully!');
									clearSelection();
									loadAuditions();

									// Close modal
									const modal = bootstrap.Modal.getInstance(document.getElementById('bulkActionModal'));
									if (modal) modal.hide();
								} else {
									alert('Error: ' + (data.message || 'Failed to apply bulk action'));
								}
							})
							.catch(error => {
								console.error('Error applying bulk action:', error);
								alert('Network error: ' + error.message);
							});
					}

					function exportAuditions() {
						const searchTerm = document.getElementById('auditionSearchInput').value;
						const status = document.getElementById('auditionStatusFilter').value;
						const type = document.getElementById('auditionTypeFilter').value;

						let url = '<?= site_url("admin/api_export_auditions") ?>?';
						const params = [];

						if (searchTerm) params.push(`search=${encodeURIComponent(searchTerm)}`);
						if (status) params.push(`status=${status}`);
						if (type) params.push(`type=${type}`);

						url += params.join('&');
						window.open(url, '_blank');
					}
				</script>


				<!-- <script>
					// Global variable to store current audition ID for view modal
					let currentViewAuditionId = null;

					// Load auditions on page load
					document.addEventListener('DOMContentLoaded', function () {
						loadAuditions();

						// Set min date for date inputs
						const today = new Date().toISOString().split('T')[0];
						document.getElementById('audition_date').min = today;
						document.getElementById('deadline').min = today;
					});

					function loadAuditions() {
						const container = document.getElementById('auditions-container');
						container.innerHTML = `
								< div class="text-center py-5" >
									<div class="spinner-border text-primary" role="status">
										<span class="visually-hidden">Loading...</span>
									</div>
									<p class="mt-2">Loading auditions...</p>
								</div >
								`;

						fetch('<?= site_url("admin/api_auditions") ?>')
							.then(response => response.json())
							.then(data => {
								if (data.status === 'success') {
									displayAuditions(data.data);
								} else {
									container.innerHTML = `
								< div class="alert alert-danger" >
									<i class="fas fa-exclamation-triangle me-2"></i>
												Error loading auditions: ${ data.message }
											</div >
								`;
								}
							})
							.catch(error => {
								container.innerHTML = `
								< div class="alert alert-danger" >
									<i class="fas fa-exclamation-triangle me-2"></i>
											Network errorII: ${ error.message }
										</div >
								`;
							});
					}

					function displayAuditions(auditions) {
						const container = document.getElementById('auditions-container');

						if (auditions.length === 0) {
							container.innerHTML = `
								< div class="empty-state" >
										<i class="fas fa-music"></i>
										<h5>No Auditions Found</h5>
										<p>There are no auditions created yet.</p>
										<button class="btn btn-primary mt-3" onclick="createAudition()">
											<i class="fas fa-plus me-1"></i> Create First Audition
										</button>
									</div >
								`;
							return;
						}

						let html = `
								< div class="table-responsive" >
									<table class="table table-hover">
										<thead>
											<tr>
												<th>ID</th>
												<th>Title</th>
												<th>Instrument</th>
												<th>Location</th>
												<th>Audition Date</th>
												<th>Deadline</th>
												<th>Status</th>
												<th>Actions</th>
											</tr>
										</thead>
										<tbody>
											`;

						auditions.forEach(audition => {
							const statusClass = getStatusClass(audition.status);

										html += `
											<tr class="audition-row" data-status="${audition.status.toLowerCase()}" data-title="${audition.title.toLowerCase()}" data-instrument="${audition.instrument.toLowerCase()}" data-location="${audition.location.toLowerCase()}">
												<td>${audition.id}</td>
												<td>
													<strong>${audition.title}</strong>
												</td>
												<td>${audition.instrument}</td>
												<td>${audition.location}</td>
												<td>${audition.audition_date}</td>
												<td>${audition.deadline}</td>
												<td>
													<span class="btn-status ${statusClass}">
														${audition.status}
													</span>
												</td>
												<td>
													<div class="btn-group" role="group">
														<button class="btn btn-sm btn-info" onclick="viewAudition(${audition.id})" title="View Details">
															<i class="fas fa-eye"></i>
														</button>
														<button class="btn btn-sm btn-warning" onclick="editAudition(${audition.id})" title="Edit">
															<i class="fas fa-edit"></i>
														</button>
														<button class="btn btn-sm btn-danger" onclick="deleteAudition(${audition.id}, '${audition.title}')" title="Delete">
															<i class="fas fa-trash"></i>
														</button>
													</div>
												</td>
											</tr>
											`;
						});

										html += `
										</tbody>
									</table>
								</div >
								`;

						container.innerHTML = html;
					}

					function getStatusClass(status) {
						switch (status.toLowerCase()) {
							case 'active': return 'status-active';
							case 'inactive': return 'status-inactive';
							case 'completed': return 'status-completed';
							case 'cancelled': return 'status-cancelled';
							default: return 'status-inactive';
						}
					}

					function viewAudition(id) {
						currentViewAuditionId = id;
						const modal = new bootstrap.Modal(document.getElementById('viewAuditionModal'));
						const contentDiv = document.getElementById('auditionDetailsContent');

						// Show loading state
						contentDiv.innerHTML = `
								< div class="text-center py-5" >
									<div class="spinner-border text-primary" role="status">
										<span class="visually-hidden">Loading...</span>
									</div>
									<p class="mt-2">Loading audition details...</p>
								</div >
								`;

						// Fetch audition details
						fetch(`<?= site_url("admin/api_get_audition/") ?>${ id } `)
							.then(response => response.json())
							.then(data => {
								if (data.status === 'success') {
									const audition = data.data;
									const statusClass = getStatusClass(audition.status);

									// Format requirements as list
									const requirementsList = audition.requirements.split(',').map(req =>
										`< li > ${ req.trim() }</li > `
									).join('');

									contentDiv.innerHTML = `
								< div class="audition-details" >
												<div class="text-center mb-4">
													<h4>${audition.title}</h4>
													<div class="d-flex justify-content-center gap-2 mt-2">
														<span class="btn-status ${statusClass}">
															${audition.status.charAt(0).toUpperCase() + audition.status.slice(1)}
														</span>
														<span class="badge bg-primary">${audition.instrument}</span>
													</div>
												</div>
											
												<div class="row mb-4">
													<div class="col-md-6">
														<div class="info-card">
															<h6><i class="fas fa-map-marker-alt text-primary me-2"></i>Location</h6>
															<p class="mb-0">${audition.location}</p>
														</div>
													</div>
													<div class="col-md-6">
														<div class="info-card">
															<h6><i class="fas fa-users text-primary me-2"></i>Participants</h6>
															<p class="mb-0">${audition.max_participants || 'No limit'}</p>
														</div>
													</div>
												</div>
											
												<div class="row mb-4">
													<div class="col-md-6">
														<div class="info-card">
															<h6><i class="fas fa-calendar-day text-primary me-2"></i>Audition Date</h6>
															<p class="mb-0">${audition.audition_date}</p>
														</div>
													</div>
													<div class="col-md-6">
														<div class="info-card">
															<h6><i class="fas fa-clock text-primary me-2"></i>Application Deadline</h6>
															<p class="mb-0">${audition.deadline}</p>
														</div>
													</div>
												</div>
											
												<div class="mb-4">
													<h6><i class="fas fa-file-alt text-primary me-2"></i>Description</h6>
													<div class="description-box">
														${audition.description || 'No description provided.'}
													</div>
												</div>
											
												<div class="mb-4">
													<h6><i class="fas fa-clipboard-check text-primary me-2"></i>Requirements</h6>
													<ul class="requirements-list">
														${requirementsList}
													</ul>
												</div>
											
												<div class="info-card">
													<h6><i class="fas fa-info-circle text-primary me-2"></i>Additional Information</h6>
													<div class="row">
														<div class="col-md-6">
															<small class="text-muted">Created: ${audition.created_at || 'N/A'}</small>
														</div>
														<div class="col-md-6">
															<small class="text-muted">Last Updated: ${audition.updated_at || 'N/A'}</small>
														</div>
													</div>
												</div>
											</div >
								`;

									// Update edit button to use current ID
									document.getElementById('editFromViewBtn').setAttribute('onclick', `editAuditionFromView(${ id })`);
								} else {
									contentDiv.innerHTML = `
								< div class="alert alert-danger" >
									<i class="fas fa-exclamation-triangle me-2"></i>
												Error loading audition details: ${ data.message }
											</div >
								`;
								}
							})
							.catch(error => {
								contentDiv.innerHTML = `
								< div class="alert alert-danger" >
									<i class="fas fa-exclamation-triangle me-2"></i>
											Network error: ${ error.message }
										</div >
								`;
							});

						modal.show();
					}

					function editAuditionFromView(id = null) {
						const viewModal = bootstrap.Modal.getInstance(document.getElementById('viewAuditionModal'));
						viewModal.hide();

						// Use current ID if not provided
						const auditionId = id || currentViewAuditionId;
						if (auditionId) {
							setTimeout(() => editAudition(auditionId), 300);
						}
					}

					function searchAuditions() {
						const searchTerm = document.getElementById('auditionSearchInput').value.toLowerCase();
						const rows = document.querySelectorAll('.audition-row');

						rows.forEach(row => {
							const title = row.getAttribute('data-title');
							const instrument = row.getAttribute('data-instrument');
							const location = row.getAttribute('data-location');

							if (title.includes(searchTerm) || instrument.includes(searchTerm) || location.includes(searchTerm)) {
								row.style.display = '';
							} else {
								row.style.display = 'none';
							}
						});
					}

					function filterAuditions() {
						const status = document.getElementById('auditionStatusFilter').value.toLowerCase();
						const rows = document.querySelectorAll('.audition-row');

						rows.forEach(row => {
							const rowStatus = row.getAttribute('data-status');

							if (status === '' || rowStatus === status) {
								row.style.display = '';
							} else {
								row.style.display = 'none';
							}
						});
					}

					function createAudition() {
						document.getElementById('modalTitle').textContent = 'Create New Audition';
						document.getElementById('auditionForm').reset();
						document.getElementById('audition_id').value = '';

						// Set today's date as min for date inputs
						const today = new Date().toISOString().split('T')[0];
						document.getElementById('audition_date').min = today;
						document.getElementById('deadline').min = today;

						// Set default dates (next week for deadline, next month for audition)
						const nextWeek = new Date();
						nextWeek.setDate(nextWeek.getDate() + 7);
						const nextMonth = new Date();
						nextMonth.setDate(nextMonth.getDate() + 30);

						document.getElementById('deadline').value = nextWeek.toISOString().split('T')[0];
						document.getElementById('audition_date').value = nextMonth.toISOString().split('T')[0];

						const modal = new bootstrap.Modal(document.getElementById('auditionModal'));
						modal.show();
					}

					function editAudition(id) {
						fetch(`<?= site_url("admin/api_get_audition/") ?>${ id } `)
							.then(response => response.json())
							.then(data => {
								if (data.status === 'success') {
									const audition = data.data;

									document.getElementById('modalTitle').textContent = 'Edit Audition';
									document.getElementById('audition_id').value = audition.id;
									document.getElementById('title').value = audition.title;
									document.getElementById('instrument').value = audition.instrument;
									document.getElementById('description').value = audition.description;
									document.getElementById('location').value = audition.location;
									document.getElementById('max_participants').value = audition.max_participants;
									document.getElementById('audition_date').value = audition.audition_date;
									document.getElementById('deadline').value = audition.deadline;
									document.getElementById('requirements').value = audition.requirements;
									document.getElementById('status').value = audition.status;

									const modal = new bootstrap.Modal(document.getElementById('auditionModal'));
									modal.show();
								} else {
									alert('Error: ' + data.message);
								}
							})
							.catch(error => {
								alert('Network error: ' + error.message);
							});
					}

				function saveAudition() {
	const form = document.getElementById('auditionForm');
	if (!form) {
		alert('Form not found!');
		return;
	}
	
	// Validate dates first
	const auditionDate = new Date(document.getElementById('audition_date').value);
	const deadlineDate = new Date(document.getElementById('deadline').value);
	const today = new Date();
	
	if (auditionDate < today) {
		alert('Audition date cannot be in the past!');
		return;
	}

	if (deadlineDate < today) {
		alert('Deadline cannot be in the past!');
		return;
	}

	if (deadlineDate > auditionDate) {
		alert('Deadline cannot be after the audition date!');
		return;
	}
	
	// Set the form action
	const auditionId = document.getElementById('audition_id')?.value;
	if (auditionId) {
		form.action = `<?= site_url("admin/api_update_audition/") ?>${ auditionId } `;
	} else {
		form.action = '<?= site_url("admin/audition-store") ?>';
	}
	
	// Add method for update
	if (auditionId) {
		const methodInput = document.createElement('input');
		methodInput.type = 'hidden';
		methodInput.name = '_method';
		methodInput.value = 'PUT';
		form.appendChild(methodInput);
	}
	
	// Show loading
	const submitBtn = document.querySelector('#auditionModal .btn-primary');
	if (submitBtn) {
		submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
		submitBtn.disabled = true;
	}
	
	// Submit the form
	form.submit();
}


					// Alternative SIMPLE version that always works:
				
			// Test function to debug the endpoint
function testEndpoint() {
	const url = '<?= site_url("admin/audition-store") ?>'; // Changed from api_audition_store to audition-store
	console.log('Testing endpoint:', url);
	
	fetch(url, {
		method: 'POST',
		headers: {
			'Content-Type': 'application/json',
			'X-Requested-With': 'XMLHttpRequest'
		},
		body: JSON.stringify({ test: 'data' })
	})
	.then(response => {
		console.log('Response status:', response.status);
		console.log('Response headers:', [...response.headers.entries()]);
		return response.text();
	})
	.then(text => {
		console.log('Response text:', text);
		
		// Check if it's HTML
		if (text.includes('<!DOCTYPE') || text.includes('<html')) {
			console.error('ERROR: Got HTML instead of JSON!');
			console.error('This means the endpoint does not exist (404)');
			
			// Extract title from HTML
			const match = text.match(/<title[^>]*>(.*?)<\/title>/i);
			const title = match ? match[1] : 'No title';
			alert(`Endpoint test FAILED(404): ${ title } \n\nCheck routes and controller.`);
		} else {
			console.log('Response appears to be JSON/plain text');
			alert('Endpoint responded (not necessarily with valid JSON). Check console.');
		}
	})
	.catch(error => {
		console.error('Fetch error:', error);
		alert('Fetch error: ' + error.message);
	});
}
					function deleteAudition(id, title) {
						if (confirm(`Are you sure you want to delete the audition "${title}" ? This action cannot be undone.`)) {
							fetch(`<?= site_url("admin/api_delete_audition/") ?>${ id }`, {
								method: 'DELETE'
							})
								.then(response => response.json())
								.then(data => {
									if (data.status === 'success') {
										alert(data.message);
										loadAuditions();
									} else {
										alert('Error: ' + data.message);
									}
								})
								.catch(error => {
									alert('Network error: ' + error.message);
								});
						}
					}
			</script> -->

			<?php elseif ($page === 'applications'): ?>
				<div class="table-container" style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">

						<div style="display: flex; gap: 10px;">
							<?php if ($current_category !== 'all'): ?>
								<a href="<?= site_url('admin/music-auditions?category=all') ?>"
									style="display: inline-block; padding: 8px 16px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
									<i class="fas fa-times"></i> Clear Filter
								</a>
							<?php endif; ?>
						</div>
					</div>

					<!-- Category Filter Tabs -->
					<div style="margin-bottom: 30px; background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 20px;">
						<h6 style="margin: 0 0 15px 0; font-weight: 600; color: #495057; font-size: 16px;">
							</i> Filter by Category
						</h6>

						<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px;">
							<!-- All Applications Card -->
							<a href="<?= site_url('admin/music-auditions?category=all') ?>"
								style="text-decoration: none; display: block; padding: 20px; 
                      background-color: <?= $current_category == 'all' ? '#e3f2fd' : '#f8f9fa' ?>;
                      border: 2px solid <?= $current_category == 'all' ? '#2196f3' : '#e0e0e0' ?>;
                      border-radius: 8px; transition: all 0.3s ease;">
								<div style="display: flex; align-items: center; margin-bottom: 10px;">
									<div style="width: 40px; height: 40px; border-radius: 50%; background-color: <?= $current_category == 'all' ? '#2196f3' : '#6c757d' ?>; 
                                display: flex; align-items: center; justify-content: center; margin-right: 12px;">
										<i class="fas fa-layer-group" style="color: white; font-size: 18px;"></i>
									</div>
									<div>
										<h6 style="margin: 0; font-weight: 600; color: #333;">All Applications</h6>
										<span style="font-size: 24px; font-weight: 700; color: #333;"><?= $category_counts['all'] ?></span>
									</div>
								</div>
								<p style="margin: 10px 0 0 0; color: #666; font-size: 13px;">
									View all audition applications
								</p>
							</a>

							<!-- Fixed Categories Cards -->
							<?php foreach ($fixed_categories as $cat):
								$cat_key = strtolower($cat);
							?>
								<a href="<?= site_url('admin/music-auditions?category=' . $cat_key) ?>"
									style="text-decoration: none; display: block; padding: 20px; 
                      background-color: <?= $current_category == $cat_key ? '#e8f5e9' : '#f8f9fa' ?>;
                      border: 2px solid <?= $current_category == $cat_key ? '#4caf50' : '#e0e0e0' ?>;
                      border-radius: 8px; transition: all 0.3s ease;">
									<div style="display: flex; align-items: center; margin-bottom: 10px;">
										<div style="width: 40px; height: 40px; border-radius: 50%; background-color: <?= $current_category == $cat_key ? '#4caf50' : '#6c757d' ?>; 
                                display: flex; align-items: center; justify-content: center; margin-right: 12px;">
											<i class="fas fa-<?= $cat_key == 'music' ? 'music' : ($cat_key == 'dancing' ? 'dancing' : 'user') ?>"
												style="color: white; font-size: 18px;"></i>
										</div>
										<div>
											<h6 style="margin: 0; font-weight: 600; color: #333;"><?= $cat ?></h6>
											<span style="font-size: 24px; font-weight: 700; color: #333;">
												<?= isset($category_counts[$cat_key]) ? $category_counts[$cat_key] : 0 ?>
											</span>
										</div>
									</div>
									<p style="margin: 10px 0 0 0; color: #666; font-size: 13px;">
										<?= $cat ?> audition applications
									</p>
								</a>
							<?php endforeach; ?>

							<!-- Other Category Card -->
							<a href="<?= site_url('admin/music-auditions?category=other') ?>"
								style="text-decoration: none; display: block; padding: 20px; 
                      background-color: <?= $current_category == 'other' ? '#fff3e0' : '#f8f9fa' ?>;
                      border: 2px solid <?= $current_category == 'other' ? '#ff9800' : '#e0e0e0' ?>;
                      border-radius: 8px; transition: all 0.3s ease;">
								<div style="display: flex; align-items: center; margin-bottom: 10px;">
									<div style="width: 40px; height: 40px; border-radius: 50%; background-color: <?= $current_category == 'other' ? '#ff9800' : '#6c757d' ?>; 
                                display: flex; align-items: center; justify-content: center; margin-right: 12px;">
										<i class="fas fa-ellipsis-h" style="color: white; font-size: 18px;"></i>
									</div>
									<div>
										<h6 style="margin: 0; font-weight: 600; color: #333;">Other</h6>
										<span style="font-size: 24px; font-weight: 700; color: #333;">
											<?= isset($category_counts['other']) ? $category_counts['other'] : 0 ?>
										</span>
									</div>
								</div>
								<p style="margin: 10px 0 0 0; color: #666; font-size: 13px;">
									Other categories applications
								</p>
							</a>
						</div>
					</div>

					<!-- Current Category Info -->
					<?php if ($current_category !== 'all'): ?>
						<div style="margin-bottom: 20px; padding: 15px 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; color: white;">
							<div style="display: flex; justify-content: space-between; align-items: center;">
								<div>
									<h5 style="margin: 0; font-weight: 600; display: flex; align-items: center; gap: 10px;">
										<i class="fas fa-folder-open"></i>
										<?= $all_categories[$current_category] ?> Applications
									</h5>
									<p style="margin: 5px 0 0 0; opacity: 0.9;">
										<?= isset($category_counts[$current_category]) ? $category_counts[$current_category] : 0 ?>
										application(s) found
									</p>
								</div>
								<a href="<?= site_url('admin/music-auditions?category=all') ?>"
									style="display: inline-flex; align-items: center; gap: 5px; padding: 8px 16px; 
                      background-color: rgba(255,255,255,0.2); color: white; border-radius: 4px; 
                      text-decoration: none; border: 1px solid rgba(255,255,255,0.3);">
									<i class="fas fa-times"></i> Back to All
								</a>
							</div>
						</div>
					<?php endif; ?>

					<!-- Applications Table Section -->
					<div style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px;">
						<!-- Flash Messages -->
						<?php if ($this->session->flashdata('success')): ?>
							<div style="padding: 12px 15px; margin-bottom: 20px; background-color: #d4edda; color: #155724; 
                        border: 1px solid #c3e6cb; border-radius: 4px; display: flex; align-items: center; gap: 10px;">
								<i class="fas fa-check-circle"></i>
								<?= $this->session->flashdata('success') ?>
							</div>
						<?php endif; ?>

						<?php if ($this->session->flashdata('error')): ?>
							<div style="padding: 12px 15px; margin-bottom: 20px; background-color: #f8d7da; color: #721c24; 
                        border: 1px solid #f5c6cb; border-radius: 4px; display: flex; align-items: center; gap: 10px;">
								<i class="fas fa-exclamation-circle"></i>
								<?= $this->session->flashdata('error') ?>
							</div>
						<?php endif; ?>

						<?php if (isset($applications) && !empty($applications)): ?>
							<!-- Table Header -->
							<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
								<div>
									<h6 style="margin: 0; font-weight: 600; color: #495057;">
										Applications List
									</h6>
									<p style="margin: 5px 0 0 0; color: #6c757d; font-size: 14px;">
										Total: <?= count($applications) ?> application(s)
									</p>
								</div>
								<div style="display: flex; gap: 10px;">
									<div style="position: relative;">
										<input type="text" placeholder="Search applications..."
											style="padding: 8px 12px 8px 35px; border: 1px solid #dee2e6; border-radius: 4px; width: 250px;">
										<i class="fas fa-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #6c757d;"></i>
									</div>
								</div>
							</div>

							<!-- Applications Table -->
							<div style="overflow-x: auto;">
								<table style="width: 100%; border-collapse: collapse;">
									<thead>
										<tr style="background-color: #f8f9fa;">
											<th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057; width: 70px;">
												ID</th>
											<th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
												Applicant Details</th>
											<th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
												Category</th>
											<th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
												Experience</th>
											<th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
												Status</th>
											<th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
												Applied Date</th>
											<th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057; width: 150px;">
												Actions</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($applications as $app): ?>
											<tr style="border-bottom: 1px solid #e9ecef; transition: background-color 0.2s;">
												<td style="padding: 12px; font-weight: 500; color: #495057;">
													#<?= str_pad($app->id, 4, '0', STR_PAD_LEFT) ?>
												</td>
												<td style="padding: 12px;">
													<div style="display: flex; flex-direction: column;">
														<span style="font-weight: 600; color: #333;"><?= htmlspecialchars($app->full_name) ?></span>
														<span style="color: #6c757d; font-size: 13px;"><?= htmlspecialchars($app->email) ?></span>
														<?php if (!empty($app->phone)): ?>
															<span style="color: #6c757d; font-size: 13px;"><?= htmlspecialchars($app->phone) ?></span>
														<?php endif; ?>
													</div>
												</td>
												<td style="padding: 12px;">
													<?php
													$instrument = htmlspecialchars($app->category);
													$is_fixed_category = in_array(strtolower($category), array_map('strtolower', $fixed_categories));
													$bg_color = $is_fixed_category ? '#e8f5e9' : '#fff3e0';
													$text_color = $is_fixed_category ? '#2e7d32' : '#ef6c00';
													?>
													<span style="display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; 
                                            background-color: <?= $bg_color ?>; color: <?= $text_color ?>; 
                                            border-radius: 20px; font-size: 12px; font-weight: 500;">
														<?php if ($is_fixed_category): ?>
															<i class="fas fa-check-circle" style="font-size: 10px;"></i>
														<?php else: ?>
															<i class="fas fa-ellipsis-h" style="font-size: 10px;"></i>
														<?php endif; ?>
														<?= $instrument ?>
													</span>
												</td>
												<td style="padding: 12px;">
													<span style="display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; 
                                            background-color: #e3f2fd; color: #1565c0; border-radius: 20px; 
                                            font-size: 12px; font-weight: 500;">
														<i class="fas fa-clock"></i>
														<?= isset($app->experience) ? $app->experience : '0' ?> years
													</span>
												</td>
												<td style="padding: 12px;">
													<?php
													$app_status = isset($app->application_status) ? $app->application_status : 'pending';

													$status_config = [
														'approved' => ['color' => '#155724', 'bg' => '#d4edda', 'icon' => 'check-circle'],
														'rejected' => ['color' => '#721c24', 'bg' => '#f8d7da', 'icon' => 'times-circle'],
														'reviewed' => ['color' => '#856404', 'bg' => '#fff3cd', 'icon' => 'eye'],
														'pending' => ['color' => '#383d41', 'bg' => '#e2e3e5', 'icon' => 'clock']
													];

													$config = isset($status_config[$app_status]) ? $status_config[$app_status] : $status_config['pending'];
													?>
													<span style="display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; 
                                            background-color: <?= $config['bg'] ?>; color: <?= $config['color'] ?>; 
                                            border-radius: 20px; font-size: 12px; font-weight: 500;">
														<i class="fas fa-<?= $config['icon'] ?>" style="font-size: 10px;"></i>
														<?= ucfirst($app_status) ?>
													</span>
												</td>
												<td style="padding: 12px;">
													<div style="display: flex; flex-direction: column;">
														<span style="font-weight: 500; color: #333;">
															<?= isset($app->created_at) ? date('d M Y', strtotime($app->created_at)) : 'N/A' ?>
														</span>
														<span style="color: #6c757d; font-size: 12px;">
															<?= isset($app->created_at) ? date('h:i A', strtotime($app->created_at)) : '' ?>
														</span>
													</div>
												</td>
												<td style="padding: 12px;">
													<div style="display: flex; gap: 5px;">
														<a href="<?= site_url('admin/view-application/' . $app->id) ?>"
															title="View Details"
															style="display: inline-flex; align-items: center; justify-content: center; 
                                              width: 36px; height: 36px; background-color: #17a2b8; color: white; 
                                              border-radius: 4px; text-decoration: none; transition: background-color 0.2s;">
															<i class="fas fa-eye"></i>
														</a>
														<a href="<?= site_url('admin/edit-application/' . $app->id) ?>"
															title="Edit Application"
															style="display: inline-flex; align-items: center; justify-content: center; 
                                              width: 36px; height: 36px; background-color: #ffc107; color: white; 
                                              border-radius: 4px; text-decoration: none; transition: background-color 0.2s;">
															<i class="fas fa-edit"></i>
														</a>
														<button onclick="confirmDelete(<?= $app->id ?>, '<?= htmlspecialchars($app->full_name, ENT_QUOTES) ?>')"
															title="Delete Application"
															style="display: inline-flex; align-items: center; justify-content: center; 
                                                   width: 36px; height: 36px; background-color: #dc3545; color: white; 
                                                   border: none; border-radius: 4px; cursor: pointer; transition: background-color 0.2s;">
															<i class="fas fa-trash"></i>
														</button>
													</div>
												</td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>

							<!-- Table Footer -->
							<div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #dee2e6; 
                        display: flex; justify-content: space-between; align-items: center; color: #6c757d;">
								<div>
									Showing <?= count($applications) ?> of <?= $category_counts[$current_category] ?> application(s)
								</div>
								<div style="display: flex; gap: 10px; align-items: center;">
									<span style="font-size: 14px;">Rows per page:</span>
									<select style="padding: 4px 8px; border: 1px solid #dee2e6; border-radius: 4px;">
										<option>10</option>
										<option>25</option>
										<option>50</option>
									</select>
								</div>
							</div>

						<?php else: ?>
							<!-- Empty State -->
							<div style="text-align: center; padding: 60px 20px;">
								<div style="width: 80px; height: 80px; margin: 0 auto 20px; background-color: #f8f9fa; 
                            border-radius: 50%; display: flex; align-items: center; justify-content: center;">
									<i class="fas fa-inbox" style="font-size: 36px; color: #adb5bd;"></i>
								</div>
								<h5 style="margin-bottom: 10px; color: #495057; font-weight: 600;">
									No Applications Found
								</h5>
								<p style="color: #6c757d; max-width: 400px; margin: 0 auto 20px;">
									<?php if ($current_category !== 'all'): ?>
										No applications found for the <strong><?= $all_categories[$current_category] ?></strong> category.
									<?php else: ?>
										No audition applications have been submitted yet.
									<?php endif; ?>
								</p>
								<?php if ($current_category !== 'all'): ?>
									<a href="<?= site_url('admin/music-auditions?category=all') ?>"
										style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; 
                          background-color: #007bff; color: white; border-radius: 4px; text-decoration: none;">
										<i class="fas fa-layer-group"></i>
										View All Applications
									</a>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<script>
					function confirmDelete(id, name) {
						if (confirm(`Are you sure you want to delete the application from "${name}"? This action cannot be undone.`)) {
							window.location.href = '<?= site_url("admin/delete-application/") ?>' + id;
						}
					}
				</script>

			<?php elseif ($page === 'view_application'): ?>
				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<div>
							<h4 style="margin: 0 0 10px 0; font-weight: 600; color: #333;">
								<i class="fas fa-file-alt" style="margin-right: 10px;"></i>
								Application Details - <?= htmlspecialchars($app->full_name ?? '') ?>
							</h4>
							<nav style="font-size: 14px; color: #6c757d; display: flex; align-items: center; gap: 5px;">
								<a href="<?= site_url('admin/dashboard') ?>"
									style="color: #007bff; text-decoration: none;">Dashboard</a> /
								<a href="<?= site_url('admin/music-auditions') ?>"
									style="color: #007bff; text-decoration: none;">Applications</a> /
								<span style="color: #495057;">View</span>
							</nav>
						</div>
						<div style="display: flex; gap: 10px;">
							<a href="<?= site_url('admin/edit-application/' . $app->id) ?>"
								style="display: inline-flex; align-items: center; gap: 5px; padding: 8px 16px; background-color: #007bff; color: white; border-radius: 4px; text-decoration: none;">
								<i class="fas fa-edit"></i> Edit
							</a>
							<a href="<?= site_url('admin/music-auditions') ?>"
								style="display: inline-flex; align-items: center; gap: 5px; padding: 8px 16px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
								<i class="fas fa-arrow-left"></i> Back
							</a>
						</div>
					</div>

					<!-- Application Header Card -->
					<div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; color: white; padding: 20px; margin-bottom: 20px;">
						<div style="display: flex; justify-content: space-between; align-items: center;">
							<div>
								<h5 style="margin: 0 0 5px 0; font-weight: 600; display: flex; align-items: center; gap: 10px;">
									<?= $app->application_id ?>
									<span style="font-size: 14px; background: rgba(255,255,255,0.2); padding: 2px 8px; border-radius: 12px;">
										ID: <?= $app->id ?>
									</span>
								</h5>
								<p style="margin: 0; opacity: 0.9;">
									Applied on <?= date('d M Y, h:i A', strtotime($app->created_at)) ?>
								</p>
							</div>
							<div style="display: flex; gap: 15px;">
								<?php
								// Determine category
								$app_category = isset($app->category) ? $app->category : (isset($app->instrument) ? $app->instrument : 'Other');
								$category_colors = [
									'Acting' => '#2196F3',
									'Music' => '#4CAF50',
									'Dancing' => '#9C27B0',
									'Signing' => '#FF9800',
									'other' => '#607D8B'
								];
								$category_color = $category_colors[$app_category] ?? '#6c757d';
								?>
								<span style="display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px; background-color: rgba(255,255,255,0.2); border-radius: 20px;">
									<i class="fas fa-tag"></i>
									<?= ucfirst($app_category) ?>
								</span>

								<?php
								// Status badge
								$current_status = isset($app->application_status) ? $app->application_status : (isset($app->status) ? strtolower($app->status) : 'pending');
								$status_bg = $current_status == 'approved' ? '#d4edda' : ($current_status == 'rejected' ? '#f8d7da' : ($current_status == 'reviewed' ? '#fff3cd' : (strtolower($current_status) == 'submitted' ? '#cce5ff' : '#e2e3e5')));

								$status_color = $current_status == 'approved' ? '#155724' : ($current_status == 'rejected' ? '#721c24' : ($current_status == 'reviewed' ? '#856404' : (strtolower($current_status) == 'submitted' ? '#004085' : '#383d41')));
								?>
								<span style="display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px; background-color: <?= $status_bg ?>; color: <?= $status_color ?>; border-radius: 20px;">
									<i class="fas fa-circle" style="font-size: 8px;"></i>
									<?= ucfirst($current_status) ?>
								</span>

								<?php if (isset($app->payment_status)): ?>
									<?php
									$payment_color = strtolower($app->payment_status) == 'paid' ? '#28a745' : (strtolower($app->payment_status) == 'unpaid' ? '#dc3545' : '#6c757d');
									?>
									<span style="display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px; background-color: rgba(255,255,255,0.2); border-radius: 20px;">
										<i class="fas fa-<?= strtolower($app->payment_status) == 'paid' ? 'check-circle' : 'times-circle' ?>"></i>
										<?= $app->payment_status ?>
									</span>
								<?php endif; ?>
							</div>
						</div>
					</div>

					<!-- Flash Messages -->
					<?php if ($this->session->flashdata('success')): ?>
						<div style="padding: 12px 15px; margin-bottom: 20px; background-color: #d4edda; color: #155724; 
                    border: 1px solid #c3e6cb; border-radius: 4px; display: flex; align-items: center; gap: 10px;">
							<i class="fas fa-check-circle"></i>
							<?= $this->session->flashdata('success') ?>
						</div>
					<?php endif; ?>

					<?php if ($this->session->flashdata('error')): ?>
						<div style="padding: 12px 15px; margin-bottom: 20px; background-color: #f8d7da; color: #721c24; 
                    border: 1px solid #f5c6cb; border-radius: 4px; display: flex; align-items: center; gap: 10px;">
							<i class="fas fa-exclamation-circle"></i>
							<?= $this->session->flashdata('error') ?>
						</div>
					<?php endif; ?>

					<!-- Main Content Grid -->
					<div style="display: grid; grid-template-columns: 1fr 350px; gap: 20px;">
						<!-- Left Column - Application Details -->
						<div>
							<!-- Personal Information Card -->
							<div style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px; margin-bottom: 20px;">
								<h6 style="margin: 0 0 20px 0; font-weight: 600; color: #333; display: flex; align-items: center; gap: 10px;">
									<i class="fas fa-user" style="color: #2196F3;"></i>
									Personal Information
								</h6>
								<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
									<div>
										<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">Full Name</label>
										<p style="margin: 0; padding: 8px 0; color: #333; font-weight: 500;"><?= htmlspecialchars($app->full_name ?? '') ?></p>
									</div>

									<div>
										<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">Email Address</label>
										<p style="margin: 0; padding: 8px 0; color: #333;">
											<?= htmlspecialchars($app->email ?? '') ?>
											<?php if (isset($app->user_id)): ?>
												<span style="font-size: 12px; color: #6c757d;">(User ID: <?= $app->user_id ?>)</span>
											<?php endif; ?>
										</p>
									</div>

									<div>
										<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">Mobile Number</label>
										<p style="margin: 0; padding: 8px 0; color: #333; font-weight: 500;">
											<?= htmlspecialchars($app->mobile_number ?? $app->phone ?? '') ?>
										</p>
									</div>

									<div>
										<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">WhatsApp Number</label>
										<p style="margin: 0; padding: 8px 0; color: #333; font-weight: 500;"><?= htmlspecialchars($app->whatsapp_number ?? '') ?></p>
									</div>

									<div>
										<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">Father's Name</label>
										<p style="margin: 0; padding: 8px 0; color: #333;"><?= htmlspecialchars($app->father_name ?? '') ?></p>
									</div>

									<div>
										<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">Mother's Name</label>
										<p style="margin: 0; padding: 8px 0; color: #333;"><?= htmlspecialchars($app->mother_name ?? '') ?></p>
									</div>

									<div>
										<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">Date of Birth</label>
										<p style="margin: 0; padding: 8px 0; color: #333;">
											<?= isset($app->date_of_birth) ? date('d M Y', strtotime($app->date_of_birth)) : '' ?>
										</p>
									</div>

									<div>
										<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">Age</label>
										<p style="margin: 0; padding: 8px 0; color: #333;">
											<?php
											$age = '';
											if (isset($app->age_years)) {
												$age = $app->age_years . ' years';
												if (isset($app->age_months)) {
													$age .= ', ' . $app->age_months . ' months';
												}
												if (isset($app->age_days)) {
													$age .= ', ' . $app->age_days . ' days';
												}
											} elseif (isset($app->age)) {
												$age = $app->age . ' years';
											}
											echo $age;
											?>
										</p>
									</div>
								</div>
							</div>

							<!-- Address Information Card -->
							<div style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px; margin-bottom: 20px;">
								<h6 style="margin: 0 0 20px 0; font-weight: 600; color: #333; display: flex; align-items: center; gap: 10px;">
									<i class="fas fa-map-marker-alt" style="color: #F44336;"></i>
									Address Information
								</h6>
								<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
									<div style="grid-column: span 2;">
										<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">Permanent Address</label>
										<div style="background-color: #f8f9fa; padding: 12px; border-radius: 4px; border-left: 4px solid #007bff;">
											<?= nl2br(htmlspecialchars($app->permanent_address ?? $app->address ?? '')) ?>
										</div>
									</div>

									<?php if (isset($app->correspondence_address) && $app->correspondence_address !== $app->permanent_address): ?>
										<div style="grid-column: span 2;">
											<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">Correspondence Address</label>
											<div style="background-color: #f8f9fa; padding: 12px; border-radius: 4px; border-left: 4px solid #28a745;">
												<?= nl2br(htmlspecialchars($app->correspondence_address)) ?>
											</div>
										</div>
									<?php endif; ?>

									<?php if (isset($app->audition_place)): ?>
										<div style="grid-column: span 2;">
											<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">Preferred Audition Place</label>
											<p style="margin: 0; padding: 8px 0; color: #333; font-weight: 500;">
												<i class="fas fa-map-pin" style="color: #FF9800;"></i>
												<?= htmlspecialchars($app->audition_place) ?>
											</p>
										</div>
									<?php endif; ?>
								</div>
							</div>

							<!-- Category & Skills Card -->
							<div style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px; margin-bottom: 20px;">
								<h6 style="margin: 0 0 20px 0; font-weight: 600; color: #333; display: flex; align-items: center; gap: 10px;">
									<i class="fas fa-star" style="color: #FFC107;"></i>
									Category & Skills Information
								</h6>
								<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
									<div>
										<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">Category</label>
										<p style="margin: 0; padding: 8px 0; color: #333; font-weight: 500;"><?= htmlspecialchars($app->category ?? $app->instrument ?? '') ?></p>
									</div>

									<?php if (isset($app->singing_experience)): ?>
										<div>
											<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">Experience Level</label>
											<p style="margin: 0; padding: 8px 0; color: #333;">
												<?= htmlspecialchars($app->singing_experience ?? $app->experience ?? '0 years') ?>
											</p>
										</div>
									<?php endif; ?>

									<?php if (isset($app->skill_level)): ?>
										<div>
											<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">Skill Level</label>
											<p style="margin: 0; padding: 8px 0; color: #333;"><?= htmlspecialchars($app->skill_level) ?></p>
										</div>
									<?php endif; ?>

									<?php if (isset($app->mother_tongue)): ?>
										<div>
											<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">Mother Tongue</label>
											<p style="margin: 0; padding: 8px 0; color: #333;"><?= htmlspecialchars($app->mother_tongue) ?></p>
										</div>
									<?php endif; ?>

									<?php if (isset($app->other_languages)): ?>
										<div style="grid-column: span 2;">
											<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">Other Languages Known</label>
											<div style="display: flex; flex-wrap: wrap; gap: 8px;">
												<?php
												$languages = explode(',', $app->other_languages);
												foreach ($languages as $lang):
													$lang = trim($lang);
													if (!empty($lang)):
												?>
														<span style="display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; 
                                        background-color: #e3f2fd; color: #1565c0; border-radius: 20px; 
                                        font-size: 12px; font-weight: 500;">
															<i class="fas fa-language"></i>
															<?= htmlspecialchars($lang) ?>
														</span>
												<?php endif;
												endforeach; ?>
											</div>
										</div>
									<?php endif; ?>
								</div>
							</div>

							<!-- Awards & Additional Information Card -->
							<div style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px; margin-bottom: 20px;">
								<h6 style="margin: 0 0 20px 0; font-weight: 600; color: #333; display: flex; align-items: center; gap: 10px;">
									<i class="fas fa-award" style="color: #9C27B0;"></i>
									Awards & Additional Information
								</h6>

								<?php if (isset($app->awards) && !empty($app->awards)): ?>
									<div style="margin-bottom: 20px;">
										<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">Awards & Achievements</label>
										<div style="background-color: #f8f9fa; padding: 12px; border-radius: 4px; border-left: 4px solid #9C27B0;">
											<?= nl2br(htmlspecialchars($app->awards)) ?>
										</div>
									</div>
								<?php endif; ?>

								<?php if (isset($app->additional_info) && !empty($app->additional_info)): ?>
									<div style="margin-bottom: 20px;">
										<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">Additional Information</label>
										<div style="background-color: #f8f9fa; padding: 12px; border-radius: 4px; border-left: 4px solid #007bff;">
											<?= nl2br(htmlspecialchars($app->additional_info)) ?>
										</div>
									</div>
								<?php endif; ?>
							</div>

							<!-- Social Media Links Card -->
							<?php
							$social_fields = [
								'instagram_url' => ['icon' => 'fab fa-instagram', 'color' => '#E4405F'],
								'facebook_url' => ['icon' => 'fab fa-facebook', 'color' => '#1877F2'],
								'twitter_url' => ['icon' => 'fab fa-twitter', 'color' => '#1DA1F2'],
								'linkedin_url' => ['icon' => 'fab fa-linkedin', 'color' => '#0A66C2'],
								'youtube_url' => ['icon' => 'fab fa-youtube', 'color' => '#FF0000'],
								'snapchat_url' => ['icon' => 'fab fa-snapchat', 'color' => '#FFFC00'],
								'other_social_url' => ['icon' => 'fas fa-globe', 'color' => '#6c757d']
							];

							$has_social = false;
							foreach ($social_fields as $field => $config) {
								if (!empty($app->$field)) {
									$has_social = true;
									break;
								}
							}

							if ($has_social):
							?>
								<div style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px; margin-bottom: 20px;">
									<h6 style="margin: 0 0 20px 0; font-weight: 600; color: #333; display: flex; align-items: center; gap: 10px;">
										<i class="fas fa-share-alt" style="color: #4CAF50;"></i>
										Social Media Links
									</h6>
									<div style="display: flex; flex-wrap: wrap; gap: 15px;">
										<?php foreach ($social_fields as $field => $config): ?>
											<?php if (!empty($app->$field)): ?>
												<a href="<?= htmlspecialchars($app->$field) ?>" target="_blank"
													style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; 
                                  background-color: <?= $config['color'] ?>; color: white; border-radius: 4px; 
                                  text-decoration: none; font-weight: 500;">
													<i class="<?= $config['icon'] ?>"></i>
													<?= ucfirst(str_replace('_url', '', $field)) ?>
												</a>
											<?php endif; ?>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endif; ?>

							<!-- Video Links -->
							<?php if (isset($app->video_link_1) && !empty($app->video_link_1)): ?>
								<div style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px; margin-bottom: 20px;">
									<h6 style="margin: 0 0 20px 0; font-weight: 600; color: #333; display: flex; align-items: center; gap: 10px;">
										<i class="fas fa-video" style="color: #FF5722;"></i>
										Video Submission
									</h6>
									<div>
										<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 10px; font-size: 14px;">Video Link</label>
										<a href="<?= htmlspecialchars($app->video_link_1) ?>" target="_blank"
											style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; 
                              background-color: #007bff; color: white; border-radius: 4px; text-decoration: none;">
											<i class="fas fa-external-link-alt"></i>
											View Video Submission
										</a>
									</div>
								</div>
							<?php endif; ?>
						</div>

						<!-- Right Column - Sidebar -->
						<div>
							<!-- Application Status Card -->
							<div style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 20px; margin-bottom: 20px;">
								<h6 style="margin: 0 0 15px 0; font-weight: 600; color: #333; display: flex; align-items: center; gap: 10px;">
									<i class="fas fa-info-circle" style="color: #007bff;"></i>
									Application Status
								</h6>
								<div style="display: flex; flex-direction: column; gap: 15px;">
									<div>
										<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 13px;">Current Status</label>
										<div style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; 
                                    background-color: <?= $status_bg ?>; color: <?= $status_color ?>; 
                                    border-radius: 4px; font-weight: 500;">
											<i class="fas fa-<?= $current_status == 'approved' ? 'check-circle' : ($current_status == 'rejected' ? 'times-circle' : 'clock') ?>"></i>
											<?= ucfirst($current_status) ?>
										</div>
									</div>

									<?php if (isset($app->admin_notes) && !empty($app->admin_notes)): ?>
										<div>
											<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 13px;">Admin Notes</label>
											<div style="background-color: #f8f9fa; padding: 12px; border-radius: 4px; font-size: 14px; color: #495057;">
												<?= nl2br(htmlspecialchars($app->admin_notes)) ?>
											</div>
										</div>
									<?php endif; ?>

									<div>
										<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 13px;">Last Updated</label>
										<p style="margin: 0; color: #333; font-size: 14px;">
											<?= isset($app->updated_at) ? date('d M Y, h:i A', strtotime($app->updated_at)) : 'Never updated' ?>
										</p>
									</div>
								</div>
							</div>

							<!-- Payment Information Card -->
							<?php if (isset($app->payment_status) || isset($app->registration_fee)): ?>
								<div style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 20px; margin-bottom: 20px;">
									<h6 style="margin: 0 0 15px 0; font-weight: 600; color: #333; display: flex; align-items: center; gap: 10px;">
										<i class="fas fa-credit-card" style="color: #28a745;"></i>
										Payment Information
									</h6>
									<div style="display: flex; flex-direction: column; gap: 15px;">
										<?php if (isset($app->registration_fee)): ?>
											<div>
												<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 13px;">Registration Fee</label>
												<p style="margin: 0; color: #333; font-size: 18px; font-weight: 600;">
													₹<?= number_format($app->registration_fee, 2) ?>
												</p>
											</div>
										<?php endif; ?>

										<?php if (isset($app->payment_status)): ?>
											<div>
												<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 13px;">Payment Status</label>
												<?php
												$payment_status = strtolower($app->payment_status);
												$payment_bg = $payment_status == 'paid' ? '#d4edda' : ($payment_status == 'unpaid' ? '#f8d7da' : '#e2e3e5');
												$payment_color = $payment_status == 'paid' ? '#155724' : ($payment_status == 'unpaid' ? '#721c24' : '#383d41');
												?>
												<div style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; 
                                    background-color: <?= $payment_bg ?>; color: <?= $payment_color ?>; 
                                    border-radius: 4px; font-weight: 500;">
													<i class="fas fa-<?= $payment_status == 'paid' ? 'check-circle' : 'times-circle' ?>"></i>
													<?= ucfirst($payment_status) ?>
												</div>
											</div>
										<?php endif; ?>

										<?php if (isset($app->payment_reference) && !empty($app->payment_reference)): ?>
											<div>
												<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 13px;">Payment Reference</label>
												<p style="margin: 0; color: #333; font-size: 14px; word-break: break-all;">
													<?= htmlspecialchars($app->payment_reference) ?>
												</p>
											</div>
										<?php endif; ?>
									</div>
								</div>
							<?php endif; ?>

							<!-- Terms & Conditions Card -->
							<div style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 20px; margin-bottom: 20px;">
								<h6 style="margin: 0 0 15px 0; font-weight: 600; color: #333; display: flex; align-items: center; gap: 10px;">
									<i class="fas fa-file-contract" style="color: #6c757d;"></i>
									Terms & Conditions
								</h6>
								<div style="display: flex; flex-direction: column; gap: 10px;">
									<div style="display: flex; align-items: center; gap: 10px;">
										<div style="width: 24px; height: 24px; border-radius: 50%; background-color: #28a745; 
                                    display: flex; align-items: center; justify-content: center;">
											<i class="fas fa-check" style="color: white; font-size: 12px;"></i>
										</div>
										<span style="color: #495057; font-size: 14px;">Terms & Conditions Accepted</span>
									</div>
									<?php if (isset($app->same_address) && $app->same_address == '1'): ?>
										<div style="display: flex; align-items: center; gap: 10px;">
											<div style="width: 24px; height: 24px; border-radius: 50%; background-color: #28a745; 
                                    display: flex; align-items: center; justify-content: center;">
												<i class="fas fa-check" style="color: white; font-size: 12px;"></i>
											</div>
											<span style="color: #495057; font-size: 14px;">Correspondence address same as permanent</span>
										</div>
									<?php endif; ?>
								</div>
							</div>

							<!-- Quick Actions Card -->
							<div style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 20px;">
								<h6 style="margin: 0 0 15px 0; font-weight: 600; color: #333; display: flex; align-items: center; gap: 10px;">
									<i class="fas fa-bolt" style="color: #FF9800;"></i>
									Quick Actions
								</h6>
								<div style="display: flex; flex-direction: column; gap: 10px;">
									<a href="<?= site_url('admin/edit-application/' . $app->id) ?>"
										style="display: flex; align-items: center; gap: 10px; padding: 10px 15px; 
                              background-color: #007bff; color: white; border-radius: 4px; text-decoration: none;">
										<i class="fas fa-edit"></i>
										<span>Edit Application</span>
									</a>

									<?php if (isset($app->email) && !empty($app->email)): ?>
										<a href="mailto:<?= htmlspecialchars($app->email) ?>"
											style="display: flex; align-items: center; gap: 10px; padding: 10px 15px; 
                              background-color: #28a745; color: white; border-radius: 4px; text-decoration: none;">
											<i class="fas fa-envelope"></i>
											<span>Send Email</span>
										</a>
									<?php endif; ?>

									<?php if (isset($app->mobile_number) && !empty($app->mobile_number)): ?>
										<a href="tel:<?= htmlspecialchars($app->mobile_number) ?>"
											style="display: flex; align-items: center; gap: 10px; padding: 10px 15px; 
                              background-color: #17a2b8; color: white; border-radius: 4px; text-decoration: none;">
											<i class="fas fa-phone"></i>
											<span>Call Applicant</span>
										</a>
									<?php endif; ?>

									<button onclick="confirmDelete(<?= $app->id ?>, '<?= htmlspecialchars(addslashes($app->full_name ?? '')) ?>')"
										style="display: flex; align-items: center; gap: 10px; padding: 10px 15px; 
                                   background-color: #dc3545; color: white; border: none; border-radius: 4px; 
                                   cursor: pointer; text-align: left; width: 100%;">
										<i class="fas fa-trash"></i>
										<span>Delete Application</span>
									</button>
								</div>
							</div>
						</div>
					</div>
				</div>

				<script>
					function confirmDelete(id, name) {
						if (confirm('Are you sure you want to delete the application from "' + name + '"? This action cannot be undone.')) {
							window.location.href = '<?= site_url("admin/delete-application/") ?>' + id;
						}
					}
				</script>

			<?php elseif ($page === 'edit_application'): ?>
				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<div>
							<h4 style="margin: 0 0 10px 0; font-weight: 600; color: #333;">Edit Application -
								<?= htmlspecialchars($app->full_name) ?>
							</h4>
							<nav style="font-size: 14px; color: #6c757d;">
								<a href="<?= site_url('admin/dashboard') ?>"
									style="color: #007bff; text-decoration: none;">Dashboard</a> /
								<a href="<?= site_url('admin/music-auditions') ?>"
									style="color: #007bff; text-decoration: none;">Applications</a> /
								<a href="<?= site_url('admin/view-application/' . $app->id) ?>"
									style="color: #007bff; text-decoration: none;">View</a> /
								<span style="color: #495057;">Edit</span>
							</nav>
						</div>
						<a href="<?= site_url('admin/view-application/' . $app->id) ?>"
							style="display: inline-block; padding: 8px 16px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
							<i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Back to View
						</a>
					</div>

					<div
						style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px;">
						<!-- Flash Messages -->
						<?php if ($this->session->flashdata('success')): ?>
							<?= $this->session->flashdata('success') ?>
						<?php endif; ?>

						<?php if ($this->session->flashdata('error')): ?>
							<?= $this->session->flashdata('error') ?>
						<?php endif; ?>

						<form action="<?= site_url('admin/update-application/' . $app->id) ?>" method="POST">
							<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Applicant
										Name</label>
									<input type="text" value="<?= htmlspecialchars($app->full_name) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; background-color: #e9ecef; cursor: not-allowed;"
										readonly>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Email
										Address</label>
									<input type="email" value="<?= htmlspecialchars($app->email) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; background-color: #e9ecef; cursor: not-allowed;"
										readonly>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">category</label>
									<input type="text" value="<?= htmlspecialchars($app->category) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; background-color: #e9ecef; cursor: not-allowed;"
										readonly>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Experience</label>
									<input type="text" value="<?= $app->experience ?> years"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; background-color: #e9ecef; cursor: not-allowed;"
										readonly>
								</div>

								<!-- In your edit_application page -->
								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Status
										*</label>
									<select name="application_status" required
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
										<?php
										// FIXED: Changed $app->status to $app->application_status
										$current_status = set_value('application_status', isset($app->application_status) ? $app->application_status : 'pending');
										?>
										<option value="pending" <?= $current_status == 'pending' ? 'selected' : '' ?>>Pending
										</option>
										<option value="reviewed" <?= $current_status == 'reviewed' ? 'selected' : '' ?>>
											Reviewed</option>
										<option value="approved" <?= $current_status == 'approved' ? 'selected' : '' ?>>
											Approved</option>
										<option value="rejected" <?= $current_status == 'rejected' ? 'selected' : '' ?>>
											Rejected</option>
									</select>
									<?php echo form_error('application_status', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Applied
										Date</label>
									<input type="text" value="<?= date('d M Y, h:i A', strtotime($app->created_at)) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; background-color: #e9ecef; cursor: not-allowed;"
										readonly>
								</div>

								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Admin
										Notes</label>
									<textarea name="admin_notes" rows="4" placeholder="Add admin notes here..."
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; resize: vertical;"><?= set_value('admin_notes', $app->admin_notes) ?></textarea>
									<?php echo form_error('admin_notes', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>
							</div>

							<div style="margin-top: 30px;">
								<button type="submit"
									style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;">
									<i class="fas fa-save" style="margin-right: 5px;"></i> Update Application
								</button>
								<a href="<?= site_url('admin/view-application/' . $app->id) ?>"
									style="display: inline-block; padding: 10px 20px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
									<i class="fas fa-times" style="margin-right: 5px;"></i> Cancel
								</a>
							</div>
						</form>
					</div>
				</div>


			<?php elseif ($page === 'plans'): ?>
				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<h5 style="margin: 0; font-weight: 600; color: #333;">Plans Management</h5>
						<a href="<?= site_url('admin/plan-create') ?>"
							style="display: inline-block; padding: 8px 16px; background-color: #007bff; color: white; border-radius: 4px; text-decoration: none;">
							<i class="fas fa-plus" style="margin-right: 5px;"></i> Add New Plan
						</a>
					</div>

					<!-- Flash Messages -->
					<?php if ($this->session->flashdata('success')): ?>
						<?= $this->session->flashdata('success') ?>
					<?php endif; ?>

					<?php if ($this->session->flashdata('error')): ?>
						<?= $this->session->flashdata('error') ?>
					<?php endif; ?>

					<?php if (isset($plans) && !empty($plans)): ?>
						<div style="overflow-x: auto;">
							<table style="width: 100%; border-collapse: collapse;">
								<thead>
									<tr style="background-color: #f8f9fa;">
										<th
											style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
											ID</th>
										<th
											style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
											Title</th>
										<th
											style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
											Price</th>
										<th
											style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
											Currency</th>
										<th
											style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
											Duration</th>
										<th
											style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
											Type</th>
										<th
											style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
											Status</th>
										<th
											style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
											Created</th>
										<th
											style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
											Actions</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($plans as $plan): ?>
										<tr style="border-bottom: 1px solid #dee2e6;">
											<td style="padding: 12px;"><?= $plan->id ?></td>
											<td style="padding: 12px;">
												<strong><?= htmlspecialchars($plan->title) ?></strong>
												<?php if (!empty($plan->description)): ?>
													<br><small
														style="color: #6c757d;"><?= substr(htmlspecialchars($plan->description), 0, 50) ?>...</small>
												<?php endif; ?>
											</td>
											<td style="padding: 12px;">
												<?php
												$currency_code = !empty($plan->currency_code) ? $plan->currency_code : 'INR';
												$price = isset($plan->price) ? number_format($plan->price, 2) : '0.00';
												echo htmlspecialchars($currency_code) . ' ' . $price;
												?>
											</td>
											<td style="padding: 12px;">
												<?= !empty($plan->currency) ? htmlspecialchars($plan->currency) : 'INR' ?>
												<?php if (!empty($plan->currency_code)): ?>
													<br><small
														style="color: #6c757d;">(<?= htmlspecialchars($plan->currency_code) ?>)</small>
												<?php endif; ?>
											</td>
											<td style="padding: 12px;">
												<?= isset($plan->duration_days) ? $plan->duration_days : '0' ?> days
												<?php if (isset($plan->days) && $plan->days > 0): ?>
													<br><small style="color: #6c757d;">(<?= $plan->days ?> days access)</small>
												<?php endif; ?>
											</td>
											<td style="padding: 12px;">
												<?= !empty($plan->type) ? htmlspecialchars($plan->type) : 'Standard' ?>
											</td>
											<td style="padding: 12px;">
												<?php
												$status = isset($plan->status) ? $plan->status : 'inactive';
												$bg_color = $status == 'active' ? '#d4edda' : '#f8d7da';
												$status_color = $status == 'active' ? '#155724' : '#721c24';
												?>
												<span
													style="display: inline-block; padding: 4px 12px; border-radius: 20px; background-color: <?= $bg_color ?>; color: <?= $status_color ?>; border: 1px solid <?= str_replace('0.8', '0.5', $bg_color) ?>;">
													<?= ucfirst($status) ?>
												</span>
											</td>
											<td style="padding: 12px;">
												<?= date('d M Y', strtotime($plan->created_at)) ?>
											</td>
											<td style="padding: 12px;">
												<a href="<?= site_url('admin/plan-edit/' . $plan->id) ?>"
													style="display: inline-block; padding: 5px 10px; background-color: #ffc107; color: white; border-radius: 4px; text-decoration: none; margin-right: 5px;">
													<i class="fas fa-edit"></i>
												</a>
												<button onclick="confirmDelete(<?= $plan->id ?>)"
													style="display: inline-block; padding: 5px 10px; background-color: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer;">
													<i class="fas fa-trash"></i>
												</button>
											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					<?php else: ?>
						<div style="text-align: center; padding: 60px 20px; color: #6c757d;">
							<i class="fas fa-tasks" style="font-size: 48px; margin-bottom: 20px; color: #dee2e6;"></i>
							<h5 style="margin-bottom: 10px; color: #495057;">No Plans Available</h5>
							<p>There are no subscription plans created yet.</p>
						</div>
					<?php endif; ?>
				</div>

				<script>
					function confirmDelete(id) {
						if (confirm('Are you sure you want to delete this plan? This action cannot be undone.')) {
							window.location.href = '<?= site_url("admin/plan-delete/") ?>' + id;
						}
					}
				</script>

			<?php elseif ($page === 'plan_create'): ?>
				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<div>
							<h4 style="margin: 0 0 10px 0; font-weight: 600; color: #333;">Create New Plan</h4>
							<nav style="font-size: 14px; color: #6c757d;">
								<a href="<?= site_url('admin/dashboard') ?>"
									style="color: #007bff; text-decoration: none;">Dashboard</a> /
								<a href="<?= site_url('admin/plans') ?>"
									style="color: #007bff; text-decoration: none;">Plans</a> /
								<span style="color: #495057;">Create</span>
							</nav>
						</div>
						<a href="<?= site_url('admin/plans') ?>"
							style="display: inline-block; padding: 8px 16px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
							<i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Back to Plans
						</a>
					</div>

					<div
						style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px;">
						<!-- Flash Messages -->
						<?php if ($this->session->flashdata('success')): ?>
							<?= $this->session->flashdata('success') ?>
						<?php endif; ?>

						<?php if ($this->session->flashdata('error')): ?>
							<?= $this->session->flashdata('error') ?>
						<?php endif; ?>

						<form action="<?= site_url('admin/plan-store') ?>" method="POST">
							<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Plan
										Title *</label>
									<input type="text" name="title" required value="<?= set_value('title') ?>"
										placeholder="e.g., Basic Plan, Premium Plan"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('title', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Plan
										Type</label>
									<input type="text" name="type" value="<?= set_value('type') ?>"
										placeholder="e.g., Standard, Premium, Enterprise"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('type', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Price
										*</label>
									<input type="number" name="price" step="0.01" min="0" required
										value="<?= set_value('price') ?>" placeholder="0.00"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('price', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Currency
										Name</label>
									<input type="text" name="currency" value="<?= set_value('currency', 'US Dollar') ?>"
										placeholder="e.g., US Dollar, Euro"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('currency', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Currency
										Code</label>
									<input type="text" name="currency_code" value="<?= set_value('currency_code', 'INR') ?>"
										placeholder="e.g., INR, EUR, GBP"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('currency_code', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Duration
										(Days) *</label>
									<input type="number" name="duration_days" min="1" required
										value="<?= set_value('duration_days') ?>" placeholder="e.g., 30, 365"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('duration_days', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Access
										Days (Optional)</label>
									<input type="number" name="days" min="0" value="<?= set_value('days') ?>"
										placeholder="e.g., 30"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<small style="color: #6c757d; display: block; margin-top: 5px;">Number of days user can
										access</small>
									<?php echo form_error('days', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Status
										*</label>
									<select name="status" required
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
										<?php $current_status = set_value('status', 'active'); ?>
										<option value="active" <?= $current_status == 'active' ? 'selected' : '' ?>>Active
										</option>
										<option value="inactive" <?= $current_status == 'inactive' ? 'selected' : '' ?>>
											Inactive</option>
									</select>
									<?php echo form_error('status', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Description</label>
									<textarea name="description" rows="3" placeholder="Brief description of the plan"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; resize: vertical;"><?= set_value('description') ?></textarea>
									<?php echo form_error('description', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Details/Features</label>
									<textarea name="details" rows="6"
										placeholder="Enter plan details and features. Use bullet points or new lines for each feature."
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; resize: vertical;"><?= set_value('details') ?></textarea>
									<small style="color: #6c757d; display: block; margin-top: 5px;">
										Enter each feature on a new line. Example:<br>
										• 10 GB Storage<br>
										• 24/7 Support<br>
										• Premium Features
									</small>
									<?php echo form_error('details', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>
							</div>

							<div style="margin-top: 30px;">
								<button type="submit"
									style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;">
									<i class="fas fa-save" style="margin-right: 5px;"></i> Create Plan
								</button>
								<a href="<?= site_url('admin/plans') ?>"
									style="display: inline-block; padding: 10px 20px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
									<i class="fas fa-times" style="margin-right: 5px;"></i> Cancel
								</a>
							</div>
						</form>
					</div>
				</div>
			<?php elseif ($page === 'plan_edit'): ?>
				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<div>
							<h4 style="margin: 0 0 10px 0; font-weight: 600; color: #333;">Edit Plan -
								<?= htmlspecialchars($plan->title) ?>
							</h4>
							<nav style="font-size: 14px; color: #6c757d;">
								<a href="<?= site_url('admin/dashboard') ?>"
									style="color: #007bff; text-decoration: none;">Dashboard</a> /
								<a href="<?= site_url('admin/plans') ?>"
									style="color: #007bff; text-decoration: none;">Plans</a> /
								<span style="color: #495057;">Edit</span>
							</nav>
						</div>
						<a href="<?= site_url('admin/plans') ?>"
							style="display: inline-block; padding: 8px 16px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
							<i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Back to Plans
						</a>
					</div>

					<div
						style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px;">
						<!-- Flash Messages -->
						<?php if ($this->session->flashdata('success')): ?>
							<?= $this->session->flashdata('success') ?>
						<?php endif; ?>

						<?php if ($this->session->flashdata('error')): ?>
							<?= $this->session->flashdata('error') ?>
						<?php endif; ?>

						<form action="<?= site_url('admin/plan-update/' . $plan->id) ?>" method="POST">
							<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Plan
										Title *</label>
									<input type="text" name="title" required value="<?= set_value('title', $plan->title) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('title', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Plan
										Type</label>
									<input type="text" name="type" value="<?= set_value('type', $plan->type) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('type', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Price
										*</label>
									<input type="number" name="price" step="0.01" min="0" required
										value="<?= set_value('price', $plan->price) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('price', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Currency
										Name</label>
									<input type="text" name="currency" value="<?= set_value('currency', $plan->currency) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('currency', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Currency
										Code</label>
									<input type="text" name="currency_code"
										value="<?= set_value('currency_code', $plan->currency_code) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('currency_code', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Duration
										(Days) *</label>
									<input type="number" name="duration_days" min="1" required
										value="<?= set_value('duration_days', $plan->duration_days) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('duration_days', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Access
										Days (Optional)</label>
									<input type="number" name="days" min="0" value="<?= set_value('days', $plan->days) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('days', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Status
										*</label>
									<select name="status" required
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
										<?php $current_status = set_value('status', $plan->status); ?>
										<option value="active" <?= $current_status == 'active' ? 'selected' : '' ?>>Active
										</option>
										<option value="inactive" <?= $current_status == 'inactive' ? 'selected' : '' ?>>
											Inactive</option>
									</select>
									<?php echo form_error('status', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Description</label>
									<textarea name="description" rows="3"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; resize: vertical;"><?= set_value('description', $plan->description) ?></textarea>
									<?php echo form_error('description', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Details/Features</label>
									<textarea name="details" rows="6"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; resize: vertical;"><?= set_value('details', $plan->details) ?></textarea>
									<?php echo form_error('details', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>
							</div>

							<div style="margin-top: 30px;">
								<button type="submit"
									style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;">
									<i class="fas fa-save" style="margin-right: 5px;"></i> Update Plan
								</button>
								<a href="<?= site_url('admin/plans') ?>"
									style="display: inline-block; padding: 10px 20px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
									<i class="fas fa-times" style="margin-right: 5px;"></i> Cancel
								</a>
							</div>
						</form>
					</div>
				</div>



			<?php elseif ($page === 'blogs'): ?>
				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<h5 style="margin: 0; font-weight: 600; color: #333;">Blogs Management</h5>
						<a href="<?= site_url('admin/blog-create') ?>"
							style="display: inline-block; padding: 8px 16px; background-color: #007bff; color: white; border-radius: 4px; text-decoration: none;">
							<i class="fas fa-plus" style="margin-right: 5px;"></i> Add New Blog
						</a>
					</div>

					<!-- Flash Messages -->
					<?php if ($this->session->flashdata('success')): ?>
						<?= $this->session->flashdata('success') ?>
					<?php endif; ?>

					<?php if ($this->session->flashdata('error')): ?>
						<?= $this->session->flashdata('error') ?>
					<?php endif; ?>

					<?php if (isset($blogs) && !empty($blogs)): ?>
						<div style="overflow-x: auto;">
							<table style="width: 100%; border-collapse: collapse;">
								<thead>
									<tr style="background-color: #f8f9fa;">
										<th
											style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
											ID</th>
										<th
											style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
											Title</th>
										<th
											style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
											Category</th>
										<th
											style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
											Author</th>
										<th
											style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
											Status</th>
										<th
											style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
											Published Date</th>
										<th
											style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
											Actions</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($blogs as $blog): ?>
										<tr style="border-bottom: 1px solid #dee2e6;">
											<td style="padding: 12px;"><?= $blog->id ?></td>
											<td style="padding: 12px;">
												<strong><?= htmlspecialchars(substr($blog->title, 0, 50)) ?>...</strong>
												<?php if ($blog->is_featured == 1): ?>
													<span
														style="display: inline-block; padding: 2px 8px; background-color: #ffc107; color: #856404; border-radius: 10px; font-size: 11px; margin-left: 5px;">Featured</span>
												<?php endif; ?>
											</td>
											<td style="padding: 12px;">
												<?php
												// Get category name from database if needed
												echo isset($blog->category_name) ? htmlspecialchars($blog->category_name) : 'Uncategorized';
												?>
											</td>
											<td style="padding: 12px;"><?= htmlspecialchars($blog->author) ?></td>
											<td style="padding: 12px;">
												<?php
												$status = isset($blog->status) ? $blog->status : 'draft';
												$bg_color = $status == 'published' ? '#d4edda' : '#f8d7da';
												$status_color = $status == 'published' ? '#155724' : '#721c24';
												?>
												<span
													style="display: inline-block; padding: 4px 12px; border-radius: 20px; background-color: <?= $bg_color ?>; color: <?= $status_color ?>; border: 1px solid <?= str_replace('0.8', '0.5', $bg_color) ?>;">
													<?= ucfirst($status) ?>
												</span>
											</td>
											<td style="padding: 12px;">
												<?= isset($blog->created_at) ? date('d M Y', strtotime($blog->created_at)) : 'N/A' ?>
											</td>
											<td style="padding: 12px;">
												<a href="<?= site_url('admin/blog-view/' . $blog->id) ?>"
													style="display: inline-block; padding: 5px 10px; background-color: #17a2b8; color: white; border-radius: 4px; text-decoration: none; margin-right: 5px;">
													<i class="fas fa-eye"></i>
												</a>
												<a href="<?= site_url('admin/blog-edit/' . $blog->id) ?>"
													style="display: inline-block; padding: 5px 10px; background-color: #ffc107; color: white; border-radius: 4px; text-decoration: none; margin-right: 5px;">
													<i class="fas fa-edit"></i>
												</a>
												<button onclick="confirmDelete(<?= $blog->id ?>)"
													style="display: inline-block; padding: 5px 10px; background-color: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer;">
													<i class="fas fa-trash"></i>
												</button>
											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					<?php else: ?>
						<div style="text-align: center; padding: 60px 20px; color: #6c757d;">
							<i class="fas fa-newspaper" style="font-size: 48px; margin-bottom: 20px; color: #dee2e6;"></i>
							<h5 style="margin-bottom: 10px; color: #495057;">No Blogs Available</h5>
							<p>There are no blog posts created yet.</p>
						</div>
					<?php endif; ?>
				</div>

				<script>
					function confirmDelete(id) {
						if (confirm('Are you sure you want to delete this blog? This action cannot be undone.')) {
							window.location.href = '<?= site_url("admin/blog-delete/") ?>' + id;
						}
					}
				</script>

			<?php elseif ($page === 'blog_create'): ?>
				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<div>
							<h4 style="margin: 0 0 10px 0; font-weight: 600; color: #333;">Create New Blog</h4>
							<nav style="font-size: 14px; color: #6c757d;">
								<a href="<?= site_url('admin/dashboard') ?>"
									style="color: #007bff; text-decoration: none;">Dashboard</a> /
								<a href="<?= site_url('admin/blogs') ?>"
									style="color: #007bff; text-decoration: none;">Blogs</a> /
								<span style="color: #495057;">Create</span>
							</nav>
						</div>
						<a href="<?= site_url('admin/blogs') ?>"
							style="display: inline-block; padding: 8px 16px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
							<i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Back to Blogs
						</a>
					</div>

					<div
						style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px;">
						<!-- Flash Messages -->
						<?php if ($this->session->flashdata('success')): ?>
							<?= $this->session->flashdata('success') ?>
						<?php endif; ?>

						<?php if ($this->session->flashdata('error')): ?>
							<?= $this->session->flashdata('error') ?>
						<?php endif; ?>

						<form action="<?= site_url('admin/blog-store') ?>" method="POST" enctype="multipart/form-data">
							<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
								<!-- Basic Information -->
								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Title
										*</label>
									<input type="text" name="title" required value="<?= set_value('title') ?>"
										placeholder="Enter blog title"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('title', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Category
										*</label>
									<select name="category_id" required
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
										<option value="">Select Category</option>
										<?php foreach ($categories as $category): ?>
											<option value="<?= $category->id ?>" <?= set_select('category_id', $category->id) ?>>
												<?= htmlspecialchars($category->name) ?>
											</option>
										<?php endforeach; ?>
									</select>
									<?php echo form_error('category_id', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Author</label>
									<input type="text" name="author" value="<?= set_value('author') ?>"
										placeholder="Author name"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('author', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Source</label>
									<input type="text" name="source" value="<?= set_value('source') ?>"
										placeholder="Source or reference"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('source', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Status
										*</label>
									<select name="status" required
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
										<?php $current_status = set_value('status', 'draft'); ?>
										<option value="draft" <?= $current_status == 'draft' ? 'selected' : '' ?>>Draft
										</option>
										<option value="published" <?= $current_status == 'published' ? 'selected' : '' ?>>
											Published</option>
									</select>
									<?php echo form_error('status', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Featured
										Blog</label>
									<div style="display: flex; align-items: center; margin-top: 8px;">
										<input type="checkbox" name="is_featured" value="1" <?= set_checkbox('is_featured', '1') ?> style="margin-right: 8px;">
										<span style="color: #495057;">Mark as featured</span>
									</div>
								</div>

								<!-- Job Related Fields (Optional) -->
								<div>
									<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Job
										Type</label>
									<input type="text" name="job_type" value="<?= set_value('job_type') ?>"
										placeholder="e.g., Full-time, Part-time"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('job_type', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Salary
										Range</label>
									<input type="text" name="salary_range" value="<?= set_value('salary_range') ?>"
										placeholder="e.g., $50,000 - $70,000"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('salary_range', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Experience
										Level</label>
									<input type="text" name="experience_level" value="<?= set_value('experience_level') ?>"
										placeholder="e.g., Entry Level, Mid Level"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('experience_level', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Education
										Level</label>
									<input type="text" name="education_level" value="<?= set_value('education_level') ?>"
										placeholder="e.g., Bachelor's Degree"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('education_level', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Application
										Deadline</label>
									<input type="date" name="application_deadline"
										value="<?= set_value('application_deadline') ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('application_deadline', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Vacancies</label>
									<input type="number" name="vacancies" min="0" value="<?= set_value('vacancies') ?>"
										placeholder="Number of vacancies"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('vacancies', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Location</label>
									<input type="text" name="location" value="<?= set_value('location') ?>"
										placeholder="Job location"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('location', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Company
										Name</label>
									<input type="text" name="company_name" value="<?= set_value('company_name') ?>"
										placeholder="Company name"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('company_name', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Company
										Website</label>
									<input type="url" name="company_website" value="<?= set_value('company_website') ?>"
										placeholder="https://example.com"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('company_website', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<!-- Photo Upload -->
								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Featured
										Image</label>
									<input type="file" name="photo" accept="image/*" style="width: 100%; padding: 8px 0;">
									<small style="color: #6c757d; display: block; margin-top: 5px;">Max size: 2MB | Formats:
										JPG, PNG, GIF, WebP</small>
								</div>

								<!-- Content -->
								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Content
										*</label>
									<textarea name="details" rows="10" required
										placeholder="Write your blog content here..."
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; resize: vertical;"><?= set_value('details') ?></textarea>
									<?php echo form_error('details', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<!-- SEO Fields -->
								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Tags</label>
									<input type="text" name="tags" value="<?= set_value('tags') ?>"
										placeholder="tag1, tag2, tag3"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<small style="color: #6c757d; display: block; margin-top: 5px;">Separate tags with
										commas</small>
									<?php echo form_error('tags', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Meta
										Description</label>
									<textarea name="meta_description" rows="3"
										placeholder="Brief description for SEO (max 300 characters)"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; resize: vertical;"><?= set_value('meta_description') ?></textarea>
									<small style="color: #6c757d; display: block; margin-top: 5px;">This will appear in
										search engine results</small>
									<?php echo form_error('meta_description', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Meta
										Tags</label>
									<textarea name="meta_tag" rows="3" placeholder="Meta keywords for SEO"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; resize: vertical;"><?= set_value('meta_tag') ?></textarea>
									<?php echo form_error('meta_tag', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>
							</div>

							<div style="margin-top: 30px;">
								<button type="submit"
									style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;">
									<i class="fas fa-save" style="margin-right: 5px;"></i> Create Blog
								</button>
								<a href="<?= site_url('admin/blogs') ?>"
									style="display: inline-block; padding: 10px 20px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
									<i class="fas fa-times" style="margin-right: 5px;"></i> Cancel
								</a>
							</div>
						</form>
					</div>
				</div>
			<?php elseif ($page === 'blog_view'): ?>
				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<div>
							<h4 style="margin: 0 0 10px 0; font-weight: 600; color: #333;">View Blog -
								<?= htmlspecialchars($blog->title) ?>
							</h4>
							<nav style="font-size: 14px; color: #6c757d;">
								<a href="<?= site_url('admin/dashboard') ?>"
									style="color: #007bff; text-decoration: none;">Dashboard</a> /
								<a href="<?= site_url('admin/blogs') ?>"
									style="color: #007bff; text-decoration: none;">Blogs</a> /
								<span style="color: #495057;">View</span>
							</nav>
						</div>
						<div>
							<a href="<?= site_url('admin/blog-edit/' . $blog->id) ?>"
								style="display: inline-block; padding: 8px 16px; background-color: #007bff; color: white; border-radius: 4px; text-decoration: none; margin-right: 10px;">
								<i class="fas fa-edit" style="margin-right: 5px;"></i> Edit
							</a>
							<a href="<?= site_url('admin/blogs') ?>"
								style="display: inline-block; padding: 8px 16px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
								<i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Back
							</a>
						</div>
					</div>

					<div
						style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px;">
						<!-- Flash Messages -->
						<?php if ($this->session->flashdata('success')): ?>
							<?= $this->session->flashdata('success') ?>
						<?php endif; ?>

						<?php if ($this->session->flashdata('error')): ?>
							<?= $this->session->flashdata('error') ?>
						<?php endif; ?>

						<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
							<!-- Left Column -->
							<div>
								<div style="margin-bottom: 20px;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Title</label>
									<h3 style="margin: 0; color: #333;"><?= htmlspecialchars($blog->title) ?></h3>
									<?php if ($blog->is_featured == 1): ?>
										<span
											style="display: inline-block; padding: 4px 12px; background-color: #ffc107; color: #856404; border-radius: 20px; font-size: 12px; margin-top: 10px;">Featured</span>
									<?php endif; ?>
								</div>

								<?php if ($blog->photo): ?>
									<div style="margin-bottom: 20px;">
										<label
											style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Featured
											Image</label>
										<img src="<?= base_url('uploads/blogs/' . $blog->photo) ?>"
											alt="<?= htmlspecialchars($blog->title) ?>"
											style="max-width: 100%; border-radius: 8px; border: 1px solid #dee2e6;">
									</div>
								<?php endif; ?>

								<div style="margin-bottom: 20px;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Content</label>
									<div
										style="background-color: #f8f9fa; padding: 16px; border-radius: 4px; border: 1px solid #dee2e6; max-height: 400px; overflow-y: auto;">
										<?= nl2br(htmlspecialchars($blog->details)) ?>
									</div>
								</div>
							</div>

							<!-- Right Column -->
							<div>
								<div style="margin-bottom: 20px;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Basic
										Information</label>
									<div style="background-color: #f8f9fa; padding: 16px; border-radius: 4px;">
										<div
											style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px;">
											<div>
												<strong style="color: #495057;">Category:</strong><br>
												<?= htmlspecialchars($blog->category_name) ?>
											</div>
											<div>
												<strong style="color: #495057;">Author:</strong><br>
												<?= htmlspecialchars($blog->author) ?>
											</div>
										</div>

										<div
											style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px;">
											<div>
												<strong style="color: #495057;">Status:</strong><br>
												<?php
												$status_bg = $blog->status == 'published' ? '#d4edda' : '#f8d7da';
												$status_color = $blog->status == 'published' ? '#155724' : '#721c24';
												?>
												<span
													style="display: inline-block; padding: 2px 8px; border-radius: 20px; background-color: <?= $status_bg ?>; color: <?= $status_color ?>; font-size: 12px;">
													<?= ucfirst($blog->status) ?>
												</span>
											</div>
											<div>
												<strong style="color: #495057;">Source:</strong><br>
												<?= htmlspecialchars($blog->source) ?>
											</div>
										</div>

										<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
											<div>
												<strong style="color: #495057;">Created:</strong><br>
												<?= date('d M Y, h:i A', strtotime($blog->created_at)) ?>
											</div>
											<div>
												<strong style="color: #495057;">Updated:</strong><br>
												<?= isset($blog->updated_at) ? date('d M Y, h:i A', strtotime($blog->updated_at)) : 'Never' ?>
											</div>
										</div>
									</div>
								</div>

								<!-- Job Information -->
								<?php if ($blog->job_type || $blog->location || $blog->company_name): ?>
									<div style="margin-bottom: 20px;">
										<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Job
											Information</label>
										<div style="background-color: #f8f9fa; padding: 16px; border-radius: 4px;">
											<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
												<?php if ($blog->job_type): ?>
													<div>
														<strong style="color: #495057;">Job Type:</strong><br>
														<?= htmlspecialchars($blog->job_type) ?>
													</div>
												<?php endif; ?>

												<?php if ($blog->salary_range): ?>
													<div>
														<strong style="color: #495057;">Salary Range:</strong><br>
														<?= htmlspecialchars($blog->salary_range) ?>
													</div>
												<?php endif; ?>

												<?php if ($blog->experience_level): ?>
													<div>
														<strong style="color: #495057;">Experience:</strong><br>
														<?= htmlspecialchars($blog->experience_level) ?>
													</div>
												<?php endif; ?>

												<?php if ($blog->education_level): ?>
													<div>
														<strong style="color: #495057;">Education:</strong><br>
														<?= htmlspecialchars($blog->education_level) ?>
													</div>
												<?php endif; ?>

												<?php if ($blog->application_deadline): ?>
													<div>
														<strong style="color: #495057;">Deadline:</strong><br>
														<?= date('d M Y', strtotime($blog->application_deadline)) ?>
													</div>
												<?php endif; ?>

												<?php if ($blog->vacancies): ?>
													<div>
														<strong style="color: #495057;">Vacancies:</strong><br>
														<?= $blog->vacancies ?>
													</div>
												<?php endif; ?>

												<?php if ($blog->location): ?>
													<div>
														<strong style="color: #495057;">Location:</strong><br>
														<?= htmlspecialchars($blog->location) ?>
													</div>
												<?php endif; ?>

												<?php if ($blog->company_name): ?>
													<div>
														<strong style="color: #495057;">Company:</strong><br>
														<?= htmlspecialchars($blog->company_name) ?>
													</div>
												<?php endif; ?>

												<?php if ($blog->company_website): ?>
													<div>
														<strong style="color: #495057;">Website:</strong><br>
														<a href="<?= htmlspecialchars($blog->company_website) ?>" target="_blank"
															style="color: #007bff;">
															<?= htmlspecialchars($blog->company_website) ?>
														</a>
													</div>
												<?php endif; ?>
											</div>
										</div>
									</div>
								<?php endif; ?>

								<!-- SEO Information -->
								<div style="margin-bottom: 20px;">
									<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">SEO
										Information</label>
									<div style="background-color: #f8f9fa; padding: 16px; border-radius: 4px;">
										<div style="margin-bottom: 10px;">
											<strong style="color: #495057;">Tags:</strong><br>
											<?php if ($blog->tags): ?>
												<?php
												$tags = explode(',', $blog->tags);
												foreach ($tags as $tag):
													$tag = trim($tag);
													if ($tag): ?>
														<span
															style="display: inline-block; padding: 2px 8px; background-color: #e9ecef; color: #495057; border-radius: 20px; font-size: 12px; margin: 2px;"><?= htmlspecialchars($tag) ?></span>
													<?php endif; ?>
												<?php endforeach; ?>
											<?php else: ?>
												<span style="color: #6c757d;">No tags</span>
											<?php endif; ?>
										</div>

										<div style="margin-bottom: 10px;">
											<strong style="color: #495057;">Meta Description:</strong><br>
											<?= $blog->meta_description ? htmlspecialchars($blog->meta_description) : '<span style="color: #6c757d;">Not set</span>' ?>
										</div>

										<div>
											<strong style="color: #495057;">Meta Tags:</strong><br>
											<?= $blog->meta_tag ? htmlspecialchars($blog->meta_tag) : '<span style="color: #6c757d;">Not set</span>' ?>
										</div>
									</div>
								</div>
							</div>
						</div>

						<div style="margin-top: 30px; display: flex; gap: 10px;">
							<a href="<?= site_url('admin/blog-edit/' . $blog->id) ?>"
								style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; border-radius: 4px; text-decoration: none;">
								<i class="fas fa-edit" style="margin-right: 5px;"></i> Edit Blog
							</a>
							<button onclick="confirmDelete(<?= $blog->id ?>)"
								style="display: inline-block; padding: 10px 20px; background-color: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer;">
								<i class="fas fa-trash" style="margin-right: 5px;"></i> Delete
							</button>
							<a href="<?= site_url('admin/blogs') ?>"
								style="display: inline-block; padding: 10px 20px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
								<i class="fas fa-times" style="margin-right: 5px;"></i> Cancel
							</a>
						</div>
					</div>
				</div>


				<script>
					function confirmDelete(id) {
						if (confirm('Are you sure you want to delete this blog? This action cannot be undone.')) {
							window.location.href = '<?= site_url("admin/blog-delete/") ?>' + id;
						}
					}
				</script>
			<?php elseif ($page === 'blog_edit'): ?>
				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<div>
							<h4 style="margin: 0 0 10px 0; font-weight: 600; color: #333;">Edit Blog -
								<?= htmlspecialchars($blog->title) ?>
							</h4>
							<nav style="font-size: 14px; color: #6c757d;">
								<a href="<?= site_url('admin/dashboard') ?>"
									style="color: #007bff; text-decoration: none;">Dashboard</a> /
								<a href="<?= site_url('admin/blogs') ?>"
									style="color: #007bff; text-decoration: none;">Blogs</a> /
								<a href="<?= site_url('admin/blog-view/' . $blog->id) ?>"
									style="color: #007bff; text-decoration: none;">View</a> /
								<span style="color: #495057;">Edit</span>
							</nav>
						</div>
						<a href="<?= site_url('admin/blog-view/' . $blog->id) ?>"
							style="display: inline-block; padding: 8px 16px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
							<i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Back to View
						</a>
					</div>

					<div
						style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px;">
						<!-- Flash Messages -->
						<?php if ($this->session->flashdata('success')): ?>
							<?= $this->session->flashdata('success') ?>
						<?php endif; ?>

						<?php if ($this->session->flashdata('error')): ?>
							<?= $this->session->flashdata('error') ?>
						<?php endif; ?>

						<form action="<?= site_url('admin/blog-update/' . $blog->id) ?>" method="POST"
							enctype="multipart/form-data">
							<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
								<!-- Basic Information -->
								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Title
										*</label>
									<input type="text" name="title" required value="<?= set_value('title', $blog->title) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('title', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Category
										*</label>
									<select name="category_id" required
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
										<option value="">Select Category</option>
										<?php foreach ($categories as $category): ?>
											<option value="<?= $category->id ?>" <?= set_select('category_id', $category->id, ($category->id == $blog->category_id)) ?>>
												<?= htmlspecialchars($category->name) ?>
											</option>
										<?php endforeach; ?>
									</select>
									<?php echo form_error('category_id', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Author</label>
									<input type="text" name="author" value="<?= set_value('author', $blog->author) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('author', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Source</label>
									<input type="text" name="source" value="<?= set_value('source', $blog->source) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('source', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Status
										*</label>
									<select name="status" required
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
										<?php $current_status = set_value('status', $blog->status); ?>
										<option value="draft" <?= $current_status == 'draft' ? 'selected' : '' ?>>Draft
										</option>
										<option value="published" <?= $current_status == 'published' ? 'selected' : '' ?>>
											Published</option>
									</select>
									<?php echo form_error('status', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Featured
										Blog</label>
									<div style="display: flex; align-items: center; margin-top: 8px;">
										<input type="checkbox" name="is_featured" value="1" <?= set_checkbox('is_featured', '1', $blog->is_featured == 1) ?> style="margin-right: 8px;">
										<span style="color: #495057;">Mark as featured</span>
									</div>
								</div>

								<!-- Job Related Fields (Optional) -->
								<div>
									<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Job
										Type</label>
									<input type="text" name="job_type" value="<?= set_value('job_type', $blog->job_type) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('job_type', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Salary
										Range</label>
									<input type="text" name="salary_range"
										value="<?= set_value('salary_range', $blog->salary_range) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('salary_range', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Experience
										Level</label>
									<input type="text" name="experience_level"
										value="<?= set_value('experience_level', $blog->experience_level) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('experience_level', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Education
										Level</label>
									<input type="text" name="education_level"
										value="<?= set_value('education_level', $blog->education_level) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('education_level', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Application
										Deadline</label>
									<input type="date" name="application_deadline"
										value="<?= set_value('application_deadline', $blog->application_deadline ? date('Y-m-d', strtotime($blog->application_deadline)) : '') ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('application_deadline', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Vacancies</label>
									<input type="number" name="vacancies" min="0"
										value="<?= set_value('vacancies', $blog->vacancies) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('vacancies', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Location</label>
									<input type="text" name="location" value="<?= set_value('location', $blog->location) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('location', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Company
										Name</label>
									<input type="text" name="company_name"
										value="<?= set_value('company_name', $blog->company_name) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('company_name', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Company
										Website</label>
									<input type="url" name="company_website"
										value="<?= set_value('company_website', $blog->company_website) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('company_website', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<!-- Photo Upload -->
								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Featured
										Image</label>
									<?php if ($blog->photo): ?>
										<div style="margin-bottom: 10px;">
											<img src="<?= base_url('uploads/blogs/' . $blog->photo) ?>" alt="Current image"
												style="max-width: 200px; border-radius: 4px; border: 1px solid #dee2e6;">
											<br>
											<small style="color: #6c757d;">Current image</small>
										</div>
									<?php endif; ?>
									<input type="file" name="photo" accept="image/*" style="width: 100%; padding: 8px 0;">
									<small style="color: #6c757d; display: block; margin-top: 5px;">Leave empty to keep
										current image | Max size: 2MB | Formats: JPG, PNG, GIF, WebP</small>
								</div>

								<!-- Content -->
								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Content
										*</label>
									<textarea name="details" rows="10" required
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; resize: vertical;"><?= set_value('details', $blog->details) ?></textarea>
									<?php echo form_error('details', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<!-- SEO Fields -->
								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Tags</label>
									<input type="text" name="tags" value="<?= set_value('tags', $blog->tags) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<small style="color: #6c757d; display: block; margin-top: 5px;">Separate tags with
										commas</small>
									<?php echo form_error('tags', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Meta
										Description</label>
									<textarea name="meta_description" rows="3"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; resize: vertical;"><?= set_value('meta_description', $blog->meta_description) ?></textarea>
									<small style="color: #6c757d; display: block; margin-top: 5px;">This will appear in
										search engine results (max 300 characters)</small>
									<?php echo form_error('meta_description', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Meta
										Tags</label>
									<textarea name="meta_tag" rows="3"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; resize: vertical;"><?= set_value('meta_tag', $blog->meta_tag) ?></textarea>
									<?php echo form_error('meta_tag', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>
							</div>

							<div style="margin-top: 30px;">
								<button type="submit"
									style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;">
									<i class="fas fa-save" style="margin-right: 5px;"></i> Update Blog
								</button>
								<a href="<?= site_url('admin/blog-view/' . $blog->id) ?>"
									style="display: inline-block; padding: 10px 20px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
									<i class="fas fa-times" style="margin-right: 5px;"></i> Cancel
								</a>
							</div>
						</form>
					</div>
				</div>


			<?php elseif ($page === 'categories'): ?>
				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<h5 style="margin: 0; font-weight: 600; color: #333;">Categories Management</h5>
						<a href="<?= site_url('admin/category-create') ?>"
							style="display: inline-block; padding: 8px 16px; background-color: #007bff; color: white; border-radius: 4px; text-decoration: none;">
							<i class="fas fa-plus" style="margin-right: 5px;"></i> Add New Category
						</a>
					</div>

					<!-- Flash Messages -->
					<?php if ($this->session->flashdata('success')): ?>
						<?= $this->session->flashdata('success') ?>
					<?php endif; ?>

					<?php if ($this->session->flashdata('error')): ?>
						<?= $this->session->flashdata('error') ?>
					<?php endif; ?>

					<?php if (isset($categories) && !empty($categories)): ?>
						<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
							<?php foreach ($categories as $category): ?>
								<div
									style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 20px;">
									<?php if ($category->photo): ?>
										<div style="margin-bottom: 15px; text-align: center;">
											<img src="<?= base_url('uploads/categories/' . $category->photo) ?>"
												alt="<?= htmlspecialchars($category->name) ?>"
												style="max-width: 100%; max-height: 150px; border-radius: 4px; object-fit: cover;">
										</div>
									<?php endif; ?>

									<h6 style="margin: 0 0 10px 0; font-weight: 600; color: #333;">
										<?= htmlspecialchars($category->name) ?>
									</h6>

									<?php if ($category->featured == 1): ?>
										<span
											style="display: inline-block; padding: 2px 8px; background-color: #ffc107; color: #856404; border-radius: 10px; font-size: 11px; margin-bottom: 10px;">Featured</span>
									<?php endif; ?>

									<p style="color: #6c757d; margin: 10px 0; font-size: 14px; line-height: 1.5;">
										<?= isset($category->description) ? htmlspecialchars($category->description) : 'No description' ?>
									</p>

									<div
										style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px;">
										<span
											style="display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500; background-color: <?= $category->status == 'active' ? '#d4edda' : '#f8d7da' ?>; color: <?= $category->status == 'active' ? '#155724' : '#721c24' ?>;">
											<?= ucfirst($category->status) ?>
										</span>

										<div>
											<a href="<?= site_url('admin/category-edit/' . $category->id) ?>"
												style="display: inline-block; padding: 5px 10px; background-color: #ffc107; color: white; border-radius: 4px; text-decoration: none; margin-right: 5px;">
												<i class="fas fa-edit"></i>
											</a>
											<button onclick="confirmDelete(<?= $category->id ?>)"
												style="display: inline-block; padding: 5px 10px; background-color: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer;">
												<i class="fas fa-trash"></i>
											</button>
										</div>
									</div>

									<div style="margin-top: 10px; color: #6c757d; font-size: 12px;">
										<i class="fas fa-calendar"></i> Created:
										<?= date('d M Y', strtotime($category->created_at)) ?>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php else: ?>
						<div style="text-align: center; padding: 60px 20px; color: #6c757d;">
							<i class="fas fa-tags" style="font-size: 48px; margin-bottom: 20px; color: #dee2e6;"></i>
							<h5 style="margin-bottom: 10px; color: #495057;">No Categories Available</h5>
							<p>There are no categories created yet.</p>
						</div>
					<?php endif; ?>
				</div>

				<script>
					function confirmDelete(id) {
						if (confirm('Are you sure you want to delete this category? This action cannot be undone.')) {
							window.location.href = '<?= site_url("admin/category-delete/") ?>' + id;
						}
					}
				</script>


			<?php elseif ($page === 'category_create'): ?>
				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<div>
							<h4 style="margin: 0 0 10px 0; font-weight: 600; color: #333;">Create New Category</h4>
							<nav style="font-size: 14px; color: #6c757d;">
								<a href="<?= site_url('admin/dashboard') ?>"
									style="color: #007bff; text-decoration: none;">Dashboard</a> /
								<a href="<?= site_url('admin/categories') ?>"
									style="color: #007bff; text-decoration: none;">Categories</a> /
								<span style="color: #495057;">Create</span>
							</nav>
						</div>
						<a href="<?= site_url('admin/categories') ?>"
							style="display: inline-block; padding: 8px 16px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
							<i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Back to Categories
						</a>
					</div>

					<div
						style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px;">
						<!-- Flash Messages -->
						<?php if ($this->session->flashdata('success')): ?>
							<?= $this->session->flashdata('success') ?>
						<?php endif; ?>

						<?php if ($this->session->flashdata('error')): ?>
							<?= $this->session->flashdata('error') ?>
						<?php endif; ?>

						<form action="<?= site_url('admin/category-store') ?>" method="POST" enctype="multipart/form-data">
							<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Category
										Name *</label>
									<input type="text" name="name" required value="<?= set_value('name') ?>"
										placeholder="Enter category name"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('name', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Status
										*</label>
									<select name="status" required
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
										<?php $current_status = set_value('status', 'active'); ?>
										<option value="active" <?= $current_status == 'active' ? 'selected' : '' ?>>Active
										</option>
										<option value="inactive" <?= $current_status == 'inactive' ? 'selected' : '' ?>>
											Inactive</option>
									</select>
									<?php echo form_error('status', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Featured
										Category</label>
									<div style="display: flex; align-items: center; margin-top: 8px;">
										<input type="checkbox" name="featured" value="1" <?= set_checkbox('featured', '1') ?>
											style="margin-right: 8px;">
										<span style="color: #495057;">Mark as featured</span>
									</div>
								</div>

								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Category
										Image</label>
									<input type="file" name="photo" accept="image/*" style="width: 100%; padding: 8px 0;">
									<small style="color: #6c757d; display: block; margin-top: 5px;">Max size: 2MB | Formats:
										JPG, PNG, GIF, WebP</small>
								</div>

								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Description</label>
									<textarea name="description" rows="4" placeholder="Enter category description"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; resize: vertical;"><?= set_value('description') ?></textarea>
									<?php echo form_error('description', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>
							</div>

							<div style="margin-top: 30px;">
								<button type="submit"
									style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;">
									<i class="fas fa-save" style="margin-right: 5px;"></i> Create Category
								</button>
								<a href="<?= site_url('admin/categories') ?>"
									style="display: inline-block; padding: 10px 20px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
									<i class="fas fa-times" style="margin-right: 5px;"></i> Cancel
								</a>
							</div>
						</form>
					</div>
				</div>
			<?php elseif ($page === 'category_edit'): ?>
				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<div>
							<h4 style="margin: 0 0 10px 0; font-weight: 600; color: #333;">Edit Category -
								<?= htmlspecialchars($category->name) ?>
							</h4>
							<nav style="font-size: 14px; color: #6c757d;">
								<a href="<?= site_url('admin/dashboard') ?>"
									style="color: #007bff; text-decoration: none;">Dashboard</a> /
								<a href="<?= site_url('admin/categories') ?>"
									style="color: #007bff; text-decoration: none;">Categories</a> /
								<span style="color: #495057;">Edit</span>
							</nav>
						</div>
						<a href="<?= site_url('admin/categories') ?>"
							style="display: inline-block; padding: 8px 16px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
							<i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Back to Categories
						</a>
					</div>

					<div
						style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px;">
						<!-- Flash Messages -->
						<?php if ($this->session->flashdata('success')): ?>
							<?= $this->session->flashdata('success') ?>
						<?php endif; ?>

						<?php if ($this->session->flashdata('error')): ?>
							<?= $this->session->flashdata('error') ?>
						<?php endif; ?>

						<form action="<?= site_url('admin/category-update/' . $category->id) ?>" method="POST"
							enctype="multipart/form-data">
							<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Category
										Name *</label>
									<input type="text" name="name" required
										value="<?= set_value('name', $category->name) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('name', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Status
										*</label>
									<select name="status" required
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
										<?php $current_status = set_value('status', $category->status); ?>
										<option value="active" <?= $current_status == 'active' ? 'selected' : '' ?>>Active
										</option>
										<option value="inactive" <?= $current_status == 'inactive' ? 'selected' : '' ?>>
											Inactive</option>
									</select>
									<?php echo form_error('status', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Featured
										Category</label>
									<div style="display: flex; align-items: center; margin-top: 8px;">
										<input type="checkbox" name="featured" value="1" <?= set_checkbox('featured', '1', $category->featured == 1) ?> style="margin-right: 8px;">
										<span style="color: #495057;">Mark as featured</span>
									</div>
								</div>

								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Category
										Image</label>
									<?php if ($category->photo): ?>
										<div style="margin-bottom: 10px;">
											<img src="<?= base_url('uploads/categories/' . $category->photo) ?>"
												alt="Current image"
												style="max-width: 150px; border-radius: 4px; border: 1px solid #dee2e6;">
											<br>
											<small style="color: #6c757d;">Current image</small>
										</div>
									<?php endif; ?>
									<input type="file" name="photo" accept="image/*" style="width: 100%; padding: 8px 0;">
									<small style="color: #6c757d; display: block; margin-top: 5px;">Leave empty to keep
										current image | Max size: 2MB | Formats: JPG, PNG, GIF, WebP</small>
								</div>

								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Description</label>
									<textarea name="description" rows="4"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; resize: vertical;"><?= set_value('description', $category->description) ?></textarea>
									<?php echo form_error('description', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>
							</div>

							<div style="margin-top: 30px;">
								<button type="submit"
									style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;">
									<i class="fas fa-save" style="margin-right: 5px;"></i> Update Category
								</button>
								<a href="<?= site_url('admin/categories') ?>"
									style="display: inline-block; padding: 10px 20px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
									<i class="fas fa-times" style="margin-right: 5px;"></i> Cancel
								</a>
							</div>
						</form>
					</div>
				</div>


			<?php elseif ($page === 'testimonials'): ?>
				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<h5 style="margin: 0; font-weight: 600; color: #333;">Testimonials Management</h5>
						<a href="<?= site_url('admin/testimonial-create') ?>"
							style="display: inline-block; padding: 8px 16px; background-color: #007bff; color: white; border-radius: 4px; text-decoration: none;">
							<i class="fas fa-plus" style="margin-right: 5px;"></i> Add New Testimonial
						</a>
					</div>

					<!-- Flash Messages -->
					<?php if ($this->session->flashdata('success')): ?>
						<?= $this->session->flashdata('success') ?>
					<?php endif; ?>

					<?php if ($this->session->flashdata('error')): ?>
						<?= $this->session->flashdata('error') ?>
					<?php endif; ?>

					<?php if (isset($testimonials) && !empty($testimonials)): ?>
						<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
							<?php foreach ($testimonials as $testimonial): ?>
								<div
									style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 20px;">
									<div style="display: flex; align-items: center; margin-bottom: 15px;">
										<?php if ($testimonial->photo): ?>
											<div style="width: 60px; height: 60px; margin-right: 15px;">
												<img src="<?= base_url('uploads/testimonials/' . $testimonial->photo) ?>"
													alt="<?= htmlspecialchars($testimonial->name) ?>"
													style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 2px solid #e9ecef;">
											</div>
										<?php else: ?>
											<div
												style="width: 60px; height: 60px; background-color: #007bff; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; font-weight: bold; font-size: 18px;">
												<?= strtoupper(substr($testimonial->name, 0, 1)) ?>
											</div>
										<?php endif; ?>

										<div>
											<h6 style="margin: 0; font-weight: 600; color: #333;">
												<?= htmlspecialchars($testimonial->name) ?>
											</h6>
											<p style="margin: 5px 0 0 0; color: #6c757d; font-size: 14px;">
												<?= $testimonial->designation ? htmlspecialchars($testimonial->designation) : 'User' ?>
											</p>
										</div>
									</div>

									<p style="color: #495057; font-style: italic; margin: 15px 0; line-height: 1.6;">
										"<?= $testimonial->comment ? htmlspecialchars($testimonial->comment) : 'No comment' ?>"
									</p>

									<?php if ($testimonial->details): ?>
										<p style="color: #6c757d; font-size: 14px; margin: 10px 0; line-height: 1.5;">
											<?= substr(htmlspecialchars($testimonial->details), 0, 150) ?>...
										</p>
									<?php endif; ?>

									<div
										style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px; padding-top: 15px; border-top: 1px solid #e9ecef;">
										<div style="display: flex; align-items: center;">
											<span
												style="display: inline-block; padding: 4px 10px; background-color: <?= $testimonial->status == 'active' ? '#d4edda' : '#f8d7da' ?>; color: <?= $testimonial->status == 'active' ? '#155724' : '#721c24' ?>; border-radius: 20px; font-size: 12px; font-weight: 500; margin-right: 10px;">
												<?= ucfirst($testimonial->status) ?>
											</span>
											<span style="color: #6c757d; font-size: 12px;">
												<i class="fas fa-sort-numeric-down"></i> <?= $testimonial->rank ?>
											</span>
										</div>

										<div>
											<a href="<?= site_url('admin/testimonial-edit/' . $testimonial->id) ?>"
												style="display: inline-block; padding: 5px 10px; background-color: #ffc107; color: white; border-radius: 4px; text-decoration: none; margin-right: 5px;">
												<i class="fas fa-edit"></i>
											</a>
											<button onclick="confirmDelete(<?= $testimonial->id ?>)"
												style="display: inline-block; padding: 5px 10px; background-color: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer;">
												<i class="fas fa-trash"></i>
											</button>
										</div>
									</div>

									<div style="margin-top: 10px; color: #6c757d; font-size: 12px;">
										<i class="fas fa-calendar"></i> Created:
										<?= date('d M Y', strtotime($testimonial->created_at)) ?>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php else: ?>
						<div style="text-align: center; padding: 60px 20px; color: #6c757d;">
							<i class="fas fa-star" style="font-size: 48px; margin-bottom: 20px; color: #dee2e6;"></i>
							<h5 style="margin-bottom: 10px; color: #495057;">No Testimonials Available</h5>
							<p>There are no testimonials created yet.</p>
						</div>
					<?php endif; ?>
				</div>

				<script>
					function confirmDelete(id) {
						if (confirm('Are you sure you want to delete this testimonial? This action cannot be undone.')) {
							window.location.href = '<?= site_url("admin/testimonial-delete/") ?>' + id;
						}
					}
				</script>

			<?php elseif ($page === 'testimonial_edit'): ?>
				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<div>
							<h4 style="margin: 0 0 10px 0; font-weight: 600; color: #333;">Edit Testimonial -
								<?= htmlspecialchars($testimonial->name) ?>
							</h4>
							<nav style="font-size: 14px; color: #6c757d;">
								<a href="<?= site_url('admin/dashboard') ?>"
									style="color: #007bff; text-decoration: none;">Dashboard</a> /
								<a href="<?= site_url('admin/testimonials') ?>"
									style="color: #007bff; text-decoration: none;">Testimonials</a> /
								<span style="color: #495057;">Edit</span>
							</nav>
						</div>
						<a href="<?= site_url('admin/testimonials') ?>"
							style="display: inline-block; padding: 8px 16px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
							<i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Back to Testimonials
						</a>
					</div>

					<div
						style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px;">
						<!-- Flash Messages -->
						<?php if ($this->session->flashdata('success')): ?>
							<?= $this->session->flashdata('success') ?>
						<?php endif; ?>

						<?php if ($this->session->flashdata('error')): ?>
							<?= $this->session->flashdata('error') ?>
						<?php endif; ?>

						<form action="<?= site_url('admin/testimonial-update/' . $testimonial->id) ?>" method="POST"
							enctype="multipart/form-data">
							<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
								<!-- Basic Information -->
								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Name
										*</label>
									<input type="text" name="name" required
										value="<?= set_value('name', $testimonial->name) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('name', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Designation</label>
									<input type="text" name="designation"
										value="<?= set_value('designation', $testimonial->designation) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('designation', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Rank/Order</label>
									<input type="number" name="rank" min="0"
										value="<?= set_value('rank', $testimonial->rank) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<small style="color: #6c757d; display: block; margin-top: 5px;">Lower numbers appear
										first</small>
									<?php echo form_error('rank', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Status
										*</label>
									<select name="status" required
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
										<?php $current_status = set_value('status', $testimonial->status); ?>
										<option value="active" <?= $current_status == 'active' ? 'selected' : '' ?>>Active
										</option>
										<option value="inactive" <?= $current_status == 'inactive' ? 'selected' : '' ?>>
											Inactive</option>
									</select>
									<?php echo form_error('status', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<!-- Photo Upload -->
								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Profile
										Photo</label>
									<?php if ($testimonial->photo): ?>
										<div style="margin-bottom: 10px;">
											<img src="<?= base_url('uploads/testimonials/' . $testimonial->photo) ?>"
												alt="Current photo"
												style="max-width: 150px; border-radius: 50%; border: 2px solid #dee2e6;">
											<br>
											<small style="color: #6c757d;">Current photo</small>
										</div>
									<?php endif; ?>
									<input type="file" name="photo" accept="image/*" style="width: 100%; padding: 8px 0;">
									<small style="color: #6c757d; display: block; margin-top: 5px;">Leave empty to keep
										current photo | Max size: 2MB | Formats: JPG, PNG, GIF, WebP</small>
								</div>

								<!-- Short Comment -->
								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Short
										Comment</label>
									<input type="text" name="comment"
										value="<?= set_value('comment', $testimonial->comment) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('comment', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<!-- Full Details -->
								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Full
										Testimonial / Message</label>
									<textarea name="details" rows="6"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; resize: vertical;"><?= set_value('details', $testimonial->details) ?></textarea>
									<?php echo form_error('details', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>
							</div>

							<div style="margin-top: 30px;">
								<button type="submit"
									style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;">
									<i class="fas fa-save" style="margin-right: 5px;"></i> Update Testimonial
								</button>
								<a href="<?= site_url('admin/testimonials') ?>"
									style="display: inline-block; padding: 10px 20px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
									<i class="fas fa-times" style="margin-right: 5px;"></i> Cancel
								</a>
							</div>
						</form>
					</div>
				</div>

			<?php elseif ($page === 'testimonial_create'): ?>
				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<div>
							<h4 style="margin: 0 0 10px 0; font-weight: 600; color: #333;">Create New Testimonial</h4>
							<nav style="font-size: 14px; color: #6c757d;">
								<a href="<?= site_url('admin/dashboard') ?>"
									style="color: #007bff; text-decoration: none;">Dashboard</a> /
								<a href="<?= site_url('admin/testimonials') ?>"
									style="color: #007bff; text-decoration: none;">Testimonials</a> /
								<span style="color: #495057;">Create</span>
							</nav>
						</div>
						<a href="<?= site_url('admin/testimonials') ?>"
							style="display: inline-block; padding: 8px 16px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
							<i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Back to Testimonials
						</a>
					</div>

					<div
						style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px;">
						<!-- Flash Messages -->
						<?php if ($this->session->flashdata('success')): ?>
							<?= $this->session->flashdata('success') ?>
						<?php endif; ?>

						<?php if ($this->session->flashdata('error')): ?>
							<?= $this->session->flashdata('error') ?>
						<?php endif; ?>

						<form action="<?= site_url('admin/testimonial-store') ?>" method="POST"
							enctype="multipart/form-data">
							<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
								<!-- Basic Information -->
								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Name
										*</label>
									<input type="text" name="name" required value="<?= set_value('name') ?>"
										placeholder="Enter person's name"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('name', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Designation</label>
									<input type="text" name="designation" value="<?= set_value('designation') ?>"
										placeholder="e.g., CEO, Manager, Student"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('designation', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Rank/Order</label>
									<input type="number" name="rank" min="0" value="<?= set_value('rank', 0) ?>"
										placeholder="Display order (lower number shows first)"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<small style="color: #6c757d; display: block; margin-top: 5px;">Lower numbers appear
										first</small>
									<?php echo form_error('rank', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Status
										*</label>
									<select name="status" required
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
										<?php $current_status = set_value('status', 'active'); ?>
										<option value="active" <?= $current_status == 'active' ? 'selected' : '' ?>>Active
										</option>
										<option value="inactive" <?= $current_status == 'inactive' ? 'selected' : '' ?>>
											Inactive</option>
									</select>
									<?php echo form_error('status', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<!-- Photo Upload -->
								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Profile
										Photo</label>
									<input type="file" name="photo" accept="image/*" style="width: 100%; padding: 8px 0;">
									<small style="color: #6c757d; display: block; margin-top: 5px;">Max size: 2MB | Formats:
										JPG, PNG, GIF, WebP</small>
								</div>

								<!-- Short Comment -->
								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Short
										Comment</label>
									<input type="text" name="comment" value="<?= set_value('comment') ?>"
										placeholder="Brief testimonial quote (max 200 characters)"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<small style="color: #6c757d; display: block; margin-top: 5px;">Short quote that appears
										in list view</small>
									<?php echo form_error('comment', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<!-- Full Details -->
								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Full
										Testimonial / Message</label>
									<textarea name="details" rows="6" placeholder="Write the full testimonial message here"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; resize: vertical;"><?= set_value('details') ?></textarea>
									<?php echo form_error('details', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>
							</div>

							<div style="margin-top: 30px;">
								<button type="submit"
									style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;">
									<i class="fas fa-save" style="margin-right: 5px;"></i> Create Testimonial
								</button>
								<a href="<?= site_url('admin/testimonials') ?>"
									style="display: inline-block; padding: 10px 20px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
									<i class="fas fa-times" style="margin-right: 5px;"></i> Cancel
								</a>
							</div>
						</form>
					</div>
				</div>




			<?php elseif ($page === 'social_settings'): ?>
				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<h5 style="margin: 0; font-weight: 600; color: #333;">Social Media Settings</h5>
						<a href="<?= site_url('admin/social-link-create') ?>"
							style="display: inline-block; padding: 8px 16px; background-color: #007bff; color: white; border-radius: 4px; text-decoration: none;">
							<i class="fas fa-plus" style="margin-right: 5px;"></i> Add New Social Link
						</a>
					</div>

					<!-- Flash Messages -->
					<?php if ($this->session->flashdata('success')): ?>
						<?= $this->session->flashdata('success') ?>
					<?php endif; ?>

					<?php if ($this->session->flashdata('error')): ?>
						<?= $this->session->flashdata('error') ?>
					<?php endif; ?>

					<?php if (isset($social_links) && !empty($social_links)): ?>
						<div
							style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px; margin-bottom: 30px;">
							<h6 style="margin-bottom: 20px; color: #495057; font-weight: 600;">Manage Social Links</h6>

							<div style="overflow-x: auto;">
								<table style="width: 100%; border-collapse: collapse;">
									<thead>
										<tr style="background-color: #f8f9fa;">
											<th
												style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
												ID</th>
											<th
												style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
												Platform</th>
											<th
												style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
												Icon</th>
											<th
												style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
												Link</th>
											<th
												style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
												Status</th>
											<th
												style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
												Actions</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($social_links as $link): ?>
											<tr style="border-bottom: 1px solid #dee2e6;">
												<td style="padding: 12px;"><?= $link->id ?></td>
												<td style="padding: 12px;">
													<strong><?= htmlspecialchars($link->name) ?></strong>
												</td>
												<td style="padding: 12px;">
													<?php if ($link->icon): ?>
														<i class="<?= htmlspecialchars($link->icon) ?>"
															style="font-size: 18px; color: #495057;"></i>
														<br>
														<small style="color: #6c757d;"><?= htmlspecialchars($link->icon) ?></small>
													<?php else: ?>
														<span style="color: #6c757d;">No icon</span>
													<?php endif; ?>
												</td>
												<td style="padding: 12px;">
													<a href="<?= htmlspecialchars($link->link) ?>" target="_blank"
														style="color: #007bff; text-decoration: none; word-break: break-all;">
														<?= htmlspecialchars($link->link) ?>
													</a>
												</td>
												<td style="padding: 12px;">
													<?php
													$bg_color = $link->status == 'active' ? '#d4edda' : '#f8d7da';
													$status_color = $link->status == 'active' ? '#155724' : '#721c24';
													?>
													<span
														style="display: inline-block; padding: 4px 12px; border-radius: 20px; background-color: <?= $bg_color ?>; color: <?= $status_color ?>; border: 1px solid <?= str_replace('0.8', '0.5', $bg_color) ?>;">
														<?= ucfirst($link->status) ?>
													</span>
												</td>
												<td style="padding: 12px;">
													<a href="<?= site_url('admin/social-link-edit/' . $link->id) ?>"
														style="display: inline-block; padding: 5px 10px; background-color: #ffc107; color: white; border-radius: 4px; text-decoration: none; margin-right: 5px;">
														<i class="fas fa-edit"></i>
													</a>
													<button onclick="confirmDelete(<?= $link->id ?>)"
														style="display: inline-block; padding: 5px 10px; background-color: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer;">
														<i class="fas fa-trash"></i>
													</button>
												</td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>
						</div>
					<?php else: ?>
						<div
							style="text-align: center; padding: 40px 20px; color: #6c757d; background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 30px;">
							<i class="fas fa-share-alt" style="font-size: 48px; margin-bottom: 20px; color: #dee2e6;"></i>
							<h5 style="margin-bottom: 10px; color: #495057;">No Social Links Available</h5>
							<p>There are no social media links configured yet.</p>
						</div>
					<?php endif; ?>

					<!-- Quick Add Form -->
					<div
						style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px;">
						<h6 style="margin-bottom: 20px; color: #495057; font-weight: 600;">Quick Add Social Link</h6>

						<form action="<?= site_url('admin/social-link-store') ?>" method="POST">
							<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px;">
								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">Platform
										Name *</label>
									<input type="text" name="name" required placeholder="e.g., Facebook, Twitter"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; font-size: 14px;">
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">Icon
										Class</label>
									<input type="text" name="icon" placeholder="e.g., fab fa-facebook"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; font-size: 14px;">
									<small style="color: #6c757d; font-size: 12px;">Font Awesome class</small>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">URL/Link
										*</label>
									<input type="url" name="link" required placeholder="https://example.com"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; font-size: 14px;">
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px; font-size: 14px;">Status
										*</label>
									<select name="status" required
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; font-size: 14px;">
										<option value="active">Active</option>
										<option value="inactive">Inactive</option>
									</select>
								</div>
							</div>

							<div style="margin-top: 20px;">
								<button type="submit"
									style="display: inline-block; padding: 8px 16px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 14px;">
									<i class="fas fa-plus" style="margin-right: 5px;"></i> Add Social Link
								</button>
							</div>
						</form>
					</div>
				</div>

				<script>
					function confirmDelete(id) {
						if (confirm('Are you sure you want to delete this social link? This action cannot be undone.')) {
							window.location.href = '<?= site_url("admin/social-link-delete/") ?>' + id;
						}
					}
				</script>

			<?php elseif ($page === 'social_link_create'): ?>
				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<div>
							<h4 style="margin: 0 0 10px 0; font-weight: 600; color: #333;">Add New Social Link</h4>
							<nav style="font-size: 14px; color: #6c757d;">
								<a href="<?= site_url('admin/dashboard') ?>"
									style="color: #007bff; text-decoration: none;">Dashboard</a> /
								<a href="<?= site_url('admin/social-settings') ?>"
									style="color: #007bff; text-decoration: none;">Social Settings</a> /
								<span style="color: #495057;">Add New</span>
							</nav>
						</div>
						<a href="<?= site_url('admin/social-settings') ?>"
							style="display: inline-block; padding: 8px 16px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
							<i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Back to Settings
						</a>
					</div>

					<div
						style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px;">
						<!-- Flash Messages -->
						<?php if ($this->session->flashdata('success')): ?>
							<?= $this->session->flashdata('success') ?>
						<?php endif; ?>

						<?php if ($this->session->flashdata('error')): ?>
							<?= $this->session->flashdata('error') ?>
						<?php endif; ?>

						<form action="<?= site_url('admin/social-link-store') ?>" method="POST">
							<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Platform
										Name *</label>
									<input type="text" name="name" required value="<?= set_value('name') ?>"
										placeholder="e.g., Facebook, Twitter, Instagram"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('name', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Icon
										Class</label>
									<input type="text" name="icon" value="<?= set_value('icon') ?>"
										placeholder="e.g., fab fa-facebook, fab fa-twitter"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<small style="color: #6c757d; display: block; margin-top: 5px;">Font Awesome icon class
										(optional)</small>
									<?php echo form_error('icon', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">URL/Link
										*</label>
									<input type="url" name="link" required value="<?= set_value('link') ?>"
										placeholder="https://facebook.com/yourpage"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('link', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Status
										*</label>
									<select name="status" required
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
										<?php $current_status = set_value('status', 'active'); ?>
										<option value="active" <?= $current_status == 'active' ? 'selected' : '' ?>>Active
										</option>
										<option value="inactive" <?= $current_status == 'inactive' ? 'selected' : '' ?>>
											Inactive</option>
									</select>
									<?php echo form_error('status', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<!-- Common Social Media Icons Reference -->
								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Common
										Icons Reference</label>
									<div
										style="background-color: #f8f9fa; padding: 12px; border-radius: 4px; font-size: 14px;">
										<div><i class="fab fa-facebook" style="color: #1877f2; margin-right: 8px;"></i>
											Facebook: <code>fab fa-facebook</code></div>
										<div><i class="fab fa-twitter" style="color: #1da1f2; margin-right: 8px;"></i>
											Twitter: <code>fab fa-twitter</code></div>
										<div><i class="fab fa-instagram" style="color: #e4405f; margin-right: 8px;"></i>
											Instagram: <code>fab fa-instagram</code></div>
										<div><i class="fab fa-linkedin" style="color: #0a66c2; margin-right: 8px;"></i>
											LinkedIn: <code>fab fa-linkedin</code></div>
										<div><i class="fab fa-youtube" style="color: #ff0000; margin-right: 8px;"></i>
											YouTube: <code>fab fa-youtube</code></div>
									</div>
								</div>
							</div>

							<div style="margin-top: 30px;">
								<button type="submit"
									style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;">
									<i class="fas fa-save" style="margin-right: 5px;"></i> Create Social Link
								</button>
								<a href="<?= site_url('admin/social-settings') ?>"
									style="display: inline-block; padding: 10px 20px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
									<i class="fas fa-times" style="margin-right: 5px;"></i> Cancel
								</a>
							</div>
						</form>
					</div>
				</div>

			<?php elseif ($page === 'social_link_edit'): ?>
				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<div>
							<h4 style="margin: 0 0 10px 0; font-weight: 600; color: #333;">Edit Social Link -
								<?= htmlspecialchars($link->name) ?>
							</h4>
							<nav style="font-size: 14px; color: #6c757d;">
								<a href="<?= site_url('admin/dashboard') ?>"
									style="color: #007bff; text-decoration: none;">Dashboard</a> /
								<a href="<?= site_url('admin/social-settings') ?>"
									style="color: #007bff; text-decoration: none;">Social Settings</a> /
								<span style="color: #495057;">Edit</span>
							</nav>
						</div>
						<a href="<?= site_url('admin/social-settings') ?>"
							style="display: inline-block; padding: 8px 16px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
							<i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Back to Settings
						</a>
					</div>

					<div
						style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px;">
						<!-- Flash Messages -->
						<?php if ($this->session->flashdata('success')): ?>
							<?= $this->session->flashdata('success') ?>
						<?php endif; ?>

						<?php if ($this->session->flashdata('error')): ?>
							<?= $this->session->flashdata('error') ?>
						<?php endif; ?>

						<form action="<?= site_url('admin/social-link-update/' . $link->id) ?>" method="POST">
							<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Platform
										Name *</label>
									<input type="text" name="name" required value="<?= set_value('name', $link->name) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('name', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Icon
										Class</label>
									<input type="text" name="icon" value="<?= set_value('icon', $link->icon) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<small style="color: #6c757d; display: block; margin-top: 5px;">Font Awesome icon class
										(optional)</small>
									<?php echo form_error('icon', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div style="grid-column: span 2;">
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">URL/Link
										*</label>
									<input type="url" name="link" required value="<?= set_value('link', $link->link) ?>"
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
									<?php echo form_error('link', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Status
										*</label>
									<select name="status" required
										style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
										<?php $current_status = set_value('status', $link->status); ?>
										<option value="active" <?= $current_status == 'active' ? 'selected' : '' ?>>Active
										</option>
										<option value="inactive" <?= $current_status == 'inactive' ? 'selected' : '' ?>>
											Inactive</option>
									</select>
									<?php echo form_error('status', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<!-- Common Social Media Icons Reference -->
								<div>
									<label
										style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">Common
										Icons Reference</label>
									<div
										style="background-color: #f8f9fa; padding: 12px; border-radius: 4px; font-size: 14px;">
										<div><i class="fab fa-facebook" style="color: #1877f2; margin-right: 8px;"></i>
											Facebook: <code>fab fa-facebook</code></div>
										<div><i class="fab fa-twitter" style="color: #1da1f2; margin-right: 8px;"></i>
											Twitter: <code>fab fa-twitter</code></div>
										<div><i class="fab fa-instagram" style="color: #e4405f; margin-right: 8px;"></i>
											Instagram: <code>fab fa-instagram</code></div>
										<div><i class="fab fa-linkedin" style="color: #0a66c2; margin-right: 8px;"></i>
											LinkedIn: <code>fab fa-linkedin</code></div>
										<div><i class="fab fa-youtube" style="color: #ff0000; margin-right: 8px;"></i>
											YouTube: <code>fab fa-youtube</code></div>
									</div>
								</div>
							</div>

							<div style="margin-top: 30px;">
								<button type="submit"
									style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;">
									<i class="fas fa-save" style="margin-right: 5px;"></i> Update Social Link
								</button>
								<a href="<?= site_url('admin/social-settings') ?>"
									style="display: inline-block; padding: 10px 20px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
									<i class="fas fa-times" style="margin-right: 5px;"></i> Cancel
								</a>
							</div>
						</form>
					</div>
				</div>
			<?php elseif ($page === 'static_pages'): ?>
				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<div>
							<h5 style="margin: 0; font-weight: 600; color: #333;">Static Pages Management</h5>
							<p style="margin: 5px 0 0 0; color: #6c757d; font-size: 14px;">
								Manage website static pages content
							</p>
						</div>
						<a href="<?= site_url('admin/create-page') ?>"
							style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; 
                  background-color: #28a745; color: white; border-radius: 4px; text-decoration: none;">
							<i class="fas fa-plus"></i>
							Create New Page
						</a>
					</div>

					<!-- Flash Messages -->
					<?php if ($this->session->flashdata('success')): ?>
						<div style="padding: 12px 15px; margin-bottom: 20px; background-color: #d4edda; color: #155724; 
                    border: 1px solid #c3e6cb; border-radius: 4px; display: flex; align-items: center; gap: 10px;">
							<i class="fas fa-check-circle"></i>
							<?= $this->session->flashdata('success') ?>
						</div>
					<?php endif; ?>

					<?php if ($this->session->flashdata('error')): ?>
						<div style="padding: 12px 15px; margin-bottom: 20px; background-color: #f8d7da; color: #721c24; 
                    border: 1px solid #f5c6cb; border-radius: 4px; display: flex; align-items: center; gap: 10px;">
							<i class="fas fa-exclamation-circle"></i>
							<?= $this->session->flashdata('error') ?>
						</div>
					<?php endif; ?>

					<?php if (isset($pages) && !empty($pages)): ?>
						<div style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
							<!-- Table Header -->
							<div style="padding: 20px; border-bottom: 1px solid #dee2e6; display: flex; justify-content: space-between; align-items: center;">
								<div>
									<h6 style="margin: 0; font-weight: 600; color: #495057;">
										<i class="fas fa-file-alt" style="margin-right: 8px; color: #6c757d;"></i>
										All Pages (<?= count($pages) ?>)
									</h6>
								</div>
							</div>

							<!-- Pages Table -->
							<div style="overflow-x: auto;">
								<table style="width: 100%; border-collapse: collapse;">
									<thead>
										<tr style="background-color: #f8f9fa;">
											<th style="padding: 12px 20px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
												Page Title</th>
											<th style="padding: 12px 20px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
												Slug/URL</th>
											<th style="padding: 12px 20px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
												Last Updated</th>
											<th style="padding: 12px 20px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
												Type</th>
											<th style="padding: 12px 20px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057;">
												Actions</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($pages as $pg):
											$core_pages = ['terms', 'privacy', 'faq', 'contact', 'about'];
											$is_core = in_array($pg->slug, $core_pages);
										?>
											<tr style="border-bottom: 1px solid #e9ecef; transition: background-color 0.2s;">
												<td style="padding: 15px 20px;">
													<div style="display: flex; flex-direction: column;">
														<span style="font-weight: 600; color: #333;"><?= htmlspecialchars($pg->title) ?></span>
														<span style="color: #6c757d; font-size: 13px; margin-top: 3px;">
															Created: <?= date('d M Y', strtotime($pg->created_at)) ?>
														</span>
													</div>
												</td>
												<td style="padding: 15px 20px;">
													<code style="background-color: #e9ecef; padding: 4px 8px; border-radius: 4px; font-size: 13px;">
														/<?= htmlspecialchars($pg->slug) ?>
													</code>
												</td>
												<td style="padding: 15px 20px;">
													<div style="display: flex; flex-direction: column;">
														<span style="font-weight: 500; color: #333;">
															<?= date('d M Y', strtotime($pg->updated_at)) ?>
														</span>
														<span style="color: #6c757d; font-size: 12px;">
															<?= date('h:i A', strtotime($pg->updated_at)) ?>
														</span>
													</div>
												</td>
												<td style="padding: 15px 20px;">
													<?php if ($is_core): ?>
														<span style="display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; 
                                            background-color: #cce5ff; color: #004085; border-radius: 20px; 
                                            font-size: 12px; font-weight: 500;">
															<i class="fas fa-shield-alt"></i>
															Core Page
														</span>
													<?php else: ?>
														<span style="display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; 
                                            background-color: #d4edda; color: #155724; border-radius: 20px; 
                                            font-size: 12px; font-weight: 500;">
															<i class="fas fa-file"></i>
															Custom Page
														</span>
													<?php endif; ?>
												</td>
												<td style="padding: 15px 20px;">
													<div style="display: flex; gap: 8px;">
														<a href="<?= site_url('admin/edit-page/' . $pg->id) ?>"
															title="Edit Page"
															style="display: inline-flex; align-items: center; justify-content: center; 
                                              width: 36px; height: 36px; background-color: #007bff; color: white; 
                                              border-radius: 4px; text-decoration: none; transition: background-color 0.2s;">
															<i class="fas fa-edit"></i>
														</a>
														<?php if (!$is_core): ?>
															<button onclick="confirmDelete(<?= $pg->id ?>, '<?= htmlspecialchars(addslashes($pg->title)) ?>')"
																title="Delete Page"
																style="display: inline-flex; align-items: center; justify-content: center; 
                                                   width: 36px; height: 36px; background-color: #dc3545; color: white; 
                                                   border: none; border-radius: 4px; cursor: pointer; transition: background-color 0.2s;">
																<i class="fas fa-trash"></i>
															</button>
														<?php else: ?>
															<button title="Cannot delete core page"
																style="display: inline-flex; align-items: center; justify-content: center; 
                                                   width: 36px; height: 36px; background-color: #6c757d; color: white; 
                                                   border: none; border-radius: 4px; cursor: not-allowed; opacity: 0.6;">
																<i class="fas fa-lock"></i>
															</button>
														<?php endif; ?>
													</div>
												</td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>

							<!-- Table Footer -->
							<div style="padding: 15px 20px; border-top: 1px solid #dee2e6; 
                        display: flex; justify-content: space-between; align-items: center; color: #6c757d;">
								<div>
									Showing <?= count($pages) ?> page(s)
								</div>
								<div>
									<span style="display: inline-flex; align-items: center; gap: 5px; margin-right: 15px;">
										<span style="display: inline-block; width: 12px; height: 12px; border-radius: 2px; background-color: #cce5ff;"></span>
										<span style="font-size: 14px;">Core Page</span>
									</span>
									<span style="display: inline-flex; align-items: center; gap: 5px;">
										<span style="display: inline-block; width: 12px; height: 12px; border-radius: 2px; background-color: #d4edda;"></span>
										<span style="font-size: 14px;">Custom Page</span>
									</span>
								</div>
							</div>
						</div>
					<?php else: ?>
						<!-- Empty State -->
						<div style="text-align: center; padding: 60px 20px;">
							<div style="width: 80px; height: 80px; margin: 0 auto 20px; background-color: #f8f9fa; 
                        border-radius: 50%; display: flex; align-items: center; justify-content: center;">
								<i class="fas fa-file-alt" style="font-size: 36px; color: #adb5bd;"></i>
							</div>
							<h5 style="margin-bottom: 10px; color: #495057; font-weight: 600;">
								No Pages Found
							</h5>
							<p style="color: #6c757d; max-width: 400px; margin: 0 auto 20px;">
								No static pages have been created yet. Start by creating your first page.
							</p>
							<a href="<?= site_url('admin/create-page') ?>"
								style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; 
                      background-color: #007bff; color: white; border-radius: 4px; text-decoration: none;">
								<i class="fas fa-plus"></i>
								Create First Page
							</a>
						</div>
					<?php endif; ?>
				</div>


				<script>
					function confirmDelete(id, title) {
						if (confirm('Are you sure you want to delete the page "' + title + '"? This action cannot be undone.')) {
							window.location.href = '<?= site_url("admin/delete-page/") ?>' + id;
						}
					}
				</script>

			<?php elseif ($page === 'create_static_page'): ?>
				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<div>
							<h5 style="margin: 0; font-weight: 600; color: #333;">Create New Page</h5>
							<nav style="font-size: 14px; color: #6c757d;">
								<a href="<?= site_url('admin/dashboard') ?>"
									style="color: #007bff; text-decoration: none;">Dashboard</a> /
								<a href="<?= site_url('admin/static-pages') ?>"
									style="color: #007bff; text-decoration: none;">Static Pages</a> /
								<span style="color: #495057;">Create</span>
							</nav>
						</div>
						<a href="<?= site_url('admin/static-pages') ?>"
							style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; 
                  background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
							<i class="fas fa-arrow-left"></i>
							Back to Pages
						</a>
					</div>

					<div style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px;">
						<!-- Flash Messages -->
						<?php if ($this->session->flashdata('error')): ?>
							<div style="padding: 12px 15px; margin-bottom: 20px; background-color: #f8d7da; color: #721c24; 
                        border: 1px solid #f5c6cb; border-radius: 4px;">
								<?= $this->session->flashdata('error') ?>
							</div>
						<?php endif; ?>

						<form action="<?= site_url('admin/save-page') ?>" method="POST">
							<div style="display: grid; grid-template-columns: 1fr; gap: 20px;">
								<div>
									<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">
										Page Title *
									</label>
									<input type="text" name="title" value="<?= set_value('title') ?>"
										style="width: 100%; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 4px;"
										placeholder="Enter page title" required>
									<?php echo form_error('title', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">
										Slug/URL *
									</label>
									<div style="display: flex; align-items: center; gap: 10px;">
										<span style="color: #6c757d;">yourwebsite.com/</span>
										<input type="text" name="slug" value="<?= set_value('slug') ?>"
											style="flex: 1; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 4px;"
											placeholder="about-us" required>
									</div>
									<div style="color: #6c757d; font-size: 13px; margin-top: 5px;">
										<i class="fas fa-info-circle"></i> Use lowercase letters, numbers, and hyphens only
									</div>
									<?php echo form_error('slug', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">
										Page Content *
									</label>
									<textarea name="content" rows="15"
										style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 4px; 
                                     font-family: 'Segoe UI', Arial, sans-serif; resize: vertical;"
										placeholder="Enter your page content here..." required><?= set_value('content') ?></textarea>
									<?php echo form_error('content', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
									<div style="color: #6c757d; font-size: 13px; margin-top: 5px;">
										<i class="fas fa-info-circle"></i> You can use HTML for formatting
									</div>
								</div>
							</div>

							<div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #dee2e6; display: flex; gap: 10px;">
								<button type="submit"
									style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; 
                               background-color: #28a745; color: white; border: none; border-radius: 4px; 
                               cursor: pointer; font-weight: 500;">
									<i class="fas fa-save"></i>
									Create Page
								</button>
								<a href="<?= site_url('admin/static-pages') ?>"
									style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; 
                          background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
									<i class="fas fa-times"></i>
									Cancel
								</a>
							</div>
						</form>
					</div>
				</div>

			<?php elseif ($page === 'edit_static_page'): ?>

				<div style="padding: 20px;">
					<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
						<div>
							<h5 style="margin: 0; font-weight: 600; color: #333;">
								Edit Page - <?= htmlspecialchars($page_data->title) ?>
							</h5>
							<nav style="font-size: 14px; color: #6c757d;">
								<a href="<?= site_url('admin/dashboard') ?>"
									style="color: #007bff; text-decoration: none;">Dashboard</a> /
								<a href="<?= site_url('admin/static-pages') ?>"
									style="color: #007bff; text-decoration: none;">Static Pages</a> /
								<span style="color: #495057;">Edit</span>
							</nav>
						</div>
						<a href="<?= site_url('admin/static-pages') ?>"
							style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; 
                  background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
							<i class="fas fa-arrow-left"></i>
							Back to Pages
						</a>
					</div>

					<div style="background-color: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 24px;">
						<!-- Flash Messages -->
						<?php if ($this->session->flashdata('error')): ?>
							<div style="padding: 12px 15px; margin-bottom: 20px; background-color: #f8d7da; color: #721c24; 
                        border: 1px solid #f5c6cb; border-radius: 4px;">
								<?= $this->session->flashdata('error') ?>
							</div>
						<?php endif; ?>

						<?php if ($this->session->flashdata('success')): ?>
							<div style="padding: 12px 15px; margin-bottom: 20px; background-color: #d4edda; color: #155724; 
                        border: 1px solid #c3e6cb; border-radius: 4px;">
								<?= $this->session->flashdata('success') ?>
							</div>
						<?php endif; ?>

						<form action="<?= site_url('admin/update-page/' . $page_data->id) ?>" method="POST">
							<div style="display: grid; grid-template-columns: 1fr; gap: 20px;">
								<div>
									<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">
										Page Title *
									</label>
									<input type="text" name="title" value="<?= set_value('title', $page_data->title) ?>"
										style="width: 100%; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 4px;"
										required>
									<?php echo form_error('title', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
								</div>

								<div>
									<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">
										Slug/URL
									</label>
									<div style="display: flex; align-items: center; gap: 10px;">
										<span style="color: #6c757d;">yourwebsite.com/</span>
										<input type="text" value="<?= htmlspecialchars($page_data->slug) ?>"
											style="flex: 1; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 4px;
                                      background-color: #e9ecef; cursor: not-allowed;"
											readonly>
									</div>
									<div style="color: #6c757d; font-size: 13px; margin-top: 5px;">
										<i class="fas fa-info-circle"></i> Slug cannot be changed
									</div>
								</div>

								<div>
									<label style="display: block; font-weight: 600; color: #495057; margin-bottom: 5px;">
										Page Content *
									</label>
									<textarea name="content" rows="15"
										style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 4px; 
                                     font-family: 'Segoe UI', Arial, sans-serif; resize: vertical;"
										required><?= set_value('content', $page_data->content) ?></textarea>
									<?php echo form_error('content', '<div style="color: #dc3545; font-size: 14px; margin-top: 5px;">', '</div>'); ?>
									<div style="color: #6c757d; font-size: 13px; margin-top: 5px;">
										<i class="fas fa-info-circle"></i> You can use HTML for formatting
									</div>
								</div>

								<div style="background-color: #f8f9fa; padding: 15px; border-radius: 4px; border-left: 4px solid #6c757d;">
									<div style="display: flex; justify-content: space-between; align-items: center;">
										<div>
											<h6 style="margin: 0; font-size: 14px; color: #495057;">Page Information</h6>
											<p style="margin: 5px 0 0 0; font-size: 13px; color: #6c757d;">
												Created: <?= date('d M Y, h:i A', strtotime($page_data->created_at)) ?> |
												Last Updated: <?= date('d M Y, h:i A', strtotime($page_data->updated_at)) ?>
											</p>
										</div>
										<div>
											<?php
											$core_pages = ['terms', 'privacy', 'faq', 'contact', 'about'];
											$is_core = in_array($page_data->slug, $core_pages);
											?>
											<?php if ($is_core): ?>
												<span style="display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; 
                                        background-color: #cce5ff; color: #004085; border-radius: 20px; 
                                        font-size: 12px; font-weight: 500;">
													<i class="fas fa-shield-alt"></i>
													Core Page
												</span>
											<?php endif; ?>
										</div>
									</div>
								</div>
							</div>

							<div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #dee2e6; display: flex; gap: 10px;">
								<button type="submit"
									style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; 
                               background-color: #007bff; color: white; border: none; border-radius: 4px; 
                               cursor: pointer; font-weight: 500;">
									<i class="fas fa-save"></i>
									Update Page
								</button>
								<a href="<?= site_url('admin/static-pages') ?>"
									style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; 
                          background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">
									<i class="fas fa-times"></i>
									Cancel
								</a>
								<?php if (!in_array($page_data->slug, ['terms', 'privacy', 'faq', 'contact', 'about'])): ?>
									<button type="button" onclick="confirmDelete(<?= $page_data->id ?>, '<?= htmlspecialchars(addslashes($page_data->title)) ?>')"
										style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; 
                               background-color: #dc3545; color: white; border: none; border-radius: 4px; 
                               cursor: pointer; margin-left: auto;">
										<i class="fas fa-trash"></i>
										Delete Page
									</button>
								<?php endif; ?>
							</div>
						</form>
					</div>
				</div>

				<script>
					function confirmDelete(id, title) {
						if (confirm('Are you sure you want to delete the page "' + title + '"? This action cannot be undone.')) {
							window.location.href = '<?= site_url("admin/delete-page/") ?>' + id;
						}
					}
				</script>

				<?php if ($page === 'audition_create'): ?>
					<div class="content-area">
						<div class="d-flex justify-content-between align-items-center mb-4">
							<div>
								<h4 class="mb-0">Create New Audition</h4>
								<nav aria-label="breadcrumb">
									<ol class="breadcrumb mb-0">
										<li class="breadcrumb-item"><a href="<?= site_url('admin/dashboard') ?>">Dashboard</a>
										</li>
										<li class="breadcrumb-item"><a href="<?= site_url('admin/auditions') ?>">Auditions</a>
										</li>
										<li class="breadcrumb-item active">Create</li>
									</ol>
								</nav>
							</div>
							<a href="<?= site_url('admin/auditions') ?>" class="btn btn-secondary">
								<i class="fas fa-arrow-left me-1"></i> Back to Auditions
							</a>
						</div>

						<!-- Flash Messages -->
						<?php if ($this->session->flashdata('success')): ?>
							<div class="alert alert-success alert-dismissible fade show" role="alert">
								<?= $this->session->flashdata('success') ?>
								<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
							</div>
						<?php endif; ?>

						<?php if ($this->session->flashdata('error')): ?>
							<div class="alert alert-danger alert-dismissible fade show" role="alert">
								<?= $this->session->flashdata('error') ?>
								<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
							</div>
						<?php endif; ?>

						<div class="form-container">
							<!-- Alert container for AJAX messages -->
							<div id="ajaxAlert" style="display: none;">
								<div class="alert alert-dismissible fade show" role="alert">
									<span id="ajaxMessage"></span>
									<button type="button" class="btn-close" onclick="hideAlert()"></button>
								</div>
							</div>

							<!-- Form for AJAX submission -->
							<form id="auditionForm" method="POST" onsubmit="return false;">
								<!-- For non-AJAX, change to: action="<?= site_url('admin/audition_store_simple') ?>" method="POST" -->

								<div class="row">
									<div class="col-md-6 mb-3">
										<label class="form-label">Title *</label>
										<input type="text" class="form-control" name="title" required
											value="<?= set_value('title', $this->session->flashdata('old_data')['title'] ?? '') ?>"
											placeholder="Enter audition title">
									</div>
									<div class="col-md-6 mb-3">
										<label class="form-label">Instrument *</label>
										<select class="form-control" name="instrument" required>
											<option value="">Select Instrument</option>
											<?php
											$instruments = ['Guitar', 'Piano', 'Violin', 'Drums', 'Vocals', 'Bass', 'Saxophone', 'Trumpet', 'Flute', 'Other'];
											$selected = set_value('instrument', $this->session->flashdata('old_data')['instrument'] ?? '');
											foreach ($instruments as $instrument) {
												$sel = ($selected == $instrument) ? 'selected' : '';
												echo "<option value='$instrument' $sel>$instrument</option>";
											}
											?>
										</select>
									</div>

									<div class="col-md-12 mb-3">
										<label class="form-label">Description *</label>
										<textarea class="form-control" name="description" rows="4" required
											placeholder="Describe the audition details"><?= set_value('description', $this->session->flashdata('old_data')['description'] ?? '') ?></textarea>
									</div>

									<div class="col-md-6 mb-3">
										<label class="form-label">Location *</label>
										<input type="text" class="form-control" name="location" required
											value="<?= set_value('location', $this->session->flashdata('old_data')['location'] ?? '') ?>"
											placeholder="Enter audition location">
									</div>
									<div class="col-md-6 mb-3">
										<label class="form-label">Max Participants</label>
										<input type="number" class="form-control" name="max_participants"
											value="<?= set_value('max_participants', $this->session->flashdata('old_data')['max_participants'] ?? '') ?>"
											min="1" placeholder="Leave empty for unlimited">
									</div>

									<div class="col-md-6 mb-3">
										<label class="form-label">Audition Date *</label>
										<input type="date" class="form-control" name="audition_date" required
											value="<?= set_value('audition_date', $this->session->flashdata('old_data')['audition_date'] ?? '') ?>">
									</div>
									<div class="col-md-6 mb-3">
										<label class="form-label">Application Deadline *</label>
										<input type="date" class="form-control" name="deadline" required
											value="<?= set_value('deadline', $this->session->flashdata('old_data')['deadline'] ?? '') ?>">
									</div>

									<div class="col-md-12 mb-3">
										<label class="form-label">Requirements *</label>
										<textarea class="form-control" name="requirements" rows="3" required
											placeholder="List audition requirements"><?= set_value('requirements', $this->session->flashdata('old_data')['requirements'] ?? '') ?></textarea>
										<small class="text-muted">Example: Minimum 3 years experience, Age 18-35, Must own
											instrument</small>
									</div>

									<div class="col-md-6 mb-3">
										<label class="form-label">Status</label>
										<select class="form-control" name="status">
											<?php
											$statuses = ['active' => 'Active', 'inactive' => 'Inactive', 'completed' => 'Completed', 'cancelled' => 'Cancelled'];
											$selectedStatus = set_value('status', $this->session->flashdata('old_data')['status'] ?? 'active');
											foreach ($statuses as $value => $label) {
												$sel = ($selectedStatus == $value) ? 'selected' : '';
												echo "<option value='$value' $sel>$label</option>";
											}
											?>
										</select>
									</div>
								</div>

								<div class="mt-4">
									<!-- For AJAX submission -->
									<button type="button" class="btn btn-primary" onclick="submitFormAjax()" id="submitBtn">
										<i class="fas fa-save me-1"></i> Create Audition
									</button>

									<!-- For non-AJAX submission -->
									<!-- <button type="submit" class="btn btn-primary">
					<i class="fas fa-save me-1"></i> Create Audition
				</button> -->

									<a href="<?= site_url('admin/auditions') ?>" class="btn btn-secondary">
										<i class="fas fa-times me-1"></i> Cancel
									</a>
									<button type="button" class="btn btn-info" onclick="testConnection()">
										<i class="fas fa-vial me-1"></i> Test Connection
									</button>
								</div>
							</form>
						</div>
					</div>

					<script>
						// Set minimum dates
						document.addEventListener('DOMContentLoaded', function() {
							const today = new Date().toISOString().split('T')[0];
							const auditionDate = document.querySelector('input[name="audition_date"]');
							const deadline = document.querySelector('input[name="deadline"]');

							if (auditionDate) auditionDate.min = today;
							if (deadline) deadline.min = today;

							// Validate dates
							if (deadline && auditionDate) {
								deadline.addEventListener('change', function() {
									if (this.value && auditionDate) {
										auditionDate.min = this.value;
									}
								});
							}
						});

						function showAlert(type, message) {
							const alertDiv = document.getElementById('ajaxAlert');
							const messageSpan = document.getElementById('ajaxMessage');

							alertDiv.style.display = 'block';
							messageSpan.textContent = message;

							// Set alert class
							const alertBox = alertDiv.querySelector('.alert');
							alertBox.className = `alert alert - ${ type } alert - dismissible fade show`;

							// Auto-hide success messages
							if (type === 'success') {
								setTimeout(hideAlert, 5000);
							}
						}

						function hideAlert() {
							document.getElementById('ajaxAlert').style.display = 'none';
						}

						function testConnection() {
							const testBtn = event.target;
							testBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Testing...';
							testBtn.disabled = true;

							fetch('<?= site_url('admin/test_json') ?>', {
									headers: {
										'X-Requested-With': 'XMLHttpRequest'
									}
								})
								.then(response => {
									if (!response.ok) throw new Error('HTTP ' + response.status);
									return response.text();
								})
								.then(text => {
									console.log('Raw response:', text);
									try {
										const data = JSON.parse(text);
										showAlert('success', 'Connection successful! Endpoint: ' + (data.endpoint || 'admin/audition_store'));
									} catch (e) {
										showAlert('error', 'Invalid JSON response: ' + text.substring(0, 100));
									}
								})
								.catch(error => {
									showAlert('error', 'Test failed: ' + error.message);
								})
								.finally(() => {
									testBtn.innerHTML = '<i class="fas fa-vial me-1"></i> Test Connection';
									testBtn.disabled = false;
								});
						}

						function submitFormAjax() {
							// Reset alert
							hideAlert();

							// Get form data
							const form = document.getElementById('auditionForm');
							const formData = new FormData(form);

							// Validate dates
							const auditionDate = form.querySelector('input[name="audition_date"]').value;
							const deadline = form.querySelector('input[name="deadline"]').value;

							if (new Date(deadline) > new Date(auditionDate)) {
								showAlert('error', 'Deadline must be before audition date');
								return;
							}

							// Show loading
							const submitBtn = document.getElementById('submitBtn');
							const originalHtml = submitBtn.innerHTML;
							submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Creating...';
							submitBtn.disabled = true;

							// Send request
							fetch('<?= site_url('admin/audition_store') ?>', {
									method: 'POST',
									body: formData,
									headers: {
										'X-Requested-With': 'XMLHttpRequest'
									}
								})
								.then(response => {
									if (!response.ok) {
										throw new Error('HTTP ' + response.status);
									}
									return response.text();
								})
								.then(text => {
									console.log('Response:', text);

									try {
										const data = JSON.parse(text);

										if (data.status === 'success') {
											showAlert('success', data.message);
											// Disable form
											form.querySelectorAll('input, textarea, select, button').forEach(el => {
												if (el !== submitBtn) el.disabled = true;
											});
											// Redirect
											setTimeout(() => {
												window.location.href = data.redirect || '<?= site_url('admin/auditions') ?>';
											}, 2000);
										} else {
											showAlert('error', data.message || 'Unknown error');
											submitBtn.innerHTML = originalHtml;
											submitBtn.disabled = false;
										}
									} catch (e) {
										console.error('JSON Parse Error:', e);
										showAlert('error', 'Invalid server response. Check console.');
										submitBtn.innerHTML = originalHtml;
										submitBtn.disabled = false;
									}
								})
								.catch(error => {
									console.error('Fetch Error:', error);
									showAlert('error', 'Network errorpasss: ' + error.message);
									submitBtn.innerHTML = originalHtml;
									submitBtn.disabled = false;
								});
						}
					</script>

					<style>
						.alert {
							border-radius: 8px;
							border: none;
							margin-bottom: 20px;
						}

						.btn:disabled {
							opacity: 0.6;
							cursor: not-allowed;
						}

						.form-control:disabled,
						.form-select:disabled {
							background-color: #e9ecef;
							opacity: 1;
						}
					</style>
				<?php endif; ?>

			<?php elseif ($page === 'portfolio_categories'): ?>
				<?php $this->load->view('admin/portfolio_categories', isset($categories) ? ['categories' => $categories] : []); ?>

			<?php elseif ($page === 'portfolio_media'): ?>
				<?php $this->load->view('admin/portfolio_media', ['media' => isset($media) ? $media : [], 'categories' => isset($categories) ? $categories : []]); ?>

			<?php else: ?>
				<div class="empty-state">
					<i class="fas fa-exclamation-triangle"></i>
					<h5>Page Not Found</h5>
					<p>The requested page could not be loaded properly.</p>
					<a href="<?= base_url('admin/dashboard') ?>" class="btn btn-primary mt-3">
						<i class="fas fa-arrow-left me-1"></i> Back to Dashboard
					</a>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<!-- Bootstrap JS Bundle -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

	<!-- Custom JavaScript -->
	<script>
		// Toggle sidebar on mobile
		document.getElementById('sidebarToggle').addEventListener('click', function() {
			document.getElementById('sidebar').classList.toggle('active');
		});

		// Auto-hide alerts after 5 seconds
		setTimeout(function() {
			var alerts = document.querySelectorAll('.alert');
			alerts.forEach(function(alert) {
				var bsAlert = new bootstrap.Alert(alert);
				bsAlert.close();
			});
		}, 5000);

		// Close sidebar when clicking outside on mobile
		document.addEventListener('click', function(event) {
			var sidebar = document.getElementById('sidebar');
			var toggleBtn = document.getElementById('sidebarToggle');

			if (window.innerWidth <= 768 &&
				!sidebar.contains(event.target) &&
				!toggleBtn.contains(event.target) &&
				sidebar.classList.contains('active')) {
				sidebar.classList.remove('active');
			}
		});

		// Prevent form resubmission on page refresh
		if (window.history.replaceState) {
			window.history.replaceState(null, null, window.location.href);
		}

		// Set min dates for audition forms
		document.addEventListener('DOMContentLoaded', function() {
			const today = new Date().toISOString().split('T')[0];
			const auditionDateInputs = document.querySelectorAll('input[name="audition_date"]');
			const deadlineInputs = document.querySelectorAll('input[name="deadline"]');

			auditionDateInputs.forEach(input => {
				if (input.type === 'date') {
					input.min = today;
				}
			});

			deadlineInputs.forEach(input => {
				if (input.type === 'date') {
					input.min = today;
				}
			});
		});
	</script>

</body>

</html>
