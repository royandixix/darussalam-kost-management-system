<?php $__env->startSection('title', 'Beranda Darussalam Kost'); ?>
<?php $__env->startSection('hide_page_header', true); ?>

<?php $__env->startSection('content'); ?>

<?php
    $profile = \App\Models\KostProfile::current();

    $rooms = \App\Models\Room::query()
        ->withExists('activeBookings')
        ->orderBy('room_number')
        ->get();

    $available = $rooms->filter(
        fn ($r) => $r->isAvailableForBooking()
    )->values();

    $disk = \Illuminate\Support\Facades\Storage::disk('public');

    $photos = $rooms->filter(
        fn ($r) => filled($r->photo) && $disk->exists($r->photo)
    )->take(5)->map(fn ($r) => [
        'url' => asset('storage/'.$r->photo),
        'title' => 'Kamar '.$r->room_number,
    ])->values();

    if ($profile->background_image &&
        $disk->exists($profile->background_image)) {

        $photos->prepend([
            'url' => asset('storage/'.$profile->background_image),
            'title' => $profile->name,
        ]);
    }

    $featured = $available->unique('price')
        ->concat($available)
        ->unique('id')
        ->take(3);

    $stats = [
        ['Pemesanan', $totalBookings ?? 0, 'flaticon-house',
        'user.bookings.index', ($pendingBookings ?? 0).' menunggu konfirmasi'],

        ['Pembayaran', $totalPayments ?? 0, 'flaticon-building',
        'user.payments.index', ($verifiedPayments ?? 0).' terverifikasi'],

        ['Perbaikan', $totalMaintenance ?? 0, 'flaticon-house-3',
        'user.maintenance.index', ($completedMaintenance ?? 0).' laporan selesai'],

        ['Feedback', $totalFeedback ?? 0, 'flaticon-house-1',
        'user.feedback.index', 'Masukan yang dikirim'],
    ];
?>

<style>
.dk-homepage-v2{
    --green:#005555;
    --navy:#00204a;
    --muted:#657574;
    --soft:#f0f7f5;
    --line:#dce8e4;
    background:white;
    color:var(--navy);
    overflow:hidden
}

.dk-homepage-v2 a{text-decoration:none}

.dk-homepage-v2 h1,
.dk-homepage-v2 h2,
.dk-homepage-v2 h3{
    font-weight:700;
    color:var(--navy);
    letter-spacing:-1px
}

.dk-homepage-v2 .dk-hero{
    padding:155px 0 85px;
    background:linear-gradient(120deg,#eff7f3,#fff)
}

.dk-homepage-v2 .dk-tag{
    display:inline-flex;
    align-items:center;
    gap:12px;
    color:var(--green);
    font-size:12px;
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:2.5px;
    margin-bottom:20px
}

.dk-homepage-v2 .dk-tag:before{
    content:"";
    width:35px;
    height:2px;
    background:var(--green)
}

.dk-homepage-v2 .dk-hero h1{
    font-size:clamp(42px,5vw,76px);
    line-height:1.09;
    letter-spacing:-2.5px;
    margin-bottom:25px
}

.dk-homepage-v2 .dk-hero h1 span{
    color:var(--green)
}

.dk-homepage-v2 .dk-desc{
    font-size:16px;
    color:var(--muted);
    line-height:1.9;
    max-width:490px
}

.dk-homepage-v2 .dk-enter{
    animation:dkEnter .85s ease both
}

.dk-homepage-v2 .btn{
    transition:all .3s ease
}

.dk-homepage-v2 .btn:hover{
    transform:translateY(-4px);
    box-shadow:0 12px 25px #00555520
}

.dk-homepage-v2 .dk-gallery{
    position:relative;
    height:510px;
    border-radius:48% 48% 18px 18px;
    background:#005555;
    overflow:hidden;
    animation:dkEnter 1s ease both
}

.dk-homepage-v2 .dk-slide{
    position:absolute;
    inset:0;
    opacity:0;
    transition:opacity 1s ease
}

.dk-homepage-v2 .dk-slide.active{
    opacity:1
}

.dk-homepage-v2 .dk-slide img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:transform 7s ease
}

.dk-homepage-v2 .dk-slide.active img{
    transform:scale(1.08)
}

.dk-homepage-v2 .dk-gallery:after{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(
        to top,rgba(0,30,35,.75),transparent 45%
    );
    pointer-events:none
}

