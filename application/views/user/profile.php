<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">My Profile</h4>
        <p class="text-muted mb-0">View and update your account details</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">

        <!-- Profile Card -->
        <div class="card table-card mb-4">
            <div class="card-body p-4 text-center">
                <!-- Avatar -->
                <div style="width:80px; height:80px; border-radius:50%;
                            background: linear-gradient(135deg, #0f4c75, #1b6ca8);
                            display:flex; align-items:center; justify-content:center;
                            margin: 0 auto 16px; font-size:2rem;
                            color:white; font-weight:700;">
                    <?= strtoupper(substr($user->name, 0, 1)) ?>
                </div>
                <h5 class="fw-bold mb-1"><?= htmlspecialchars($user->name) ?></h5>
                <p class="text-muted mb-1"><?= htmlspecialchars($user->email) ?></p>
                <span class="badge bg-primary px-3 py-2">Library Member</span>
                <p class="text-muted small mt-3 mb-0">
                    <i class="bi bi-calendar3 me-1"></i>
                    Member since <?= date('F Y', strtotime($user->created_at)) ?>
                </p>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="card table-card">
            <div class="card-header">
                <i class="bi bi-pencil me-2 text-primary"></i>Edit Profile
            </div>
            <div class="card-body p-4">

                <?= form_open('user/profile') ?>

                <div class="row g-3">

                    <!-- Name -->
                    <div class="col-12">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text"
                               name="name"
                               class="form-control <?= form_error('name') ? 'is-invalid' : '' ?>"
                               value="<?= form_error('name') ? set_value('name') : htmlspecialchars($user->name) ?>">
                        <?php if (form_error('name')): ?>
                            <div class="invalid-feedback"><?= form_error('name') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Email -->
                    <div class="col-12">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email"
                               name="email"
                               class="form-control <?= form_error('email') ? 'is-invalid' : '' ?>"
                               value="<?= form_error('email') ? set_value('email') : htmlspecialchars($user->email) ?>">
                        <?php if (form_error('email')): ?>
                            <div class="invalid-feedback"><?= form_error('email') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="col-12">
                        <hr>
                        <p class="text-muted small mb-3">
                            <i class="bi bi-lock me-1"></i>
                            Leave password fields empty to keep your current password.
                        </p>
                    </div>

                    <!-- New Password -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">New Password</label>
                        <input type="password"
                               name="new_password"
                               class="form-control <?= form_error('new_password') ? 'is-invalid' : '' ?>"
                               placeholder="Min. 6 characters">
                        <?php if (form_error('new_password')): ?>
                            <div class="invalid-feedback"><?= form_error('new_password') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Confirm Password -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Confirm New Password</label>
                        <input type="password"
                               name="confirm_password"
                               class="form-control <?= form_error('confirm_password') ? 'is-invalid' : '' ?>"
                               placeholder="Repeat new password">
                        <?php if (form_error('confirm_password')): ?>
                            <div class="invalid-feedback"><?= form_error('confirm_password') ?></div>
                        <?php endif; ?>
                    </div>

                </div>

                <hr class="mt-4">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle me-2"></i>Save Changes
                    </button>
                    <a href="<?= base_url('user/dashboard') ?>"
                       class="btn btn-light px-4">Cancel</a>
                </div>

                <?= form_close() ?>

            </div>
        </div>

    </div>
</div>