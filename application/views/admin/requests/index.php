<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Book Requests</h4>
        <p class="text-muted mb-0">Approve or reject user book requests</p>
    </div>
    <?php
        $pending_count = 0;
        foreach ($requests as $r) {
            if ($r->status === 'pending') $pending_count++;
        }
    ?>
    <?php if ($pending_count > 0): ?>
        <span class="badge bg-danger fs-6 px-3 py-2">
            <i class="bi bi-clock me-1"></i>
            <?= $pending_count ?> Pending
        </span>
    <?php endif; ?>
</div>

<div class="card table-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>
            <i class="bi bi-bookmark-plus me-2 text-primary"></i>All Requests
        </span>
        <span class="badge bg-primary"><?= count($requests) ?> total</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($requests)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                No book requests yet.
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Book</th>
                        <th>Availability</th>
                        <th>Request Date</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $i => $req): ?>
                    <tr class="<?= $req->status === 'pending' ? 'table-warning bg-opacity-50' : '' ?>">
                        <td class="text-muted small"><?= $i + 1 ?></td>

                        <!-- User -->
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:34px; height:34px; border-radius:50%;
                                            background:#e8f0fe; display:flex;
                                            align-items:center; justify-content:center;
                                            font-weight:700; color:#4e9af1;">
                                    <?= strtoupper(substr($req->user_name, 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="fw-semibold">
                                        <?= htmlspecialchars($req->user_name) ?>
                                    </div>
                                    <div class="text-muted small">
                                        <?= htmlspecialchars($req->user_email) ?>
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Book -->
                        <td>
                            <div class="fw-semibold">
                                <?= htmlspecialchars($req->book_title) ?>
                            </div>
                            <div class="text-muted small">
                                <i class="bi bi-person me-1"></i>
                                <?= htmlspecialchars($req->book_author) ?>
                            </div>
                        </td>

                        <!-- Availability -->
                        <td>
                            <?php if ($req->available_quantity > 0): ?>
                                <span class="badge bg-success px-2 py-1">
                                    <?= $req->available_quantity ?> Available
                                </span>
                            <?php else: ?>
                                <span class="badge bg-danger px-2 py-1">
                                    Not Available
                                </span>
                            <?php endif; ?>
                        </td>

                        <!-- Date -->
                        <td class="small text-muted">
                            <?= date('M j, Y', strtotime($req->request_date)) ?>
                        </td>

                        <!-- Status -->
                        <td class="text-center">
                            <?php if ($req->status === 'pending'): ?>
                                <span class="badge bg-warning text-dark px-3 py-2">
                                    <i class="bi bi-clock me-1"></i>Pending
                                </span>
                            <?php elseif ($req->status === 'approved'): ?>
                                <span class="badge bg-success px-3 py-2">
                                    <i class="bi bi-check-circle me-1"></i>Approved
                                </span>
                            <?php else: ?>
                                <span class="badge bg-danger px-3 py-2">
                                    <i class="bi bi-x-circle me-1"></i>Rejected
                                </span>
                            <?php endif; ?>
                        </td>

                        <!-- Actions -->
                        <td class="text-center">
                            <?php if ($req->status === 'pending'): ?>
                                <button class="btn btn-sm btn-success me-1"
                                        onclick="confirmApprove(
                                            '<?= base_url('admin/approve_request/' . $req->id) ?>',
                                            '<?= htmlspecialchars($req->book_title) ?>',
                                            '<?= htmlspecialchars($req->user_name) ?>'
                                        )">
                                    <i class="bi bi-check-circle me-1"></i>Approve
                                </button>
                                <button class="btn btn-sm btn-danger"
                                        onclick="confirmReject(
                                            '<?= base_url('admin/reject_request/' . $req->id) ?>',
                                            '<?= htmlspecialchars($req->book_title) ?>',
                                            '<?= htmlspecialchars($req->user_name) ?>'
                                        )">
                                    <i class="bi bi-x-circle me-1"></i>Reject
                                </button>
                            <?php else: ?>
                                <span class="text-muted small">Processed</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-success">
                    <i class="bi bi-check-circle me-2"></i>Confirm Approval
                </h5>
            </div>
            <div class="modal-body">
                <p class="mb-1">
                    Approve request for <strong id="approveBook"></strong>?
                </p>
                <p class="text-muted small mb-0">
                    User: <strong id="approveUser"></strong>
                </p>
                <div class="alert alert-info mt-3 mb-0 small">
                    <i class="bi bi-info-circle me-1"></i>
                    This will automatically issue the book to the user
                    with a 14-day due date from today.
                </div>
            </div>
            <div class="modal-footer border-0">
                <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <a href="#" id="approveBtn" class="btn btn-success">
                    <i class="bi bi-check-circle me-1"></i>Yes, Approve
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-danger">
                    <i class="bi bi-x-circle me-2"></i>Confirm Rejection
                </h5>
            </div>
            <div class="modal-body">
                <p class="mb-1">
                    Reject request for <strong id="rejectBook"></strong>?
                </p>
                <p class="text-muted small mb-0">
                    User: <strong id="rejectUser"></strong>
                </p>
                <p class="text-muted small mt-2 mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    The user will see their request marked as rejected.
                </p>
            </div>
            <div class="modal-footer border-0">
                <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <a href="#" id="rejectBtn" class="btn btn-danger">
                    <i class="bi bi-x-circle me-1"></i>Yes, Reject
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function confirmApprove(url, book, user) {
    document.getElementById('approveBook').textContent = book;
    document.getElementById('approveUser').textContent = user;
    document.getElementById('approveBtn').href = url;
    new bootstrap.Modal(document.getElementById('approveModal')).show();
}

function confirmReject(url, book, user) {
    document.getElementById('rejectBook').textContent = book;
    document.getElementById('rejectUser').textContent = user;
    document.getElementById('rejectBtn').href = url;
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}
</script>