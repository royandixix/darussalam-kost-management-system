


<style>

#dk-reading-progress{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:3px;
    z-index:9998;
    pointer-events:none;
    transform:scaleX(0);
    transform-origin:left;
    background:linear-gradient(
        90deg,
        #005555,
        #19b99b,
        #88e9cc
    );
    box-shadow:0 0 12px rgba(25,185,155,.45);
}

#dk-back-top{
    position:fixed;
    right:28px;
    bottom:28px;
    width:54px;
    height:54px;
    border:0;
    padding:3px;
    border-radius:50%;
    z-index:990;
    cursor:pointer;
    background:conic-gradient(
        #21bd9c var(--progress,0%),
        #dceae6 0
    );
    box-shadow:0 10px 35px rgba(0,55,55,.2);
    opacity:0;
    visibility:hidden;
    transform:translateY(25px) scale(.85);
    transition:
        opacity .35s,
        transform .35s,
        visibility .35s;
}

#dk-back-top.dk-visible{
    opacity:1;
    visibility:visible;
    transform:translateY(0) scale(1);
}

#dk-back-top span{
    display:flex;
    justify-content:center;
    align-items:center;
    width:100%;
    height:100%;
    background:#005555;
    color:white;
    border-radius:50%;
    transition:background .3s;
}

#dk-back-top svg{
    width:22px;
    height:22px;
    transition:transform .3s;
}

#dk-back-top:hover span{
    background:#003d3d;
}

#dk-back-top:hover svg{
    transform:translateY(-4px);
}

.dk-homepage-v2 .dk-hero{
    isolation:isolate;
}

.dk-homepage-v2 .dk-spotlight{
    position:absolute;
    inset:0;
    pointer-events:none;
    z-index:2;
    background:radial-gradient(
        420px circle at var(--mx,50%) var(--my,50%),
        rgba(102,255,218,.13),
        transparent 78%
    );
    opacity:0;
    transition:opacity .5s;
}

.dk-homepage-v2 .dk-hero:hover .dk-spotlight{
    opacity:1;
}

.dk-homepage-v2 .dk-motion-orb{
    position:absolute;
    width:180px;
    height:180px;
    border-radius:50%;
    pointer-events:none;
    z-index:2;
    right:8%;
    top:14%;
    background:radial-gradient(
        circle,
        rgba(119,255,223,.09),
        transparent 70%
    );
    animation:dkOrbFloat 9s ease-in-out infinite;
}

@keyframes dkOrbFloat{
    0%,100%{
        transform:translate3d(0,0,0);
    }
    50%{
        transform:translate3d(-35px,35px,0);
    }
}

.dk-homepage-v2 .btn{
    position:relative;
    overflow:hidden;
    isolation:isolate;
    transition:
        translate .3s cubic-bezier(.2,.8,.2,1),
        box-shadow .35s,
        color .3s,
        background-color .3s;
}

.dk-homepage-v2 .btn:active{
    scale:.97;
}

.dk-homepage-v2 .dk-ripple{
    position:absolute;
    pointer-events:none;
    border-radius:50%;
    background:rgba(180,255,232,.42);
    transform:scale(0);
    animation:dkRippleEffect .7s ease-out forwards;
}

@keyframes dkRippleEffect{
    100%{
        transform:scale(2.4);
        opacity:0;
    }
}

.dk-homepage-v2 .dk-stats > *{
    transition:
        translate .4s cubic-bezier(.2,.8,.2,1),
        box-shadow .4s;
}

.dk-homepage-v2 .dk-stats > * svg,
.dk-homepage-v2 .dk-stats > * img{
    transition:
        rotate .45s,
        scale .45s;
}

.dk-homepage-v2 .dk-faq summary{
    cursor:pointer;
    transition:
        padding-left .3s,
        color .3s;
}

.dk-homepage-v2 .dk-faq summary:hover{
    padding-left:8px;
    color:#008779;
}

.dk-property-gallery .dk-gallery-item{
    transition:
        translate .4s,
        box-shadow .4s;
}

.dk-property-gallery .dk-gallery-item img{
    transition:
        transform .85s cubic-bezier(.2,.7,.2,1),
        filter .6s;
}

.dk-property-gallery .dk-gallery-item:focus-visible,
.dk-homepage-v2 .btn:focus-visible,
#dk-back-top:focus-visible{
    outline:3px solid #22bfa3;
    outline-offset:5px;
}

@media(hover:hover) and (pointer:fine){

    .dk-homepage-v2 .btn:hover{
        translate:0 -4px;
        box-shadow:0 14px 30px rgba(0,70,65,.2);
    }

    .dk-homepage-v2 .dk-stats > *:hover{
        translate:0 -7px;
    }

    .dk-homepage-v2 .dk-stats > *:hover svg,
    .dk-homepage-v2 .dk-stats > *:hover img{
        rotate:-5deg;
        scale:1.09;
    }

    .dk-property-gallery .dk-gallery-item:hover{
        translate:0 -5px;
        box-shadow:0 20px 42px rgba(0,45,45,.18);
    }

    .dk-property-gallery .dk-gallery-item:hover img{
        transform:scale(1.08);
        filter:brightness(1.05);
    }

}

