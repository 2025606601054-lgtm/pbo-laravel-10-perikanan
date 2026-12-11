<?php $__env->startSection('title', 'Laporan Budidaya'); ?>
<?php $__env->startSection('content'); ?>
<?php use \App\Support\Format; ?>
<form method="GET" class="d-flex flex-wrap gap-2 align-items-end mb-3 no-print">
    <div><label class="form-label small mb-0">Dari</label><input type="date" name="dari" value="<?php echo e($dari->format('Y-m-d')); ?>" class="form-control"></div>
    <div><label class="form-label small mb-0">Sampai</label><input type="date" name="sampai" value="<?php echo e($sampai->format('Y-m-d')); ?>" class="form-control"></div>
    <button class="btn btn-primary"><i class="bi bi-funnel"></i> Tampilkan</button>
    <a class="btn btn-outline-success" href="<?php echo e(route('laporan.csv', ['dari' => $dari->format('Y-m-d'), 'sampai' => $sampai->format('Y-m-d')])); ?>"><i class="bi bi-filetype-csv"></i> Unduh CSV</a>
    <button type="button" class="btn btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
</form>
<?php $__errorArgs = ['sampai'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="alert alert-danger"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

<h5 class="mb-1">Laporan Budidaya Perikanan</h5>
<p class="text-muted">Periode <?php echo e(Format::tanggal($dari)); ?> s/d <?php echo e(Format::tanggal($sampai)); ?></p>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card stat-card shadow-sm"><div class="card-body"><div class="small text-muted">Total Panen</div><div class="fs-4 fw-bold"><?php echo e(Format::kg($totalPanenKg)); ?></div></div></div></div>
    <div class="col-md-4"><div class="card stat-card shadow-sm"><div class="card-body"><div class="small text-muted">Total Distribusi</div><div class="fs-4 fw-bold"><?php echo e(Format::kg($totalDistribusiKg)); ?></div></div></div></div>
    <div class="col-md-4"><div class="card stat-card shadow-sm"><div class="card-body"><div class="small text-muted">Nilai Distribusi</div><div class="fs-4 fw-bold"><?php echo e(Format::rupiah($totalNilai)); ?></div></div></div></div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold">Hasil Panen</div>
    <div class="table-responsive"><table class="table table-sm align-middle mb-0">
        <thead><tr><th>Siklus</th><th>Kolam</th><th>Benih</th><th>Tanggal Panen</th><th class="text-end">Hasil</th><th class="text-end">FCR Aktual</th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $panen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr><td><?php echo e($c->kode); ?></td><td><?php echo e($c->pond->nama); ?></td><td><?php echo e($c->fishSeed->nama); ?></td><td><?php echo e(Format::tanggal($c->tanggal_panen)); ?></td><td class="text-end"><?php echo e(Format::kg($c->hasil_panen_kg)); ?></td><td class="text-end"><?php echo e($c->fcrAktual() ?? '—'); ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada panen pada periode ini.</td></tr>
        <?php endif; ?>
        </tbody>
    </table></div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold">Distribusi</div>
    <div class="table-responsive"><table class="table table-sm align-middle mb-0">
        <thead><tr><th>Tanggal</th><th>Tujuan</th><th>Siklus</th><th class="text-end">Jumlah</th><th class="text-end">Nilai</th><th>Status</th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $distribusi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr><td><?php echo e(Format::tanggal($d->tanggal_kirim)); ?></td><td><?php echo e($d->tujuan); ?></td><td><?php echo e($d->cultivationCycle->kode); ?></td><td class="text-end"><?php echo e(Format::kg($d->jumlah_kg)); ?></td><td class="text-end"><?php echo e($d->totalNilaiRupiah()); ?></td><td><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $d->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($d->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada distribusi pada periode ini.</td></tr>
        <?php endif; ?>
        </tbody>
    </table></div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Ringkasan Kualitas Air per Kolam</div>
    <div class="table-responsive"><table class="table table-sm align-middle mb-0">
        <thead><tr><th>Kolam</th><th class="text-end">Pengukuran</th><th class="text-end">Baik</th><th class="text-end">Waspada</th><th class="text-end">Buruk</th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $kualitasAir; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr><td><?php echo e($row['pond']->kode); ?> — <?php echo e($row['pond']->nama); ?></td><td class="text-end"><?php echo e($row['total']); ?></td><td class="text-end"><?php echo e($row['baik']); ?></td><td class="text-end"><?php echo e($row['waspada']); ?></td><td class="text-end"><?php echo e($row['buruk']); ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="text-center text-muted py-3">Tidak ada pengukuran pada periode ini.</td></tr>
        <?php endif; ?>
        </tbody>
    </table></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pbo-laravel-10-perikanan\resources\views/reports/index.blade.php ENDPATH**/ ?>