<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">My Book Requests</h4>
        <p class="text-muted mb-0">Track the status of your book requests</p>
    </div>
    <a href="<?= base_url('user/browse_books') ?>" class="btn btn-primary">
        <i class="bi bi-search me-2"></i>Browse More Books
    </a>
</div>

<!-- Status Guide -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="d-flex align-items-center gap-3 p-3 rounded-3"
             style="background:#fff8e1; border: 1px solid #ffe082;">
            <i class="bi bi-clock text-warning fs-4"></i>
            <div>
                <div class="fw-semibold small">Pending</div>
                <div class="text-muted" style="font-size:0.78rem;">
                    Waiting for admin approval
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="d-flex align-items-center gap-3 p-3 rounded-3"
             style="background:#e8f5e9; border: 1px solid #a5d6a7;">
            <i class="bi bi-check-circle text-success fs-4"></i>
            <div>
                <div class="fw-semibold small">Approved</div>
                <div class="text-muted" style="font-size:0.78rem;">
                    Book has been issued to you
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="d-flex align-items-center gap-3 p-3 rounded-3"
             style="background:#ffebee; border: 1px solid #ef9a9a;">
            <i class="bi bi-x-circle text-danger fs-4"></i>
            <div>
                <div class="fw-semibold small">Rejected</div>
                <div class="text-muted" style="font-size:0.78rem;">
                    Request was not approved
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card table-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>
            <i class="bi bi-bookmark-plus me-2 text-primary"></i>All My Requests
        </span>
        <span class="badge bg-primary"><?= count($requests) ?> total</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($requests)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-bookmark fs-1 d-block mb-3"></i>
                You haven't made any book requests yet.
                <br>
                <a href="<?= base_url('user/browse_books') ?>"
                   class="btn btn-primary mt-3">
                    <i class="bi bi-search me-2"></i>Browse Books
                </a>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Book</th>
                        <th>Category</th>
                        <th>Request Date</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $i => $req): ?>
                    <tr>
                        <td class="text-muted small"><?= $i + 1 ?></td>

                        <td>
                            <div class="fw-semibold">
                                <?= htmlspecialchars($req->book_title) ?>
                            </div>
                            <div class="text-muted small">
                                <i class="bi bi-person me-1"></i>
                                <?= htmlspecialchars($req->book_author) ?>
                            </div>
                        </td>

                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1">
                                <?= htmlspecialchars($req->category_name ?? '—') ?>
                            </span>
                        </td>

                        <td class="small text-muted">
                            <?= date('M j, Y', strtotime($req->request_date)) ?>
                        </td>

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

                        <td class="text-center">
                            <?php if ($req->status === 'pending'): ?>
                                <button class="btn btn-sm btn-outline-danger"
                                        onclick="confirmCancel(
                                            '<?= base_url('user/cancel_request/' . $req->id) ?>',
                                            '<?= htmlspecialchars(addslashes($req->book_title)) ?>'
                                        )">
                                    <i class="bi bi-x me-1"></i>Cancel
                                </button>
                            <?php elseif ($req->status === 'approved'): ?>
                                <a href="<?= base_url('user/my_books') ?>"
                                   class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-bookmark-check me-1"></i>View Book
                                </a>
                            <?php else: ?>
                                <a href="<?= base_url('user/browse_books') ?>"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-search me-1"></i>Browse Again
                                </a>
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

<!-- Cancel Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-danger">
                    <i class="bi bi-x-circle me-2"></i>Cancel Request
                </h5>
            </div>
            <div class="modal-body">
                <p class="mb-0">
                    Cancel your request for <strong id="cancelBook"></strong>?
                </p>
                <p class="text-muted small mt-2 mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    You can request this book again anytime.
                </p>
            </div>
            <div class="modal-footer border-0">
                <button class="btn btn-light" data-bs-dismiss="modal">Keep Request</button>
                <a href="#" id="cancelBtn" class="btn btn-danger">
                    <i class="bi bi-x me-1"></i>Yes, Cancel It
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function confirmCancel(url, bookTitle) {
    document.getElementById('cancelBook').textContent = bookTitle;
    document.getElementById('cancelBtn').href = url;
    new bootstrap.Modal(document.getElementById('cancelModal')).show();
}
</script>