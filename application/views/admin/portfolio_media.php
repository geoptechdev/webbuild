<div class="table-container">
    <!-- Flash Messages -->
    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-left: 4px solid #198754 !important;">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-3 fs-4"></i>
                <div>
                    <strong>Success!</strong> <?= $this->session->flashdata('success') ?>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-left: 4px solid #dc3545 !important;">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-circle me-3 fs-4"></i>
                <div>
                    <strong>Error!</strong> <?= $this->session->flashdata('error') ?>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">Portfolio Media</h5>
        <div>
            <button class="btn btn-success me-2" id="btnSaveOrder">
                <i class="fas fa-save me-1"></i> Save Order
            </button>
            <button class="btn btn-info me-2" data-bs-toggle="modal" data-bs-target="#bulkUploadModal">
                <i class="fas fa-list me-1"></i> Bulk Link Upload
            </button>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadMediaModal">
                <i class="fas fa-upload me-1"></i> Upload New Media
            </button>
        </div>
    </div>

    <!-- SortableJS -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    <div class="table-responsive">
        <table class="table table-hover" id="mediaTable">
            <thead>
                <tr>
                    <th width="40"></th>
                    <th>ID</th>
                    <th>Thumbnail / Preview</th>
                    <th>Title</th>
                    <th>Sub-category</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th>Source</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="sortableMedia">
                <?php if (!empty($media)): ?>
                    <?php foreach ($media as $m): ?>
                        <tr id="media-row-<?= $m->id ?>" data-id="<?= $m->id ?>">
                            <td class="drag-handle" style="cursor: move; color: #ccc;"><i class="fas fa-grip-vertical"></i></td>
                            <td><?= $m->id ?></td>
                            <td>
                                <?php if ($m->type == 'photo'): ?>
                                    <?php if ($m->source_type == 'local'): ?>
                                        <img src="<?= base_url($m->file_path) ?>" alt="Photo" width="80" height="60"
                                            style="border-radius:5px; object-fit: cover;">
                                    <?php else: ?>
                                        <img src="<?= htmlspecialchars($m->file_path) ?>" alt="Photo Link" width="80" height="60"
                                            style="border-radius:5px; object-fit: cover;"
                                            onerror="this.outerHTML='<div style=\'width:80px; height:60px; background:#eee; display:flex; align-items:center; justify-content:center; border-radius:5px;\'><i class=\'fas fa-link fa-2x text-secondary\'></i></div>'">
                                    <?php endif; ?>
                                <?php else: ?>
                                    <?php if (!empty($m->thumbnail_path)): ?>
                                        <?php
                                        $thumb_url = $m->thumbnail_path;
                                        if (strpos($thumb_url, 'http') === false) {
                                            $thumb_url = base_url($thumb_url);
                                        }
                                        ?>
                                        <img src="<?= $thumb_url ?>" alt="Video Thumb" width="80" height="60"
                                            style="border-radius:5px; object-fit: cover;">
                                    <?php else: ?>
                                        <div
                                            style="width:80px; height:60px; background:#eee; display:flex; align-items:center; justify-content:center; border-radius:5px;">
                                            <i class="fas fa-video fa-2x text-secondary"></i>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($m->title) ?></td>
                            <td>
                                <?php if (!empty($m->sub_category)): ?>
                                    <span class="badge bg-secondary" style="font-weight: normal;"><i
                                            class="fas fa-tags me-1"></i><?= htmlspecialchars($m->sub_category) ?></span>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($m->category_name) ?></td>
                            <td>
                                <span
                                    class="badge bg-<?= $m->type == 'photo' ? 'info' : 'warning' ?>"><?= ucfirst($m->type) ?></span>
                            </td>
                            <td>
                                <span
                                    class="badge bg-<?= $m->source_type == 'local' ? 'success' : 'primary' ?>"><?= ucfirst($m->source_type) ?></span>
                            </td>
                            <td>
                                <?php if ($m->source_type == 'local'): ?>
                                    <button class="btn btn-sm btn-info"
                                        onclick="previewMedia('<?= $m->type ?>', '<?= base_url($m->file_path) ?>')"
                                        title="Preview File">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-info"
                                        onclick="previewMedia('<?= $m->type ?>', '<?= htmlspecialchars($m->file_path) ?>')"
                                        title="Preview Link">
                                        <i class="fas fa-play"></i>
                                    </button>
                                <?php endif; ?>

                                <a href="<?= base_url('admin/portfolio_media_delete/' . $m->id) ?>"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this media?')" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-center">No media found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-2 text-muted small">
        <i class="fas fa-info-circle me-1"></i> Tip: Drag the <i class="fas fa-grip-vertical"></i> handle to reorder
        items. The app will respect this order.
    </div>
