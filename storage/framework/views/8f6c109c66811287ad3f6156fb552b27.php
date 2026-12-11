<?php $__env->startSection('title', 'Halaman 2 — Pemetaan 14 Materi'); ?>
<?php $__env->startSection('content'); ?>
<?php echo $__env->make('tugas._style', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php ($lebar = [12, 28, 42, 38, 32]); ?>
<div class="xl-wrap">
    <table class="xl-table" style="width: <?php echo e(array_sum(array_map(fn ($c) => $c * 7 + 5, $lebar))); ?>px">
        <colgroup>
            <?php $__currentLoopData = $lebar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><col style="width: <?php echo e($c * 7 + 5); ?>px"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </colgroup>
        <tr><td colspan="5" class="xl-title"><?php echo e($data['judul']); ?></td></tr>
        <tr><td colspan="5" class="xl-gap" style="height: 18px"></td></tr>
        <tr style="height: 26px">
            <?php $__currentLoopData = $data['header']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th class="xl-head"><?php echo e($h); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tr>
        <?php $__currentLoopData = $data['baris']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $baris): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr class="<?php echo e($i % 2 === 0 ? 'xl-odd' : 'xl-even'); ?>" style="height: 30px">
                <td class="xl-center xl-bold"><?php echo e($baris[0]); ?></td>
                <td class="xl-bold"><?php echo e($baris[1]); ?></td>
                <td><?php echo e($baris[2]); ?></td>
                <td><?php echo e($baris[3]); ?></td>
                <td><?php echo e($baris[4]); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pbo-laravel-10-perikanan\resources\views/tugas/pemetaan.blade.php ENDPATH**/ ?>