@media(max-width:768px){

    #dk-back-top{
        width:46px;
        height:46px;
        right:16px;
        bottom:calc(20px + env(safe-area-inset-bottom));
    }

    .dk-homepage-v2 .dk-spotlight,
    .dk-homepage-v2 .dk-motion-orb{
        display:none;
    }

}

@media(prefers-reduced-motion:reduce){

    .dk-homepage-v2 .dk-motion-orb,
    .dk-homepage-v2 .dk-ripple,
    .dk-homepage-v2 .dk-spotlight{
        display:none;
    }

    #dk-back-top,
    #dk-back-top svg,
    .dk-homepage-v2 .btn,
    .dk-homepage-v2 .dk-stats > *,
    .dk-property-gallery .dk-gallery-item,
    .dk-property-gallery .dk-gallery-item img{
        transition:none!important;
        animation:none!important;
    }

}

</style>

<div id="dk-reading-progress" aria-hidden="true"></div>

<button
    type="button"
    id="dk-back-top"
    aria-label="Kembali ke atas"
    title="Kembali ke atas"
>
    <span>
        <svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
        >
            <path d="M12 19V5"/>
            <path d="M5 12l7-7 7 7"/>
        </svg>
    </span>
</button>

<script>
(function(){

    function startMotion(){

        const root = document.querySelector('.dk-homepage-v2');

        if(!root || root.dataset.motionReady) return;

        root.dataset.motionReady = 'true';

        const reduced = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        );

        const desktop = window.matchMedia(
            '(hover:hover) and (pointer:fine)'
        );

        const hero = root.querySelector('.dk-hero');

        const progress = document.getElementById(
            'dk-reading-progress'
        );

        const topButton = document.getElementById(
            'dk-back-top'
        );

        const ease = 'cubic-bezier(.16,1,.3,1)';

        function animate(element, frames, options){

            if(!element || !element.animate || reduced.matches){
                return;
            }

            return element.animate(frames,{
                duration:850,
                easing:ease,
                fill:'backwards',
                ...options
            });

        }

        /* SCROLL PROGRESS */

        let scheduled = false;

        function updateScroll(){

            const max = document.documentElement.scrollHeight
                - window.innerHeight;

            const ratio = max > 0
                ? Math.min(1,Math.max(0,window.scrollY/max))
                : 0;

            if(progress){
                progress.style.transform = `scaleX(${ratio})`;
            }

            if(topButton){

                topButton.style.setProperty(
                    '--progress',
                    `${ratio*100}%`
                );

                topButton.classList.toggle(
                    'dk-visible',
                    window.scrollY > 350
                );

            }

            scheduled = false;
        }

        function requestUpdate(){

            if(scheduled) return;

            scheduled = true;

            requestAnimationFrame(updateScroll);
        }

        window.addEventListener(
            'scroll',
            requestUpdate,
            {passive:true}
        );

        window.addEventListener('resize',requestUpdate);
        window.addEventListener('load',requestUpdate);
        window.addEventListener('pageshow',requestUpdate);

        updateScroll();

        if(topButton){

            topButton.addEventListener('click',()=>{

                window.scrollTo({
                    top:0,
                    behavior:reduced.matches ? 'instant' : 'smooth'
                });

            });

        }

        /* HERO CINEMATIC ENTRANCE */

        if(hero && !reduced.matches){

            const background = hero.querySelector(
                '.dk-gallery-wrap'
            );

            if(background){

                animate(background,[
                    {
                        clipPath:'inset(0 0 100% 0)',
                        filter:'brightness(.6)'
                    },
                    {
                        clipPath:'inset(0 0 0% 0)',
                        filter:'brightness(1)'
                    }
                ],{
                    duration:1250,
                    easing:'cubic-bezier(.76,0,.24,1)'
                });

            }

            const content = hero.querySelector(
                '.dk-enter'
            ) || hero;

            const elements = content.querySelectorAll(
                'h1,h2,p,.dk-actions,.dk-facts,.dk-badge'
            );

            elements.forEach((element,index)=>{

                if(element.parentElement.closest(
                    '.dk-actions,.dk-facts'
                )) return;

                animate(element,[
                    {
                        opacity:0,
                        translate:'0 38px',
                        filter:'blur(5px)'
                    },
                    {
                        opacity:1,
                        translate:'0 0',
                        filter:'blur(0px)'
                    }
                ],{
                    duration:950,
                    delay:180 + Math.min(index,6)*125
                });

            });

            if(desktop.matches){

                const spotlight = document.createElement('div');

                spotlight.className = 'dk-spotlight';
                spotlight.setAttribute('aria-hidden','true');

                hero.appendChild(spotlight);

                const orb = document.createElement('div');

                orb.className = 'dk-motion-orb';
                orb.setAttribute('aria-hidden','true');

                hero.appendChild(orb);

                let pointerFrame = null;

                hero.addEventListener('pointermove',event=>{

                    if(pointerFrame || reduced.matches) return;

                    pointerFrame = requestAnimationFrame(()=>{

                        const rect = hero.getBoundingClientRect();

                        spotlight.style.setProperty(
                            '--mx',
                            `${event.clientX-rect.left}px`
                        );

                        spotlight.style.setProperty(
                            '--my',
                            `${event.clientY-rect.top}px`
                        );

                        pointerFrame = null;

                    });

                },{passive:true});

            }

        }

        /* STAGGER SCROLL REVEAL */

        if(
            'IntersectionObserver' in window
            && !reduced.matches
        ){

            const observer = new IntersectionObserver(entries=>{

                entries.forEach(entry=>{

                    if(!entry.isIntersecting) return;

                    const element = entry.target;

                    const delay = Number(
                        element.dataset.dkMotionDelay || 0
                    );

                    animate(element,[
                        {
                            opacity:0,
                            translate:'0 32px'
                        },
                        {
                            opacity:1,
                            translate:'0 0'
                        }
                    ],{
                        duration:800,
                        delay:delay
                    });

                    observer.unobserve(element);

                });

            },{
                threshold:.08,
                rootMargin:'0px 0px -25px 0px'
            });

            const targets = new Set();

            function watch(element,delay=0){

                if(!element || targets.has(element)) return;

                if(element.closest('.dk-hero')) return;

                if(element.matches('.dk-reveal')) return;

                targets.add(element);

                element.dataset.dkMotionDelay = delay;

                observer.observe(element);

            }

            root.querySelectorAll('h2').forEach(element=>{
                watch(element,40);
            });

            [
                '.dk-stats',
                '.dk-faq',
                '.dk-activity',
                '#pilihan-kamar .row'
            ].forEach(selector=>{

                root.querySelectorAll(selector).forEach(group=>{

                    Array.from(group.children).forEach(
                        (element,index)=>{

                            if(element.matches(
                                'script,style,template'
                            )) return;

                            watch(element,Math.min(index,5)*95);

                        }
                    );

                });

            });

            document.querySelectorAll(
                '.dk-property-gallery h2,'+
                '.dk-property-gallery .dk-gallery-label,'+
                '#lokasi-kos h2,'+
                '#lokasi-kos iframe'
            ).forEach((element,index)=>{

                watch(element,index*70);

            });

        }

        /* BUTTON RIPPLE */

        root.querySelectorAll('.btn').forEach(button=>{

            button.addEventListener('click',event=>{

                if(reduced.matches) return;

                const rect = button.getBoundingClientRect();

                const size = Math.max(
                    rect.width,
                    rect.height
                );

                const ripple = document.createElement('span');

                ripple.className = 'dk-ripple';

                ripple.setAttribute('aria-hidden','true');

                const x = event.detail
                    ? event.clientX - rect.left
                    : rect.width/2;

                const y = event.detail
                    ? event.clientY - rect.top
                    : rect.height/2;

                ripple.style.width = `${size}px`;
                ripple.style.height = `${size}px`;
                ripple.style.left = `${x-size/2}px`;
                ripple.style.top = `${y-size/2}px`;

                button.appendChild(ripple);

                setTimeout(()=>ripple.remove(),750);

            });

            if(desktop.matches){

                button.addEventListener('pointermove',event=>{

                    if(reduced.matches) return;

                    const rect = button.getBoundingClientRect();

                    const x = (
                        event.clientX - rect.left - rect.width/2
                    )*.065;

                    const y = (
                        event.clientY - rect.top - rect.height/2
                    )*.12;

                    button.style.translate = `${x}px ${y-3}px`;

                });

                button.addEventListener('pointerleave',()=>{

                    button.style.removeProperty('translate');

                });

            }

        });

        /* FAQ INTERACTIVE */

        root.querySelectorAll('.dk-faq details').forEach(item=>{

            item.addEventListener('toggle',()=>{

                if(!item.open || reduced.matches) return;

                Array.from(item.children).forEach(child=>{

                    if(child.tagName === 'SUMMARY') return;

                    animate(child,[
                        {
                            opacity:0,
                            translate:'0 -10px'
                        },
                        {
                            opacity:1,
                            translate:'0 0'
                        }
                    ],{
                        duration:450
                    });

                });

            });

        });

        console.info(
            'Darussalam Kost • Premium Motion V1 aktif'
        );

    }

    if(document.readyState === 'loading'){

        document.addEventListener(
            'DOMContentLoaded',
            startMotion,
            {once:true}
        );

    }else{

        startMotion();

    }

})();
</script>
<?php /**PATH /Users/mac/Downloads/darussalam-kost-1/resources/views/user/partials/homepage-motion.blade.php ENDPATH**/ ?>