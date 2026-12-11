<?php $__env->startSection('title', 'Distribusi Hasil Panen'); ?>
<?php $__env->startSection('content'); ?>
<?php use \App\Support\Format; ?>
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2">
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" class="form-control" style="width:230px" placeholder="Cari tujuan / kota / siklus">
        <select name="status" class="form-select" style="width:150px">
            <option value="">Semua status</option>
            <?php $__currentLoopData = \App\Models\Distribution::statusOptions(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($k); ?>" <?php if(request('status') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button>
        <a href="<?php echo e(route('distribusi.index')); ?>" class="btn btn-outline-secondary">Reset</a>
    </form>
    <a href="<?php echo e(route('distribusi.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Catat Distribusi</a>
</div>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>Tanggal Kirim</th><th>Siklus</th><th>Tujuan</th><th class="text-end">Jumlah</th><th class="text-end">Harga/kg</th><th class="text-end">Total</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $distributions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e(Format::tanggal($d->tanggal_kirim)); ?></td>
            <td><a href="<?php echo e(route('siklus.show', $d->cultivationCycle)); ?>"><?php echo e($d->cultivationCycle->kode); ?></a><div class="small text-muted"><?php echo e($d->cultivationCycle->pond->nama); ?></div></td>
            <td class="fw-semibold"><?php echo e($d->tujuan); ?><div class="small text-muted"><?php echo e($d->kota); ?></div></td>
            <td class="text-end"><?php echo e(Format::kg($d->jumlah_kg)); ?></td>
            <td class="text-end"><?php echo e(Format::rupiah($d->harga_per_kg)); ?></td>
            <td class="text-end fw-semibold"><?php echo e($d->totalNilaiRupiah()); ?></td>
            <td><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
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
<?php endif; ?></td>
            <td class="text-end text-nowrap">
                <a href="<?php echo e(route('distribusi.edit', $d)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="<?php echo e(route('distribusi.destroy', $d)); ?>" class="d-inline" onsubmit="return confirm('Hapus data distribusi ini?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data distribusi.</td></tr>
    <?php endif; ?>
    </tbody>
</table></div></div>
<div class="mt-3"><?php echo e($distributions->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pbo-laravel-10-perikanan\resources\views/distributions/index.blade.php ENDPATH**/ ?>