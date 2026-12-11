<?php $__env->startSection('title', 'Halaman 3 — Penilaian & Ringkasan'); ?>
<?php $__env->startSection('content'); ?>
<?php echo $__env->make('tugas._style', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php ($lebar = [32, 12, 48, 4, 42, 16, 14]); ?>
<?php ($px = fn ($c) => $c * 7 + 5); ?>
<div class="xl-wrap">
    <table class="xl-table" style="width: <?php echo e(array_sum(array_map($px, $lebar))); ?>px">
        <colgroup>
            <?php $__currentLoopData = $lebar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><col style="width: <?php echo e($px($c)); ?>px"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </colgroup>
        <tr><td colspan="7" class="xl-title"><?php echo e($data['judul']); ?></td></tr>
        <tr><td colspan="7" class="xl-gap" style="height: 18px"></td></tr>
        <tr style="height: 24px">
            <?php $__currentLoopData = $data['header_nilai']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th class="xl-head"><?php echo e($h); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <th class="xl-gap"></th>
            <?php $__currentLoopData = $data['header_kelompok']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th class="xl-head"><?php echo e($h); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tr>
        <?php $__currentLoopData = $data['komponen']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php ($kelas = $i % 2 === 0 ? 'xl-odd' : 'xl-even'); ?>
            <tr class="<?php echo e($kelas); ?>" style="height: 24px">
                <td><?php echo e($k[0]); ?></td>
                <td class="xl-center xl-bold"><?php echo e(round($k[1] * 100)); ?>%</td>
                <td><?php echo e($k[2]); ?></td>
                <td class="xl-gap"></td>
                <?php if(isset($data['kelompok'][$i])): ?>
                    <td><?php echo e($data['kelompok'][$i][0]); ?></td>
                    <td class="xl-center xl-bold"><?php echo e(number_format($data['kelompok'][$i][1], 0, ',', '.')); ?></td>
                    <td class="xl-center xl-bold"><?php echo e(number_format($data['kelompok'][$i][2], 0, ',', '.')); ?></td>
                <?php else: ?>
                    <td class="xl-total" style="text-align: right"><?php echo e($data['total_kelompok'][0]); ?></td>
                    <td class="xl-total xl-center"><?php echo e($data['total_kelompok'][1]); ?></td>
                    <td class="xl-total xl-center"><?php echo e($data['total_kelompok'][2]); ?></td>
                <?php endif; ?>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <tr style="height: 24px">
            <td class="xl-total" style="text-align: right"><?php echo e($data['total_nilai'][0]); ?></td>
            <td class="xl-total xl-center"><?php echo e(round($data['total_nilai'][1] * 100)); ?>%</td>
            <td class="xl-total xl-note"><?php echo e($data['total_nilai'][2]); ?></td>
            <td class="xl-gap"></td><td class="xl-gap"></td><td class="xl-gap"></td><td class="xl-gap"></td>
        </tr>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pbo-laravel-10-perikanan\resources\views/tugas/penilaian.blade.php ENDPATH**/ ?>