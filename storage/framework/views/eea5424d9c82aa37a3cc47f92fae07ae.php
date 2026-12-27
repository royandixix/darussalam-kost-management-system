<?php
    $locationProfile = \App\Models\KostProfile::current();
?>

<style>
.dk-location {
    background: #ffffff;
    padding: 85px 0;
    overflow: hidden;
}

.dk-location .dk-label {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: #005555;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 18px;
}

.dk-location .dk-label::before {
    content: "";
    height: 2px;
    width: 32px;
    background: #005555;
}

.dk-location h2 {
    font-size: clamp(30px, 4vw, 42px);
    line-height: 1.2;
    font-weight: 700;
    color: #00204a;
    margin-bottom: 20px;
}

.dk-location .dk-description {
    color: #687580;
    line-height: 1.9;
    margin-bottom: 25px;
}

.dk-location .dk-address {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    margin-bottom: 25px;
}

.dk-location .dk-marker {
    width: 48px;
    height: 48px;
    min-width: 48px;
    background: #eaf5f2;
    color: #005555;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 50%;
    font-size: 22px;
}

.dk-location .dk-address-title {
    font-size: 16px;
    color: #00204a;
    font-weight: 600;
    margin-bottom: 6px;
}

.dk-location .dk-address-text {
    font-size: 15px;
    color: #53636e;
    line-height: 1.8;
    margin: 0;
    overflow-wrap: anywhere;
}

.dk-location .dk-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
    margin-top: 24px;
}

.dk-location .dk-actions .btn {
    transition: transform .25s ease, box-shadow .25s ease;
}

.dk-location .dk-actions .btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,85,85,.14);
}

.dk-location .dk-map {
    position: relative;
    width: 100%;
    height: 410px;
    overflow: hidden;
    background: #eef4f3;
    border-radius: 8px;
}

.dk-location .dk-map iframe {
    width: 100%;
    height: 100%;
    display: block;
    border: 0;
}

.dk-location .dk-copy-message {
    min-height: 24px;
    margin-top: 12px;
    color: #005555;
    font-size: 14px;
    font-weight: 500;
}

.dk-location .dk-open-map {
    color: #005555;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
}

.dk-location .dk-open-map:hover {
    text-decoration: underline;
}

@media(max-width: 991px) {
    .dk-location {
        padding: 55px 0;
    }

    .dk-location .dk-map {
        height: 340px;
        margin-top: 25px;
    }
}

@media(max-width: 576px) {
    .dk-location {
        padding: 45px 0;
    }

    .dk-location .dk-map {
        height: 290px;
    }

    .dk-location .dk-actions .btn {
        width: 100%;
    }
}

@media(prefers-reduced-motion: reduce) {
    .dk-location .dk-actions .btn {
        transition: none;
    }
}
</style>

<section
    class="dk-location"
    id="lokasi-kos"
    aria-labelledby="dk-location-heading"
>
    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-5">

                <div class="dk-location-content">

                    <div class="dk-label">
                        Lokasi Kami
                    </div>

                    <h2 id="dk-location-heading">
                        Temukan
                        <br>
                        <span class="text-primary">
                            <?php echo e($locationProfile->name); ?>

                        </span>
                    </h2>

                    <p class="dk-description">
                        Hunian khusus putri di
                        <?php echo e($locationProfile->city); ?>.
                        Gunakan peta dan petunjuk arah
                        untuk menemukan lokasi kos.
                    </p>

                    <div class="dk-address">

                        <div class="dk-marker">
                            <span
                                class="icon-map-marker"
                                aria-hidden="true"
                            ></span>
                        </div>

                        <div>

                            <div class="dk-address-title">
                                Alamat Lengkap
                            </div>

                            <p
                                class="dk-address-text"
                                id="dk-address-text"
                            >
                                <?php echo e($locationProfile->address); ?>

                            </p>

                        </div>

                    </div>

                    <div class="dk-actions">

                        <a
                            href="<?php echo e($locationProfile->directionsUrl()); ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-primary py-3 px-4"
                        >
                            <span class="icon-location-arrow me-2"></span>
                            Petunjuk Arah
                        </a>

                        <button
                            type="button"
                            class="btn btn-outline-primary py-3 px-4"
                            id="dk-copy-address"
                        >
                            Salin Alamat
                        </button>

                    </div>

                    <div
                        class="dk-copy-message"
                        id="dk-copy-message"
                        role="status"
                        aria-live="polite"
                    ></div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($locationProfile->whatsappUrl()): ?>

                        <a
                            href="<?php echo e($locationProfile->whatsappUrl()); ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="dk-open-map"
                        >
                            <span class="icon-whatsapp me-2"></span>
                            Hubungi Pengelola Kos
                        </a>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>

            </div>

            <div class="col-lg-6 offset-lg-1">

                <div class="dk-map">

                    <iframe
                        src="<?php echo e($locationProfile->embedUrl()); ?>"
                        title="Peta lokasi <?php echo e($locationProfile->name); ?>"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade"
                    ></iframe>

                </div>

                <div class="mt-3 text-end">

                    <a
                        href="<?php echo e($locationProfile->googleMapsUrl()); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="dk-open-map"
                    >
                        Buka di Google Maps
                        <span class="icon-arrow-right ms-1"></span>
                    </a>

                </div>

            </div>

        </div>

    </div>
</section>

<script>
(function () {

    const section = document.getElementById('lokasi-kos');
    const button = document.getElementById('dk-copy-address');
    const address = document.getElementById('dk-address-text');
    const message = document.getElementById('dk-copy-message');

    if (!section || !button || !address || !message) {
        return;
    }

    let timer;

    button.addEventListener('click', async function () {

        const text = address.textContent.trim();

        clearTimeout(timer);

        try {

            await navigator.clipboard.writeText(text);

            button.textContent = 'Berhasil Disalin';
            message.textContent = 'Alamat kos berhasil disalin.';

        } catch (error) {

            const range = document.createRange();

            range.selectNodeContents(address);

            const selection = window.getSelection();

            selection.removeAllRanges();
            selection.addRange(range);

            message.textContent =
                'Alamat dipilih. Tekan Command+C atau Ctrl+C untuk menyalin.';

        }

        timer = setTimeout(function () {
            button.textContent = 'Salin Alamat';
            message.textContent = '';
        }, 3500);

    });

    if (
        'IntersectionObserver' in window &&
        section.animate &&
        !window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches
    ) {

        const observer = new IntersectionObserver(
            function (entries) {

                entries.forEach(function (entry) {

                    if (!entry.isIntersecting) {
                        return;
                    }

                    const content = section.querySelector(
                        '.dk-location-content'
                    );

                    const map = section.querySelector('.dk-map');

                    content.animate(
                        [
                            {
                                opacity: 0,
                                transform: 'translateY(24px)'
                            },
                            {
                                opacity: 1,
                                transform: 'translateY(0)'
                            }
                        ],
                        {
                            duration: 650,
                            easing: 'ease-out'
                        }
                    );

                    map.animate(
                        [
                            {
                                opacity: 0,
                                transform: 'translateY(30px)'
                            },
                            {
                                opacity: 1,
                                transform: 'translateY(0)'
                            }
                        ],
                        {
                            duration: 750,
                            delay: 100,
                            fill: 'backwards',
                            easing: 'ease-out'
                        }
                    );

                    observer.disconnect();

                });

            },
            { threshold: 0.12 }
        );

        observer.observe(section);
    }

})();
</script>
<?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/user/partials/kost-location.blade.php ENDPATH**/ ?>