</div>

<!-- Upload Media Modal -->
<div class="modal fade" id="uploadMediaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="<?= base_url('admin/portfolio_media_save') ?>" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Media</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Category *</label>
                            <select name="category_id" class="form-control" required>
                                <option value="">-- Select Category --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat->id ?>"><?= htmlspecialchars($cat->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sub-Category / Label</label>
                            <input type="text" name="sub_category" class="form-control"
                                placeholder="e.g. Sheesa Films (Optional)">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Title (Optional)</label>
                            <input type="text" name="title" class="form-control" placeholder="Enter media title">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Type *</label>
                            <select name="type" id="mediaType" class="form-control" required>
                                <option value="photo">Photo</option>
                                <option value="video">Video</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Source Type *</label>
                            <select name="source_type" id="sourceType" class="form-control" required>
                                <option value="local">Local File Upload</option>
                                <option value="link">Drive / External Link</option>
                            </select>
                        </div>
                    </div>

                    <div id="localFileBlock" class="mb-3">
                        <label class="form-label">Media File *</label>
                        <input type="file" name="media_file" id="mediaFileInput" class="form-control">
                        <small class="text-muted">For local uploads</small>
                    </div>

                    <div id="linkUrlBlock" class="mb-3" style="display:none;">
                        <label class="form-label">Drive / External Link URL *</label>
                        <input type="url" name="link_url" id="linkUrlInput" class="form-control"
                            placeholder="https://drive.google.com/...">
                    </div>

                    <div id="thumbnailBlock" class="mb-3" style="display:none;">
                        <label class="form-label">Custom Video Thumbnail (Optional)</label>
                        <input type="file" name="thumbnail" class="form-control" accept="image/*">
                        <small class="text-muted">Only applicable for videos.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bulk Upload Modal -->
