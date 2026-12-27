<?php $__env->startSection('title', 'Notifikasi'); ?>
<?php $__env->startSection('hide_page_header', true); ?>

<?php $__env->startSection('content'); ?>
<div class="section" style="padding-top: 140px;">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-12 col-md-8 mb-3 mb-md-0">
                <h2 class="font-weight-bold text-primary heading mb-2">Notifikasi</h2>
                <p class="text-dark mb-0">Informasi terbaru mengenai booking, pembayaran, dan perbaikan kamar.</p>
            </div>

            <div class="col-12 col-md-4 text-md-end">
                <form action="<?php echo e(route('user.notifications.read-all')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-outline-primary py-2 px-3">
                        Tandai Semua Dibaca
                    </button>
                </form>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="box-feature mb-3 <?php echo e(is_null($notification->read_at) ? 'border border-primary' : ''); ?>">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <h3 class="mb-2"><?php echo e(data_get($notification->data, 'title', 'Notifikasi')); ?></h3>
                                <p class="text-dark mb-2"><?php echo e(data_get($notification->data, 'body', '-')); ?></p>
                                <small class="text-black-50"><?php echo e($notification->created_at->format('d M Y H:i')); ?></small>
                            </div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(is_null($notification->read_at)): ?>
                                <span class="badge bg-primary rounded-0">Baru</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <form action="<?php echo e(route('user.notifications.read', $notification)); ?>" method="POST" class="mt-3">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-primary py-2 px-3">
                                Buka
                            </button>
                        </form>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="box-feature text-center">
                        <h3 class="mb-3">Belum Ada Notifikasi</h3>
                        <p class="text-dark mb-0">Notifikasi baru akan muncul di halaman ini.</p>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="mt-4">
                    <?php echo e($notifications->links()); ?>

                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('user.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/user/notifications/index.blade.php ENDPATH**/ ?>