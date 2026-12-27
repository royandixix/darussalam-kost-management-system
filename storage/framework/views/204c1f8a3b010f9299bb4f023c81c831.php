<?php $__env->startSection('title', 'Detail Booking'); ?>

<?php $__env->startSection('page_header', 'Detail Booking'); ?>

<?php $__env->startSection('page_subtitle', 'Informasi lengkap pemesanan kamar kamu'); ?>

<?php $__env->startSection('content'); ?>

<div class="section">
    <div class="container">

        <div class="row mb-5 align-items-center">
            <div class="col-12 col-lg-7 mb-4 mb-lg-0">
                <h2 class="font-weight-bold text-primary heading">
                    Detail Booking #<?php echo e($booking->id); ?>

                </h2>

                <p class="text-dark mb-0">
                    Lihat informasi kamar, status booking, pembayaran, dan feedback untuk pemesanan ini.
                </p>
            </div>

            <div class="col-12 col-lg-5 text-lg-end">
                <a href="<?php echo e(route('user.bookings.index')); ?>" class="btn btn-outline-primary py-3 px-4">
                    Kembali ke Booking
                </a>
            </div>
        </div>

        <div class="row">

            <div class="col-12 col-lg-4 mb-4">
                <div class="box-feature h-100">

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($booking->room?->photo): ?>
                        <img 
                            src="<?php echo e(asset('storage/' . $booking->room->photo)); ?>" 
                            alt="Kamar <?php echo e($booking->room->room_number); ?>"
                            class="img-fluid mb-4"
                        >
                    <?php else: ?>
                        <span class="flaticon-house"></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <h3 class="mb-3">
                        Kamar <?php echo e($booking->room->room_number ?? '-'); ?>

                    </h3>

                    <div class="mb-3">
                        <span class="d-block text-black-50">
                            Harga Per Bulan
                        </span>

                        <strong>
                            Rp <?php echo e(number_format($booking->room->price ?? 0, 0, ',', '.')); ?>

                        </strong>
                    </div>

                    <div class="mb-3">
                        <span class="d-block text-black-50">
                            Kapasitas
                        </span>

                        <strong>
                            <?php echo e($booking->room->capacity ?? '-'); ?> orang
                        </strong>
                    </div>

                    <div class="mb-3">
                        <span class="d-block text-black-50">
                            Ukuran
                        </span>

                        <strong>
                            <?php echo e($booking->room->size ?? '-'); ?> m²
                        </strong>
                    </div>

                    <div>
                        <span class="d-block text-black-50">
                            Fasilitas
                        </span>

                        <p class="text-dark mb-0">
                            <?php echo e($booking->room->facilities ?? '-'); ?>

                        </p>
                    </div>

                </div>
            </div>

            <div class="col-12 col-lg-8 mb-4">
                <div class="box-feature h-100">

                    <span class="flaticon-building"></span>

                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                        <div>
                            <h3 class="mb-1">
                                Informasi Booking
                            </h3>

                            <p class="text-dark mb-0">
                                Data pemesanan kamar yang sudah kamu ajukan.
                            </p>
                        </div>

                        <div>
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

                    <div class="row">

                        <div class="col-12 col-md-6 mb-4">
                            <span class="d-block text-black-50">
                                Tanggal Masuk
                            </span>

                            <strong>
                                <?php echo e($booking->check_in_date ? $booking->check_in_date->format('d M Y') : '-'); ?>

                            </strong>
                        </div>

                        <div class="col-12 col-md-6 mb-4">
                            <span class="d-block text-black-50">
                                Lama Sewa
                            </span>

                            <strong>
                                <?php echo e($booking->duration_month); ?> bulan
                            </strong>
                        </div>

                        <div class="col-12 col-md-6 mb-4">
                            <span class="d-block text-black-50">
                                Total Biaya
                            </span>

                            <h4 class="text-primary mb-0">
                                Rp <?php echo e(number_format($booking->total_price, 0, ',', '.')); ?>

                            </h4>
                        </div>

                        <div class="col-12 col-md-6 mb-4">
                            <span class="d-block text-black-50">
                                Tanggal Booking
                            </span>

                            <strong>
                                <?php echo e($booking->created_at->format('d M Y H:i')); ?>

                            </strong>
                        </div>

                    </div>

                    <hr>

                    <h3 class="mb-4">
                        Informasi Pembayaran
                    </h3>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($booking->payment): ?>

                        <div class="row">

                            <div class="col-12 col-md-6 mb-4">
                                <span class="d-block text-black-50">
                                    Metode Pembayaran
                                </span>

                                <strong>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($booking->payment->payment_method === 'bank_transfer'): ?>
                                        Transfer Bank
                                    <?php elseif($booking->payment->payment_method === 'qris'): ?>
                                        QRIS
                                    <?php elseif($booking->payment->payment_method === 'cod'): ?>
                                        COD / Bayar di Tempat
                                    <?php else: ?>
                                        -
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </strong>
                            </div>

                            <div class="col-12 col-md-6 mb-4">
                                <span class="d-block text-black-50">
                                    Status Pembayaran
                                </span>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($booking->payment->status === 'pending'): ?>
                                    <span class="badge bg-warning text-dark rounded-0">
                                        Menunggu Verifikasi
                                    </span>
                                <?php elseif($booking->payment->status === 'verified'): ?>
                                    <span class="badge bg-success rounded-0">
                                        Terverifikasi
                                    </span>
                                <?php elseif($booking->payment->status === 'rejected'): ?>
                                    <span class="badge bg-danger rounded-0">
                                        Ditolak
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary rounded-0">
                                        <?php echo e($booking->payment->status); ?>

                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="col-12 col-md-6 mb-4">
                                <span class="d-block text-black-50">
                                    Nama Pengirim
                                </span>

                                <strong>
                                    <?php echo e($booking->payment->sender_name ?? '-'); ?>

                                </strong>
                            </div>

                            <div class="col-12 col-md-6 mb-4">
                                <span class="d-block text-black-50">
                                    Bank / Aplikasi Pengirim
                                </span>

                                <strong>
                                    <?php echo e($booking->payment->sender_bank ?? '-'); ?>

                                </strong>
                            </div>

                            <div class="col-12 col-md-6 mb-4">
                                <span class="d-block text-black-50">
                                    Tanggal Pembayaran
                                </span>

                                <strong>
                                    <?php echo e($booking->payment->payment_date ? $booking->payment->payment_date->format('d M Y H:i') : '-'); ?>

                                </strong>
                            </div>

                            <div class="col-12 col-md-6 mb-4">
                                <span class="d-block text-black-50">
                                    Bukti Pembayaran
                                </span>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($booking->payment->payment_proof): ?>
                                    <a href="<?php echo e(asset('storage/' . $booking->payment->payment_proof)); ?>" target="_blank" class="btn btn-primary py-2 px-3">
                                        Lihat Bukti
                                    </a>
                                <?php else: ?>
                                    <span class="badge bg-secondary rounded-0">
                                        Tidak Ada Bukti
                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($booking->payment->note): ?>
                            <div class="mb-4">
                                <span class="d-block text-black-50">
                                    Catatan Admin
                                </span>

                                <p class="text-dark mb-0">
                                    <?php echo e($booking->payment->note); ?>

                                </p>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($booking->payment->status === 'rejected'): ?>
                            <a href="<?php echo e(route('user.payments.create')); ?>" class="btn btn-outline-primary py-3 px-4">
                                Upload Ulang Pembayaran
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php else: ?>

                        <div class="text-center py-4">
                            <h4 class="text-primary mb-3">
                                Belum Ada Pembayaran
                            </h4>

                            <p class="text-dark mb-4">
                                Booking ini belum memiliki data pembayaran.
                            </p>

                            <a href="<?php echo e(route('user.payments.create')); ?>" class="btn btn-primary text-white py-3 px-4">
                                Upload Bukti Pembayaran
                            </a>
                        </div>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>
            </div>

        </div>

        <div class="row">

            <div class="col-12">
                <div class="box-feature">

                    <span class="flaticon-house-1"></span>

                    <h3 class="mb-4">
                        Feedback Booking
                    </h3>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($booking->feedback): ?>

                        <div class="mb-3">
                            <span class="d-block text-black-50 mb-2">
                                Rating
                            </span>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = 1; $i <= 5; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($i <= $booking->feedback->rating): ?>
                                    <span class="icon-star text-warning"></span>
                                <?php else: ?>
                                    <span class="icon-star text-black-50"></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                            <strong class="ms-2">
                                <?php echo e($booking->feedback->rating); ?>/5
                            </strong>
                        </div>

                        <div class="mb-3">
                            <span class="d-block text-black-50">
                                Komentar
                            </span>

                            <p class="text-dark mb-0">
                                <?php echo e($booking->feedback->comment); ?>

                            </p>
                        </div>

                        <div>
                            <span class="d-block text-black-50">
                                Tanggal Feedback
                            </span>

                            <strong>
                                <?php echo e($booking->feedback->created_at->format('d M Y')); ?>

                            </strong>
                        </div>

                    <?php else: ?>

                        <p class="text-dark mb-4">
                            Kamu belum memberikan feedback untuk booking ini.
                        </p>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($booking->status, ['approved', 'completed'])): ?>
                            <a href="<?php echo e(route('user.feedback.create')); ?>" class="btn btn-primary text-white py-3 px-4">
                                Beri Feedback
                            </a>
                        <?php else: ?>
                            <button type="button" class="btn btn-outline-primary py-3 px-4" disabled>
                                Feedback Belum Tersedia
                            </button>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>
            </div>

        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/user/bookings/show.blade.php ENDPATH**/ ?>