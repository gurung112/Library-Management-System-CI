<!-- Welcome -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold">
            Welcome, <?= $this->session->userdata('user_name') ?>! 👋
        </h4>
        <p class="text-muted mb-0">Here are your library activities.</p>
    </div>
    <div class="text-muted small">
        <i class="bi bi-calendar3 me-1"></i>
        <?= date('l, F j, Y') ?>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card"
             style="background: linear-gradient(135deg, #0f4c75, #1b6ca8);">
            <div class="stat-icon"><i class="bi bi-bookmark-check"></i></div>
            <div>
                <div class="stat-number"><?= $borrowed_count ?></div>
                <div class="stat-label">Books Currently Borrowed</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card"
             style="background: linear-gradient(135deg, #11998e, #38ef7d);">
            <div class="stat-icon"><i class="bi bi-book"></i></div>
            <div>
                <div class="stat-number"><?= count($recent_books) ?></div>
                <div class="stat-label">Total Borrow History</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card"
             style="background: linear-gradient(135deg, #f093fb, #f5576c);">
            <div class="stat-icon"><i class="bi bi-search"></i></div>
            <div>
                <div class="stat-number">
                    <a href="<?= base_url('user/browse_books') ?>"
                       class="text-white text-decoration-none"
                       style="font-size:1rem;">Browse →</a>
                </div>
                <div class="stat-label">Find More Books</div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Borrowed Books -->
<div class="card table-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>
            <i class="bi bi-clock-history me-2 text-primary"></i>
            Recent Borrowed Books
        </span>
        <a href="<?= base_url('user/my_books') ?>"
           class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($recent_books)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-book fs-1 d-block mb-3"></i>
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
                        <th>Book</th>
                        <th>Category</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Show only the 5 most recent on dashboard
                    $recent = array_slice($recent_books, 0, 5);
                    foreach ($recent as $book):
                        $is_overdue = ($book->status === 'issued' &&
                                       strtotime($book->due_date) < strtotime('today'));
                    ?>
                    <tr>
                        <td>
                            <div class="fw-semibold">
                                <?= htmlspecialchars($book->book_title) ?>
                            </div>
                            <div class="text-muted small">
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
                                <span class="badge bg-danger ms-1">Overdue</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($book->status === 'issued'): ?>
                                <span class="badge bg-warning text-dark">Issued</span>
                            <?php else: ?>
                                <span class="badge bg-success">Returned</span>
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