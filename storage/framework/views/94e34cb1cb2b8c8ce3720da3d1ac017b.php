<?php $__env->startSection('title', 'Halaman 1 — Proyek No. 10'); ?>
<?php $__env->startSection('content'); ?>
<?php echo $__env->make('tugas._style', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php ($lebar = [6, 34, 38, 44, 46, 31, 15, 25, 10, 32, 30, 16, 18, 28]); ?>
<?php ($px = fn ($c) => $c * 7 + 5); ?>
<p class="text-muted small mb-2">Sheet “Daftar 37 Website” — baris No. 10 (nama pada kolom <em>Kelompok Tema</em>: GUSTAVE DEWANGGA).</p>
<div class="xl-wrap">
    <table class="xl-table" style="width: <?php echo e(array_sum(array_map($px, $lebar))); ?>px">
        <colgroup>
            <?php $__currentLoopData = $lebar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><col style="width: <?php echo e($px($c)); ?>px"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </colgroup>
        <tr><td colspan="14" class="xl-title"><?php echo e($data['judul']); ?></td></tr>
        <tr><td colspan="14" class="xl-subtitle"><?php echo e($data['subjudul']); ?></td></tr>
        <tr><td colspan="14" class="xl-gap" style="height: 14px"></td></tr>
        <tr style="height: 44px">
            <?php $__currentLoopData = $data['kolom']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$header, $nilai]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th class="xl-head"><?php echo e($header); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tr>
        <tr class="xl-even" style="height: 48px">
            <?php $__currentLoopData = $data['kolom']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => [$header, $nilai]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <td class="<?php echo e(in_array($i, [0, 2, 12], true) ? 'xl-bold' : ''); ?> <?php echo e(in_array($i, [0, 11, 12], true) ? 'xl-center' : ''); ?>">
                    <?php if($nilai === '' || $nilai === null): ?><span class="xl-empty">—</span><?php else: ?><?php echo e($nilai); ?><?php endif; ?>
                </td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tr>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pbo-laravel-10-perikanan\resources\views/tugas/profil.blade.php ENDPATH**/ ?>