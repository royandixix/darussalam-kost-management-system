<?php $__env->startSection('title', 'Booking Saya'); ?>

<?php $__env->startSection('hide_page_header', true); ?>

<?php $__env->startSection('content'); ?>

<div class="section" style="padding-top: 140px;">
    <div class="container">

        <div class="row mb-5 align-items-center">
            <div class="col-12 col-lg-7 mb-4 mb-lg-0">
                <h2 class="font-weight-bold text-primary heading">
                    Booking Saya
                </h2>

                <p class="text-dark mb-0">
                    Daftar pemesanan kamar yang sudah kamu ajukan di Darussalam Kost.
                </p>
            </div>

            <div class="col-12 col-lg-5 text-lg-end">
                <a href="<?php echo e(route('user.rooms.index')); ?>" class="btn btn-primary text-white py-3 px-4">
                    Cari Kamar Lagi
                </a>
            </div>
        </div>

        <div class="row">

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                <div class="col-12 mb-4">
                    <div class="box-feature">

                        <div class="row align-items-center">

                            <div class="col-12 col-lg-2 mb-3 mb-lg-0">
                                <span class="d-block text-black-50 mb-1">
                                    Kode Booking
                                </span>

                                <h3 class="mb-0">
                                    #<?php echo e($booking->id); ?>

                                </h3>
                            </div>

                            <div class="col-12 col-lg-2 mb-3 mb-lg-0">
                                <span class="d-block text-black-50 mb-1">
                                    Kamar
                                </span>

                                <strong>
                                    Kamar <?php echo e($booking->room->room_number ?? '-'); ?>

                                </strong>
                            </div>

                            <div class="col-12 col-lg-2 mb-3 mb-lg-0">
                                <span class="d-block text-black-50 mb-1">
                                    Tanggal Masuk
                                </span>

                                <strong>
                                    <?php echo e($booking->check_in_date ? $booking->check_in_date->format('d M Y') : '-'); ?>

                                </strong>
                            </div>

                            <div class="col-12 col-lg-2 mb-3 mb-lg-0">
                                <span class="d-block text-black-50 mb-1">
                                    Lama Sewa
                                </span>

                                <strong>
                                    <?php echo e($booking->duration_month ?? '-'); ?> bulan
                                </strong>
                            </div>

                            <div class="col-12 col-lg-2 mb-3 mb-lg-0">
                                <span class="d-block text-black-50 mb-1">
                                    Total Biaya
                                </span>

                                <strong>
                                    Rp <?php echo e(number_format($booking->total_price ?? 0, 0, ',', '.')); ?>

                                </strong>
                            </div>

                            <div class="col-12 col-lg-2 mb-3 mb-lg-0 text-lg-end">
                                <span class="d-block text-black-50 mb-1">
                                    Status
                                </span>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($booking->status === 'pending'): ?>
                                    <span class="badge bg-warning text-dark rounded-0">
                                        Menunggu
                                    </span>
                                <?php elseif($booking->status === 'approved'): ?>
                                    <span class="badge bg-success rounded-0">
                                        Disetujui
                                    </span>
                                <?php elseif($booking->status === 'rejected'): ?>
                                    <span class="badge bg-danger rounded-0">
                                        Ditolak
                                    </span>
                                <?php elseif($booking->status === 'completed'): ?>
                                    <span class="badge bg-primary rounded-0">
                                        Selesai
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary rounded-0">
                                        <?php echo e($booking->status); ?>

                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                        </div>

                        <hr>

                        <div class="row align-items-center">
                            <div class="col-12 col-lg-8 mb-3 mb-lg-0">
                                <div class="row">
                                    <div class="col-12 col-md-4 mb-3 mb-md-0">
                                        <span class="d-block text-black-50">
                                            Tanggal Booking
                                        </span>

                                        <strong>
                                            <?php echo e($booking->created_at->format('d M Y')); ?>

                                        </strong>
                                    </div>

                                    <div class="col-12 col-md-4 mb-3 mb-md-0">
                                        <span class="d-block text-black-50">
                                            Kapasitas
                                        </span>

                                        <strong>
                                            <?php echo e($booking->room->capacity ?? '-'); ?> orang
                                        </strong>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <span class="d-block text-black-50">
                                            Ukuran Kamar
                                        </span>

                                        <strong>
                                            <?php echo e($booking->room->size ?? '-'); ?> m²
                                        </strong>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-lg-4 text-lg-end">
                                <a href="<?php echo e(route('user.bookings.show', $booking)); ?>" class="btn btn-primary py-2 px-3">
                                    Lihat Detail
                                </a>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($booking->payment && $booking->payment->status === 'rejected'): ?>
                                    <a href="<?php echo e(route('user.payments.create')); ?>" class="btn btn-outline-primary py-2 px-3">
                                        Upload Ulang
                                    </a>
                                <?php elseif(!$booking->payment): ?>
                                    <a href="<?php echo e(route('user.payments.create')); ?>" class="btn btn-outline-primary py-2 px-3">
                                        Upload Bukti
                                    </a>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                    </div>
                </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                <div class="col-12">
                    <div class="box-feature text-center">
                        <span class="flaticon-house"></span>

                        <h3 class="mb-3">
                            Belum Ada Booking
                        </h3>

                        <p class="text-dark mb-4">
                            Kamu belum mengajukan pemesanan kamar. Silakan cari kamar yang tersedia terlebih dahulu.
                        </p>

                        <a href="<?php echo e(route('user.rooms.index')); ?>" class="btn btn-primary text-white py-3 px-4">
                            Cari Kamar Sekarang
                        </a>
                    </div>
                </div>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/user/bookings/index.blade.php ENDPATH**/ ?>