.dk-homepage-v2 .dk-controls{
    position:absolute;
    z-index:3;
    bottom:28px;
    left:28px;
    right:28px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    color:white
}

.dk-homepage-v2 .dk-controls button{
    background:#ffffff25;
    color:white;
    border:1px solid #ffffff90;
    border-radius:50%;
    height:41px;
    width:41px;
    transition:.3s;
    font-size:18px
}

.dk-homepage-v2 .dk-controls button:hover{
    background:white;
    color:var(--green)
}

.dk-homepage-v2 .dk-facts{
    display:flex;
    gap:32px;
    flex-wrap:wrap;
    margin-top:38px
}

.dk-homepage-v2 .dk-facts strong{
    display:block;
    font-size:22px;
    color:var(--green)
}

.dk-homepage-v2 small{
    color:var(--muted)
}

.dk-homepage-v2 .dk-section{
    padding:80px 0
}

.dk-homepage-v2 .dk-heading{
    font-size:clamp(28px,3vw,43px);
    margin-bottom:14px
}

.dk-homepage-v2 .dk-stats{
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    border-top:1px solid var(--line);
    border-bottom:1px solid var(--line);
    margin-top:40px
}

.dk-homepage-v2 .dk-stat{
    padding:30px 24px;
    color:var(--navy);
    transition:.3s
}

.dk-homepage-v2 .dk-stat:hover{
    background:var(--soft)
}

.dk-homepage-v2 .dk-stat+.dk-stat{
    border-left:1px solid var(--line)
}

.dk-homepage-v2 .dk-stat-icon{
    font-size:41px;
    color:var(--green);
    display:block;
    transition:transform .3s
}

.dk-homepage-v2 .dk-stat:hover .dk-stat-icon{
    transform:translateY(-6px)
}

.dk-homepage-v2 .dk-number{
    font-size:40px;
    font-weight:700;
    display:block;
    margin:10px 0
}

.dk-homepage-v2 .dk-stat small{
    display:block;
    margin-top:7px
}

.dk-homepage-v2 .dk-soft{
    background:#f3f8f6
}

.dk-homepage-v2 .dk-photo{
    position:relative;
    overflow:hidden;
    height:260px;
    background:#dcebe6;
    border-radius:12px
}

.dk-homepage-v2 .dk-photo img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:transform .65s ease
}

.dk-homepage-v2 .dk-room:hover img{
    transform:scale(1.08)
}

.dk-homepage-v2 .dk-badge{
    position:absolute;
    top:16px;
    left:16px;
    background:white;
    padding:8px 15px;
    border-radius:30px;
    font-size:12px;
    color:var(--green);
    font-weight:600
}

.dk-homepage-v2 .dk-price{
    font-size:21px;
    color:var(--green);
    font-weight:600
}

.dk-homepage-v2 .dk-price small{
    font-size:13px
}

.dk-homepage-v2 .dk-link{
    color:var(--green);
    display:inline-block;
    border-bottom:1px solid var(--green);
    padding-bottom:4px;
    font-weight:600;
    transition:.3s
}

.dk-homepage-v2 .dk-link:hover{
    transform:translateX(6px)
}

.dk-homepage-v2 .dk-filter{
    border:none;
    border-radius:30px;
    padding:9px 16px;
    font-size:13px;
    color:var(--muted);
    background:transparent;
    transition:.25s
}

.dk-homepage-v2 .dk-filter.active{
    color:white;
    background:var(--green)
}

.dk-homepage-v2 .dk-activity{
    display:flex;
    gap:15px;
    align-items:center;
    padding:22px 0;
    border-bottom:1px solid var(--line)
}

.dk-homepage-v2 .dk-activity[hidden]{
    display:none
}

.dk-homepage-v2 .dk-activity-icon{
    min-width:46px;
    height:46px;
    display:grid;
    place-items:center;
    color:var(--green);
    background:var(--soft);
    border-radius:50%
}

.dk-homepage-v2 .dk-faq details{
    border-bottom:1px solid var(--line);
    padding:22px 0
}

.dk-homepage-v2 .dk-faq summary{
    font-weight:600;
    display:flex;
    justify-content:space-between;
    gap:12px;
    cursor:pointer;
    list-style:none
}

.dk-homepage-v2 .dk-faq summary:after{
    content:"+";
    color:var(--green);
    font-size:22px;
    line-height:1
}

