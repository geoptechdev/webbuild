<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> - Dashboard</title>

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

        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 16px;
        }

        /* Audition Detail Styles */
        .audition-detail-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
            margin-bottom: 30px;
            overflow: hidden;
        }

        .audition-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 40px;
            position: relative;
        }

        .audition-body {
            padding: 40px;
        }

        .audition-sidebar {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            height: 100%;
        }

        .info-box {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-left: 4px solid var(--primary);
        }

        .info-label {
            color: #6c757d;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .info-value {
            color: #212529;
            font-size: 16px;
            font-weight: 500;
        }

        .section-title {
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid rgba(67, 97, 238, 0.1);
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-open {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.2);
        }

        .status-closed {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.2);
        }

        .status-upcoming {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.2);
        }

        .audition-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .requirement-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 10px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .requirement-item i {
            color: var(--primary);
            margin-right: 10px;
            margin-top: 3px;
        }

        .action-buttons {
            position: sticky;
            bottom: 0;
            background: white;
            padding: 20px;
            border-top: 1px solid #dee2e6;
            box-shadow: 0 -5px 15px rgba(0,0,0,0.05);
            z-index: 100;
        }

        .back-button {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: transform 0.3s;
            position: absolute;
            top: 20px;
            left: 20px;
        }

        .back-button:hover {
            color: white;
            transform: translateX(-5px);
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
        <!-- Sidebar -->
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
                        <a href="<?php echo base_url('user/auditions'); ?>">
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

            <!-- Audition Detail -->
            <div class="audition-detail-card">
                <!-- Header -->
                <div class="audition-header">
                    <a href="<?php echo base_url('user/auditions'); ?>" class="back-button">
                        <i class="fas fa-arrow-left"></i> Back to Auditions
                    </a>
                    
                    <div class="text-center">
                        <h1 class="display-5 fw-bold mb-3"><?php echo htmlspecialchars($audition->title); ?></h1>
                        <span class="status-badge status-<?php echo strtolower($audition->status ?? 'open'); ?>">
                            <?php echo htmlspecialchars($audition->status ?? 'Open'); ?>
                        </span>
                    </div>
                </div>
                
                <!-- Body -->
                <div class="audition-body">
                    <div class="row">
                        <!-- Left Column - Main Content -->
                        <div class="col-lg-8">
                            <?php if (isset($audition->image_url) && !empty($audition->image_url)): ?>
                                <img src="<?php echo $audition->image_url; ?>" 
                                     class="audition-image" 
                                     alt="<?php echo htmlspecialchars($audition->title); ?>"
                                     onerror="this.src='https://via.placeholder.com/1200x400/4361ee/ffffff?text=' + encodeURIComponent('<?php echo htmlspecialchars($audition->title); ?>')">
                            <?php endif; ?>
                            
                            <div class="mb-5">
                                <h3 class="section-title">Description</h3>
                                <div class="lead">
                                    <?php echo nl2br(htmlspecialchars($audition->description ?? 'No description available.')); ?>
                                </div>
                            </div>
                            
                            <?php if (isset($audition->requirements) && !empty($audition->requirements)): ?>
                                <div class="mb-5">
                                    <h3 class="section-title">Requirements</h3>
                                    <div class="requirements-list">
                                        <?php 
                                        $requirements = explode("\n", $audition->requirements);
                                        foreach ($requirements as $req):
                                            if (trim($req)): ?>
                                                <div class="requirement-item">
                                                    <i class="fas fa-check-circle"></i>
                                                    <span><?php echo htmlspecialchars(trim($req)); ?></span>
                                                </div>
                                            <?php endif;
                                        endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Right Column - Sidebar -->
                        <div class="col-lg-4">
                            <div class="audition-sidebar">
                                <h4 class="section-title">Audition Details</h4>
                                
                                <div class="info-box">
                                    <div class="info-label">Audition ID</div>
                                    <div class="info-value"><?php echo htmlspecialchars($audition->id); ?></div>
                                </div>
                                
                                <div class="info-box">
                                    <div class="info-label">Category</div>
                                    <div class="info-value"><?php echo htmlspecialchars($audition->category ?? 'Music'); ?></div>
                                </div>
                                
                                <div class="info-box">
                                    <div class="info-label">Start Date</div>
                                    <div class="info-value">
                                        <i class="far fa-calendar-alt me-2"></i>
                                        <?php echo date('F d, Y', strtotime($audition->start_date ?? 'now')); ?>
                                    </div>
                                </div>
                                
                                <div class="info-box">
                                    <div class="info-label">End Date</div>
                                    <div class="info-value">
                                        <i class="far fa-calendar-alt me-2"></i>
                                        <?php echo isset($audition->end_date) ? date('F d, Y', strtotime($audition->end_date)) : 'Ongoing'; ?>
                                    </div>
                                </div>
                                
                                <div class="info-box">
                                    <div class="info-label">Location</div>
                                    <div class="info-value">
                                        <i class="fas fa-map-marker-alt me-2"></i>
                                        <?php echo htmlspecialchars($audition->location ?? 'Online'); ?>
                                    </div>
                                </div>
                                
                                <div class="info-box">
                                    <div class="info-label">Registration Fee</div>
                                    <div class="info-value fw-bold text-primary">
                                        <i class="fas fa-rupee-sign me-2"></i>
                                        ₹<?php echo $audition->fee ?? '99'; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="action-buttons">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h5 class="mb-0">
                                    <i class="fas fa-microphone-alt me-2"></i>
                                    <?php echo htmlspecialchars($audition->title); ?>
                                </h5>
                            </div>
                            <div class="col-md-6 text-end">
                                <a href="<?php echo base_url('user/music-audition/create'); ?>" 
                                   class="btn btn-primary btn-lg px-5">
                                    <i class="fas fa-paper-plane me-2"></i>
                                    Apply Now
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

        // Add active class to current page link
        document.addEventListener('DOMContentLoaded', function () {
            const currentPath = window.location.pathname;
            const sidebarLinks = document.querySelectorAll('.sidebar-menu a');
            sidebarLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
