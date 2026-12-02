@php
    $doorSteps = [
        [
            'number' => '01',
            'icon' => 'fas fa-sitemap',
            'title' => 'Choisissez une Chambre',
            'description' => 'Sélectionnez le domaine adapté à votre projet pour ouvrir sa page dédiée.',
            'image' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1200&q=85',
            'image_alt' => 'Chambre moderne et élégante avec un lit confortable',
            'caption' => 'Le confort et l’accueil EUNITAL',
            'link' => route('chambers.index'),
            'link_label' => 'Découvrir les Chambres',
        ],
        [
            'number' => '02',
            'icon' => 'fas fa-concierge-bell',
            'title' => 'Choisissez un service',
            'description' => 'Cliquez sur le bouton flottant « Nos services pour… » pour afficher le catalogue, puis sélectionnez la prestation souhaitée.',
            'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1200&q=85',
            'image_alt' => 'Environnement de travail numérique avec ordinateur et outils de développement',
            'caption' => 'L’innovation à votre service',
            'link' => route('chambers.index'),
            'link_label' => 'Découvrir les services',
        ],
        [
            'number' => '03',
            'icon' => 'fas fa-paper-plane',
            'title' => 'Envoyez votre demande',
            'description' => 'Indiquez votre nom, votre email, votre téléphone et décrivez votre besoin. Un agent EUNITAL vous contactera prochainement.',
            'image' => 'https://images.unsplash.com/photo-1557200134-90327ee9fafa?auto=format&fit=crop&w=1200&q=85',
            'image_alt' => 'Illustration de communication numérique pour une demande envoyée',
            'caption' => 'Votre projet entre de bonnes mains',
            'link' => route('front.contact'),
            'link_label' => 'Soumettre ma demande',
        ],
    ];
@endphp

<section class="home-steps-section eunital-door-section" aria-labelledby="home-steps-title">
    <div class="container">
        <div class="home-section-heading">
            <p class="home-eyebrow">Un parcours simple</p>
            <h2 id="home-steps-title">Comment ça marche ?</h2>
        </div>
        <div class="row">
            @foreach ($doorSteps as $step)
                <div class="col-md-4 mb-3">
                    <article
                        class="card home-step-card h-100 eunital-door"
                        data-eunital-door
                        data-door-number="{{ $step['number'] }}"
                        tabindex="0"
                        aria-expanded="false"
                        aria-label="{{ $step['number'] }} — {{ $step['title'] }}. Survolez ou activez pour révéler l’illustration."
                    >
                        <div class="eunital-door-stage">
                            <div class="eunital-door-interior" data-door-interior aria-hidden="true">
                                <img
                                    class="eunital-door-image"
                                    data-door-image
                                    src="{{ $step['image'] }}"
                                    alt="{{ $step['image_alt'] }}"
                                    loading="lazy"
                                    decoding="async"
                                >
                                <div class="eunital-door-image-fallback" data-door-fallback hidden>
                                    <span class="fas fa-image" aria-hidden="true"></span>
                                    <span>Illustration temporairement indisponible</span>
                                </div>
                                <div class="eunital-door-interior-content">
                                    <img src="{{ asset('img/logoeunital.png') }}" alt="EUNITAL" loading="lazy">
                                    <p>{{ $step['caption'] }}</p>
                                    <a class="eunital-door-action" href="{{ $step['link'] }}" data-door-link tabindex="-1" aria-hidden="true">
                                        {{ $step['link_label'] }} <span aria-hidden="true">→</span>
                                    </a>
                                </div>
                            </div>

                            <div class="eunital-door-face" data-door-face>
                                <div class="card-body">
                                    <div class="home-step-header">
                                        <span class="home-step-number">{{ $step['number'] }}</span>
                                        <i class="{{ $step['icon'] }} home-step-icon" aria-hidden="true"></i>
                                    </div>
                                    <h3>{{ $step['title'] }}</h3>
                                    <p>{{ $step['description'] }}</p>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>