.dk-homepage-v2 details[open] summary:after{
    content:"−"
}

.dk-homepage-v2 .dk-faq p{
    margin:15px 0 0;
    color:var(--muted);
    line-height:1.9;
    animation:dkEnter .35s ease both
}

.dk-homepage-v2 .dk-banner{
    background:var(--green);
    color:white;
    padding:55px 0
}

.dk-homepage-v2 .dk-banner h2{
    color:white;
    margin:0
}

@keyframes dkEnter{
    from{opacity:0;transform:translateY(26px)}
    to{opacity:1;transform:translateY(0)}
}

@media(max-width:991px){
    .dk-homepage-v2 .dk-hero{
        padding:130px 0 55px
    }

    .dk-homepage-v2 .dk-gallery{
        height:420px;
        margin-top:40px
    }

    .dk-homepage-v2 .dk-section{
        padding:55px 0
    }

    .dk-homepage-v2 .dk-stats{
        grid-template-columns:repeat(2,minmax(0,1fr))
    }

    .dk-homepage-v2 .dk-stat:nth-child(3){
        border-left:0
    }
}

@media(max-width:576px){
    .dk-homepage-v2 .dk-gallery{height:340px}
    .dk-homepage-v2 .dk-stat{padding:18px 12px}
    .dk-homepage-v2 .dk-number{font-size:32px}
    .dk-homepage-v2 .dk-facts{gap:18px}
    .dk-homepage-v2 .dk-hero h1{letter-spacing:-1.5px}
    .dk-homepage-v2 .dk-actions .btn{width:100%}
    .dk-homepage-v2 .dk-photo{height:230px}
}

@media(prefers-reduced-motion:reduce){
    .dk-homepage-v2 *{
        animation:none!important;
        transition:none!important
    }
}

/* dk-cinematic-v3 */

.dk-homepage-v2 .dk-hero{
    position:relative;
    isolation:isolate;
    min-height:780px;
    min-height:max(780px,94svh);
    display:flex;
    align-items:center;
    padding:170px 0 155px;
    background:#003b3b;
    overflow:hidden;
}

.dk-homepage-v2 .dk-hero > .container{
    position:static;
}

.dk-homepage-v2 .dk-hero .dk-enter{
    position:relative;
    z-index:3;
    width:100%;
    max-width:780px;
}

.dk-homepage-v2 .dk-hero .dk-gallery-wrap{
    position:absolute;
    inset:0;
    width:100%;
    height:100%;
    margin:0;
    padding:0;
    z-index:1;
}

.dk-homepage-v2 .dk-hero .dk-gallery{
    width:100%;
    height:100%;
    margin:0;
    border-radius:0;
    animation:none;
    background:#003b3b;
}

.dk-homepage-v2 .dk-hero .dk-slide{
    transition:opacity 1.3s ease;
}

.dk-homepage-v2 .dk-hero .dk-slide img{
    width:100%;
    height:100%;
    object-fit:cover;
    object-position:center 52%;
    transform:scale(1);
    transition:transform 8s ease;
}

.dk-homepage-v2 .dk-hero .dk-slide.active img{
    transform:scale(1.055);
}

.dk-homepage-v2 .dk-hero .dk-gallery:after{
    background:linear-gradient(
        90deg,
        rgba(0,35,37,.93) 0%,
        rgba(0,45,46,.80) 32%,
        rgba(0,40,40,.48) 65%,
        rgba(0,25,30,.25) 100%
    ),
    linear-gradient(
        0deg,
        rgba(0,24,29,.55),
        transparent 42%
    );
}

.dk-homepage-v2 .dk-hero .dk-tag{
    color:#d1f4e8;
    letter-spacing:3px;
    font-size:13px;
}

.dk-homepage-v2 .dk-hero .dk-tag:before{
    background:#a6e3ce;
}

.dk-homepage-v2 .dk-hero h1{
    color:white;
    font-size:clamp(48px,5.7vw,86px);
    line-height:1.08;
    letter-spacing:-2.8px;
    margin:0 0 26px;
    text-shadow:0 4px 25px rgba(0,0,0,.18);
}

.dk-homepage-v2 .dk-hero h1 span{
    color:#b9ead9;
}

.dk-homepage-v2 .dk-hero .dk-desc{
    color:rgba(255,255,255,.9);
    font-size:17px;
    max-width:540px;
    line-height:1.9;
}

