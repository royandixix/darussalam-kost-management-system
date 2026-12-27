<?php $__env->startSection('title', 'Aturan Kos'); ?>
<?php $__env->startSection('hide_page_header', true); ?>

<?php $__env->startSection('content'); ?>



<style>
    .rules-page {
        padding-top: 150px;
        padding-bottom: 80px;
        overflow: hidden;
    }

    .rules-intro {
        max-width: 720px;
        margin: 0 auto;
    }

    .rules-document {
        max-width: 900px;
        margin: 0 auto;
    }

    .rules-item {
        display: flex;
        align-items: flex-start;
        gap: 32px;
        padding: 32px 0;
        border-bottom: 1px solid #e5e7eb;
    }

    .rules-number {
        flex: 0 0 65px;
        font-size: 38px;
        line-height: 1.2;
        font-weight: 600;
        color: #005555;
        transition: opacity .3s ease;
    }

    .rules-content {
        flex: 1;
        min-width: 0;
        transition: transform .3s ease;
    }

    .rules-content h3 {
        font-size: 21px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .rules-content p {
        font-size: 15px;
        line-height: 1.9;
        margin-bottom: 0;
    }

    .rules-closing {
        max-width: 650px;
        margin: 0 auto;
    }

    @media (hover: hover) {
        .rules-item:hover .rules-content {
            transform: translateX(6px);
        }

        .rules-item:hover .rules-number {
            opacity: .65;
        }
    }

    @media (max-width: 767px) {
        .rules-page {
            padding-top: 120px;
            padding-bottom: 45px;
        }

        .rules-item {
            gap: 18px;
            padding: 24px 0;
        }

        .rules-number {
            flex-basis: 42px;
            font-size: 28px;
        }

        .rules-content h3 {
            font-size: 18px;
        }

        .rules-content p {
            font-size: 14px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .rules-page [data-aos] {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }

        .rules-content,
        .rules-number {
            transition: none;
        }

        .rules-item:hover .rules-content {
            transform: none;
        }
    }
</style>

<div class="section rules-page">
    <div class="container">

        <div class="rules-intro text-center mb-5">

            <p class="text-primary fw-bold text-uppercase mb-3"
               data-aos="fade-up"
               data-aos-duration="700">
                Darussalam Kost &mdash; Hunian Khusus Putri
            </p>

            <h1 class="heading text-primary fw-bold mb-4"
                data-aos="fade-up"
                data-aos-delay="100"
                data-aos-duration="800">
                Aturan &amp; Tata Tertib Kos
            </h1>

            <p class="text-black-50 mb-4"
               data-aos="fade-up"
               data-aos-delay="200">
                Bersama menciptakan lingkungan hunian yang aman,
                nyaman, bersih, dan tertib melalui peraturan
                penghuni Darussalam Kost.
            </p>

            <a href="#peraturan-penghuni"
               class="btn btn-outline-primary py-3 px-4"
               data-aos="fade-up"
               data-aos-delay="300">
                Baca Peraturan
                <span class="ms-2" aria-hidden="true">
                    &darr;
                </span>
            </a>

        </div>

        <div id="peraturan-penghuni"
             class="rules-document"
             style="scroll-margin-top: 110px;">

            <div class="border-bottom pb-3"
                 data-aos="fade-up">
                <h2 class="h4 text-primary fw-bold mb-1">
                    Peraturan Penghuni
                </h2>

                <p class="text-black-50 mb-0">
                    Tata tertib yang perlu diperhatikan
                    selama tinggal di Darussalam Kost.
                </p>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $rules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                <div class="rules-item">

                    <div class="rules-number"
                         data-aos="fade-right"
                         data-aos-duration="700"
                         data-aos-once="true">
                        <?php echo e(str_pad($loop->iteration, 2, '0', STR_PAD_LEFT)); ?>

                    </div>

                    <div class="rules-content">

                        <div data-aos="fade-up"
                             data-aos-delay="100"
                             data-aos-duration="800"
                             data-aos-once="true">

                            <h3 class="text-primary">
                                <?php echo e($rule['title']); ?>

                            </h3>

                            <p class="text-black-50">
                                <?php echo e($rule['description']); ?>

                            </p>

                        </div>

                    </div>

                </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div class="py-5 text-center"
                     data-aos="fade-up">
                    <h5 class="text-primary">
                        Belum Ada Peraturan
                    </h5>
                    <p class="text-black-50 mb-0">
                        Informasi aturan kos belum tersedia.
                    </p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        </div>

        <div class="rules-closing text-center mt-5 pt-4"
             data-aos="fade-up"
             data-aos-duration="800">

            <h3 class="text-primary fw-bold mb-3">
                Kenyamanan adalah tanggung jawab bersama.
            </h3>

            <p class="text-black-50 mb-4">
                Terima kasih telah menjaga keamanan,
                kebersihan, dan kenyamanan lingkungan
                Darussalam Kost.
            </p>

            <div class="d-flex flex-wrap justify-content-center gap-3">

                <a href="<?php echo e(route('user.rooms.index')); ?>"
                   class="btn btn-primary py-3 px-4">
                    Lihat Kamar
                </a>

                <a href="<?php echo e(route('user.dashboard')); ?>"
                   class="btn btn-outline-primary py-3 px-4">
                    Kembali ke Dashboard
                </a>

            </div>

        </div>

    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const trigger = document.querySelector(
            'a[href="#peraturan-penghuni"]'
        );

        if (trigger) {
            trigger.addEventListener('click', function (event) {
                const target = document.getElementById(
                    'peraturan-penghuni'
                );

                if (!target) return;

                event.preventDefault();

                const reducedMotion = window.matchMedia(
                    '(prefers-reduced-motion: reduce)'
                ).matches;

                target.scrollIntoView({
                    behavior: reducedMotion ? 'auto' : 'smooth',
                    block: 'start'
                });
            });
        }

        if (window.AOS) {
            window.AOS.refreshHard();
        }
    });
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('user.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/user/rules/index.blade.php ENDPATH**/ ?>