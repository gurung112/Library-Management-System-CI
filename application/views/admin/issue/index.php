<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Issue Book</h4>
        <p class="text-muted mb-0">Assign a book to a user</p>
    </div>
    <a href="<?= base_url('admin/issued_books') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-list-check me-2"></i>View Issued Books
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card table-card">
            <div class="card-header">
                <i class="bi bi-arrow-right-circle me-2 text-primary"></i>Issue Book Form
            </div>
            <div class="card-body p-4">

                <?= form_open('admin/issue_book') ?>

                <div class="row g-3">

                    <!-- Select User -->
                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Select User <span class="text-danger">*</span>
                        </label>
                        <select name="user_id"
                                class="form-select form-select-lg <?= form_error('user_id') ? 'is-invalid' : '' ?>">
                            <option value="">-- Choose a user --</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?= $user->id ?>"
                                    <?= set_value('user_id') == $user->id ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($user->name) ?>
                                    (<?= htmlspecialchars($user->email) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (form_error('user_id')): ?>
                            <div class="invalid-feedback"><?= form_error('user_id') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Select Book -->
                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Select Book <span class="text-danger">*</span>
                        </label>
                        <select name="book_id"
                                class="form-select form-select-lg <?= form_error('book_id') ? 'is-invalid' : '' ?>">
                            <option value="">-- Choose a book --</option>
                            <?php foreach ($books as $book): ?>
                                <option value="<?= $book->id ?>"
                                    <?= set_value('book_id') == $book->id ? 'selected' : '' ?>
                                    <?= $book->available_quantity < 1 ? 'disabled' : '' ?>>
                                    <?= htmlspecialchars($book->title) ?>
                                    by <?= htmlspecialchars($book->author) ?>
                                    — <?php if ($book->available_quantity > 0): ?>
                                        (<?= $book->available_quantity ?> available)
                                      <?php else: ?>
                                        (NOT AVAILABLE)
                                      <?php endif; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (form_error('book_id')): ?>
                            <div class="invalid-feedback"><?= form_error('book_id') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Issue Date -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Issue Date <span class="text-danger">*</span>
                        </label>
                        <input type="date"
                               name="issue_date"
                               class="form-control form-control-lg <?= form_error('issue_date') ? 'is-invalid' : '' ?>"
                               value="<?= set_value('issue_date', date('Y-m-d')) ?>">
                        <?php if (form_error('issue_date')): ?>
                            <div class="invalid-feedback"><?= form_error('issue_date') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Due Date -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Due Date <span class="text-danger">*</span>
                        </label>
                        <input type="date"
                               name="due_date"
                               class="form-control form-control-lg <?= form_error('due_date') ? 'is-invalid' : '' ?>"
                               value="<?= set_value('due_date', date('Y-m-d', strtotime('+14 days'))) ?>">
                        <?php if (form_error('due_date')): ?>
                            <div class="invalid-feedback"><?= form_error('due_date') ?></div>
                        <?php endif; ?>
                        <div class="form-text">Default: 14 days from today</div>
                    </div>

                    <!-- Info Box -->
                    <div class="col-12">
                        <div class="alert alert-info d-flex gap-2 align-items-start mb-0">
                            <i class="bi bi-info-circle-fill mt-1"></i>
                            <div class="small">
                                Books marked as <strong>NOT AVAILABLE</strong> are greyed out
                                and cannot be selected. A user cannot borrow the same book twice
                                until they return it.
                            </div>
                        </div>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle me-2"></i>Issue Book
                    </button>
                    <a href="<?= base_url('admin/issued_books') ?>" class="btn btn-light px-4">
                        Cancel
                    </a>
                </div>

                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>