<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php echo $__env->yieldContent('title', 'Darussalam Kost'); ?></title>

    <link rel="shortcut icon" href="<?php echo e(asset('property-1.0.0/favicon.png')); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="<?php echo e(asset('property-1.0.0/fonts/icomoon/style.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('property-1.0.0/fonts/flaticon/font/flaticon.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('property-1.0.0/css/tiny-slider.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('property-1.0.0/css/aos.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('property-1.0.0/css/style.css')); ?>">

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body>

    
    <?php echo $__env->make('user.partials.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! (View::hasSection('hide_page_header'))): ?>
        <?php echo $__env->make('user.partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! (View::hasSection('hide_page_footer'))): ?>
        <?php echo $__env->make('user.partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div id="overlayer"></div>

    <div class="loader">
        <div class="spinner-border" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <script src="<?php echo e(asset('property-1.0.0/js/bootstrap.bundle.min.js')); ?>"></script>
    <script src="<?php echo e(asset('property-1.0.0/js/tiny-slider.js')); ?>"></script>
    <script src="<?php echo e(asset('property-1.0.0/js/aos.js')); ?>"></script>
    <script src="<?php echo e(asset('property-1.0.0/js/navbar.js')); ?>"></script>
    <script src="<?php echo e(asset('property-1.0.0/js/counter.js')); ?>"></script>
    <script src="<?php echo e(asset('property-1.0.0/js/custom.js')); ?>"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: <?php echo json_encode(session('success'), 15, 512) ?>,
                confirmButtonText: 'Oke'
            });
        </script>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                html: <?php echo json_encode(implode('<br>', $errors->all()), 512) ?>,
                confirmButtonText: 'Periksa Lagi'
            });
        </script>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>

</body>
</html><?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/user/layouts/app.blade.php ENDPATH**/ ?>