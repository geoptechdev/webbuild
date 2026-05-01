<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --success: #4cc9f0;
            --warning: #f72585;
            --info: #7209b7;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .applications-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }
        
        .page-header {
            background: white;
            border-radius: 15px;
            padding: 25px 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-left: 4px solid var(--primary);
        }
        
        .page-header h1 {
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .page-header p {
            color: #6c757d;
            margin-bottom: 0;
        }
        
        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-top: 4px solid var(--primary);
        }
        
        .stats-icon {
            width: 60px;
            height: 60px;
            background: rgba(67, 97, 238, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .stats-number {
            font-size: 32px;
            font-weight: 700;
            color: var(--primary);
            line-height: 1;
            margin-bottom: 5px;
        }
        
        .stats-label {
            color: #6c757d;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .applications-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }
        
        .card-header-custom {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 20px 30px;
            border-bottom: none;
        }
        
        .card-header-custom h3 {
            margin: 0;
            font-weight: 700;
            display: flex;
            align-items: center;
        }
        
        .card-header-custom h3 i {
            margin-right: 10px;
        }
        
        .applications-table {
            margin: 0;
            border: none;
        }
        
        .applications-table thead th {
            background: #f8f9fa;
            border-bottom: 2px solid #e9ecef;
            padding: 15px 20px;
            font-weight: 700;
            color: #495057;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
        }
        
        .applications-table tbody tr {
            transition: all 0.3s;
            border-bottom: 1px solid #f1f3f4;
        }
        
        .applications-table tbody tr:hover {
            background: #f8f9ff;
            transform: translateY(-2px);
            box-shadow: 0 3px 10px rgba(67, 97, 238, 0.1);
        }
        
        .applications-table tbody td {
            padding: 20px;
            vertical-align: middle;
            border: none;
        }
        
        .app-id {
            font-weight: 700;
            color: var(--primary);
            font-family: 'Courier New', monospace;
        }
        
        .applicant-name {
            font-weight: 600;
            color: #212529;
        }
        
        .applicant-email {
            color: #6c757d;
            font-size: 13px;
            margin-top: 3px;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 12px;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }
        
        .status-submitted {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }
        
        .status-pending {
            background: rgba(247, 37, 133, 0.1);
            color: var(--warning);
        }
        
        .status-paid {
            background: rgba(76, 201, 240, 0.1);
            color: var(--success);
        }
        
        .status-rejected {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }
        
        .date-cell {
            color: #6c757d;
            font-size: 14px;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn-view {
            background: var(--primary);
            color: white;
            border: none;
            padding: 6px 15px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s;
        }
        
        .btn-view:hover {
            background: var(--secondary);
            transform: translateY(-2px);
            color: white;
        }
        
        .btn-pay {
            background: #28a745;
            color: white;
            border: none;
            padding: 6px 15px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s;
        }
        
        .btn-pay:hover {
            background: #218838;
            transform: translateY(-2px);
            color: white;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-icon {
            font-size: 64px;
            color: #dee2e6;
            margin-bottom: 20px;
        }
        
        .empty-state h4 {
            color: #6c757d;
            margin-bottom: 10px;
        }
        
        .empty-state p {
            color: #adb5bd;
            margin-bottom: 30px;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .action-section {
            background: white;
            border-radius: 15px;
            padding: 25px 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.3);
            color: white;
        }
        
        .btn-secondary-custom {
            background: white;
            color: var(--primary);
            border: 2px solid var(--primary);
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-secondary-custom:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .applications-container {
                padding: 15px;
            }
            
            .page-header {
                padding: 20px;
            }
            
            .applications-table {
                display: block;
                overflow-x: auto;
            }
            
            .action-section {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="applications-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1><i class="fas fa-microphone-alt me-2"></i><?php echo $title; ?></h1>
            <p>View and manage your music audition applications</p>
        </div>
        
        <!-- Stats Cards -->
        <div class="row">
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stats-number"><?php echo count($applications); ?></div>
                    <div class="stats-label">Total Applications</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon" style="background: rgba(76, 201, 240, 0.1); color: var(--success);">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stats-number">
                        <?php 
                            $submitted = array_filter($applications, function($app) {
                                return $app->status == 'SUBMITTED';
                            });
                            echo count($submitted);
                        ?>
                    </div>
                    <div class="stats-label">Submitted</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon" style="background: rgba(114, 9, 183, 0.1); color: var(--info);">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stats-number">
                        <?php 
                            $pending = array_filter($applications, function($app) {
                                return $app->status == 'PENDING';
                            });
                            echo count($pending);
                        ?>
                    </div>
                    <div class="stats-label">Pending</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon" style="background: rgba(247, 37, 133, 0.1); color: var(--warning);">
                        <i class="fas fa-rupee-sign"></i>
                    </div>
                    <div class="stats-number">
                        <?php 
                            $paid = array_filter($applications, function($app) {
                                return $app->status == 'PAID';
                            });
                            echo count($paid);
                        ?>
                    </div>
                    <div class="stats-label">Paid</div>
                </div>
            </div>
        </div>
        
        <!-- Applications Card -->
        <div class="applications-card">
            <div class="card-header-custom">
                <h3><i class="fas fa-list-check me-2"></i>Your Applications</h3>
            </div>
            
            <div class="card-body p-0">
                <?php if(empty($applications)): ?>
                    <!-- Empty State -->
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-file-circle-plus"></i>
                        </div>
                        <h4>No Applications Yet</h4>
                        <p>You haven't applied for any auditions yet. Start your journey by submitting your first application!</p>
                        <a href="<?php echo base_url('user/auditions'); ?>" class="btn btn-primary-custom">
                            <i class="fas fa-plus me-2"></i>Apply for First Audition
                        </a>
                    </div>
                <?php else: ?>
                    <!-- Applications Table -->
                    <div class="table-responsive">
                        <table class="table applications-table">
                            <thead>
                                <tr>
                                    <th>Application ID</th>
                                    <th>Applicant Details</th>
                                    <th>Audition Place</th>
                                    <th>Status</th>
                                    <th>Applied Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($applications as $app): ?>
                                <tr>
                                    <td>
                                        <div class="app-id"><?php echo $app->application_id; ?></div>
                                    </td>
                                    <td>
                                        <div class="applicant-name"><?php echo $app->full_name; ?></div>
                                        <div class="applicant-email"><?php echo $app->email; ?></div>
                                    </td>
                                    <td>
                                        <div class="audition-place">
                                            <i class="fas fa-map-marker-alt me-1 text-muted"></i>
                                            <?php echo $app->audition_place; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-badge status-<?php echo strtolower($app->status); ?>">
                                            <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                                            <?php echo $app->status; ?>
                                        </span>
                                        <?php if($app->payment_status == 'PAID'): ?>
                                            <div class="mt-1">
                                                <small class="text-success">
                                                    <i class="fas fa-check-circle me-1"></i>Payment Completed
                                                </small>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="date-cell">
                                        <i class="far fa-calendar me-1"></i>
                                        <?php echo date('d M Y', strtotime($app->created_at)); ?>
                                        <br>
                                        <small class="text-muted">
                                            <?php echo date('h:i A', strtotime($app->created_at)); ?>
                                        </small>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="<?php echo base_url('user/music-audition/show/' . $app->id); ?>" 
                                               class="btn-view">
                                                <i class="fas fa-eye me-1"></i>View
                                            </a>
                                            <?php if($app->payment_status == 'UNPAID'): ?>
                                                <button class="btn-pay" onclick="payNow('<?php echo $app->application_id; ?>')">
                                                    <i class="fas fa-rupee-sign me-1"></i>Pay Now
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Action Section -->
        <div class="action-section">
            <div>
                <a href="<?php echo base_url('dashboard'); ?>" class="btn btn-secondary-custom">
                    <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                </a>
            </div>
            <div>
                <?php if(!empty($applications)): ?>
                    <a href="<?php echo base_url('user/auditions'); ?>" class="btn btn-primary-custom">
                        <i class="fas fa-plus me-2"></i>Apply for New Audition
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function payNow(applicationId) {
            if (confirm(`Proceed to payment for Application ID: ${applicationId}\n\n`)) {
                // Here you would integrate with payment gateway
                // For now, show a message
                alert('Payment integration will be added here.\nApplication ID: ' + applicationId);
                
                // In production, redirect to payment gateway:
                // window.location.href = '/payment/gateway?app_id=' + applicationId;
            }
        }
        
        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Add animation to table rows
            const tableRows = document.querySelectorAll('.applications-table tbody tr');
            tableRows.forEach((row, index) => {
                row.style.opacity = '0';
                row.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    row.style.transition = 'all 0.5s ease';
                    row.style.opacity = '1';
                    row.style.transform = 'translateY(0)';
                }, index * 100);
            });
            
            // Update stats with animation
            const statsNumbers = document.querySelectorAll('.stats-number');
            statsNumbers.forEach(stat => {
                const finalValue = parseInt(stat.textContent);
                let currentValue = 0;
                const increment = finalValue / 20;
                const timer = setInterval(() => {
                    currentValue += increment;
                    if (currentValue >= finalValue) {
                        stat.textContent = finalValue;
                        clearInterval(timer);
                    } else {
                        stat.textContent = Math.floor(currentValue);
                    }
                }, 50);
            });
        });
    </script>
</body>
</html>
