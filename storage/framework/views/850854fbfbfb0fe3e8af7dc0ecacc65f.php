<?php
    $kostProfile = \App\Models\KostProfile::current();
?>

<div class="site-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="widget">
                    <h3><?php echo e($kostProfile->name); ?></h3>
                    <address>
                        Hunian khusus putri dengan layanan pemesanan kamar berbasis website.
                    </address>

                    <ul class="list-unstyled links">
                        
<li class="mb-3">

    <a
        href="<?php echo e($kostProfile->googleMapsUrl()); ?>"
        target="_blank"
        rel="noopener noreferrer"
        style="display:flex;align-items:flex-start;gap:10px;line-height:1.8;"
    >
        <span
            class="icon-map-marker"
            style="margin-top:6px;"
            aria-hidden="true"
        ></span>

        <span><?php echo e($kostProfile->address); ?></span>
    </a>

</li>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($kostProfile->phone)): ?>
    <li class="mb-2">
        <a href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', $kostProfile->phone)); ?>">
            <span class="icon-phone me-2"></span>
            <?php echo e($kostProfile->phone); ?>

        </a>
    </li>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kostProfile->whatsappUrl()): ?>
    <li class="mb-2">
        <a
            href="<?php echo e($kostProfile->whatsappUrl()); ?>"
            target="_blank"
            rel="noopener noreferrer"
        >
            <span class="icon-whatsapp me-2"></span>
            Hubungi WhatsApp
        </a>
    </li>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($kostProfile->email)): ?>
    <li class="mb-2">
        <a href="mailto:<?php echo e($kostProfile->email); ?>">
            <span class="icon-envelope me-2"></span>
            <?php echo e($kostProfile->email); ?>

        </a>
    </li>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<li class="mt-3">
    <a
        href="<?php echo e($kostProfile->directionsUrl()); ?>"
        target="_blank"
        rel="noopener noreferrer"
    >
        <span class="icon-location-arrow me-2"></span>
        Petunjuk Arah
    </a>
</li>

                    </ul>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="widget">
                    <h3>Menu</h3>

                    <ul class="list-unstyled float-start links">
                        <li><a href="<?php echo e(route('user.dashboard')); ?>">Dashboard</a></li>
                        <li><a href="<?php echo e(route('user.rooms.index')); ?>">Cari Kamar</a></li>
                        <li><a href="<?php echo e(route('user.bookings.index')); ?>">Sewa Saya</a></li>
                        <li><a href="<?php echo e(route('user.payments.index')); ?>">Pembayaran</a></li>
                    </ul>

                    <ul class="list-unstyled float-start links">
                        <li><a href="<?php echo e(route('user.maintenance.index')); ?>">Perbaikan</a></li>
                        <li><a href="<?php echo e(route('user.feedback.index')); ?>">Feedback</a></li>
                        <li><a href="<?php echo e(route('user.rules.index')); ?>">Aturan Kos</a></li>
                        <li><a href="<?php echo e(route('user.profile.index')); ?>">Profil</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="widget">
                    <h3>Layanan</h3>

                    <ul class="list-unstyled links">
                        <li><a href="<?php echo e(route('user.rooms.index')); ?>">Pemesanan Kamar</a></li>
                        <li><a href="<?php echo e(route('user.payments.index')); ?>">Upload Bukti Pembayaran</a></li>
                        <li><a href="<?php echo e(route('user.maintenance.index')); ?>">Laporan Kerusakan</a></li>
                        <li><a href="<?php echo e(route('user.feedback.index')); ?>">Feedback Penghuni</a></li>
                    </ul>

                    <ul class="list-unstyled social">
                        <li><a href="#"><span class="icon-instagram"></span></a></li>
                        <li><a href="#"><span class="icon-facebook"></span></a></li>
                        <li><a href="#"><span class="icon-whatsapp"></span></a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-12 text-center">
                <p>
                    Copyright &copy; <?php echo e(date('Y')); ?> Darussalam Kost. All Rights Reserved.
                </p>
            </div>
        </div>
    </div>
</div><?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/user/partials/footer.blade.php ENDPATH**/ ?>