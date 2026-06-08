<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Security::escape($pageTitle) ?> - <?= Security::escape($config['name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="<?= $config['base_url'] ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><i class="fas fa-shield-halved"></i></div>
            <div class="brand-text">
                <span class="brand-title">AES-128 CTR</span>
                <span class="brand-sub">PT Adhikari Eka Nusantara</span>
            </div>
        </div>
        <hr class="sidebar-divider">
        <ul class="sidebar-nav">
            <li class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">
                <a href="<?= $config['base_url'] ?>/dashboard"><i class="fas fa-chart-pie"></i> Dashboard</a>
            </li>
            <li class="<?= $currentPage === 'files' ? 'active' : '' ?>">
                <a href="<?= $config['base_url'] ?>/files"><i class="fas fa-folder-open"></i> Manajemen File</a>
            </li>
            <li class="<?= $currentPage === 'encrypt' ? 'active' : '' ?>">
                <a href="<?= $config['base_url'] ?>/encrypt"><i class="fas fa-lock"></i> Enkripsi File</a>
            </li>
            <li class="<?= $currentPage === 'decrypt' ? 'active' : '' ?>">
                <a href="<?= $config['base_url'] ?>/decrypt"><i class="fas fa-lock-open"></i> Dekripsi File</a>
            </li>
            <li class="<?= $currentPage === 'activity' ? 'active' : '' ?>">
                <a href="<?= $config['base_url'] ?>/activity"><i class="fas fa-clock-rotate-left"></i> Riwayat Aktivitas</a>
            </li>
            <li class="<?= $currentPage === 'pengujian' ? 'active' : '' ?>">
                <a href="<?= $config['base_url'] ?>/pengujian"><i class="fas fa-flask"></i> Pengujian AES-128</a>
            </li>
            <li class="<?= $currentPage === 'performance' ? 'active' : '' ?>">
                <a href="<?= $config['base_url'] ?>/pengujian/performance"><i class="fas fa-chart-column"></i> Perbandingan Performa</a>
            </li>
            <li class="<?= $currentPage === 'profile' ? 'active' : '' ?>">
                <a href="<?= $config['base_url'] ?>/profile"><i class="fas fa-user-cog"></i> Profil & Password</a>
            </li>
            <?php if (Session::userRole() === 'Admin'): ?>
            <li class="<?= $currentPage === 'users' ? 'active' : '' ?>">
                <a href="<?= $config['base_url'] ?>/users"><i class="fas fa-users"></i> Manajemen User</a>
            </li>
            <?php endif; ?>
        </ul>
        <div class="sidebar-footer">
            <small>PositifKreatif.id</small>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content flex-grow-1">
        <nav class="topbar">
            <button class="btn btn-link sidebar-toggle" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <h5 class="page-heading mb-0"><?= Security::escape($pageTitle) ?></h5>
            <div class="topbar-user">
                <span class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <?= Security::escape(Session::get('user_nama')) ?>
                    <span class="badge bg-accent"><?= Security::escape(Session::get('user_role')) ?></span>
                </span>
                <a href="<?= $config['base_url'] ?>/logout" class="btn btn-sm btn-outline-danger ms-2">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </nav>
        <div class="content-area p-4">
