<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Edit Book</h4>
        <p class="text-muted mb-0">Update book details</p>
    </div>
    <a href="<?= base_url('admin/books') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Books
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card table-card">
            <div class="card-header">
                <i class="bi bi-pencil me-2 text-warning"></i>
                Editing: <?= htmlspecialchars($book->title) ?>
            </div>
            <div class="card-body p-4">

                <?= form_open('admin/books/edit/' . $book->id) ?>

                <div class="row g-3">

                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Book Title <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="title"
                               class="form-control <?= form_error('title') ? 'is-invalid' : '' ?>"
                               value="<?= form_error('title') ? set_value('title') : htmlspecialchars($book->title) ?>">
                        <?php if (form_error('title')): ?>
                            <div class="invalid-feedback"><?= form_error('title') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Author <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="author"
                               class="form-control <?= form_error('author') ? 'is-invalid' : '' ?>"
                               value="<?= form_error('author') ? set_value('author') : htmlspecialchars($book->author) ?>">
                        <?php if (form_error('author')): ?>
                            <div class="invalid-feedback"><?= form_error('author') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Category <span class="text-danger">*</span>
                        </label>
                        <select name="category_id"
                                class="form-select <?= form_error('category_id') ? 'is-invalid' : '' ?>">
                            <option value="">-- Select Category --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat->id ?>"
                                    <?php
                                        $selected_val = form_error('category_id')
                                            ? set_value('category_id')
                                            : $book->category_id;
                                        echo ($selected_val == $cat->id) ? 'selected' : '';
                                    ?>>
                                    <?= htmlspecialchars($cat->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (form_error('category_id')): ?>
                            <div class="invalid-feedback"><?= form_error('category_id') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">ISBN</label>
                        <input type="text"
                               name="isbn"
                               class="form-control"
                               value="<?= form_error('isbn') ? set_value('isbn') : htmlspecialchars($book->isbn) ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Total Quantity <span class="text-danger">*</span>
                        </label>
                        <input type="number"
                               name="quantity"
                               class="form-control <?= form_error('quantity') ? 'is-invalid' : '' ?>"
                               value="<?= form_error('quantity') ? set_value('quantity') : $book->quantity ?>"
                               min="1">
                        <?php if (form_error('quantity')): ?>
                            <div class="invalid-feedback"><?= form_error('quantity') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Info box showing current availability -->
                    <div class="col-12">
                        <div class="alert alert-info d-flex gap-3 align-items-center mb-0">
                            <i class="bi bi-info-circle-fill fs-5"></i>
                            <div>
                                <strong>Current Status:</strong>
                                <?= $book->available_quantity ?> of <?= $book->quantity ?> copies available
                                (<?= $book->quantity - $book->available_quantity ?> currently issued).
                                Available quantity will be recalculated automatically.
                            </div>
                        </div>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning px-4">
                        <i class="bi bi-check-circle me-2"></i>Update Book
                    </button>
                    <a href="<?= base_url('admin/books') ?>" class="btn btn-light px-4">
                        Cancel
                    </a>
                </div>

                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>