<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' — Library LMS' : 'Library LMS' ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* ── Root Variables ── */
        :root {
            --sidebar-width: 260px;
            --sidebar-bg:    #1e2a3a;
            --sidebar-hover: #2d3f55;
            --accent:        #4e9af1;
            --topbar-height: 60px;
        }

        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        /* ── Sidebar ── */
        #sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            padding: 20px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar-brand h5 {
            color: white;
            font-weight: 700;
            margin: 0;
            font-size: 1.1rem;
        }

        .sidebar-brand span {
            color: var(--accent);
        }

        .sidebar-section {
            padding: 16px 16px 4px;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.35);
        }

        .sidebar-menu {
            list-style: none;
            padding: 0 12px;
            margin: 0;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: all 0.2s;
            margin-bottom: 2px;
        }

        .sidebar-menu li a:hover,
        .sidebar-menu li a.active {
            background: var(--sidebar-hover);
            color: white;
        }

        .sidebar-menu li a.active {
            background: var(--accent);
            color: white;
        }

        .sidebar-menu li a i {
            font-size: 1.1rem;
            width: 20px;
        }

        /* ── Main Content ── */
        #main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        /* ── Topbar ── */
        #topbar {
            height: var(--topbar-height);
            background: white;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .topbar-title {
            font-weight: 600;
            font-size: 1rem;
            color: #333;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.875rem;
            color: #555;
        }

        .topbar-user .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--accent);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
        }

        /* ── Page Content ── */
        .page-content {
            padding: 28px;
        }

        /* ── Cards ── */
        .stat-card {
            border: none;
            border-radius: 14px;
            padding: 24px;
            color: white;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .stat-card .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
        }

        .stat-card .stat-number {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1;
        }

        .stat-card .stat-label {
            font-size: 0.85rem;
            opacity: 0.85;
            margin-top: 4px;
        }

        /* ── Tables ── */
        .table-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            overflow: hidden;
        }

        .table-card .card-header {
            background: white;
            border-bottom: 1px solid #f0f0f0;
            padding: 16px 20px;
            font-weight: 600;
        }

        /* ── Mobile Sidebar ── */
        @media (max-width: 768px) {
            #sidebar {
                transform: translateX(-100%);
            }
            #sidebar.show {
                transform: translateX(0);
            }
            #main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<!-- ═══════════════════════════════════════════ -->
<!--  SIDEBAR                                    -->
<!-- ═══════════════════════════════════════════ -->
<nav id="sidebar">

    <div class="sidebar-brand">
        <h5><i class="bi bi-book-half me-2"></i>Library <span>LMS</span></h5>
        <small style="color:rgba(255,255,255,0.4); font-size:0.75rem;">Admin Panel</small>
    </div>

    <div class="sidebar-section">Main</div>
    <ul class="sidebar-menu">
        <li>
            <a href="<?= base_url('admin/dashboard') ?>"
               class="<?= $this->uri->segment(2) == 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
    </ul>

    <div class="sidebar-section">Library</div>
    <ul class="sidebar-menu">
        <li>
            <a href="<?= base_url('admin/categories') ?>"
               class="<?= $this->uri->segment(2) == 'categories' ? 'active' : '' ?>">
                <i class="bi bi-tags"></i> Categories
            </a>
        </li>
        <li>
            <a href="<?= base_url('admin/books') ?>"
               class="<?= $this->uri->segment(2) == 'books' ? 'active' : '' ?>">
                <i class="bi bi-book"></i> Books
            </a>
        </li>
        <li>
            <a href="<?= base_url('admin/book_requests') ?>"
            class="<?= $this->uri->segment(2) == 'book_requests' ? 'active' : '' ?>">
                <i class="bi bi-bookmark-plus"></i> Book Requests
                <?php
                    // Load model directly in view to show live count
                    $this->load->model('Request_model');
                    $pending = $this->Request_model->count_pending();
                    if ($pending > 0):
                ?>
                    <span class="badge bg-danger ms-auto"><?= $pending ?></span>
                <?php endif; ?>
            </a>
        </li>
        <li>
            <a href="<?= base_url('admin/issue_book') ?>"
               class="<?= $this->uri->segment(2) == 'issue_book' ? 'active' : '' ?>">
                <i class="bi bi-arrow-right-circle"></i> Issue Book
            </a>
        </li>
        <li>
            <a href="<?= base_url('admin/issued_books') ?>"
               class="<?= $this->uri->segment(2) == 'issued_books' ? 'active' : '' ?>">
                <i class="bi bi-list-check"></i> Issued Books
            </a>
        </li>
    </ul>

    <div class="sidebar-section">People</div>
    <ul class="sidebar-menu">
        <li>
            <a href="<?= base_url('admin/users') ?>"
               class="<?= $this->uri->segment(2) == 'users' ? 'active' : '' ?>">
                <i class="bi bi-people"></i> Users
            </a>
        </li>
    </ul>

    <div class="sidebar-section">Account</div>
    <ul class="sidebar-menu mb-4">
        <li>
            <a href="<?= base_url('auth/logout') ?>">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </li>
    </ul>

</nav>

<!-- ═══════════════════════════════════════════ -->
<!--  MAIN CONTENT AREA                          -->
<!-- ═══════════════════════════════════════════ -->
<div id="main-content">

    <!-- Topbar -->
    <div id="topbar">
        <div class="d-flex align-items-center gap-3">
            <!-- Mobile menu toggle -->
            <button class="btn btn-sm btn-light d-md-none" id="sidebarToggle">
                <i class="bi bi-list fs-5"></i>
            </button>
            <span class="topbar-title">
                <?= isset($title) ? $title : 'Dashboard' ?>
            </span>
        </div>

        <div class="topbar-user">
            <div class="avatar">
                <?= strtoupper(substr($this->session->userdata('user_name'), 0, 1)) ?>
            </div>
            <div>
                <div style="font-weight:600; line-height:1.2">
                    <?= $this->session->userdata('user_name') ?>
                </div>
                <div style="font-size:0.75rem; color:#888;">Administrator</div>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    <div class="px-4 pt-3">
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill"></i>
                <?= $this->session->flashdata('success') ?>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <?= $this->session->flashdata('error') ?>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Page content goes here (injected by each view) -->
    <div class="page-content">