<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Add Book</h4>
        <p class="text-muted mb-0">Add a new book to the library</p>
    </div>
    <a href="<?= base_url('admin/books') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Books
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card table-card">
            <div class="card-header">
                <i class="bi bi-book-half me-2 text-primary"></i>Book Information
            </div>
            <div class="card-body p-4">

                <?= form_open('admin/books/add') ?>

                <div class="row g-3">

                    <!-- Title -->
                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Book Title <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="title"
                               class="form-control <?= form_error('title') ? 'is-invalid' : '' ?>"
                               placeholder="Enter book title"
                               value="<?= set_value('title') ?>"
                               autofocus>
                        <?php if (form_error('title')): ?>
                            <div class="invalid-feedback"><?= form_error('title') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Author -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Author <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="author"
                               class="form-control <?= form_error('author') ? 'is-invalid' : '' ?>"
                               placeholder="Author name"
                               value="<?= set_value('author') ?>">
                        <?php if (form_error('author')): ?>
                            <div class="invalid-feedback"><?= form_error('author') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Category -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Category <span class="text-danger">*</span>
                        </label>
                        <select name="category_id"
                                class="form-select <?= form_error('category_id') ? 'is-invalid' : '' ?>">
                            <option value="">-- Select Category --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat->id ?>"
                                    <?= set_value('category_id') == $cat->id ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (form_error('category_id')): ?>
                            <div class="invalid-feedback"><?= form_error('category_id') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- ISBN -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">ISBN</label>
                        <input type="text"
                               name="isbn"
                               class="form-control"
                               placeholder="e.g. 978-3-16-148410-0"
                               value="<?= set_value('isbn') ?>">
                        <div class="form-text">Optional — leave blank if unknown</div>
                    </div>

                    <!-- Quantity -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Quantity <span class="text-danger">*</span>
                        </label>
                        <input type="number"
                               name="quantity"
                               class="form-control <?= form_error('quantity') ? 'is-invalid' : '' ?>"
                               placeholder="Number of copies"
                               value="<?= set_value('quantity', 1) ?>"
                               min="1">
                        <?php if (form_error('quantity')): ?>
                            <div class="invalid-feedback"><?= form_error('quantity') ?></div>
                        <?php endif; ?>
                        <div class="form-text">How many physical copies does the library own?</div>
                    </div>

                </div><!-- end row -->

                <hr class="my-4">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle me-2"></i>Save Book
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