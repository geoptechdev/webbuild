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

        /* Sidebar Styles (same as before) */
        .sidebar {
            width: 250px;
            background: #1e293b;
            color: #94a3b8;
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
            color: #94a3b8;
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
            background: #4361ee;
            border-left: 4px solid white;
        }

        .sidebar-menu i {
            width: 25px;
            font-size: 18px;
            margin-right: 10px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }

        /* Settings Card Styles */
        .settings-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .settings-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            padding: 25px 30px;
            color: white;
        }

        .settings-body {
            padding: 30px;
        }

        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.25);
        }

        .alert {
            border-radius: 10px;
            border: none;
        }

        .nav-tabs .nav-link {
            color: #6c757d;
            font-weight: 500;
            border: none;
            padding: 12px 25px;
        }

        .nav-tabs .nav-link.active {
            color: var(--primary);
            background: none;
            border-bottom: 3px solid var(--primary);
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: var(--primary);
        }

        input:checked + .slider:before {
            transform: translateX(26px);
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
                        <a href="<?php echo base_url('user/settings'); ?>" class="active">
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
            <!-- Flash Messages -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <?php echo $this->session->flashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <?php echo $this->session->flashdata('error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Settings Header -->
            <div class="settings-card">
                <div class="settings-header">
                    <h2 class="mb-0"><i class="fas fa-cog me-2"></i>Account Settings</h2>
                    <p class="mb-0">Manage your account preferences and security settings</p>
                </div>

                <div class="settings-body">
                    <!-- Tabs Navigation -->
                    <ul class="nav nav-tabs mb-4" id="settingsTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="password-tab" data-bs-toggle="tab" 
                                    data-bs-target="#password" type="button" role="tab">
                                <i class="fas fa-key me-2"></i>Change Password
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="notifications-tab" data-bs-toggle="tab" 
                                    data-bs-target="#notifications" type="button" role="tab">
                                <i class="fas fa-bell me-2"></i>Notifications
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="privacy-tab" data-bs-toggle="tab" 
                                    data-bs-target="#privacy" type="button" role="tab">
                                <i class="fas fa-shield-alt me-2"></i>Privacy & Security
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="settingsTabContent">
                        <!-- Change Password Tab -->
                        <div class="tab-pane fade show active" id="password" role="tabpanel">
                            <form action="<?php echo base_url('user/update_password'); ?>" method="POST">
                                <div class="row">
                                    <div class="col-lg-8">
                                        <h5 class="mb-4">Change Your Password</h5>
                                        
                                        <div class="mb-3">
                                            <label for="current_password" class="form-label">Current Password</label>
                                            <input type="password" class="form-control" id="current_password" 
                                                   name="current_password" required>
                                            <small class="text-muted">Enter your current password to make changes</small>
                                        </div>

                                        <div class="mb-3">
                                            <label for="new_password" class="form-label">New Password</label>
                                            <input type="password" class="form-control" id="new_password" 
                                                   name="new_password" required minlength="6">
                                            <small class="text-muted">Minimum 6 characters</small>
                                        </div>

                                        <div class="mb-4">
                                            <label for="confirm_password" class="form-label">Confirm New Password</label>
                                            <input type="password" class="form-control" id="confirm_password" 
                                                   name="confirm_password" required minlength="6">
                                            <small class="text-muted">Re-enter your new password</small>
                                        </div>

                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Update Password
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Notifications Tab -->
                        <div class="tab-pane fade" id="notifications" role="tabpanel">
                            <form action="<?php echo base_url('user/update_notifications'); ?>" method="POST">
                                <div class="row">
                                    <div class="col-lg-8">
                                        <h5 class="mb-4">Notification Preferences</h5>
                                        <p class="text-muted mb-4">Choose how you want to be notified about updates and activities.</p>
                                        
                                        <?php
                                        // Decode notification settings if they exist
                                        $notification_settings = [];
                                        if (!empty($user->notification_settings)) {
                                            $notification_settings = json_decode($user->notification_settings, true);
                                        }
                                        ?>
                                        
                                        <div class="mb-4">
                                            <h6 class="mb-3"><i class="fas fa-envelope me-2"></i>Email Notifications</h6>
                                            <div class="form-check form-switch mb-3">
                                                <input class="form-check-input" type="checkbox" id="email_notifications" 
                                                       name="email_notifications" value="1" 
                                                       <?php echo (!empty($notification_settings['email_notifications'])) ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="email_notifications">
                                                    Enable email notifications
                                                </label>
                                                <small class="text-muted d-block">Receive updates via email</small>
                                            </div>

                                            <div class="form-check form-switch mb-3">
                                                <input class="form-check-input" type="checkbox" id="application_updates" 
                                                       name="application_updates" value="1"
                                                       <?php echo (!empty($notification_settings['application_updates'])) ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="application_updates">
                                                    Application status updates
                                                </label>
                                                <small class="text-muted d-block">Get notified when your application status changes</small>
                                            </div>

                                            <div class="form-check form-switch mb-3">
                                                <input class="form-check-input" type="checkbox" id="new_auditions" 
                                                       name="new_auditions" value="1"
                                                       <?php echo (!empty($notification_settings['new_auditions'])) ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="new_auditions">
                                                    New audition alerts
                                                </label>
                                                <small class="text-muted d-block">Be notified about new audition opportunities</small>
                                            </div>

                                            <div class="form-check form-switch mb-3">
                                                <input class="form-check-input" type="checkbox" id="promotional_emails" 
                                                       name="promotional_emails" value="1"
                                                       <?php echo (!empty($notification_settings['promotional_emails'])) ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="promotional_emails">
                                                    Promotional emails
                                                </label>
                                                <small class="text-muted d-block">Receive offers and promotions</small>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <h6 class="mb-3"><i class="fas fa-sms me-2"></i>SMS Notifications</h6>
                                            <div class="form-check form-switch mb-3">
                                                <input class="form-check-input" type="checkbox" id="sms_notifications" 
                                                       name="sms_notifications" value="1"
                                                       <?php echo (!empty($notification_settings['sms_notifications'])) ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="sms_notifications">
                                                    Enable SMS notifications
                                                </label>
                                                <small class="text-muted d-block">Receive important updates via SMS</small>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Save Notification Settings
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Privacy & Security Tab -->
                        <div class="tab-pane fade" id="privacy" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-8">
                                    <h5 class="mb-4">Privacy & Security Settings</h5>
                                    
                                    <div class="alert alert-info mb-4">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Manage your privacy preferences and account security.
                                    </div>

                                    <div class="mb-4">
                                        <h6 class="mb-3"><i class="fas fa-user-shield me-2"></i>Account Security</h6>
                                        <div class="mb-3">
                                            <p class="mb-2"><strong>Last Login:</strong> 
                                                <?php echo date('F d, Y h:i A', strtotime($user->last_login ?? $user->created_at)); ?>
                                            </p>
                                            <p class="mb-2"><strong>Account Created:</strong> 
                                                <?php echo date('F d, Y', strtotime($user->created_at)); ?>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <h6 class="mb-3"><i class="fas fa-eye me-2"></i>Privacy Settings</h6>
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="profile_visibility" checked>
                                            <label class="form-check-label" for="profile_visibility">
                                                Make profile public
                                            </label>
                                            <small class="text-muted d-block">Allow other users to view your public profile</small>
                                        </div>
                                        
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="show_email" checked>
                                            <label class="form-check-label" for="show_email">
                                                Show email to other users
                                            </label>
                                            <small class="text-muted d-block">Allow other users to see your email address</small>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <h6 class="mb-3 text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Danger Zone</h6>
                                        <div class="card border-danger">
                                            <div class="card-body">
                                                <h6 class="card-title text-danger">Delete Account</h6>
                                                <p class="card-text text-muted">
                                                    Once you delete your account, there is no going back. 
                                                    Please be certain.
                                                </p>
                                                <button type="button" class="btn btn-outline-danger" 
                                                        data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                                                    <i class="fas fa-trash me-2"></i>Delete Account
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delete Account Modal -->
            <div class="modal fade" id="deleteAccountModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Delete Account</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>Are you sure you want to delete your account? This action cannot be undone.</p>
                            <p class="text-danger"><strong>Warning:</strong> All your data, applications, and profile information will be permanently deleted.</p>
                            <div class="mb-3">
                                <label for="confirmDelete" class="form-label">Type "DELETE" to confirm:</label>
                                <input type="text" class="form-control" id="confirmDelete" placeholder="DELETE">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-danger" id="confirmDeleteBtn" disabled>
                                <i class="fas fa-trash me-2"></i>Delete Account
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Auto-dismiss alerts
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);

        // Confirm delete account
        document.getElementById('confirmDelete').addEventListener('input', function(e) {
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            confirmBtn.disabled = e.target.value !== 'DELETE';
        });

        // Password validation
        const newPassword = document.getElementById('new_password');
        const confirmPassword = document.getElementById('confirm_password');

        function validatePassword() {
            if (newPassword.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity('Passwords do not match');
            } else {
                confirmPassword.setCustomValidity('');
            }
        }

        newPassword.addEventListener('change', validatePassword);
        confirmPassword.addEventListener('keyup', validatePassword);

        // Tab switching
        const triggerTabList = [].slice.call(document.querySelectorAll('#settingsTab button'));
        triggerTabList.forEach(function (triggerEl) {
            const tabTrigger = new bootstrap.Tab(triggerEl);
            triggerEl.addEventListener('click', function (event) {
                event.preventDefault();
                tabTrigger.show();
            });
        });
    </script>
</body>
</html>
