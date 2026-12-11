<?php $__env->startSection('title', 'Siklus '.$cycle->kode); ?>
<?php $__env->startSection('content'); ?>
<?php use \App\Support\Format; ?>
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card shadow-sm mb-3"><div class="card-body">
            <div class="d-flex justify-content-between"><h5 class="mb-0"><?php echo e($cycle->kode); ?></h5><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $cycle->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($cycle->status)]); ?>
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
            <div class="text-muted mb-3"><?php echo e($cycle->pond->nama); ?> · <?php echo e($cycle->fishSeed->nama); ?></div>
            <dl class="row mb-0 small">
                <dt class="col-6">Tanggal tebar</dt><dd class="col-6"><?php echo e(Format::tanggal($cycle->tanggal_tebar)); ?></dd>
                <dt class="col-6">Jumlah tebar</dt><dd class="col-6"><?php echo e(Format::angka($cycle->jumlah_tebar)); ?> ekor</dd>
                <dt class="col-6">Bobot awal</dt><dd class="col-6"><?php echo e($cycle->bobot_awal_g); ?> g</dd>
                <dt class="col-6">Target harga</dt><dd class="col-6"><?php echo e(Format::rupiah($cycle->harga_jual_per_kg)); ?>/kg</dd>
                <?php if (! ($cycle->isAktif())): ?>
                    <dt class="col-6">Tanggal panen</dt><dd class="col-6"><?php echo e(Format::tanggal($cycle->tanggal_panen)); ?></dd>
                    <dt class="col-6">Hasil panen</dt><dd class="col-6"><?php echo e(Format::kg($cycle->hasil_panen_kg)); ?></dd>
                    <dt class="col-6">FCR aktual</dt><dd class="col-6"><?php echo e($cycle->fcrAktual() ?? '—'); ?></dd>
                    <dt class="col-6">Stok belum terdistribusi</dt><dd class="col-6 fw-bold"><?php echo e(Format::kg($stok)); ?></dd>
                <?php endif; ?>
            </dl>
            <?php if($cycle->catatan): ?><p class="small text-muted mt-2 mb-0"><?php echo e($cycle->catatan); ?></p><?php endif; ?>
        </div></div>

        <?php if($cycle->isAktif()): ?>
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold"><i class="bi bi-basket me-1"></i>Catat Panen</div>
                <div class="card-body">
                    <form method="POST" action="<?php echo e(route('siklus.panen', $cycle)); ?>">
                        <?php echo csrf_field(); ?>
                        <?php if (isset($component)) { $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input','data' => ['name' => 'tanggal_panen','label' => 'Tanggal Panen','type' => 'date','value' => now()->format('Y-m-d'),'required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'tanggal_panen','label' => 'Tanggal Panen','type' => 'date','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(now()->format('Y-m-d')),'required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1)): ?>
