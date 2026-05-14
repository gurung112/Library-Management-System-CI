<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Issued Books</h4>
        <p class="text-muted mb-0">Track all borrowing and returns</p>
    </div>
    <a href="<?= base_url('admin/issue_book') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Issue New Book
    </a>
</div>

<div class="card table-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-list-check me-2 text-primary"></i>All Issue Records</span>
        <span class="badge bg-primary"><?= count($issued_books) ?> records</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($issued_books)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-journal-x fs-1 d-block mb-3"></i>
                No books have been issued yet.
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Book</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($issued_books as $i => $record): ?>
                    <?php
                        // Check if book is overdue
                        $is_overdue = ($record->status === 'issued' &&
                                       strtotime($record->due_date) < strtotime('today'));
                    ?>
                    <tr class="<?= $is_overdue ? 'table-warning' : '' ?>">
                        <td class="text-muted small"><?= $i + 1 ?></td>
                        <td>
                            <div class="fw-semibold"><?= htmlspecialchars($record->user_name) ?></div>
                            <div class="text-muted small"><?= htmlspecialchars($record->user_email) ?></div>
                        </td>
                        <td>
                            <div class="fw-semibold"><?= htmlspecialchars($record->book_title) ?></div>
                            <div class="text-muted small"><?= htmlspecialchars($record->book_author) ?></div>
                        </td>
                        <td class="small"><?= date('M j, Y', strtotime($record->issue_date)) ?></td>
                        <td class="small">
                            <?= date('M j, Y', strtotime($record->due_date)) ?>
                            <?php if ($is_overdue): ?>
                                <span class="badge bg-danger ms-1">Overdue</span>
                            <?php endif; ?>
                        </td>
                        <td class="small text-muted">
                            <?= $record->return_date
                                ? date('M j, Y', strtotime($record->return_date))
                                : '—' ?>
                        </td>
                        <td class="text-center">
                            <?php if ($record->status === 'issued'): ?>
                                <span class="badge bg-warning text-dark px-3 py-2">Issued</span>
                            <?php else: ?>
                                <span class="badge bg-success px-3 py-2">Returned</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($record->status === 'issued'): ?>
                                <button class="btn btn-sm btn-success"
                                        onclick="confirmReturn(
                                            '<?= base_url('admin/return_book/' . $record->id) ?>',
                                            '<?= htmlspecialchars($record->book_title) ?>',
                                            '<?= htmlspecialchars($record->user_name) ?>'
                                        )">
                                    <i class="bi bi-arrow-return-left me-1"></i>Return
                                </button>
                            <?php else: ?>
                                <span class="text-muted small">—</span>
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

<!-- Return Confirmation Modal -->
<div class="modal fade" id="returnModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-success">
                    <i class="bi bi-arrow-return-left me-2"></i>Confirm Return
                </h5>
            </div>
            <div class="modal-body">
                <p class="mb-1">Mark <strong id="returnBook"></strong> as returned?</p>
                <p class="text-muted small mb-0">Returned by: <strong id="returnUser"></strong></p>
                <p class="text-muted small mt-2 mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    Today's date will be set as the return date and
                    the book's availability will increase by 1.
                </p>
            </div>
            <div class="modal-footer border-0">
                <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <a href="#" id="returnBtn" class="btn btn-success">
                    <i class="bi bi-check-circle me-1"></i>Yes, Mark Returned
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function confirmReturn(url, bookTitle, userName) {
    document.getElementById('returnBook').textContent = bookTitle;
    document.getElementById('returnUser').textContent = userName;
    document.getElementById('returnBtn').href = url;
    new bootstrap.Modal(document.getElementById('returnModal')).show();
}
</script>