<style>
.eunital-door-section .eunital-door {
    position: relative;
    overflow: visible;
    perspective: 1300px;
}
.eunital-door-section .eunital-door-stage {
    position: relative;
    display: grid;
    min-height: 270px;
    transform-style: preserve-3d;
    perspective: 1300px;
    perspective-origin: left center;
}
.eunital-door-section .eunital-door-interior,
.eunital-door-section .eunital-door-face {
    position: relative;
    min-width: 0;
    min-height: 100%;
    grid-area: 1 / 1;
    border-radius: 0 0 12px 12px;
}
.eunital-door-section .eunital-door-interior {
    display: flex;
    overflow: hidden;
    align-items: flex-end;
    padding: 22px;
    background:
        radial-gradient(ellipse at 30% 25%, rgba(255,255,255,.92), transparent 34%),
        linear-gradient(145deg, #d9ffff 0%, #54ced3 48%, #075363 100%);
    transform: translateZ(-1px);
}
.eunital-door-section .eunital-door-image {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .9s ease, opacity .3s ease;
}
.eunital-door-section .eunital-door-image[hidden],
.eunital-door-section .eunital-door-image-fallback[hidden] { display: none; }
.eunital-door-section .eunital-door-image-fallback {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;
    padding: 24px;
    color: #fff;
    font-weight: 700;
    text-align: center;
    text-shadow: 0 2px 8px rgba(0,47,58,.4);
}
.eunital-door-section .eunital-door-image-fallback .fas { font-size: 42px; }
.eunital-door-section .eunital-door-interior::after {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0,33,45,.05) 20%, rgba(0,38,51,.7) 100%);
    content: "";
    pointer-events: none;
}
.eunital-door-section .eunital-door-interior-content {
    position: relative;
    z-index: 1;
    width: 100%;
    color: #fff;
    text-shadow: 0 2px 8px rgba(0,33,45,.45);
}
.eunital-door-section .eunital-door-interior-content > img {
    display: block;
    width: auto;
    max-width: 112px;
    max-height: 50px;
    margin-bottom: 12px;
    padding: 6px 9px;
    border: 1px solid rgba(255,255,255,.38);
    border-radius: 10px;
    background: rgba(3,55,66,.68);
    object-fit: contain;
}
.eunital-door-section .eunital-door-interior-content p {
    margin: 0 0 12px;
    color: #fff;
    font-size: 17px;
    font-weight: 800;
}
.eunital-door-section .eunital-door-action {
    display: inline-flex;
    min-height: 42px;
    align-items: center;
    gap: 12px;
    padding: 9px 16px;
    border: 1px solid rgba(255,255,255,.62);
    border-radius: 24px;
    background: rgba(0,71,82,.82);
    color: #fff;
    font-size: 14px;
    font-weight: 800;
    text-decoration: none;
    opacity: 0;
    pointer-events: none;
    transform: translateY(8px);
    transition: opacity .3s ease, transform .3s ease;
}
.eunital-door-section .eunital-door-action span { font-size: 20px; }
.eunital-door-section .eunital-door-face {
    z-index: 2;
    overflow: hidden;
    background: #fff;
    transform: rotateY(0);
    transform-origin: left center;
    transform-style: preserve-3d;
    backface-visibility: hidden;
    box-shadow: 0 0 0 rgba(7,63,75,0);
    transition:
        transform .95s cubic-bezier(.2,.72,.24,1),
        box-shadow .75s ease;
    will-change: transform;
}
.eunital-door-section .eunital-door-face .card-body {
    display: flex;
    height: 100%;
    flex-direction: column;
    padding: 25px;
    background: #fff;
    backface-visibility: hidden;
}
.eunital-door-section .eunital-door.is-open {
    z-index: 5;
}
.eunital-door-section .eunital-door.is-open .eunital-door-face {
    transform: rotateY(-108deg);
    box-shadow: 16px 8px 26px rgba(0,53,66,.34), inset -9px 0 16px rgba(0,34,48,.22);
}
.eunital-door-section .eunital-door.is-open .eunital-door-image { transform: scale(1.035); }
.eunital-door-section .eunital-door.is-open .eunital-door-action {
    opacity: 1;
    pointer-events: auto;
    transform: translateY(0);
}
.eunital-door-section .eunital-door:focus-visible {
    outline: 3px solid #45d6d5;
    outline-offset: 4px;
}
@media (max-width: 767.98px) {
    .eunital-door-section .eunital-door-stage { min-height: 250px; }
    .eunital-door-section .eunital-door { margin-bottom: 5px; }
}
@media (prefers-reduced-motion: reduce) {
    .eunital-door-section .eunital-door-face,
    .eunital-door-section .eunital-door-image,
    .eunital-door-section .eunital-door-action {
        transition-duration: .01ms !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const doors = Array.from(document.querySelectorAll('.eunital-door-section [data-eunital-door]'));
    if (!doors.length) return;

    const touchMode = window.matchMedia('(hover: none)').matches || window.matchMedia('(max-width: 991px)').matches;
    let activeDoor = null;
    let activeSource = null;
    let hasUserScrolled = false;
    let scrollFrame = null;

    function setDoorOpen(door, open, source) {
        if (open) {
            if (activeDoor && activeDoor !== door) setDoorOpen(activeDoor, false);
            activeDoor = door;
            activeSource = source;
            door.classList.add('is-open');
            door.setAttribute('aria-expanded', 'true');
            const interior = door.querySelector('[data-door-interior]');
            const link = door.querySelector('[data-door-link]');
            interior.setAttribute('aria-hidden', 'false');
            link.setAttribute('aria-hidden', 'false');
            link.tabIndex = 0;
            return;
        }

        if (activeDoor !== door) return;
        door.classList.remove('is-open');
        door.setAttribute('aria-expanded', 'false');
        const interior = door.querySelector('[data-door-interior]');
        const link = door.querySelector('[data-door-link]');
        interior.setAttribute('aria-hidden', 'true');
        link.setAttribute('aria-hidden', 'true');
        link.tabIndex = -1;
        activeDoor = null;
        activeSource = null;
    }

    function toggleDoor(door, source) {
        setDoorOpen(door, activeDoor !== door, source);
    }

    doors.forEach(function (door) {
        const image = door.querySelector('[data-door-image]');
        const fallback = door.querySelector('[data-door-fallback]');

        image.addEventListener('load', function () {
            image.hidden = false;
            fallback.hidden = true;
        });
        image.addEventListener('error', function () {
            image.hidden = true;
            fallback.hidden = false;
        });
        if (image.complete && image.naturalWidth === 0) {
            image.hidden = true;
            fallback.hidden = false;
        }

        door.addEventListener('pointerenter', function (event) {
            if (event.pointerType === 'mouse') setDoorOpen(door, true, 'pointer');
        });
        door.addEventListener('pointerleave', function (event) {
            if (event.pointerType === 'mouse' && activeSource === 'pointer') {
                setDoorOpen(door, false);
            }
        });
        door.addEventListener('focusin', function () {
            if (!touchMode && activeSource !== 'pointer') {
                setDoorOpen(door, true, 'keyboard');
            }
        });
        door.addEventListener('focusout', function () {
            window.setTimeout(function () {
                if (!door.contains(document.activeElement) && activeSource === 'keyboard') {
                    setDoorOpen(door, false);
                }
            }, 0);
        });
        door.addEventListener('click', function (event) {
            if (!touchMode || event.target.closest('a, button')) return;
            toggleDoor(door, 'touch');
        });
        door.addEventListener('keydown', function (event) {
            if ((event.key === 'Enter' || event.key === ' ') && !event.target.closest('a, button')) {
                event.preventDefault();
                toggleDoor(door, 'keyboard');
            }
            if (event.key === 'Escape' && activeDoor === door) {
                setDoorOpen(door, false);
                door.focus();
            }
        });
    });

    if (!touchMode) return;

    function updateDoorForScroll() {
        if (!hasUserScrolled) return;
        const zoneTop = window.innerHeight * .2;
        const zoneBottom = window.innerHeight * .8;
        let bestDoor = null;
        let bestRatio = 0;

        doors.forEach(function (door) {
            const rect = door.getBoundingClientRect();
            const visible = Math.max(0, Math.min(rect.bottom, zoneBottom) - Math.max(rect.top, zoneTop));
            const ratio = visible / Math.max(1, Math.min(rect.height, zoneBottom - zoneTop));
            if (ratio > bestRatio) {
                bestDoor = door;
                bestRatio = ratio;
            }
        });

        if (bestDoor && bestRatio >= .45) {
            setDoorOpen(bestDoor, true, 'scroll');
        } else if (activeDoor && activeSource !== 'pointer' && activeSource !== 'keyboard') {
            setDoorOpen(activeDoor, false);
        }
    }

    window.addEventListener('scroll', function () {
        hasUserScrolled = true;
        if (scrollFrame !== null) return;
        scrollFrame = window.requestAnimationFrame(function () {
            scrollFrame = null;
            updateDoorForScroll();
        });
    }, { passive: true });

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(updateDoorForScroll, {
            rootMargin: '-20% 0px -20% 0px',
            threshold: [0, .25, .45, .7, 1]
        });
        doors.forEach(function (door) {
            observer.observe(door);
        });
    }
});
</script>
