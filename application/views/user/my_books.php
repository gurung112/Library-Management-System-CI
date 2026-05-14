<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">My Borrowed Books</h4>
        <p class="text-muted mb-0">Your complete borrowing history</p>
    </div>
    <a href="<?= base_url('user/browse_books') ?>" class="btn btn-primary">
        <i class="bi bi-search me-2"></i>Browse More Books
    </a>
</div>

<div class="card table-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>
            <i class="bi bi-bookmark-check me-2 text-primary"></i>Borrow History
        </span>
        <span class="badge bg-primary"><?= count($issued_books) ?> records</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($issued_books)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-journal-x fs-1 d-block mb-3"></i>
                You haven't borrowed any books yet.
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
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($issued_books as $i => $book):
                        $is_overdue = ($book->status === 'issued' &&
                                       strtotime($book->due_date) < strtotime('today'));
                    ?>
                    <tr class="<?= $is_overdue ? 'table-warning' : '' ?>">
                        <td class="text-muted small"><?= $i + 1 ?></td>
                        <td>
                            <div class="fw-semibold">
                                <?= htmlspecialchars($book->book_title) ?>
                            </div>
                            <div class="text-muted small">
                                <i class="bi bi-person me-1"></i>
                                <?= htmlspecialchars($book->book_author) ?>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1">
                                <?= htmlspecialchars($book->category_name ?? '—') ?>
                            </span>
                        </td>
                        <td class="small">
                            <?= date('M j, Y', strtotime($book->issue_date)) ?>
                        </td>
                        <td class="small">
                            <?= date('M j, Y', strtotime($book->due_date)) ?>
                            <?php if ($is_overdue): ?>
                                <br>
                                <span class="badge bg-danger">Overdue!</span>
                            <?php endif; ?>
                        </td>
                        <td class="small text-muted">
                            <?= $book->return_date
                                ? date('M j, Y', strtotime($book->return_date))
                                : '—' ?>
                        </td>
                        <td class="text-center">
                            <?php if ($book->status === 'issued'): ?>
                                <?php if ($is_overdue): ?>
                                    <span class="badge bg-danger px-3 py-2">Overdue</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark px-3 py-2">Issued</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="badge bg-success px-3 py-2">Returned</span>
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