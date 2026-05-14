<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Users</h4>
        <p class="text-muted mb-0">Manage registered users</p>
    </div>
    <span class="badge bg-primary fs-6 px-3 py-2">
        <?= count($users) ?> Users
    </span>
</div>

<div class="card table-card">
    <div class="card-header">
        <i class="bi bi-people me-2 text-primary"></i>All Registered Users
    </div>
    <div class="card-body p-0">
        <?php if (empty($users)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-people fs-1 d-block mb-3"></i>
                No users registered yet.
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Email</th>
                        <th>Joined</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $i => $user): ?>
                    <tr>
                        <td class="text-muted small"><?= $i + 1 ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:38px; height:38px; border-radius:50%;
                                            background:#e8f0fe; display:flex;
                                            align-items:center; justify-content:center;
                                            font-weight:700; color:#4e9af1; font-size:1rem;">
                                    <?= strtoupper(substr($user->name, 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="fw-semibold"><?= htmlspecialchars($user->name) ?></div>
                                    <div class="badge bg-secondary bg-opacity-10 text-secondary small">User</div>
                                </div>
                            </div>
                        </td>
                        <td class="text-muted"><?= htmlspecialchars($user->email) ?></td>
                        <td class="text-muted small">
                            <?= date('M j, Y', strtotime($user->created_at)) ?>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-danger"
                                    onclick="confirmDelete(
                                        '<?= base_url('admin/users/delete/' . $user->id) ?>',
                                        '<?= htmlspecialchars($user->name) ?>'
                                    )">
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

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>Confirm Delete
                </h5>
            </div>
            <div class="modal-body">
                <p class="mb-0">Delete user <strong id="deleteName"></strong>?</p>
                <p class="text-muted small mt-2 mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    All their borrow records will also be deleted.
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