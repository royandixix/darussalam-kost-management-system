<?php $__env->startSection('title', 'Cari Kamar'); ?>

<?php $__env->startSection('hide_page_header', true); ?>

<?php $__env->startSection('content'); ?>

<style>
    .rooms-page .room-card {
        height: 100%;
        min-height: 520px;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        background: #ffffff;
    }

    .rooms-page .room-image-link {
        display: block;
        width: 100%;
        height: 260px;
        overflow: hidden;
        background: #f3f4f6;
    }

    .rooms-page .room-image {
        width: 100%;
        height: 260px;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    .rooms-page .room-content {
        flex: 1;
        min-height: 260px;
        display: flex;
        flex-direction: column;
    }

    .rooms-page .room-price {
        min-height: 38px;
    }

    .rooms-page .room-title {
        min-height: 24px;
    }

    .rooms-page .room-status {
        min-height: 28px;
    }

    .rooms-page .room-specs {
        min-height: 34px;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .rooms-page .room-action {
        margin-top: auto;
    }

    @media (max-width: 575px) {
        .rooms-page .room-card {
            min-height: 500px;
        }

        .rooms-page .room-image-link,
        .rooms-page .room-image {
            height: 240px;
        }

        .rooms-page .room-content {
            min-height: 240px;
        }
    }
</style>

<div class="section rooms-page" style="padding-top: 140px;">
    <div class="container">
        <div class="row mb-5 align-items-center">
            <div class="col-12 col-lg-6 mb-4 mb-lg-0">
                <h2 class="font-weight-bold text-primary heading">
                    Daftar Kamar
                </h2>

                <p class="text-dark mb-0">
                    Lihat daftar kamar, fasilitas, status ketersediaan, dan ajukan sewa jika kamar masih tersedia.
                </p>
            </div>

            <div class="col-12 col-lg-6 text-lg-end">
                <a href="<?php echo e(route('user.bookings.index')); ?>" class="btn btn-outline-primary py-3 px-4">
                    Lihat Booking Saya
                </a>
            </div>
        </div>


        <div class="row g-3 mb-4" id="room-summary">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                ['total', 'Total Kamar', 'primary'],
                ['available', 'Kamar Kosong', 'success'],
                ['occupied', 'Kamar Terisi', 'danger'],
                ['maintenance', 'Dalam Perbaikan', 'warning'],
                ['reserved', 'Sedang Dipesan', 'secondary'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$key, $label, $color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="col-6 col-md">
                    <div class="border bg-white p-3 h-100"
                         style="border-top: 4px solid var(--bs-<?php echo e($color); ?>) !important;">
                        <small class="text-muted d-block mb-2">
                            <?php echo e($label); ?>

                        </small>
                        <h2 class="text-<?php echo e($color); ?> fw-bold mb-0">
                            <?php echo e($summary[$key]); ?>

                        </h2>
                    </div>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>

        <div class="border bg-white p-3 mb-5">
            <div class="fw-semibold mb-3">Filter Status Kamar</div>

            <div class="d-flex flex-wrap gap-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                    'all' => 'Semua Kamar',
                    'available' => 'Kamar Kosong',
                    'occupied' => 'Kamar Terisi',
                    'maintenance' => 'Perbaikan',
                    'reserved' => 'Sedang Dipesan',
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <a href="<?php echo e(route('user.rooms.index', ['status' => $key])); ?>"
                       class="btn <?php echo e($status === $key ? 'btn-primary' : 'btn-outline-primary'); ?> px-3 py-2">
                        <?php echo e($label); ?>

                    </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>

            <small class="text-muted d-block mt-3">
                Menampilkan <?php echo e($rooms->count()); ?> dari
                <?php echo e($summary['total']); ?> kamar.
            </small>
        </div>

        <div class="row align-items-stretch">

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                <div class="col-12 col-sm-6 col-lg-4 mb-5 d-flex">
                    <div class="property-item room-card w-100">
                        <a href="#" class="img room-image-link" data-bs-toggle="modal" data-bs-target="#roomModal<?php echo e($room->id); ?>">
                            <img
                                src="<?php echo e($room->photo ? asset('storage/' . $room->photo) : asset('property-1.0.0/images/img_1.jpg')); ?>"
                                alt="Kamar <?php echo e($room->room_number); ?>"
                                class="room-image"
                            >
                        </a>

                        <div class="property-content room-content">
                            <div class="price mb-2 room-price">
                                <span>
                                    Rp <?php echo e(number_format($room->price, 0, ',', '.')); ?>

                                </span>
                            </div>

                            <span class="d-block mb-2 text-black-50 room-title">
                                Kamar <?php echo e($room->room_number); ?>

                            </span>

                            <div class="room-status mb-3">
                                <span class="badge bg-<?php echo e($room->statusColor()); ?> <?php echo e($room->statusColor() === 'warning' ? 'text-dark' : 'text-white'); ?> px-3 py-2">
                                    <?php echo e($room->statusLabel()); ?>

                                </span>
                            </div>

                            <div class="specs room-specs mb-4">
                                <span class="d-flex align-items-center">
                                    <span class="icon-person me-2"></span>
                                    <span class="caption">
                                        <?php echo e($room->capacity ?? '-'); ?> orang
                                    </span>
                                </span>

                                <span class="d-flex align-items-center">
                                    <span class="icon-home2 me-2"></span>
                                    <span class="caption">
                                        <?php echo e($room->size ?? '-'); ?> m²
                                    </span>
                                </span>
                            </div>

                            <div class="room-action">
                                <button
                                    type="button"
                                    class="btn <?php echo e($room->isAvailableForBooking() ? 'btn-primary' : 'btn-outline-primary'); ?> py-2 px-3 w-100"
                                    data-bs-toggle="modal"
                                    data-bs-target="#roomModal<?php echo e($room->id); ?>"
                                >
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($room->isAvailableForBooking()): ?>
                                        Lihat Detail
                                    <?php else: ?>
                                        Lihat Info
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <?php echo $__env->make('user.rooms.components.modal', ['room' => $room], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                <div class="col-12">
                    <div class="box-feature text-center">
                        <span class="flaticon-house"></span>

                        <h3 class="mb-3">
                            Tidak Ada Kamar
                        </h3>

                        <p class="text-dark mb-0">
                            Tidak ada kamar yang sesuai dengan filter yang dipilih.
                        </p>
                    </div>
                </div>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/user/rooms/index.blade.php ENDPATH**/ ?>