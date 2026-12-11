<?php $__env->startSection('title', 'Jadwal Pakan'); ?>
<?php $__env->startSection('content'); ?>
<?php use \App\Support\Format; ?>
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2">
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" class="form-control" style="width:200px" placeholder="Cari siklus / jenis pakan">
        <input type="date" name="tanggal" value="<?php echo e(request('tanggal')); ?>" class="form-control" style="width:160px">
        <select name="status" class="form-select" style="width:140px">
            <option value="">Semua status</option>
            <option value="menunggu" <?php if(request('status') === 'menunggu'): echo 'selected'; endif; ?>>Menunggu</option>
            <option value="selesai" <?php if(request('status') === 'selesai'): echo 'selected'; endif; ?>>Selesai</option>
        </select>
        <button class="btn btn-outline-primary"><i class="bi bi-funnel"></i> Filter</button>
        <a href="<?php echo e(route('jadwal-pakan.index')); ?>" class="btn btn-outline-secondary">Reset</a>
    </form>
    <a href="<?php echo e(route('jadwal-pakan.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Jadwal</a>
</div>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>Tanggal</th><th>Jam</th><th>Siklus / Kolam</th><th>Jenis Pakan</th><th class="text-end">Jumlah</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $feedings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e(Format::tanggal($f->tanggal)); ?></td>
            <td class="fw-semibold"><?php echo e($f->jam); ?></td>
            <td><a href="<?php echo e(route('siklus.show', $f->cultivationCycle)); ?>"><?php echo e($f->cultivationCycle->kode); ?></a><div class="small text-muted"><?php echo e($f->cultivationCycle->pond->nama); ?></div></td>
            <td><?php echo e($f->jenis_pakan); ?></td>
            <td class="text-end"><?php echo e(Format::kg($f->jumlah_kg)); ?></td>
            <td><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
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
<?php endif; ?></td>
            <td class="text-end text-nowrap">
                <?php if($f->status === 'menunggu'): ?>
                    <form method="POST" action="<?php echo e(route('jadwal-pakan.selesai', $f)); ?>" class="d-inline"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <button class="btn btn-sm btn-outline-success" title="Tandai selesai"><i class="bi bi-check2"></i></button>
                    </form>
                <?php endif; ?>
                <a href="<?php echo e(route('jadwal-pakan.edit', $f)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="<?php echo e(route('jadwal-pakan.destroy', $f)); ?>" class="d-inline" onsubmit="return confirm('Hapus jadwal pakan ini?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada jadwal pakan.</td></tr>
    <?php endif; ?>
    </tbody>
</table></div></div>
<div class="mt-3"><?php echo e($feedings->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pbo-laravel-10-perikanan\resources\views/feedings/index.blade.php ENDPATH**/ ?>