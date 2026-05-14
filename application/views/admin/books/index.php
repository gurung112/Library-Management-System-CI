<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Books</h4>
        <p class="text-muted mb-0">Manage your library collection</p>
    </div>
    <a href="<?= base_url('admin/books/add') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Add Book
    </a>
</div>

<!-- Search & Filter -->
<div class="card table-card mb-4">
    <div class="card-body p-3">
        <?= form_open('admin/books', ['method' => 'get', 'class' => 'row g-2 align-items-end']) ?>

            <div class="col-md-5">
                <label class="form-label small fw-semibold mb-1">Search</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text"
                           name="keyword"
                           class="form-control"
                           placeholder="Search by title, author, ISBN..."
                           value="<?= htmlspecialchars($keyword ?? '') ?>">
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Filter by Category</label>
                <select name="category_id" class="form-select">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat->id ?>"
                            <?= ($selected_category == $cat->id) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">
                    <i class="bi bi-search me-1"></i>Search
                </button>
                <a href="<?= base_url('admin/books') ?>" class="btn btn-light flex-fill">
                    Clear
                </a>
            </div>

        <?= form_close() ?>
    </div>
</div>

<!-- Books Table -->
<div class="card table-card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-book me-2 text-primary"></i>All Books</span>
        <span class="badge bg-primary"><?= count($books) ?> found</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($books)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-book fs-1 d-block mb-3"></i>
                No books found.
                <a href="<?= base_url('admin/books/add') ?>">Add your first book</a>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Book Details</th>
                        <th>Category</th>
                        <th>ISBN</th>
                        <th class="text-center">Total</th>
                        <th class="text-center">Available</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $i => $book): ?>
                    <tr>
                        <td class="text-muted small"><?= $i + 1 ?></td>
                        <td>
                            <div class="fw-semibold"><?= htmlspecialchars($book->title) ?></div>
                            <div class="text-muted small">
                                <i class="bi bi-person me-1"></i><?= htmlspecialchars($book->author) ?>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                <?= htmlspecialchars($book->category_name ?? 'Uncategorized') ?>
                            </span>
                        </td>
                        <td class="text-muted small">
                            <?= $book->isbn ? htmlspecialchars($book->isbn) : '—' ?>
                        </td>
                        <td class="text-center fw-semibold"><?= $book->quantity ?></td>
                        <td class="text-center">
                            <?php if ($book->available_quantity > 0): ?>
                                <span class="badge bg-success px-3 py-2">
                                    <?= $book->available_quantity ?> Available
                                </span>
                            <?php else: ?>
                                <span class="badge bg-danger px-3 py-2">
                                    Not Available
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="<?= base_url('admin/books/edit/' . $book->id) ?>"
                               class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <button class="btn btn-sm btn-outline-danger"
                                    onclick="confirmDelete(
                                        '<?= base_url('admin/books/delete/' . $book->id) ?>',
                                        '<?= htmlspecialchars($book->title) ?>'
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
                <p class="mb-0">Are you sure you want to delete <strong id="deleteName"></strong>?</p>
                <p class="text-muted small mt-2 mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    All issue records for this book will also be deleted.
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