.dk-homepage-v2 .dk-hero .btn-primary{
    color:#004747;
    background:#fff;
    border-color:#fff;
    font-weight:600;
}

.dk-homepage-v2 .dk-hero .btn-primary:hover{
    background:#b9ead9;
    border-color:#b9ead9;
}

.dk-homepage-v2 .dk-hero .btn-outline-primary{
    background:transparent;
    color:white;
    border:1px solid rgba(255,255,255,.75);
}

.dk-homepage-v2 .dk-hero .btn-outline-primary:hover{
    background:white;
    color:#005555;
}

.dk-homepage-v2 .dk-hero .dk-facts{
    margin-top:45px;
    padding-top:25px;
    border-top:1px solid rgba(255,255,255,.35);
    max-width:540px;
    gap:38px;
}

.dk-homepage-v2 .dk-hero .dk-facts strong{
    color:white;
    font-size:25px;
    font-weight:700;
}

.dk-homepage-v2 .dk-hero .dk-facts small{
    color:rgba(255,255,255,.8);
    font-size:13px;
}

.dk-homepage-v2 .dk-hero .dk-controls{
    position:absolute;
    z-index:4;
    left:auto;
    right:6%;
    bottom:42px;
    gap:20px;
    padding:12px 18px;
    background:rgba(0,38,42,.45);
    backdrop-filter:blur(12px);
    border:1px solid rgba(255,255,255,.22);
    border-radius:60px;
}

.dk-homepage-v2 .dk-controls strong{
    font-weight:500;
    font-size:13px;
    color:white;
}

.dk-homepage-v2 .dk-controls button{
    width:38px;
    height:38px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
}

@media(max-width:991px){

    .dk-homepage-v2 .dk-hero{
        min-height:740px;
        padding:150px 0 145px;
    }

    .dk-homepage-v2 .dk-hero .dk-gallery{
        height:100%;
        margin:0;
    }

    .dk-homepage-v2 .dk-hero .dk-gallery:after{
        background:linear-gradient(
            90deg,
            rgba(0,35,37,.88),
            rgba(0,35,37,.55)
        );
    }
}

@media(max-width:576px){

    .dk-homepage-v2 .dk-hero{
        min-height:760px;
        padding:135px 0 140px;
    }

    .dk-homepage-v2 .dk-hero h1{
        font-size:43px;
        letter-spacing:-1.6px;
    }

    .dk-homepage-v2 .dk-hero .dk-desc{
        font-size:15px;
        line-height:1.75;
    }

    .dk-homepage-v2 .dk-hero .dk-tag{
        font-size:11px;
        letter-spacing:1.8px;
    }

    .dk-homepage-v2 .dk-hero .dk-facts{
        gap:20px;
        margin-top:30px;
    }

    .dk-homepage-v2 .dk-hero .dk-facts strong{
        font-size:19px;
    }

    .dk-homepage-v2 .dk-hero .dk-facts small{
        font-size:11px;
    }

    .dk-homepage-v2 .dk-hero .dk-controls{
        right:50%;
        transform:translateX(50%);
        bottom:32px;
        width:max-content;
        max-width:95%;
        gap:12px;
    }

    .dk-homepage-v2 .dk-hero .dk-slide img{
        object-position:center;
    }
}

</style>

<div class="dk-homepage-v2">

