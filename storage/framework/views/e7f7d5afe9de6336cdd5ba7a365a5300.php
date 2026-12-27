<?php $__env->startSection('title', 'Detail Kamar'); ?>

<?php $__env->startSection('hide_page_header', true); ?>

<?php $__env->startSection('content'); ?>

<div class="section" style="padding-top: 140px;">
    <div class="container">

        <div class="row mb-5 align-items-center">
            <div class="col-12 col-lg-7 mb-4 mb-lg-0">
                <h2 class="font-weight-bold text-primary heading">
                    Detail Kamar <?php echo e($room->room_number); ?>

                </h2>

                <p class="text-dark mb-0">
                    Cek informasi kamar sebelum melakukan checkout.
                </p>
            </div>

            <div class="col-12 col-lg-5 text-lg-end">
                <a href="<?php echo e(route('user.rooms.index')); ?>" class="btn btn-outline-primary py-3 px-4">
                    Kembali ke Cari Kamar
                </a>
            </div>
        </div>

        <div class="box-feature">
            <div class="row align-items-center">

                <div class="col-12 col-lg-5 mb-4 mb-lg-0">
                    <img 
                        src="<?php echo e($room->photo ? asset('storage/' . $room->photo) : asset('property-1.0.0/images/img_1.jpg')); ?>" 
                        alt="Kamar <?php echo e($room->room_number); ?>" 
                        class="img-fluid w-100"
                    >
                </div>

                <div class="col-12 col-lg-7">
                    <h3 class="text-primary mb-4">
                        Kamar <?php echo e($room->room_number); ?>

                    </h3>

                    <div class="mb-3">
                        <span class="d-block text-black-50">
                            Harga
                        </span>

                        <h3 class="text-primary mb-0">
                            Rp <?php echo e(number_format($room->price, 0, ',', '.')); ?>

                        </h3>
                    </div>

                    <div class="mb-3">
                        <span class="d-block text-black-50">
                            Kapasitas
                        </span>

                        <strong>
                            <?php echo e($room->capacity); ?> orang
                        </strong>
                    </div>

                    <div class="mb-3">
                        <span class="d-block text-black-50">
                            Ukuran
                        </span>

                        <strong>
                            <?php echo e($room->size); ?> m²
                        </strong>
                    </div>

                    <div class="mb-3">
                        <span class="d-block text-black-50">
                            Fasilitas
                        </span>

                        <p class="text-dark mb-0">
                            <?php echo e($room->facilities); ?>

                        </p>
                    </div>

                    <div class="mb-4">
                        <span class="d-block text-black-50">
                            Status
                        </span>

                        <strong>
                            <span class="badge bg-<?php echo e($room->statusColor()); ?> <?php echo e($room->statusColor() === 'warning' ? 'text-dark' : 'text-white'); ?> px-3 py-2">
                                <?php echo e($room->statusLabel()); ?>

                            </span>
                        </strong>
                    </div>

                    <button 
                        type="button"
                        class="btn <?php echo e($room->isAvailableForBooking() ? 'btn-primary text-white' : 'btn-outline-primary'); ?> py-3 px-4" 
                        data-bs-toggle="modal"
                        data-bs-target="#roomModal<?php echo e($room->id); ?>"
                    >
                        <?php echo e($room->isAvailableForBooking() ? 'Checkout Kamar' : 'Lihat Informasi Status'); ?>

                    </button>
                </div>

            </div>
        </div>

        <?php echo $__env->make('user.rooms.components.modal', ['room' => $room], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/user/rooms/show.blade.php ENDPATH**/ ?>