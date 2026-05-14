<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Library LMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f0f2f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
        }
        .auth-header {
            background: #0d6efd;
            border-radius: 16px 16px 0 0;
            padding: 32px;
            text-align: center;
            color: white;
        }
        .auth-header i { font-size: 2.5rem; }
        .auth-header h4 { margin-top: 8px; font-weight: 700; }
        .auth-body { padding: 32px; }
    </style>
</head>
<body>

<div class="auth-card card">
    <div class="auth-header">
        <i class="bi bi-book-half"></i>
        <h4>Library LMS</h4>
        <p class="mb-0 opacity-75">Sign in to your account</p>
    </div>

    <div class="auth-body">

        <!-- Flash Messages -->
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <?= $this->session->flashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <?= $this->session->flashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <?php echo form_open('auth/login'); ?>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email"
                           name="email"
                           class="form-control <?= form_error('email') ? 'is-invalid' : '' ?>"
                           placeholder="you@example.com"
                           value="<?= set_value('email') ?>">
                    <?php if (form_error('email')): ?>
                        <div class="invalid-feedback"><?= form_error('email') ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password"
                           name="password"
                           class="form-control <?= form_error('password') ? 'is-invalid' : '' ?>"
                           placeholder="Enter your password">
                    <?php if (form_error('password')): ?>
                        <div class="invalid-feedback"><?= form_error('password') ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login
            </button>

        <?php echo form_close(); ?>

        <hr class="my-4">
        <p class="text-center text-muted mb-0">
            Don't have an account?
            <a href="<?= base_url('auth/register') ?>" class="text-decoration-none fw-semibold">Register here</a>
        </p>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>