<section class="dk-hero">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6 dk-enter">

                <div class="dk-tag">
                    Khusus Putri · <?php echo e($profile->city); ?>

                </div>

                <h1>
                    Selamat datang
                    <br>
                    di <span><?php echo e($profile->name); ?>.</span>
                </h1>

                <p class="dk-desc">
                    Temukan kamar yang sesuai dengan kebutuhanmu.
                    Pilih fasilitas, cek ketersediaan, dan kelola
                    sewa dalam satu tempat.
                </p>

                <div class="dk-actions d-flex flex-wrap gap-3 mt-4">

                    <a href="<?php echo e(route('user.rooms.index')); ?>"
                       class="btn btn-primary py-3 px-4">
                        Cari Kamar →
                    </a>

                    <a href="#lokasi-kos"
                       class="btn btn-outline-primary py-3 px-4">
                        <span class="icon-map-marker me-2"></span>
                        Lihat Lokasi
                    </a>

                </div>

                <div class="dk-facts">

                    <div>
                        <strong><?php echo e($rooms->count()); ?></strong>
                        <small>Total Kamar</small>
                    </div>

                    <div>
                        <strong><?php echo e($available->count()); ?></strong>
                        <small>Kamar Tersedia</small>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rooms->isNotEmpty()): ?>
                    <div>
                        <strong>
                            Rp<?php echo e(number_format($rooms->min('price'),0,',','.')); ?>

                        </strong>
                        <small>Mulai per bulan</small>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>

            </div>

            <div class="dk-gallery-wrap">

                <div class="dk-gallery">

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                        <div
                            class="dk-slide <?php echo e($loop->first ? 'active' : ''); ?>"
                            data-title="<?php echo e($photo['title']); ?>"
                            aria-hidden="<?php echo e($loop->first ? 'false' : 'true'); ?>"
                        >
                            <img
                                src="<?php echo e($photo['url']); ?>"
                                alt="<?php echo e($photo['title']); ?>"
                            >
                        </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                        <div class="h-100 d-flex align-items-center justify-content-center">
                            <span class="flaticon-house text-white"
                                  style="font-size:100px"></span>
                        </div>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div class="dk-controls">

                        <strong id="dk-slide-title">
                            <?php echo e($photos->first()['title'] ?? $profile->name); ?>

                        </strong>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($photos->count() > 1): ?>
                        <div class="d-flex gap-2">

                            <button id="dk-prev"
                                    type="button"
                                    aria-label="Sebelumnya">‹</button>

                            <button id="dk-pause"
                                    type="button"
                                    aria-label="Jeda galeri">Ⅱ</button>

                            <button id="dk-next"
                                    type="button"
                                    aria-label="Selanjutnya">›</button>

                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    </div>

                </div>

            </div>

        </div>
    </div>
</section>

<section class="dk-section dk-reveal">
    <div class="container">

        <div class="dk-tag">Ruang Penghuni</div>

        <h2 class="dk-heading">
            Selamat datang, <?php echo e($user->name); ?>.
        </h2>

        <p class="dk-desc">
            Pantau aktivitas dan kelola kebutuhan sewamu.
        </p>

        <div class="dk-stats">

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

            <a href="<?php echo e(route($stat[3])); ?>" class="dk-stat">

                <span class="<?php echo e($stat[2]); ?> dk-stat-icon"></span>

                <strong class="dk-number"
                        data-count="<?php echo e($stat[1]); ?>">
                    <?php echo e($stat[1]); ?>

                </strong>

                <strong><?php echo e($stat[0]); ?></strong>

                <small><?php echo e($stat[4]); ?></small>

            </a>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

        </div>

    </div>
</section>

<section class="dk-section dk-soft dk-reveal" id="pilihan-kamar">
    <div class="container">

        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">

            <div>
                <div class="dk-tag">Pilihan Kamar</div>
                <h2 class="dk-heading mb-0">
                    Temukan kamar yang cocok.
                </h2>
            </div>

            <a class="dk-link"
               href="<?php echo e(route('user.rooms.index')); ?>">
                Lihat Semua Kamar →
            </a>

        </div>

        <div class="row g-4">

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

            <div class="col-md-6 col-lg-4">

                <article class="dk-room">

                    <div class="dk-photo">

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($room->photo && $disk->exists($room->photo)): ?>

                            <img
                                src="<?php echo e(asset('storage/'.$room->photo)); ?>"
                                alt="Kamar <?php echo e($room->room_number); ?>"
                                loading="lazy"
                            >

                        <?php else: ?>

                            <div class="d-flex h-100 align-items-center justify-content-center">
                                <span class="flaticon-house text-primary"
                                      style="font-size:64px"></span>
                            </div>

                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <span class="dk-badge">
                            ● Tersedia
                        </span>

                    </div>

                    <h3 class="mt-4 mb-2">
                        Kamar <?php echo e($room->room_number); ?>

                    </h3>

                    <div class="dk-price">
                        Rp<?php echo e(number_format($room->price,0,',','.')); ?>

                        <small>/ bulan</small>
                    </div>

                    <p class="dk-desc mt-2 mb-2">
                        <?php echo e($room->capacity); ?> orang · <?php echo e($room->size); ?> m²
                    </p>

                    <p class="dk-desc">
                        <?php echo e(\Illuminate\Support\Str::limit($room->facilities,95)); ?>

                    </p>

                    <a href="<?php echo e(route('user.rooms.show',$room)); ?>"
                       class="dk-link">
                        Detail Kamar →
                    </a>

                </article>

            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

            <p>Belum ada kamar yang tersedia.</p>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        </div>

    </div>
