<?php $__env->startSection('title', 'Benih Ikan'); ?>
<?php $__env->startSection('content'); ?>
<?php use \App\Support\Format; ?>
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2">
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" class="form-control" style="width:230px" placeholder="Cari nama / spesies / supplier">
        <select name="jenis_air" class="form-select" style="width:150px">
            <option value="">Semua jenis air</option>
            <?php $__currentLoopData = \App\Domain\Pond\PondFactory::jenisOptions(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($k); ?>" <?php if(request('jenis_air') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button>
        <a href="<?php echo e(route('benih.index')); ?>" class="btn btn-outline-secondary">Reset</a>
    </form>
    <a href="<?php echo e(route('benih.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Benih</a>
</div>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>Nama</th><th>Jenis Air</th><th>Supplier</th><th class="text-end">Harga/ekor</th><th class="text-end">Masa (hari)</th><th class="text-end">Target Bobot</th><th class="text-end">SR</th><th class="text-end">FCR</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $seeds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $seed): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td class="fw-semibold"><?php echo e($seed->nama); ?><div class="small text-muted fst-italic"><?php echo e($seed->spesies); ?></div></td>
            <td><?php echo e($seed->jenisLabel()); ?></td>
            <td><?php echo e($seed->supplier ?: '—'); ?></td>
            <td class="text-end"><?php echo e(Format::rupiah($seed->harga_per_ekor)); ?></td>
            <td class="text-end"><?php echo e($seed->masa_pemeliharaan_hari); ?></td>
            <td class="text-end"><?php echo e(Format::angka($seed->target_bobot_panen_g, 0)); ?> g</td>
            <td class="text-end"><?php echo e(Format::angka($seed->target_survival_rate, 0)); ?>%</td>
            <td class="text-end"><?php echo e(Format::angka($seed->target_fcr, 2)); ?></td>
            <td class="text-end text-nowrap">
                <a href="<?php echo e(route('benih.edit', $seed)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <?php if(auth()->user()->isAdmin()): ?>
                    <form method="POST" action="<?php echo e(route('benih.destroy', $seed)); ?>" class="d-inline" onsubmit="return confirm('Hapus benih <?php echo e($seed->nama); ?>?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="9" class="text-center text-muted py-4">Belum ada data benih.</td></tr>
    <?php endif; ?>
    </tbody>
</table></div></div>
<div class="mt-3"><?php echo e($seeds->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pbo-laravel-10-perikanan\resources\views/seeds/index.blade.php ENDPATH**/ ?>