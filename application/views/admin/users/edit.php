<div class="content-area">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">Edit User</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('admin/user-index') ?>">Users</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>
        <a href="<?= base_url('admin/user-index') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Users
        </a>
    </div>

    <div class="form-container">
        <form action="<?= base_url('admin/user-update/' . $user->id) ?>" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name *</label>
                    <input type="text" class="form-control" name="name" required 
                           value="<?= set_value('name', $user->first_name) ?>">
                    <?= form_error('name', '<small class="text-danger">', '</small>') ?>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email Address *</label>
                    <input type="email" class="form-control" name="email" required 
                           value="<?= set_value('email', $user->email) ?>">
                    <?= form_error('email', '<small class="text-danger">', '</small>') ?>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" name="phone" 
                           value="<?= set_value('phone', $user->phone) ?>">
                    <?= form_error('phone', '<small class="text-danger">', '</small>') ?>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status *</label>
                    <select class="form-control" name="status" required>
                        <option value="active" <?= set_select('status', 'active', $user->status == 'active') ?>>Active</option>
                        <option value="inactive" <?= set_select('status', 'inactive', $user->status == 'inactive') ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">New Password (Leave blank to keep current)</label>
                    <input type="password" class="form-control" name="password">
                    <?= form_error('password', '<small class="text-danger">', '</small>') ?>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" name="confirm_password">
                    <?= form_error('confirm_password', '<small class="text-danger">', '</small>') ?>
                </div>
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Update User
                </button>
                <a href="<?= base_url('admin/user-view/' . $user->id) ?>" class="btn btn-info">
                    <i class="fas fa-eye me-1"></i> View Details
                </a>
                <a href="<?= base_url('admin/user-index') ?>" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