</section>

<section class="dk-section dk-reveal">
    <div class="container">

        <div class="row g-5">

            <div class="col-lg-7">

                <div class="dk-tag">Riwayat</div>

                <h2 class="dk-heading">Aktivitas terbaru</h2>

                <div class="d-flex flex-wrap gap-2 mt-4 mb-3">

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                        'all'=>'Semua',
                        'booking'=>'Sewa',
                        'payment'=>'Pembayaran',
                        'maintenance'=>'Perbaikan'
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                        <button
                            type="button"
                            data-filter="<?php echo e($key); ?>"
                            class="dk-filter <?php echo e($key==='all'?'active':''); ?>"
                            aria-pressed="<?php echo e($key==='all'?'true':'false'); ?>"
                        >
                            <?php echo e($label); ?>

                        </button>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $activities ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                    <div class="dk-activity"
                         data-type="<?php echo e($activity['type']); ?>">

                        <div class="dk-activity-icon">
                            <span class="icon-arrow-right"></span>
                        </div>

                        <div class="flex-grow-1">

                            <strong>
                                <?php echo e($activity['title']); ?>

                            </strong>

                            <div class="text-muted small mt-1">
                                <?php echo e($activity['description']); ?>

                            </div>

                        </div>

                        <small>
                            <?php echo e($activity['date']?->copy()->timezone('Asia/Makassar')->format('d M Y')); ?>

                        </small>

                    </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                <p id="dk-empty"
                   class="text-muted mt-4"
                   <?php if(count($activities ?? []) > 0): ?> hidden <?php endif; ?>>
                    Belum ada aktivitas.
                </p>

            </div>

            <div class="col-lg-5">

                <div class="dk-tag">Panduan</div>

                <h2 class="dk-heading">
                    Cara pemesanan
                </h2>

                <div class="dk-faq">

                    <details open>
                        <summary>01. Pilih kamar</summary>
                        <p>
                            Periksa foto, fasilitas, harga, dan
                            ketersediaan kamar melalui menu Cari Kamar.
                        </p>
                    </details>

                    <details>
                        <summary>02. Tentukan durasi sewa</summary>
                        <p>
                            Tentukan tanggal masuk dan lama sewa
                            mulai 1 hingga 36 bulan.
                        </p>
                    </details>

                    <details>
                        <summary>03. Lakukan pembayaran</summary>
                        <p>
                            Pilih pembayaran penuh bulan pertama
                            atau uang muka sebesar 50%.
                        </p>
                    </details>

                    <details>
                        <summary>04. Selesaikan pelunasan</summary>
                        <p>
                            Pelunasan DP dilakukan maksimal
                            3 × 24 jam setelah diverifikasi admin.
                        </p>
                    </details>

                    <details>
                        <summary>05. Terima konfirmasi</summary>
                        <p>
                            Pantau status pemesanan dan konfirmasi
                            melalui menu Sewa Saya dan Notifikasi.
                        </p>
                    </details>

                </div>

                <a class="dk-link mt-4"
                   href="<?php echo e(route('user.rules.index')); ?>">
                    Baca Aturan Kos →
                </a>

            </div>

        </div>

    </div>
</section>

<section class="dk-banner dk-reveal">

    <div class="container">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-4">

            <div>
                <h2>Butuh bantuan?</h2>

                <p class="mb-0 mt-2 text-white">
                    Laporkan kendala fasilitas atau sampaikan masukanmu.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-3">

                <a href="<?php echo e(route('user.maintenance.index')); ?>"
                   class="btn btn-light py-3 px-4">
                    Lapor Perbaikan
                </a>

                <a href="<?php echo e(route('user.feedback.index')); ?>"
                   class="btn btn-outline-light py-3 px-4">
                    Beri Feedback
                </a>

            </div>

        </div>

    </div>

</section>

</div>

