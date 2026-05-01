<div class="content-area">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">User Details</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('admin/user-index') ?>">Users</a></li>
                    <li class="breadcrumb-item active">Details</li>
                </ol>
            </nav>
        </div>
        <a href="<?= base_url('admin/user-index') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Users
        </a>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card-item text-center">
                <div class="user-avatar mx-auto mb-3" style="width: 100px; height: 100px; font-size: 36px;">
                    <?= strtoupper(substr($user->first_name, 0, 1)) ?>
                </div>
                <h5><?= htmlspecialchars($user->first_name) ?></h5>
                <p class="text-muted"><?= htmlspecialchars($user->email) ?></p>
                <span class="btn-status <?= ($user->status == 'active') ? 'status-active' : 'status-inactive' ?>">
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
                            <span class="btn-status <?= ($user->status == 'active') ? 'status-active' : 'status-inactive' ?>">
                                <?= ucfirst($user->status) ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Created At</th>
                        <td><?= isset($user->created_at) ? date('d M Y, h:i A', strtotime($user->created_at)) : 'N/A' ?></td>
                    </tr>
                    <tr>
                        <th>Updated At</th>
                        <td><?= isset($user->updated_at) ? date('d M Y, h:i A', strtotime($user->updated_at)) : 'N/A' ?></td>
                    </tr>
                </table>
                
                <div class="mt-4">
                    <a href="<?= base_url('admin/user-edit/' . $user->id) ?>" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Edit User
                    </a>
                    <a href="<?= base_url('admin/user-index') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
