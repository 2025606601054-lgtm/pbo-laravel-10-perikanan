<?php $__env->startSection('title', 'Data Kolam'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2">
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" class="form-control" style="width:220px" placeholder="Cari kode / nama / lokasi">
        <select name="jenis" class="form-select" style="width:150px">
            <option value="">Semua jenis</option>
            <?php $__currentLoopData = \App\Domain\Pond\PondFactory::jenisOptions(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($k); ?>" <?php if(request('jenis') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <select name="status" class="form-select" style="width:150px">
            <option value="">Semua status</option>
            <?php $__currentLoopData = \App\Models\Pond::statusOptions(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($k); ?>" <?php if(request('status') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button>
        <a href="<?php echo e(route('kolam.index')); ?>" class="btn btn-outline-secondary">Reset</a>
    </form>
    <a href="<?php echo e(route('kolam.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Kolam</a>
</div>

<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>Kode</th><th>Nama</th><th>Jenis</th><th class="text-end">Luas (m²)</th><th class="text-end">Kedalaman (m)</th><th>Status</th><th>Siklus Aktif</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $ponds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pond): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td class="fw-semibold"><?php echo e($pond->kode); ?></td>
            <td><a href="<?php echo e(route('kolam.show', $pond)); ?>"><?php echo e($pond->nama); ?></a><div class="small text-muted"><?php echo e($pond->lokasi); ?></div></td>
            <td><?php echo e($pond->jenisLabel()); ?></td>
            <td class="text-end"><?php echo e(\App\Support\Format::angka($pond->luas_m2, 0)); ?></td>
            <td class="text-end"><?php echo e(\App\Support\Format::angka($pond->kedalaman_m, 1)); ?></td>
            <td><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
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
<?php endif; ?></td>
            <td><?php echo e($pond->activeCycle ? $pond->activeCycle->fishSeed->nama : '—'); ?></td>
            <td class="text-end text-nowrap">
                <a href="<?php echo e(route('kolam.show', $pond)); ?>" class="btn btn-sm btn-outline-info" title="Detail"><i class="bi bi-eye"></i></a>
                <a href="<?php echo e(route('kolam.edit', $pond)); ?>" class="btn btn-sm btn-outline-primary" title="Ubah"><i class="bi bi-pencil"></i></a>
                <?php if(auth()->user()->isAdmin()): ?>
                    <form method="POST" action="<?php echo e(route('kolam.destroy', $pond)); ?>" class="d-inline" onsubmit="return confirm('Hapus kolam <?php echo e($pond->nama); ?>?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data kolam.</td></tr>
    <?php endif; ?>
    </tbody>
</table></div></div>
<div class="mt-3"><?php echo e($ponds->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pbo-laravel-10-perikanan\resources\views/ponds/index.blade.php ENDPATH**/ ?>