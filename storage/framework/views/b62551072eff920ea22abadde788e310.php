<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> — Tambak & Perikanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; }
        .sidebar {
            width: 250px; min-height: 100vh; background-color: #0f172a;
            background-image:
                linear-gradient(180deg, rgba(15,23,42,.55) 0%, rgba(15,23,42,.9) 100%),
                url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='160' height='110' viewBox='0 0 160 110'><g fill='none' stroke='%2338bdf8' stroke-width='2' opacity='.35'><path d='M20 30c12-14 32-14 46 0-14 14-34 14-46 0z'/><path d='M66 30l14-9v18z'/><circle cx='34' cy='28' r='1.6' fill='%2338bdf8'/><path d='M92 82c10-11 26-11 38 0-12 11-28 11-38 0z'/><path d='M130 82l12-8v16z'/><circle cx='102' cy='80' r='1.4' fill='%2338bdf8'/></g></svg>");
            background-size: auto, 160px 110px;
        }
        .sidebar .nav-link { color: #cbd5e1; border-radius: .5rem; padding: .55rem .85rem; }
        .sidebar .nav-link:hover { background: #1e293b; color: #fff; }
        .sidebar .nav-link.active { background: #0ea5e9; color: #fff; }
        .sidebar .section { color: #64748b; font-size: .7rem; letter-spacing: .08em; text-transform: uppercase; margin: 1rem .85rem .35rem; }
        .stat-card { border: 0; border-left: 4px solid #0ea5e9; }
        .table thead th { background: #334155; color: #fff; font-weight: 600; font-size: .85rem; }
        @media print { .sidebar, .no-print, .navbar { display: none !important; } main { padding: 0 !important; } }
    </style>
</head>
<body>
<div class="d-flex">
    <aside class="sidebar p-3 d-none d-lg-block flex-shrink-0">
        <a href="<?php echo e(auth()->check() ? route('dashboard') : route('login')); ?>" class="d-flex align-items-center text-white text-decoration-none mb-3">
            <i class="bi bi-water fs-3 text-info me-2"></i>
            <span class="fw-bold lh-sm">Tambak &amp;<br>Perikanan</span>
        </a>
        <nav class="nav flex-column">
            <?php if(auth()->guard()->check()): ?>
                <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
                <div class="section">Data Master</div>
                <a class="nav-link <?php echo e(request()->routeIs('kolam.*') ? 'active' : ''); ?>" href="<?php echo e(route('kolam.index')); ?>"><i class="bi bi-grid-3x3-gap me-2"></i>Kolam</a>
                <a class="nav-link <?php echo e(request()->routeIs('benih.*') ? 'active' : ''); ?>" href="<?php echo e(route('benih.index')); ?>"><i class="bi bi-egg me-2"></i>Benih Ikan</a>
                <div class="section">Operasional</div>
                <a class="nav-link <?php echo e(request()->routeIs('siklus.*') ? 'active' : ''); ?>" href="<?php echo e(route('siklus.index')); ?>"><i class="bi bi-arrow-repeat me-2"></i>Siklus Budidaya</a>
                <a class="nav-link <?php echo e(request()->routeIs('kualitas-air.*') ? 'active' : ''); ?>" href="<?php echo e(route('kualitas-air.index')); ?>"><i class="bi bi-droplet-half me-2"></i>Kualitas Air</a>
                <a class="nav-link <?php echo e(request()->routeIs('jadwal-pakan.*') ? 'active' : ''); ?>" href="<?php echo e(route('jadwal-pakan.index')); ?>"><i class="bi bi-calendar-check me-2"></i>Jadwal Pakan</a>
                <a class="nav-link <?php echo e(request()->routeIs('distribusi.*') ? 'active' : ''); ?>" href="<?php echo e(route('distribusi.index')); ?>"><i class="bi bi-truck me-2"></i>Distribusi</a>
                <div class="section">Laporan</div>
                <a class="nav-link <?php echo e(request()->routeIs('laporan.*') ? 'active' : ''); ?>" href="<?php echo e(route('laporan.index')); ?>"><i class="bi bi-file-earmark-bar-graph me-2"></i>Laporan</a>
            <?php endif; ?>
        </nav>
    </aside>

    <div class="flex-grow-1 min-vw-0">
        <nav class="navbar navbar-light bg-white border-bottom px-3">
            <button class="btn btn-outline-secondary d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#menuMobile"><i class="bi bi-list"></i></button>
            <span class="navbar-text fw-semibold text-dark"><?php echo $__env->yieldContent('title', 'Dashboard'); ?></span>
            <div class="ms-auto d-flex align-items-center gap-2">
                <?php if(auth()->guard()->check()): ?>
                    <span class="small text-muted d-none d-sm-inline"><?php echo e(auth()->user()->name); ?> <span class="badge text-bg-info"><?php echo e(auth()->user()->role); ?></span></span>
                    <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?>
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                    </form>
                <?php else: ?>
                    <a class="btn btn-sm btn-primary" href="<?php echo e(route('login')); ?>"><i class="bi bi-box-arrow-in-right"></i> Masuk</a>
                <?php endif; ?>
            </div>
        </nav>

        
        <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="menuMobile">
            <div class="offcanvas-header"><h6 class="offcanvas-title">Menu</h6><button class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button></div>
            <div class="offcanvas-body">
                <?php if(auth()->guard()->check()): ?>
                    <a class="d-block text-white py-1" href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
                    <a class="d-block text-white py-1" href="<?php echo e(route('kolam.index')); ?>">Kolam</a>
                    <a class="d-block text-white py-1" href="<?php echo e(route('benih.index')); ?>">Benih Ikan</a>
                    <a class="d-block text-white py-1" href="<?php echo e(route('siklus.index')); ?>">Siklus Budidaya</a>
                    <a class="d-block text-white py-1" href="<?php echo e(route('kualitas-air.index')); ?>">Kualitas Air</a>
                    <a class="d-block text-white py-1" href="<?php echo e(route('jadwal-pakan.index')); ?>">Jadwal Pakan</a>
                    <a class="d-block text-white py-1" href="<?php echo e(route('distribusi.index')); ?>">Distribusi</a>
                    <a class="d-block text-white py-1" href="<?php echo e(route('laporan.index')); ?>">Laporan</a>
                    <hr>
                <?php endif; ?>
            </div>
        </div>

        <main class="p-3 p-md-4">
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-1"></i><?php echo e(session('success')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle me-1"></i><?php echo e(session('error')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?php if($errors->any() && ! $errors->has('email') && ! $errors->has('password')): ?>
                <div class="alert alert-warning"><strong>Periksa kembali isian Anda.</strong> Terdapat <?php echo e($errors->count()); ?> kesalahan pada formulir.</div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\pbo-laravel-10-perikanan\resources\views/layouts/app.blade.php ENDPATH**/ ?>