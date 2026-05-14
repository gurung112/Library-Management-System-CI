<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Browse Books</h4>
        <p class="text-muted mb-0">Explore the library collection</p>
    </div>
</div>

<!-- Search & Filter -->
<div class="card table-card mb-4">
    <div class="card-body p-3">
        <?= form_open('user/browse_books', ['method' => 'get', 'class' => 'row g-2 align-items-end']) ?>

            <div class="col-md-5">
                <label class="form-label small fw-semibold mb-1">Search</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text"
                           name="keyword"
                           class="form-control"
                           placeholder="Title, author, ISBN..."
                           value="<?= htmlspecialchars($keyword ?? '') ?>">
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Category</label>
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
                <a href="<?= base_url('user/browse_books') ?>"
                   class="btn btn-light flex-fill">Clear</a>
            </div>

        <?= form_close() ?>
    </div>
</div>

<!-- Results count -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small">
        Showing <strong><?= count($books) ?></strong> book(s)
    </span>
</div>

<!-- Books Grid -->
<?php if (empty($books)): ?>
    <div class="text-center py-5 text-muted">
        <i class="bi bi-search fs-1 d-block mb-3"></i>
        No books found matching your search.
        <br>
        <a href="<?= base_url('user/browse_books') ?>" class="btn btn-outline-primary mt-3">
            Clear Search
        </a>
    </div>
<?php else: ?>

<!-- Color palette for book covers -->
<?php
$cover_colors = [
    'linear-gradient(135deg, #667eea, #764ba2)',
    'linear-gradient(135deg, #f093fb, #f5576c)',
    'linear-gradient(135deg, #4facfe, #00f2fe)',
    'linear-gradient(135deg, #43e97b, #38f9d7)',
    'linear-gradient(135deg, #fa709a, #fee140)',
    'linear-gradient(135deg, #a18cd1, #fbc2eb)',
    'linear-gradient(135deg, #0f4c75, #1b6ca8)',
    'linear-gradient(135deg, #11998e, #38ef7d)',
];
?>

<div class="row g-4">
    <?php foreach ($books as $i => $book): ?>
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="card book-card">

            <!-- Book Cover -->
            <div class="book-cover"
                 style="background: <?= $cover_colors[$i % count($cover_colors)] ?>">
                <i class="bi bi-book text-white"></i>
            </div>

            <div class="card-body d-flex flex-column p-3">
                <!-- Title & Author -->
                <h6 class="fw-bold mb-1" title="<?= htmlspecialchars($book->title) ?>">
                    <?= htmlspecialchars(
                        strlen($book->title) > 40
                            ? substr($book->title, 0, 40) . '...'
                            : $book->title
                    ) ?>
                </h6>
                <p class="text-muted small mb-2">
                    <i class="bi bi-person me-1"></i>
                    <?= htmlspecialchars($book->author) ?>
                </p>

                <!-- Category Badge -->
                <span class="badge bg-primary bg-opacity-10 text-primary mb-3"
                      style="width: fit-content;">
                    <?= htmlspecialchars($book->category_name ?? 'Uncategorized') ?>
                </span>

                <!-- ISBN -->
                <?php if ($book->isbn): ?>
                <p class="text-muted small mb-3">
                    <i class="bi bi-upc me-1"></i>
                    ISBN: <?= htmlspecialchars($book->isbn) ?>
                </p>
                <?php endif; ?>

                <!-- Spacer -->
                <div class="mt-auto">
                    <?php if ($book->available_quantity > 0): ?>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge bg-success px-2 py-1">
                                <i class="bi bi-check-circle me-1"></i>
                                <?= $book->available_quantity ?> Available
                            </span>
                            <small class="text-muted">of <?= $book->quantity ?></small>
                        </div>
                        <a href="<?= base_url('user/request_book/' . $book->id) ?>"
                        class="btn btn-primary btn-sm w-100"
                        onclick="return confirm('Request \'<?= htmlspecialchars(addslashes($book->title)) ?>\'?')">
                            <i class="bi bi-bookmark-plus me-1"></i>Request Book
                        </a>
                    <?php else: ?>
                        <span class="badge bg-danger px-3 py-2 w-100 text-center d-block mb-2">
                            <i class="bi bi-x-circle me-1"></i>Not Available
                        </span>
                        <button class="btn btn-secondary btn-sm w-100" disabled>
                            <i class="bi bi-clock me-1"></i>Unavailable
                        </button>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php endif; ?>