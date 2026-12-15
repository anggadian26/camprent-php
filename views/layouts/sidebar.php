<?php $user = Auth::user(); ?>
<!-- Sidebar -->
<aside id="sidebar-wrapper" class="bg-dark text-white d-flex flex-column p-3">
    <a href="<?= url('dashboard') ?>" class="d-flex align-items-center mb-3 text-white text-decoration-none">
        <i class="bi bi-tree-fill text-success fs-3 me-2"></i>
        <div>
            <span class="fs-5 fw-bold d-block lh-1">CampRent</span>
            <small class="text-secondary" style="font-size: 0.72rem;">Outdoor Gear Rental</small>
        </div>
    </a>
    <hr class="border-secondary">
    <ul class="nav nav-pills flex-column mb-auto gap-1">
        <li class="nav-item">
            <a href="<?= url('dashboard') ?>" class="nav-link text-white <?= isActiveMenu('dashboard') ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="<?= url('products') ?>" class="nav-link text-white <?= isActiveMenu('products') ?>">
                <i class="bi bi-backpack2 me-2"></i> Produk Camping
            </a>
        </li>
        <li>
            <a href="<?= url('transactions') ?>" class="nav-link text-white <?= isActiveMenu('transactions') ?>">
                <i class="bi bi-receipt-cutoff me-2"></i> Transaksi Sewa
            </a>
        </li>
        <li>
            <a href="<?= url('fines') ?>" class="nav-link text-white <?= isActiveMenu('fines') ?>">
                <i class="bi bi-exclamation-triangle me-2"></i> Denda & Kerusakan
            </a>
        </li>
        <li>
            <a href="<?= url('maintenance') ?>" class="nav-link text-white <?= isActiveMenu('maintenance') ?>">
                <i class="bi bi-tools me-2"></i> Maintenance Alat
            </a>
        </li>
    </ul>
    <hr class="border-secondary">
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle fs-4 me-2 text-success"></i>
            <div class="overflow-hidden">
                <strong class="d-block text-truncate" style="max-width: 140px;"><?= e($user['name'] ?? 'User') ?></strong>
                <small class="text-secondary text-uppercase" style="font-size: 0.7rem;"><?= e($user['role'] ?? 'staff') ?></small>
            </div>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
            <li><a class="dropdown-item text-danger" href="<?= url('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
        </ul>
    </div>
</aside>

<!-- Page Content Wrapper -->
<div id="page-content-wrapper" class="w-100 d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4 py-3 shadow-sm">
        <div class="container-fluid px-0">
            <button class="btn btn-outline-secondary btn-sm d-lg-none me-3" id="sidebarToggle">
                <i class="bi bi-list fs-5"></i>
            </button>
            <h5 class="mb-0 fw-semibold text-dark"><?= e($pageTitle ?? 'Dashboard') ?></h5>
            <div class="ms-auto d-flex align-items-center gap-2">
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                    <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y') ?>
                </span>
            </div>
        </div>
    </nav>

    <main class="container-fluid p-4 flex-grow-1">
        <?php if ($flash = getFlash()): ?>
            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show shadow-sm" role="alert">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
