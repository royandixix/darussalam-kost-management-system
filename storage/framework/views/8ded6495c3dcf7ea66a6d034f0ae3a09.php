<?php $__env->startSection('title', 'Laporan Kerusakan'); ?>

<?php $__env->startSection('hide_page_header'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('hide_page_footer'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .maintenance-content {
        padding-top: 180px;
        padding-bottom: 40px;
    }

    @media (max-width: 991.98px) {
        .maintenance-content {
            padding-top: 140px;
        }
    }

    @media (max-width: 575.98px) {
        .maintenance-content {
            padding-top: 120px;
            padding-bottom: 30px;
        }

        .maintenance-header {
            align-items: flex-start !important;
        }

        .maintenance-header .btn {
            width: 100%;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container maintenance-content">
    <div class="maintenance-header d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="mb-1">Laporan Kerusakan</h2>

            <p class="text-muted mb-0">
                Pantau seluruh laporan kerusakan dan perkembangan perbaikannya.
            </p>
        </div>

        <a
            href="<?php echo e(route('user.maintenance.create')); ?>"
            class="btn btn-primary"
        >
            Buat Laporan
        </a>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
        <div class="alert alert-danger">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <li><?php echo e($error); ?></li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </ul>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reports->isEmpty()): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <h5 class="mb-2">
                    Belum ada laporan kerusakan
                </h5>

                <p class="text-muted mb-3">
                    Silakan buat laporan apabila terdapat fasilitas yang mengalami kerusakan.
                </p>

                <a
                    href="<?php echo e(route('user.maintenance.create')); ?>"
                    class="btn btn-primary"
                >
                    Buat Laporan Pertama
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
                                <div>
                                    <h5 class="mb-1">
                                        <?php echo e($report->title); ?>

                                    </h5>

                                    <div class="text-muted small">
                                        Kamar <?php echo e($report->room?->room_number ?? '-'); ?>

                                        •
                                        <?php echo e($report->created_at?->format('d M Y H:i') ?? '-'); ?>

                                    </div>
                                </div>

                                <div class="d-flex gap-2 flex-wrap">
                                    <span class="badge bg-<?php echo e(match($report->priority) {
                                        'high' => 'danger',
                                        'medium' => 'warning text-dark',
                                        default => 'secondary',
                                    }); ?>">
                                        <?php echo e(match($report->priority) {
                                            'high' => 'Prioritas Tinggi',
                                            'medium' => 'Prioritas Sedang',
                                            default => 'Prioritas Rendah',
                                        }); ?>

                                    </span>

                                    <span class="badge bg-<?php echo e(match($report->status) {
                                        'rejected' => 'danger',
                                        'completed' => 'success',
                                        'in_progress' => 'primary',
                                        'assigned' => 'info text-dark',
                                        default => 'secondary',
                                    }); ?>">
                                        <?php echo e(match($report->status) {
                                            'rejected' => 'Ditolak',
                                            'completed' => 'Selesai',
                                            'in_progress' => 'Sedang Dikerjakan',
                                            'assigned' => 'Ditugaskan',
                                            default => 'Menunggu',
                                        }); ?>

                                    </span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="text-muted small mb-1">
                                    Deskripsi Kerusakan
                                </div>

                                <div>
                                    <?php echo e($report->description); ?>

                                </div>
                            </div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($report->photo): ?>
                                <div class="mb-3">
                                    <div class="text-muted small mb-2">
                                        Foto Kerusakan
                                    </div>

                                    <img
                                        src="<?php echo e(asset('storage/' . $report->photo)); ?>"
                                        alt="Foto Kerusakan"
                                        class="img-fluid rounded border"
                                        style="max-height: 260px;"
                                    >
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($report->status === 'rejected'): ?>
                                <div class="alert alert-danger mb-3">
                                    <strong>Laporan Ditolak oleh Admin</strong>
                                    <div>Alasan: <?php echo e($report->rejection_reason ?: 'Tidak ada keterangan'); ?></div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <div class="text-muted small mb-1">
                                        Teknisi
                                    </div>

                                    <div class="fw-semibold">
                                        <?php echo e($report->assignedTechnician?->name ?? 'Belum ditugaskan'); ?>

                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="text-muted small mb-1">
                                        Status Terakhir
                                    </div>

                                    <div class="fw-semibold">
                                        <?php echo e(match($report->status) {
                                            'rejected' => 'Laporan ditolak oleh admin',
                                            'completed' => 'Perbaikan selesai',
                                            'in_progress' => 'Sedang dalam proses perbaikan',
                                            'assigned' => 'Teknisi sudah ditugaskan',
                                            default => 'Menunggu penanganan admin',
                                        }); ?>

                                    </div>
                                </div>
                            </div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($report->updates->isNotEmpty()): ?>
                                <div class="mt-4">
                                    <h6 class="mb-3">
                                        Riwayat Catatan Teknisi
                                    </h6>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $report->updates->sortByDesc('created_at'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $update): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <div class="border rounded p-3 mb-2 bg-light">
                                            <div class="d-flex justify-content-between gap-3 flex-wrap mb-2">
                                                <strong>
                                                    <?php echo e($update->technician?->name ?? 'Teknisi'); ?>

                                                </strong>

                                                <small class="text-muted">
                                                    <?php echo e($update->created_at?->format('d M Y H:i') ?? '-'); ?>

                                                </small>
                                            </div>

                                            <div class="mb-2">
                                                <?php echo e($update->note); ?>

                                            </div>

                                            <span class="badge bg-<?php echo e(match($update->status) {
                                                'completed' => 'success',
                                                'in_progress' => 'primary',
                                                'assigned' => 'info text-dark',
                                                default => 'secondary',
                                            }); ?>">
                                                <?php echo e(match($update->status) {
                                                    'completed' => 'Selesai',
                                                    'in_progress' => 'Sedang Dikerjakan',
                                                    'assigned' => 'Ditugaskan',
                                                    default => ucfirst($update->status),
                                                }); ?>

                                            </span>
                                        </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($report->status === 'pending'): ?>
                                <div class="mt-3">
                                    <a
                                        href="<?php echo e(route('user.maintenance.edit', $report)); ?>"
                                        class="btn btn-outline-primary btn-sm"
                                    >
                                        Edit Laporan
                                    </a>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/user/maintenance/index.blade.php ENDPATH**/ ?>