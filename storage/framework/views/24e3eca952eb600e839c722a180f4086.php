<div class="bg-white border-bottom py-3 mb-4">
    <div class="container d-flex justify-content-between align-items-center">

        <div>
            <h4 class="mb-0 fw-bold">
                <?php echo e(trim($__env->yieldContent('page_title','Selamat Datang'))); ?>

            </h4>

            <small class="text-muted">
                <?php echo e(trim($__env->yieldContent('page_subtitle','Dashboard Sistem Kost Darussalam'))); ?>

            </small>
        </div>

        <div class="text-end">
            <div class="fw-semibold">
                <?php echo e(auth()->user()->name ?? 'User'); ?>

            </div>

            <small class="text-muted">
                <?php echo e(ucfirst(auth()->user()->role ?? '-')); ?>

            </small>
        </div>

    </div>
</div><?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/user/rooms/components/page-header.blade.php ENDPATH**/ ?>