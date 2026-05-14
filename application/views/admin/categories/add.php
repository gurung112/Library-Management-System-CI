<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Add Category</h4>
        <p class="text-muted mb-0">Create a new book category</p>
    </div>
    <a href="<?= base_url('admin/categories') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Categories
    </a>
</div>

<!-- Form Card -->
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card table-card">
            <div class="card-header">
                <i class="bi bi-plus-circle me-2 text-primary"></i>New Category
            </div>
            <div class="card-body p-4">

                <?= form_open('admin/categories/add') ?>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Category Name <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               class="form-control form-control-lg <?= form_error('name') ? 'is-invalid' : '' ?>"
                               placeholder="e.g. Science Fiction, History, Technology..."
                               value="<?= set_value('name') ?>"
                               autofocus>
                        <?php if (form_error('name')): ?>
                            <div class="invalid-feedback"><?= form_error('name') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-circle me-2"></i>Save Category
                        </button>
                        <a href="<?= base_url('admin/categories') ?>" class="btn btn-light px-4">
                            Cancel
                        </a>
                    </div>

                <?= form_close() ?>

            </div>
        </div>
    </div>
</div>