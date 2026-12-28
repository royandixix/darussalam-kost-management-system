<?php
    $buildingGallery = \App\Models\KostGallery::active()
        ->get()
        ->filter(fn ($photo) => $photo->photoExists())
        ->map(fn ($photo) => [
            'file' => $photo->file,
            'title' => $photo->title,
            'description' => $photo->description ?: $photo->title,
        ])
        ->values();
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($buildingGallery->isNotEmpty()): ?>

<style>
.dk-property-gallery{
    padding:90px 0;
    background:#f4f8f6;
}

.dk-property-gallery .dk-gallery-label{
    display:flex;
    align-items:center;
    gap:12px;
    color:#005555;
    font-size:12px;
    font-weight:600;
    letter-spacing:2.5px;
    text-transform:uppercase;
    margin-bottom:18px;
}

.dk-property-gallery .dk-gallery-label:before{
    content:"";
    width:32px;
    height:2px;
    background:#005555;
}

.dk-property-gallery h2{
    font-size:clamp(30px,3.2vw,44px);
    font-weight:700;
    color:#00204a;
    letter-spacing:-1.2px;
    margin-bottom:15px;
}

.dk-property-gallery p{
    color:#687879;
    line-height:1.8;
}

.dk-gallery-grid{
    display:grid;
    grid-template-columns:1.45fr 1fr 1fr;
    grid-template-rows:230px 230px;
    gap:15px;
    margin-top:35px;
}

.dk-gallery-item{
    padding:0;
    border:0;
    background:#005555;
    position:relative;
    overflow:hidden;
    border-radius:12px;
    cursor:zoom-in;
    text-align:left;
}

.dk-gallery-item:first-child{
    grid-row:span 2;
}

.dk-gallery-item:nth-child(2){
    grid-row:span 2;
}

.dk-gallery-item img{
    height:100%;
    width:100%;
    object-fit:cover;
    transition:transform .75s ease;
}

.dk-gallery-item:hover img{
    transform:scale(1.09);
}

.dk-gallery-item:after{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(
        0deg,
        rgba(0,29,34,.86),
        transparent 58%
    );
    pointer-events:none;
}

.dk-gallery-caption{
    position:absolute;
    bottom:22px;
    left:22px;
    right:22px;
    z-index:2;
    color:white;
    transition:transform .35s;
}

.dk-gallery-item:hover .dk-gallery-caption{
    transform:translateY(-6px);
}

.dk-gallery-caption strong{
    display:block;
    font-size:19px;
    font-weight:600;
}

.dk-gallery-caption small{
    display:block;
    margin-top:5px;
    color:rgba(255,255,255,.85);
    font-size:13px;
}

.dk-gallery-expand{
    position:absolute;
    top:16px;
    right:16px;
    width:38px;
    height:38px;
    display:grid;
    place-items:center;
    border-radius:50%;
    border:1px solid #ffffff85;
    color:white;
    background:rgba(0,0,0,.25);
    z-index:2;
    font-size:20px;
    transition:.3s;
}

.dk-gallery-item:hover .dk-gallery-expand{
    background:white;
    color:#005555;
}

#dk-photo-dialog{
    border:0;
    background:transparent;
    padding:0;
    width:min(1100px,95vw);
    max-width:95vw;
    max-height:95vh;
    overflow:visible;
    color:white;
}

#dk-photo-dialog::backdrop{
    background:rgba(0,17,20,.93);
    backdrop-filter:blur(8px);
}

#dk-photo-dialog .dk-large-photo{
    display:block;
    width:100%;
    height:75vh;
    object-fit:contain;
    border-radius:8px;
}

#dk-photo-dialog .dk-dialog-controls{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:16px;
    margin-top:18px;
    padding:0 10px;
}

#dk-photo-dialog button{
    width:44px;
    height:44px;
    min-width:44px;
    background:#ffffff18;
    border:1px solid #ffffff70;
    color:white;
    border-radius:50%;
    font-size:23px;
    transition:.25s;
}

#dk-photo-dialog button:hover{
    color:#005555;
    background:white;
}

#dk-photo-dialog .dk-close-photo{
    position:absolute;
    right:10px;
    top:10px;
    background:rgba(0,0,0,.6);
    z-index:5;
}

@media(max-width:991px){
    .dk-gallery-grid{
        grid-template-columns:1fr 1fr;
        grid-template-rows:300px 240px;
    }

    .dk-gallery-item:first-child,
    .dk-gallery-item:nth-child(2){
        grid-row:auto;
    }

    .dk-property-gallery{
        padding:60px 0;
    }
}

@media(max-width:576px){
    .dk-gallery-grid{
        grid-template-columns:1fr 1fr;
        grid-template-rows:230px 210px 210px;
        gap:10px;
    }

    .dk-gallery-item:first-child{
        grid-column:span 2;
    }

    .dk-gallery-item:nth-child(2){
        grid-row:span 2;
    }

    .dk-gallery-caption{
        left:12px;
        right:12px;
        bottom:14px;
    }

    .dk-gallery-caption strong{
        font-size:15px;
    }

    .dk-gallery-caption small{
        font-size:11px;
    }

    .dk-gallery-expand{
        width:30px;
        height:30px;
        font-size:16px;
    }
}

@media(prefers-reduced-motion:reduce){
    .dk-property-gallery *{
        transition:none!important;
    }
}

/* Dynamic gallery */
.dk-property-gallery .dk-gallery-grid{
    grid-auto-rows:250px;
    grid-auto-flow:dense;
}

.dk-property-gallery .dk-gallery-item:only-child{
    grid-column:1/-1;
    grid-row:span 2;
}