<?php echo $__env->make('user.partials.kost-gallery', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php echo $__env->make('user.partials.kost-location', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<script>
(function(){

const root = document.querySelector('.dk-homepage-v2');

if(!root) return;

const reduced = window.matchMedia(
    '(prefers-reduced-motion: reduce)'
).matches;

const slides = root.querySelectorAll('.dk-slide');

let current = 0;
let paused = reduced;
let timer;

function show(index){

    current = (index + slides.length) % slides.length;

    slides.forEach((slide,i)=>{

        slide.classList.toggle('active',i===current);

        slide.setAttribute('aria-hidden',i!==current);
    });

    root.querySelector('#dk-slide-title').textContent =
        slides[current].dataset.title;
}

function restart(){

    clearInterval(timer);

    if(!paused && !document.hidden && slides.length>1){
        timer = setInterval(()=>show(current+1),7500);
    }
}

if(slides.length>1){

    const pause = root.querySelector('#dk-pause');

    function updatePause(){
        pause.textContent = paused ? '▶' : 'Ⅱ';
        pause.setAttribute(
            'aria-label',
            paused ? 'Putar galeri' : 'Jeda galeri'
        );
    }

    root.querySelector('#dk-next').onclick=()=>{
        show(current+1);
        restart();
    };

    root.querySelector('#dk-prev').onclick=()=>{
        show(current-1);
        restart();
    };

    pause.onclick=()=>{
        paused=!paused;
        updatePause();
        restart();
    };

    let startX=0;

    const gallery=root.querySelector('.dk-gallery');

    gallery.addEventListener('touchstart',e=>{
        startX=e.changedTouches[0].clientX;
    },{passive:true});

    gallery.addEventListener('touchend',e=>{

        const delta=startX-e.changedTouches[0].clientX;

        if(Math.abs(delta)>50){
            show(current+(delta>0?1:-1));
            restart();
        }

    },{passive:true});

    document.addEventListener('visibilitychange',restart);

    updatePause();
    restart();
}

const filters=root.querySelectorAll('.dk-filter');

const items=root.querySelectorAll('.dk-activity');

filters.forEach(button=>{

    button.addEventListener('click',()=>{

        filters.forEach(b=>{
            b.classList.remove('active');
            b.setAttribute('aria-pressed','false');
        });

        button.classList.add('active');
        button.setAttribute('aria-pressed','true');

        let count=0;

        items.forEach(item=>{

            const visible=
                button.dataset.filter==='all' ||
                button.dataset.filter===item.dataset.type;

            item.hidden=!visible;

            if(visible){

                count++;

                if(!reduced && item.animate){
                    item.animate([
                        {opacity:0,transform:'translateX(-10px)'},
                        {opacity:1,transform:'translateX(0)'}
                    ],{duration:300});
                }
            }
        });

        root.querySelector('#dk-empty').hidden=count>0;
    });
});

root.querySelectorAll('.dk-faq details').forEach(item=>{

    item.addEventListener('toggle',()=>{

        if(item.open){

            root.querySelectorAll('.dk-faq details').forEach(other=>{
                if(other!==item) other.open=false;
            });
        }
    });
});

const locationLink=root.querySelector('a[href="#lokasi-kos"]');

locationLink?.addEventListener('click',event=>{

    const target=document.getElementById('lokasi-kos');

    if(target){
        event.preventDefault();
        target.scrollIntoView({
            behavior:reduced?'auto':'smooth'
        });
    }
});

if(!reduced && 'IntersectionObserver' in window){

    const observer=new IntersectionObserver(entries=>{

        entries.forEach(entry=>{

            if(!entry.isIntersecting) return;

            const element=entry.target;

            if(element.animate){
                element.animate([
                    {opacity:0,transform:'translateY(30px)'},
                    {opacity:1,transform:'translateY(0)'}
                ],{
                    duration:750,
                    easing:'ease-out'
                });
            }

            element.querySelectorAll('[data-count]').forEach(counter=>{

                const target=Number(counter.dataset.count);

                const start=performance.now();

                function tick(time){

                    const progress=Math.min((time-start)/1000,1);

                    counter.textContent=Math.round(
                        target*(1-Math.pow(1-progress,3))
                    );

                    if(progress<1) requestAnimationFrame(tick);
                }

                requestAnimationFrame(tick);
            });

            observer.unobserve(element);
        });

    },{threshold:0.08});

    root.querySelectorAll('.dk-reveal').forEach(
        element=>observer.observe(element)
    );
}

})();
</script>


<?php echo $__env->make('user.partials.homepage-motion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('user.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/user/dashboard/index.blade.php ENDPATH**/ ?>