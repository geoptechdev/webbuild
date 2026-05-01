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

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(67, 97, 238, 0.2);
        }

        /* Audition Cards */
        .audition-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 25px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid rgba(67, 97, 238, 0.1);
        }

        .audition-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .audition-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 15px 15px 0 0;
        }

        .audition-content {
            padding: 20px;
        }

        .audition-title {
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 10px;
            font-size: 1.25rem;
        }

        .audition-description {
            color: #6c757d;
            line-height: 1.6;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .audition-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .audition-footer {
            padding: 15px 20px;
            background: #f8f9fa;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-open {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.2);
        }

        .badge-closed {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.2);
        }

        .badge-upcoming {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.2);
        }

        .no-auditions {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .no-auditions i {
            font-size: 60px;
            color: #dee2e6;
            margin-bottom: 20px;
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
                    <input type="text" class="form-control" placeholder="Search auditions...">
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

            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="display-5 fw-bold">Available Auditions</h1>
                        <p class="lead mb-0">Browse and apply for exciting music auditions</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="badge bg-white text-primary px-3 py-2">
                            <i class="fas fa-microphone me-2"></i>
                            <?php echo count($auditions); ?> Auditions
                        </div>
                    </div>
                </div>
            </div>

            <!-- Auditions Grid -->
            <div class="container-fluid">
                <?php if (empty($auditions)): ?>
                    <div class="no-auditions">
                        <i class="fas fa-microphone-slash"></i>
                        <h3 class="mb-3">No Auditions Available</h3>
                        <p class="text-muted mb-4">There are currently no auditions available. Please check back later.</p>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($auditions as $audition): ?>
                            <div class="col-md-4 mb-4">
                                <div class="audition-card h-100">
                                    <?php if (isset($audition->image_url) && !empty($audition->image_url)): ?>
                                        <img src="<?php echo $audition->image_url; ?>" 
                                             class="audition-image" 
                                             alt="<?php echo htmlspecialchars($audition->title); ?>"
                                             onerror="this.src='https://via.placeholder.com/400x200/4361ee/ffffff?text=Audition'">
                                    <?php else: ?>
                                        <div class="audition-image" style="background: linear-gradient(135deg, #4361ee, #3a0ca3);">
                                            <div class="h-100 d-flex align-items-center justify-content-center">
                                                <i class="fas fa-music text-white" style="font-size: 40px;"></i>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="audition-content">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <h5 class="audition-title mb-0"><?php echo htmlspecialchars($audition->title); ?></h5>
                                            <span class="badge-status badge-<?php echo strtolower($audition->status ?? 'open'); ?>">
                                                <?php echo htmlspecialchars($audition->status ?? 'Open'); ?>
                                            </span>
                                        </div>
                                        
                                        <p class="audition-description">
                                            <?php 
                                                $description = $audition->description ?? 'No description available.';
                                                echo strlen($description) > 100 ? substr($description, 0, 100) . '...' : $description;
                                            ?>
                                        </p>
                                        
                                        <div class="audition-meta">
                                            <span class="text-muted">
                                                <i class="far fa-calendar-alt me-1"></i>
                                                <?php echo date('M d, Y', strtotime($audition->start_date ?? 'now')); ?>
                                            </span>
                                            <span class="text-muted">
                                                <i class="fas fa-map-marker-alt me-1"></i>
                                                <?php echo htmlspecialchars($audition->location ?? 'Online'); ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="audition-footer">
                                        <!-- <div>
                                            <span class="text-muted small">Fee: </span>
                                            <span class="fw-bold text-primary">₹<?php echo $audition->price ?? ''; ?></span>
                                        </div> -->
                                        <a href="<?php echo base_url('user/audition_detail/' . $audition->id); ?>" 
                                           class="btn btn-primary btn-sm">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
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
