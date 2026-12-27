<?php $__env->startSection('title', 'Feedback Saya'); ?>

<?php $__env->startSection('page_header', 'Feedback Saya'); ?>

<?php $__env->startSection('page_subtitle', 'Daftar penilaian dan masukan yang sudah kamu kirim'); ?>

<?php $__env->startSection('content'); ?>

<div class="section">
    <div class="container">

        <div class="row mb-5 align-items-center">
            <div class="col-12 col-lg-7 mb-4 mb-lg-0">
                <h2 class="font-weight-bold text-primary heading">
                    Riwayat Feedback
                </h2>

                <p class="text-dark mb-0">
                    Lihat feedback, rating, dan masukan yang sudah kamu kirim untuk Darussalam Kost.
                </p>
            </div>

            <div class="col-12 col-lg-5 text-lg-end">
                <a href="<?php echo e(route('user.feedback.create')); ?>" class="btn btn-primary text-white py-3 px-4">
                    Tulis Feedback
                </a>
            </div>
        </div>

        <div class="row mb-5">

            <div class="col-12 col-md-4 mb-4">
                <div class="box-feature h-100">
                    <span class="flaticon-house"></span>

                    <h3 class="mb-3">
                        <?php echo e($totalFeedback ?? 0); ?>

                    </h3>

                    <p class="mb-2">
                        Total Feedback
                    </p>

                    <p class="text-dark mb-0">
                        Jumlah feedback yang sudah kamu kirim.
                    </p>
                </div>
            </div>

            <div class="col-12 col-md-4 mb-4">
                <div class="box-feature h-100">
                    <span class="flaticon-building"></span>

                    <h3 class="mb-3">
                        <?php echo e($averageRating ?? 0); ?>

                    </h3>

                    <p class="mb-2">
                        Rata-rata Rating
                    </p>

                    <p class="text-dark mb-0">
                        Nilai rata-rata dari penilaian kamu.
                    </p>
                </div>
            </div>

            <div class="col-12 col-md-4 mb-4">
                <div class="box-feature h-100">
                    <span class="flaticon-house-1"></span>

                    <h3 class="mb-3">
                        <?php echo e($publishedFeedback ?? 0); ?>

                    </h3>

                    <p class="mb-2">
                        Dipublikasikan
                    </p>

                    <p class="text-dark mb-0">
                        Feedback yang dapat ditampilkan oleh admin.
                    </p>
                </div>
            </div>

        </div>

        <div class="row">

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $feedbacks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feedback): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                <div class="col-12 col-lg-6 mb-4">
                    <div class="box-feature h-100">

                        <div class="d-flex justify-content-between align-items-start gap-3 mb-4 flex-wrap">
                            <div>
                                <span class="d-block text-black-50 mb-1">
                                    Feedback #<?php echo e($feedback->id); ?>

                                </span>

                                <h3 class="mb-0">
                                    Kamar <?php echo e($feedback->booking?->room?->room_number ?? '-'); ?>

                                </h3>
                            </div>

                            <div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($feedback->is_published): ?>
                                    <span class="badge bg-success rounded-0">
                                        Dipublikasikan
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary rounded-0">
                                        Menunggu Review
                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <span class="d-block text-black-50 mb-2">
                                Rating
                            </span>

                            <div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = 1; $i <= 5; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($i <= $feedback->rating): ?>
                                        <span class="icon-star text-warning"></span>
                                    <?php else: ?>
                                        <span class="icon-star text-black-50"></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                                <strong class="ms-2">
                                    <?php echo e($feedback->rating); ?>/5
                                </strong>
                            </div>
                        </div>

                        <div class="mb-3">
                            <span class="d-block text-black-50">
                                Komentar
                            </span>

                            <p class="text-dark mb-0">
                                <?php echo e($feedback->comment); ?>

                            </p>
                        </div>

                        <div class="mb-3">
                            <span class="d-block text-black-50">
                                Tanggal Feedback
                            </span>

                            <strong>
                                <?php echo e($feedback->created_at->format('d M Y')); ?>

                            </strong>
                        </div>

                        <div>
                            <span class="d-block text-black-50 mb-2">
                                Status Booking
                            </span>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($feedback->booking?->status === 'pending'): ?>
                                <span class="badge bg-warning text-dark rounded-0">
                                    Menunggu
                                </span>
                            <?php elseif($feedback->booking?->status === 'approved'): ?>
                                <span class="badge bg-success rounded-0">
                                    Disetujui
                                </span>
                            <?php elseif($feedback->booking?->status === 'rejected'): ?>
                                <span class="badge bg-danger rounded-0">
                                    Ditolak
                                </span>
                            <?php elseif($feedback->booking?->status === 'completed'): ?>
                                <span class="badge bg-primary rounded-0">
                                    Selesai
                                </span>
                            <?php else: ?>
                                <span class="badge bg-secondary rounded-0">
                                    -
                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                    </div>
                </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                <div class="col-12">
                    <div class="box-feature text-center">
                        <span class="flaticon-house-1"></span>

                        <h3 class="mb-3">
                            Belum Ada Feedback
                        </h3>

                        <p class="text-dark mb-4">
                            Kamu belum pernah memberikan feedback. Setelah booking disetujui atau selesai, kamu bisa memberikan penilaian dan masukan.
                        </p>

                        <a href="<?php echo e(route('user.feedback.create')); ?>" class="btn btn-primary text-white py-3 px-4">
                            Beri Feedback Sekarang
                        </a>
                    </div>
                </div>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/user/feedback/index.blade.php ENDPATH**/ ?>