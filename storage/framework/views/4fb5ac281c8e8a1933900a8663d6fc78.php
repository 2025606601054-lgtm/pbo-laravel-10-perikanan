<?php $__env->startSection('title', 'Siklus Budidaya'); ?>
<?php $__env->startSection('content'); ?>
<?php use \App\Support\Format; ?>
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2">
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" class="form-control" style="width:230px" placeholder="Cari kode / kolam / benih">
        <select name="status" class="form-select" style="width:150px">
            <option value="">Semua status</option>
            <option value="aktif" <?php if(request('status') === 'aktif'): echo 'selected'; endif; ?>>Aktif</option>
            <option value="panen" <?php if(request('status') === 'panen'): echo 'selected'; endif; ?>>Panen</option>
        </select>
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button>
        <a href="<?php echo e(route('siklus.index')); ?>" class="btn btn-outline-secondary">Reset</a>
    </form>
    <a href="<?php echo e(route('siklus.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tebar Benih</a>
</div>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>Kode</th><th>Kolam</th><th>Benih</th><th>Tanggal Tebar</th><th class="text-end">Jumlah Tebar</th><th>Status</th><th class="text-end">Hasil Panen</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $cycles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td class="fw-semibold"><a href="<?php echo e(route('siklus.show', $c)); ?>"><?php echo e($c->kode); ?></a></td>
            <td><?php echo e($c->pond->nama); ?></td>
            <td><?php echo e($c->fishSeed->nama); ?></td>
            <td><?php echo e(Format::tanggal($c->tanggal_tebar)); ?></td>
            <td class="text-end"><?php echo e(Format::angka($c->jumlah_tebar)); ?></td>
            <td><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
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
<?php endif; ?></td>
            <td class="text-end"><?php echo e($c->hasil_panen_kg ? Format::kg($c->hasil_panen_kg) : '—'); ?></td>
            <td class="text-end text-nowrap">
                <a href="<?php echo e(route('siklus.show', $c)); ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                <?php if($c->isAktif()): ?>
                    <a href="<?php echo e(route('siklus.edit', $c)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <?php endif; ?>
                <?php if(auth()->user()->isAdmin()): ?>
                    <form method="POST" action="<?php echo e(route('siklus.destroy', $c)); ?>" class="d-inline" onsubmit="return confirm('Hapus siklus <?php echo e($c->kode); ?> beserta jadwal pakan & distribusinya?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada siklus budidaya.</td></tr>
    <?php endif; ?>
    </tbody>
</table></div></div>
<div class="mt-3"><?php echo e($cycles->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pbo-laravel-10-perikanan\resources\views/cycles/index.blade.php ENDPATH**/ ?>