<div class="modal fade" id="bulkUploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="bulkUploadForm">
                <div class="modal-header">
                    <h5 class="modal-title">Bulk Link Upload</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info py-2 small mb-3">
                        <i class="fas fa-info-circle me-1"></i> Paste multiple links (Drive, Bunny, YouTube, etc.)
                        below, <strong>one link per line</strong>.
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Category *</label>
                            <select name="category_id" class="form-control" required>
                                <option value="">-- Select Category --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat->id ?>"><?= htmlspecialchars($cat->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Sub-Category / Label</label>
                            <input type="text" name="sub_category" class="form-control" placeholder="e.g. Sheesa Films">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Media Links (One per line) *</label>
                        <textarea name="links" id="bulkLinksText" class="form-control" rows="8" required
                            placeholder="https://link1.com&#10;https://link2.com&#10;..."></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Media Type *</label>
                        <select name="type" class="form-control" required>
                            <option value="photo">Photos</option>
                            <option value="video">Videos</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="btnBulkSubmit">Import Links</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewMediaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header border-0">
                <h5 class="modal-title">Media Preview</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"
                    onclick="stopPreview()"></button>
            </div>
            <div class="modal-body text-center p-0" id="previewContainer"
                style="min-height: 300px; display: flex; align-items: center; justify-content: center;">
                <!-- Media will be injected here -->
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        function handleFields() {
            var type = $('#mediaType').val();
            var source = $('#sourceType').val();

            if (source === 'local') {
                $('#localFileBlock').show();
                $('#mediaFileInput').prop('required', true);
                $('#linkUrlBlock').hide();
                $('#linkUrlInput').prop('required', false);
            } else {
                $('#localFileBlock').hide();
                $('#mediaFileInput').prop('required', false);
                $('#linkUrlBlock').show();
                $('#linkUrlInput').prop('required', true);
            }

            if (type === 'video') {
                $('#thumbnailBlock').show();
            } else {
                $('#thumbnailBlock').hide();
            }
        }

        $('#mediaType, #sourceType').on('change', handleFields);
        handleFields();

        // Initialize Sortable
        var el = document.getElementById('sortableMedia');
        if (el) {
            Sortable.create(el, {
                handle: '.drag-handle',
                animation: 150
            });
        }

        // Handle Save Order Button
        $('#btnSaveOrder').on('click', function () {
            var order = {};
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Saving...');

            $('#sortableMedia tr').each(function (index) {
                var id = $(this).data('id');
                if (id) {
                    order[id] = index + 1;
                }
            });

            $.ajax({
                url: '<?= site_url("admin/update_media_order") ?>',
                type: 'POST',
                data: { order: order },
                dataType: 'json',
                success: function (response) {
                    btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i> Save Order');
                    if (response.status) {
                        // Success flash will be shown after reload
                        window.location.reload();
                    } else {
                        alert("❌ Failed: " + response.message);
                    }
                },
                error: function (xhr) {
                    btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i> Save Order');
                    alert("❌ Server Error. Please check if routes.php is updated.");
                }
            });
        });

        // Handle Bulk Upload Form
        $('#bulkUploadForm').on('submit', function (e) {
            e.preventDefault();
            var btn = $('#btnBulkSubmit');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Importing...');

            $.ajax({
                url: '<?= site_url("admin/portfolio_media_bulk_save") ?>',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function (response) {
                    btn.prop('disabled', false).text('Import Links');
                    if (response.status) {
                        window.location.reload();
                    } else {
                        alert("❌ Error: " + response.message);
                    }
                },
                error: function () {
                    btn.prop('disabled', false).text('Import Links');
                    alert("❌ Server Error. Please check if the bulk save route is defined.");
                }
            });
        });
    });

    function previewMedia(type, url) {
        var container = $('#previewContainer');
        container.empty();

        if (type === 'photo') {
            container.html('<img src="' + url + '" class="img-fluid" style="max-height: 80vh;">');
        } else if (type === 'video') {
            // Check if it's a youtube link
            if (url.includes('youtube.com') || url.includes('youtu.be')) {
                var videoId = '';
                if (url.includes('youtube.com/watch?v=')) {
                    videoId = url.split('v=')[1].split('&')[0];
                } else if (url.includes('youtu.be/')) {
                    videoId = url.split('youtu.be/')[1].split('?')[0];
                }
                container.html('<iframe width="100%" height="450" src="https://www.youtube.com/embed/' + videoId + '?autoplay=1" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>');
            } else if (url.includes('drive.google.com')) {
                // If drive link, replace view with preview
                var previewUrl = url.replace('/view', '/preview');
                container.html('<iframe src="' + previewUrl + '" width="100%" height="450" allow="autoplay"></iframe>');
            } else {
                // Standard local video or direct mp4 link
                container.html('<video width="100%" height="450" controls autoplay><source src="' + url + '" type="video/mp4">Your browser does not support the video tag.</video>');
            }
        }

        var modal = new bootstrap.Modal(document.getElementById('previewMediaModal'));
        modal.show();
    }

    function stopPreview() {
        $('#previewContainer').empty();
    }

    // Stop video when modal is hidden
    document.getElementById('previewMediaModal').addEventListener('hidden.bs.modal', function () {
        stopPreview();
    });
</script>