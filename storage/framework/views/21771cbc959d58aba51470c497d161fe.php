<?php $__env->startSection('title', 'Detail Kolam'); ?>
<?php $__env->startSection('content'); ?>
<?php use \App\Support\Format; ?>
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card shadow-sm mb-3"><div class="card-body">
            <div class="d-flex justify-content-between"><h5 class="mb-0"><?php echo e($pond->nama); ?></h5><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $pond->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pond->status)]); ?>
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
            <div class="text-muted mb-3"><?php echo e($pond->kode); ?> · <?php echo e($pond->jenisLabel()); ?><?php if($pond->lokasi): ?> · <?php echo e($pond->lokasi); ?><?php endif; ?></div>
            <p class="small"><?php echo e($domain->deskripsi()); ?></p>
            <dl class="row mb-0 small">
                <dt class="col-6">Luas</dt><dd class="col-6"><?php echo e(Format::angka($domain->getLuasM2(), 0)); ?> m²</dd>
                <dt class="col-6">Kedalaman</dt><dd class="col-6"><?php echo e(Format::angka($domain->getKedalamanM(), 1)); ?> m</dd>
                <dt class="col-6">Volume air</dt><dd class="col-6"><?php echo e(Format::angka($domain->volumeM3(), 0)); ?> m³</dd>
                <dt class="col-6">Kepadatan maksimal</dt><dd class="col-6"><?php echo e($domain->kepadatanMaksimalPerM3()); ?> ekor/m³</dd>
                <dt class="col-6">Kapasitas tebar</dt><dd class="col-6"><?php echo e(Format::angka($domain->kapasitasMaksimalEkor())); ?> ekor</dd>
                <dt class="col-6">Siklus aktif</dt><dd class="col-6"><?php echo e($pond->activeCycle ? $pond->activeCycle->kode.' ('.$pond->activeCycle->fishSeed->nama.')' : '—'); ?></dd>
            </dl>
            <div class="small text-muted mt-2">Kelas domain: <code><?php echo e(class_basename($domain)); ?></code> (turunan <code>AquaculturePond</code>)</div>
        </div></div>
        <a href="<?php echo e(route('kolam.index')); ?>" class="btn btn-outline-secondary">← Kembali</a>
        <a href="<?php echo e(route('kolam.edit', $pond)); ?>" class="btn btn-primary">Ubah</a>
    </div>
    <div class="col-lg-7">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Baku Mutu Air (<?php echo e($pond->jenisLabel()); ?>)</div>
            <div class="table-responsive"><table class="table table-sm mb-0">
                <thead><tr><th>Parameter</th><th>Batas Normal</th><th>Batas Kritis</th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $standar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($s['label']); ?> <?php echo e($s['satuan'] ? '('.$s['satuan'].')' : ''); ?></td>
                        <td><?php echo e($s['min'] ?? '—'); ?> s/d <?php echo e($s['max'] ?? '—'); ?></td>
                        <td><?php echo e($s['kritis_min'] ?? '—'); ?> s/d <?php echo e($s['kritis_max'] ?? '—'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table></div>
        </div>
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Pengukuran Terakhir</div>
            <ul class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $pengukuran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span><?php echo e($q->tanggal_ukur->format('d/m/Y H:i')); ?> · pH <?php echo e($q->ph); ?> · <?php echo e($q->suhu); ?>°C · DO <?php echo e($q->oksigen_terlarut); ?></span>
                        <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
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
<?php endif; ?>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <li class="list-group-item text-muted">Belum ada pengukuran.</li>
                <?php endif; ?>
            </ul>
        </div>
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Riwayat Siklus</div>
            <ul class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <a href="<?php echo e(route('siklus.show', $c)); ?>"><?php echo e($c->kode); ?></a>
                        <span><?php echo e($c->fishSeed->nama); ?> · <?php echo e(Format::tanggal($c->tanggal_tebar)); ?></span>
                        <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $c->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($c->status)]); ?>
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
                    <li class="list-group-item text-muted">Belum ada siklus.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pbo-laravel-10-perikanan\resources\views/ponds/show.blade.php ENDPATH**/ ?>