.dk-property-gallery .dk-gallery-caption{
    overflow-wrap:anywhere;
}

.dk-property-gallery .dk-gallery-caption small{
    display:-webkit-box;
    -webkit-line-clamp:3;
    -webkit-box-orient:vertical;
    overflow:hidden;
}

@media(max-width:991px){
    .dk-property-gallery .dk-gallery-grid{
        grid-template-rows:none;
        grid-auto-rows:240px;
    }
}

@media(max-width:576px){
    .dk-property-gallery .dk-gallery-grid{
        grid-auto-rows:210px;
    }

    .dk-property-gallery .dk-gallery-item:only-child{
        grid-row:span 1;
    }
}

</style>

<section class="dk-property-gallery" id="galeri-kos">

    <div class="container">

        <div class="dk-gallery-label">
            Galeri Darussalam Kost
        </div>

        <h2>Kenali lingkungan kos kami.</h2>

        <p>
            Lihat langsung suasana bangunan, akses kamar,
            dan ketentuan lingkungan hunian khusus putri.
        </p>

        <div class="dk-gallery-grid">

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $buildingGallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                <button
                    type="button"
                    class="dk-gallery-item"
                    data-photo="<?php echo e(asset('storage/'.$item['file'])); ?>"
                    data-caption="<?php echo e($item['title']); ?>"
                    aria-label="Perbesar foto <?php echo e($item['title']); ?>"
                >

                    <img
                        src="<?php echo e(asset('storage/'.$item['file'])); ?>"
                        alt="<?php echo e($item['description']); ?>"
                        loading="lazy"
                    >

                    <span class="dk-gallery-expand">
                        ↗
                    </span>

                    <span class="dk-gallery-caption">
                        <strong><?php echo e($item['title']); ?></strong>
                        <small><?php echo e($item['description']); ?></small>
                    </span>

                </button>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

        </div>

    </div>

</section>

<dialog id="dk-photo-dialog" aria-label="Galeri foto kos">

    <button type="button"
            class="dk-close-photo"
            aria-label="Tutup foto">
        ×
    </button>

    <img class="dk-large-photo" alt="Foto kos">

    <div class="dk-dialog-controls">

        <button type="button"
                id="dk-photo-prev"
                aria-label="Foto sebelumnya">
            ‹
        </button>

        <div class="text-center" aria-live="polite">
            <strong id="dk-photo-caption"></strong>
            <div id="dk-photo-number"></div>
        </div>

        <button type="button"
                id="dk-photo-next"
                aria-label="Foto berikutnya">
            ›
        </button>

    </div>

</dialog>

<script>
(function(){

    const items = Array.from(
        document.querySelectorAll('.dk-gallery-item')
    );

    const dialog = document.getElementById('dk-photo-dialog');

    if(!dialog || !items.length) return;

    const image = dialog.querySelector('.dk-large-photo');

    const caption = document.getElementById('dk-photo-caption');

    const number = document.getElementById('dk-photo-number');

    const reduced = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    let index = 0;

    function displayPhoto(i){

        index = (i + items.length) % items.length;

        image.src = items[index].dataset.photo;

        image.alt = items[index].dataset.caption;

        caption.textContent = items[index].dataset.caption;

        number.textContent = (index + 1) + ' / ' + items.length;

        if(!reduced && image.animate){

            image.animate([
                {opacity:0,transform:'scale(.96)'},
                {opacity:1,transform:'scale(1)'}
            ],{
                duration:350,
                easing:'ease-out'
            });
        }
    }

    items.forEach((item,i)=>{

        item.addEventListener('click',()=>{

            if(typeof dialog.showModal !== 'function'){
                window.open(item.dataset.photo,'_blank','noopener');
                return;
            }

            displayPhoto(i);

            dialog.showModal();
        });

    });

    dialog.querySelector('.dk-close-photo').onclick=()=>{
        dialog.close();
    };

    document.getElementById('dk-photo-prev').onclick=()=>{
        displayPhoto(index-1);
    };

    document.getElementById('dk-photo-next').onclick=()=>{
        displayPhoto(index+1);
    };

    dialog.addEventListener('keydown',event=>{

        if(event.key==='ArrowLeft'){
            displayPhoto(index-1);
        }

        if(event.key==='ArrowRight'){
            displayPhoto(index+1);
        }
    });

    dialog.addEventListener('click',event=>{

        if(event.target===dialog){
            dialog.close();
        }
    });

    let startX = 0;

    image.addEventListener('touchstart',event=>{
        startX = event.changedTouches[0].clientX;
    },{passive:true});

    image.addEventListener('touchend',event=>{

        const distance =
            startX - event.changedTouches[0].clientX;

        if(Math.abs(distance)>50){
            displayPhoto(index+(distance>0?1:-1));
        }

    },{passive:true});

    if(!reduced && 'IntersectionObserver' in window){

        const observer = new IntersectionObserver(entries=>{

            entries.forEach(entry=>{

                if(!entry.isIntersecting) return;

                items.forEach((item,i)=>{

                    if(item.animate){
                        item.animate([
                            {opacity:0,transform:'translateY(30px)'},
                            {opacity:1,transform:'translateY(0)'}
                        ],{
                            duration:600,
                            delay:i*110,
                            fill:'backwards',
                            easing:'ease-out'
                        });
                    }

                });

                observer.disconnect();
            });

        },{threshold:.12});

        observer.observe(
            document.querySelector('.dk-property-gallery')
        );
    }

})();
</script>

<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/user/partials/kost-gallery.blade.php ENDPATH**/ ?>