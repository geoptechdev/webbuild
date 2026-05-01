<div class="table-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5>Portfolio Categories</h5>
        <button class="btn btn-primary" onclick="createCategoryPrompt()">
            <i class="fas fa-plus me-1"></i> Add New Category
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Media Count</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="categoriesTableBody">
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $cat): ?>
                        <tr id="cat-row-<?= $cat->id ?>">
                            <td><?= $cat->id ?></td>
                            <td><?= htmlspecialchars($cat->name) ?></td>
                            <td>
                                <?php if ($cat->photo_count > 0): ?>
                                    <span class="badge bg-info me-1"><i class="fas fa-image me-1"></i> <?= $cat->photo_count ?></span>
                                <?php endif; ?>
                                <?php if ($cat->video_count > 0): ?>
                                    <span class="badge bg-warning"><i class="fas fa-video me-1"></i> <?= $cat->video_count ?></span>
                                <?php endif; ?>
                                <?php if ($cat->photo_count == 0 && $cat->video_count == 0): ?>
                                    <span class="text-muted small">No media</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d M Y, h:i A', strtotime($cat->created_at)) ?></td>
                            <td>
                                <a href="<?= base_url('admin/portfolio_category_delete/' . $cat->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this category?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">No categories found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('admin/portfolio_category_save') ?>" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name *</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Photos, Videos, BTS">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function createCategoryPrompt() {
        var myModal = new bootstrap.Modal(document.getElementById('addCategoryModal'));
        myModal.show();
    }
</script>