<?php $attributes = $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1; ?>
<?php unset($__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1)): ?>
<?php $component = $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1; ?>
<?php unset($__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1); ?>
<?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input','data' => ['name' => 'hasil_panen_kg','label' => 'Hasil Panen (kg)','type' => 'number','step' => '0.01','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'hasil_panen_kg','label' => 'Hasil Panen (kg)','type' => 'number','step' => '0.01','required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1)): ?>
<?php $attributes = $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1; ?>
<?php unset($__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1)): ?>
<?php $component = $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1; ?>
<?php unset($__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1); ?>
<?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input','data' => ['name' => 'harga_jual_per_kg','label' => 'Harga Jual (Rp/kg)','type' => 'number','step' => '0.01','value' => $cycle->harga_jual_per_kg,'required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'harga_jual_per_kg','label' => 'Harga Jual (Rp/kg)','type' => 'number','step' => '0.01','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($cycle->harga_jual_per_kg),'required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1)): ?>
<?php $attributes = $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1; ?>
<?php unset($__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1)): ?>
<?php $component = $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1; ?>
<?php unset($__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1); ?>
<?php endif; ?>
                        <button class="btn btn-success" onclick="return confirm('Tutup siklus dan catat hasil panen?')"><i class="bi bi-check2-circle"></i> Simpan Panen</button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <a href="<?php echo e(route('distribusi.create', ['siklus' => $cycle->id])); ?>" class="btn btn-primary mb-3"><i class="bi bi-truck"></i> Catat Distribusi</a>
        <?php endif; ?>
        <a href="<?php echo e(route('siklus.index')); ?>" class="btn btn-outline-secondary">← Kembali</a>
        <?php if($cycle->isAktif()): ?><a href="<?php echo e(route('siklus.edit', $cycle)); ?>" class="btn btn-outline-primary">Ubah</a><?php endif; ?>
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-graph-up me-1"></i><?php echo e($cycle->isAktif() ? 'Estimasi Panen' : 'Kondisi Saat Panen'); ?></div>
            <div class="card-body">
                <div class="progress mb-2" style="height: 12px"><div class="progress-bar bg-info" style="width: <?php echo e($estimate->progresPersen); ?>%"></div></div>
                <div class="small text-muted mb-3">Umur <?php echo e($estimate->umurHari); ?> hari · progres <?php echo e($estimate->progresPersen); ?>%</div>
                <div class="row g-2 text-center">
                    <div class="col-6 col-md-3"><div class="border rounded p-2"><div class="small text-muted">Bobot rata-rata</div><div class="fw-bold"><?php echo e(Format::angka($estimate->bobotSaatIniGram, 1)); ?> g</div></div></div>
                    <div class="col-6 col-md-3"><div class="border rounded p-2"><div class="small text-muted">Ikan hidup</div><div class="fw-bold"><?php echo e(Format::angka($estimate->jumlahHidup)); ?></div></div></div>
                    <div class="col-6 col-md-3"><div class="border rounded p-2"><div class="small text-muted">Biomassa</div><div class="fw-bold"><?php echo e(Format::kg($estimate->biomassaSaatIniKg, 0)); ?></div></div></div>
                    <div class="col-6 col-md-3"><div class="border rounded p-2"><div class="small text-muted">Sisa hari</div><div class="fw-bold"><?php echo e($estimate->sisaHari); ?></div></div></div>
                </div>
                <hr>
                <div class="row small">
                    <div class="col-md-4"><span class="text-muted">Estimasi tanggal panen</span><div class="fw-semibold"><?php echo e(Format::tanggal($estimate->tanggalPanen)); ?></div></div>
                    <div class="col-md-4"><span class="text-muted">Estimasi hasil panen</span><div class="fw-semibold"><?php echo e(Format::kg($estimate->biomassaPanenKg, 0)); ?></div></div>
                    <div class="col-md-4"><span class="text-muted">Estimasi pendapatan</span><div class="fw-semibold"><?php echo e(Format::rupiah($estimate->pendapatan)); ?></div></div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><i class="bi bi-calendar-check me-1"></i>Jadwal Pakan Terbaru</span>
                <?php if($cycle->isAktif()): ?>
                    <form method="POST" action="<?php echo e(route('siklus.generate-pakan', $cycle)); ?>"><?php echo csrf_field(); ?>
                        <button class="btn btn-sm btn-outline-primary"><i class="bi bi-magic"></i> Buat Jadwal Hari Ini</button>
                    </form>
                <?php endif; ?>
            </div>
            <ul class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $cycle->feedingSchedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><?php echo e(Format::tanggal($f->tanggal)); ?> <?php echo e($f->jam); ?> · <?php echo e($f->jenis_pakan); ?> · <?php echo e(Format::kg($f->jumlah_kg)); ?></span>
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
                    <li class="list-group-item text-muted">Belum ada jadwal pakan.</li>
                <?php endif; ?>
            </ul>
        </div>

        <?php if (! ($cycle->isAktif())): ?>
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-semibold"><i class="bi bi-truck me-1"></i>Distribusi Hasil Panen</div>
                <ul class="list-group list-group-flush">
                    <?php $__empty_1 = true; $__currentLoopData = $cycle->distributions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><?php echo e($d->tujuan); ?> · <?php echo e(Format::kg($d->jumlah_kg)); ?> · <?php echo e($d->totalNilaiRupiah()); ?></span>
                            <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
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
<?php endif; ?>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <li class="list-group-item text-muted">Belum ada distribusi.</li>
                    <?php endif; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pbo-laravel-10-perikanan\resources\views/cycles/show.blade.php ENDPATH**/ ?>