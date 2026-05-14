<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Categories</h4>
        <p class="text-muted mb-0">Manage book categories</p>
    </div>
    <a href="<?= base_url('admin/categories/add') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Add Category
    </a>
</div>

<!-- Table Card -->
<div class="card table-card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-tags me-2 text-primary"></i>All Categories</span>
        <span class="badge bg-primary"><?= count($categories) ?> total</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($categories)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                No categories found. <a href="<?= base_url('admin/categories/add') ?>">Add one now</a>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="60">#</th>
                        <th>Category Name</th>
                        <th>Created At</th>
                        <th width="160" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $i => $cat): ?>
                    <tr>
                        <td class="text-muted small"><?= $i + 1 ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:34px; height:34px; border-radius:8px;
                                            background:#e8f0fe; display:flex;
                                            align-items:center; justify-content:center;">
                                    <i class="bi bi-tag text-primary"></i>
                                </div>
                                <span class="fw-semibold"><?= htmlspecialchars($cat->name) ?></span>
                            </div>
                        </td>
                        <td class="text-muted small">
                            <?= date('M j, Y', strtotime($cat->created_at)) ?>
                        </td>
                        <td class="text-center">
                            <a href="<?= base_url('admin/categories/edit/' . $cat->id) ?>"
                               class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <button type="button"
                                    class="btn btn-sm btn-outline-danger"
                                    onclick="confirmDelete('<?= base_url('admin/categories/delete/' . $cat->id) ?>', '<?= htmlspecialchars($cat->name) ?>')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>Confirm Delete
                </h5>
            </div>
            <div class="modal-body">
                <p class="mb-0">Are you sure you want to delete <strong id="deleteName"></strong>?</p>
                <p class="text-muted small mt-2 mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    This will also delete all books in this category.
                </p>
            </div>
            <div class="modal-footer border-0">
                <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <a href="#" id="deleteBtn" class="btn btn-danger">
                    <i class="bi bi-trash me-1"></i>Yes, Delete
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(url, name) {
    document.getElementById('deleteName').textContent = name;
    document.getElementById('deleteBtn').href = url;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>