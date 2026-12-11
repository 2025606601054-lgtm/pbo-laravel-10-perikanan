<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<?php use \App\Support\Format; ?>

<?php
    $kartu = [
        ['Total Kolam', $statistik['kolam_total'], 'bi-grid-3x3-gap', 'Kolam terdaftar'],
        ['Siklus Aktif', $statistik['siklus_aktif'], 'bi-arrow-repeat', 'Kolam sedang dipakai'],
        ['Estimasi Biomassa', Format::kg($statistik['biomassa_kg'], 0), 'bi-activity', 'Seluruh siklus aktif'],
        ['Panen Bulan Ini', Format::kg($statistik['panen_bulan_ini_kg'], 0), 'bi-basket', 'Hasil panen tercatat'],
        ['Nilai Distribusi', Format::rupiah($statistik['distribusi_bulan_ini']), 'bi-truck', 'Pengiriman bulan ini'],
    ];
?>

<div class="row g-3 mb-4">
    <?php $__currentLoopData = $kartu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$judul, $nilai, $ikon, $ket]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-6 col-xl">
            <div class="card stat-card shadow-sm h-100"><div class="card-body">
                <div class="d-flex justify-content-between"><span class="text-muted small"><?php echo e($judul); ?></span><i class="bi <?php echo e($ikon); ?> text-info"></i></div>
                <div class="fs-4 fw-bold"><?php echo e($nilai); ?></div>
                <div class="text-muted small"><?php echo e($ket); ?></div>
            </div></div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-calendar-event me-1"></i>Estimasi Panen Terdekat</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Siklus</th><th>Kolam</th><th>Progres</th><th>Estimasi Panen</th><th class="text-end">Biomassa</th></tr></thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $estimasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><a href="<?php echo e(route('siklus.show', $row['cycle'])); ?>"><?php echo e($row['cycle']->kode); ?></a><div class="small text-muted"><?php echo e($row['cycle']->fishSeed->nama); ?></div></td>
                            <td><?php echo e($row['cycle']->pond->nama); ?></td>
                            <td style="min-width:120px"><div class="progress" style="height: 8px"><div class="progress-bar bg-info" style="width: <?php echo e($row['estimate']->progresPersen); ?>%"></div></div><small><?php echo e($row['estimate']->progresPersen); ?>%</small></td>
                            <td><?php echo e(Format::tanggal($row['estimate']->tanggalPanen)); ?><div class="small text-muted"><?php echo e($row['estimate']->sisaHari); ?> hari lagi</div></td>
                            <td class="text-end"><?php echo e(Format::kg($row['estimate']->biomassaPanenKg, 0)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada siklus budidaya aktif.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-exclamation-triangle me-1 text-warning"></i>Peringatan Kualitas Air</div>
            <ul class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $peringatanAir; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between"><strong><?php echo e($q->pond->nama); ?></strong><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $q->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($q->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?></div>
                        <div class="small text-muted"><?php echo e($q->catatan_evaluasi); ?></div>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <li class="list-group-item text-muted">Semua kolam dalam kondisi baik.</li>
                <?php endif; ?>
            </ul>
        </div>
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-calendar-check me-1 text-info"></i>Jadwal Pakan Hari Ini</div>
            <ul class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $pakanHariIni; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div><strong><?php echo e($f->jam); ?></strong> · <?php echo e($f->cultivationCycle->pond->nama); ?><div class="small text-muted"><?php echo e($f->jenis_pakan); ?> — <?php echo e(Format::kg($f->jumlah_kg)); ?></div></div>
                        <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $f->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($f->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <li class="list-group-item text-muted">Belum ada jadwal pakan hari ini.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pbo-laravel-10-perikanan\resources\views/dashboard.blade.php ENDPATH**/ ?>