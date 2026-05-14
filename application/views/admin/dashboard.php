<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold">Welcome back, <?= $this->session->userdata('user_name') ?>! 👋</h4>
        <p class="text-muted mb-0">Here's what's happening in your library today.</p>
    </div>
    <div class="text-muted small">
        <i class="bi bi-calendar3 me-1"></i>
        <?= date('l, F j, Y') ?>
    </div>
</div>

<!-- ── Stat Cards ── -->
<div class="row g-4 mb-4">

    <div class="col-xl-3 col-md-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #667eea, #764ba2);">
            <div class="stat-icon"><i class="bi bi-book"></i></div>
            <div>
                <div class="stat-number"><?= $total_books ?></div>
                <div class="stat-label">Total Books</div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
            <div class="stat-icon"><i class="bi bi-people"></i></div>
            <div>
                <div class="stat-number"><?= $total_users ?></div>
                <div class="stat-label">Registered Users</div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
            <div class="stat-icon"><i class="bi bi-arrow-right-circle"></i></div>
            <div>
                <div class="stat-number"><?= $total_issued ?></div>
                <div class="stat-label">Books Issued</div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #43e97b, #38f9d7);">
            <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
            <div>
                <div class="stat-number"><?= $total_available ?></div>
                <div class="stat-label">Available Books</div>
            </div>
        </div>
    </div>

</div>

<!-- ── Quick Links ── -->
<div class="row g-4">
    <div class="col-12">
        <div class="card table-card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-lightning-charge text-warning"></i>
                Quick Actions
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-3 col-6">
                        <a href="<?= base_url('admin/categories/add') ?>"
                           class="btn btn-outline-primary w-100 py-3 d-flex flex-column align-items-center gap-2">
                            <i class="bi bi-plus-circle fs-4"></i>
                            <span class="small fw-semibold">Add Category</span>
                        </a>
                    </div>
                    <div class="col-md-3 col-6">
                        <a href="<?= base_url('admin/books/add') ?>"
                           class="btn btn-outline-success w-100 py-3 d-flex flex-column align-items-center gap-2">
                            <i class="bi bi-book-half fs-4"></i>
                            <span class="small fw-semibold">Add Book</span>
                        </a>
                    </div>
                    <div class="col-md-3 col-6">
                        <a href="<?= base_url('admin/issue_book') ?>"
                           class="btn btn-outline-info w-100 py-3 d-flex flex-column align-items-center gap-2">
                            <i class="bi bi-arrow-right-circle fs-4"></i>
                            <span class="small fw-semibold">Issue Book</span>
                        </a>
                    </div>
                    <div class="col-md-3 col-6">
                        <a href="<?= base_url('admin/issued_books') ?>"
                           class="btn btn-outline-warning w-100 py-3 d-flex flex-column align-items-center gap-2">
                            <i class="bi bi-list-check fs-4"></i>
                            <span class="small fw-semibold">Issued Books</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Recent Issued Books -->
<?php if (!empty($recent_issued)): ?>
<div class="row g-4 mt-1">
    <div class="col-12">
        <div class="card table-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2 text-primary"></i>Recent Activity</span>
                <a href="<?= base_url('admin/issued_books') ?>" class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>User</th>
                                <th>Book</th>
                                <th>Issue Date</th>
                                <th>Due Date</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_issued as $r): ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($r->user_name) ?></td>
                                <td class="text-muted"><?= htmlspecialchars($r->book_title) ?></td>
                                <td class="small"><?= date('M j, Y', strtotime($r->issue_date)) ?></td>
                                <td class="small"><?= date('M j, Y', strtotime($r->due_date)) ?></td>
                                <td class="text-center">
                                    <?php if ($r->status === 'issued'): ?>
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
            </div>
        </div>
    </div>
</div>
<?php endif; ?>