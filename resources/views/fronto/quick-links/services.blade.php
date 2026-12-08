@php
    $services = $quickLinkPage->services_data ?? [];
    $value = fn ($key, $fallback = '') => filled($services[$key] ?? null) ? $services[$key] : $fallback;
    $cards = array_values(array_filter($services['cards'] ?? [], fn ($card) => $card['is_visible'] ?? true));
    $heroImage = !empty($services['hero_image_path']) ? asset('storage/'.$services['hero_image_path']) : asset('img/services/eunital-chambers-map.svg');
@endphp

@section('title', $quickLinkPage->title.' | EUNITAL — Le Hub du monde digital')
@section('seo')<meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($value('intro', 'Découvrez les services et les chambres du Hub Digital SaaS EUNITAL.')), 155) }}">@endsection
@section('main_section')
<style>
    .services-eunital{--deep:var(--eunital-ink,#103e46);--green:var(--eunital-primary,#007f89);--teal:var(--eunital-accent,#00b8c7);font-family:'Roboto',sans-serif;color:#343a40;font-size:1rem;line-height:1.65}
    .services-eunital .services-hero{display:flex;flex-direction:column;gap:0;min-height:0;padding:0;margin-bottom:24px;background:#fff;color:#343a40}
    .services-eunital .services-art{order:-1;width:100%;height:clamp(250px,34vw,400px);display:grid;place-items:center;position:relative;overflow:hidden;margin-bottom:0;padding:10px;background:#f1f9fa}
    .services-eunital .services-art:before{content:"";position:absolute;inset:12px;border:1px solid #00a2b055;pointer-events:none;z-index:1}
    .services-eunital .services-art img{display:block;width:100%;height:100%;object-fit:contain;image-rendering:auto}
    .services-eunital .services-copy{padding:25px 30px 28px;background:#f8f9fa;border-bottom:3px solid var(--eunital-primary,#007f89)}
    .services-eunital .eyebrow,.services-eunital .section-kicker{color:var(--eunital-primary,#007f89);font-size:.78rem;letter-spacing:.08em;text-transform:uppercase;font-weight:700}
    .services-eunital h1{max-width:none;margin:8px 0 12px;color:var(--eunital-ink,#103e46);font-size:clamp(1.8rem,4vw,2.65rem);font-weight:700;letter-spacing:-.025em;line-height:1.2}
    .services-eunital h2{color:var(--eunital-ink,#103e46);font-size:clamp(1.45rem,3vw,1.9rem);font-weight:700;letter-spacing:-.015em;line-height:1.3;margin:0 0 16px}
    .services-eunital .services-intro,.services-eunital .services-lead{max-width:none;color:#454f52;font-size:1rem;line-height:1.75;white-space:pre-line}
    .services-eunital .services-section{padding:34px 30px;margin-bottom:22px;background:#fff;border:1px solid #e5eaeb}
    .services-eunital .services-section.soft{background:#f8f9fa}
    .services-eunital .services-split{display:grid;grid-template-columns:1fr .8fr;gap:36px;align-items:center}
    .services-eunital .services-quote{margin:0;padding:4px 0 4px 22px;border-left:3px solid var(--eunital-accent,#00b8c7);color:var(--eunital-primary,#007f89);font-size:1.25rem;line-height:1.6;font-weight:600}
    .services-eunital .chambers-heading{display:flex;justify-content:space-between;align-items:end;gap:20px;margin-bottom:24px}
    .services-eunital .chambers-heading h2{margin-bottom:5px}
    .services-eunital .chambers-count{flex:0 0 auto;color:var(--eunital-primary,#007f89);font-size:.85rem;font-weight:700}
    .services-eunital .chambers-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
    .services-eunital .chamber-card{display:flex;flex-direction:column;min-width:0;height:100%;overflow:hidden;border:1px solid #e1e9ea;background:#fff;color:#343a40;text-decoration:none;box-shadow:0 5px 18px #103e4608;transition:transform .2s ease,box-shadow .2s ease,border-color .2s ease}
    .services-eunital .chamber-card:hover{transform:translateY(-4px);border-color:#9bd5d8;color:#343a40;box-shadow:0 14px 30px #103e4618;text-decoration:none}
    .services-eunital .chamber-image{position:relative;display:block;width:100%;aspect-ratio:1.55;background:linear-gradient(135deg,#d9eff0,#edf5f4);overflow:hidden}
    .services-eunital .chamber-image img{display:block;width:100%;height:100%;object-fit:cover;image-rendering:auto;transition:transform .35s ease}
    .services-eunital .chamber-card:hover .chamber-image img{transform:scale(1.045)}
    .services-eunital .chamber-image:after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,transparent 55%,#062f2940);pointer-events:none}
    .services-eunital .chamber-number{position:absolute;z-index:1;right:12px;bottom:9px;color:#fff;font-size:.76rem;letter-spacing:.12em;font-weight:700;text-shadow:0 2px 6px #0008}
    .services-eunital .chamber-body{display:flex;flex-direction:column;align-items:flex-start;flex:1;padding:17px 18px 18px}
    .services-eunital .chamber-body h3{margin:0 0 8px;color:var(--eunital-ink,#103e46);font-size:1.12rem;font-weight:700;line-height:1.35}
    .services-eunital .chamber-body p{margin:0 0 16px;color:#526064;font-size:.9rem;line-height:1.6;overflow-wrap:anywhere}
    .services-eunital .chamber-link{display:inline-flex;align-items:center;gap:7px;margin-top:auto;color:var(--eunital-primary,#007f89);font-size:.83rem;font-weight:700}
    .services-eunital .services-contact{background:var(--eunital-ink,#103e46);color:#fff;border-color:var(--eunital-ink,#103e46)}
    .services-eunital .services-contact h2{color:#fff}
    .services-eunital .services-contact .section-kicker{color:#55d5d8}
    .services-eunital .services-contact p{color:#e6f0f1}
    .services-eunital .services-contact a{display:inline-block;margin-top:8px;padding:11px 17px;border-radius:3px;background:#fff;color:var(--eunital-ink,#103e46);font-weight:700;text-decoration:none}
    @media(max-width:991.98px){.services-eunital .chambers-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
    @media(max-width:767.98px){.services-eunital .services-copy,.services-eunital .services-section{padding:22px 18px}.services-eunital .services-split{grid-template-columns:1fr;gap:20px}.services-eunital .services-art{height:clamp(190px,55vw,300px)}.services-eunital .chambers-heading{align-items:flex-start;flex-direction:column;gap:6px}.services-eunital .chambers-grid{grid-template-columns:1fr;gap:13px}.services-eunital .chamber-image{aspect-ratio:1.7}.services-eunital .chamber-body{padding:15px 16px}}
    @media(prefers-reduced-motion:reduce){.services-eunital .chamber-card,.services-eunital .chamber-image img{transition:none}}
</style>
<main class="services-eunital">
    <header class="services-hero">
        <div class="services-copy">
            <div class="eyebrow">Hub Digital SaaS · Un écosystème de compétences</div>
            <h1>{{ $quickLinkPage->title }}</h1>
            <p class="services-intro"><strong>{{ $value('tagline', 'De la conception au déploiement, des solutions digitales complètes.') }}</strong><br>{{ $value('intro') }}</p>
        </div>
        <div class="services-art"><img src="{{ $heroImage }}" alt="Illustration du Hub EUNITAL et de ses quinze chambres complémentaires" fetchpriority="high"></div>
    </header>

    <section class="services-section">
        <div class="services-split"><div><div class="section-kicker">Un Hub, des expertises complémentaires</div><h2>Les bonnes compétences, réunies autour de votre projet.</h2><p class="services-lead">{{ $value('purpose') }}</p></div><blockquote class="services-quote">« Une vision claire, des équipes spécialisées et un parcours qui relie l’idée à la solution. »</blockquote></div>
    </section>

    <section class="services-section soft" id="chambres-eunital">
        <div class="chambers-heading"><div><div class="section-kicker">Nos chambres</div><h2>Quinze expertises au service de vos ambitions.</h2><p class="services-lead mb-0">Sélectionnez une chambre pour découvrir ses activités et ses réalisations.</p></div><span class="chambers-count">{{ count($cards) }} chambres</span></div>
        <div class="chambers-grid">
            @foreach ($cards as $index => $card)
                @php
                    $imagePath = $card['image_path'] ?? null;
                    $fallbackImage = $card['fallback_image'] ?? null;
                    $imageUrl = $imagePath ? asset('storage/'.$imagePath) : null;
                    if (!$imageUrl && $fallbackImage) {
                        $imageUrl = filter_var($fallbackImage, FILTER_VALIDATE_URL) ? $fallbackImage : (str_starts_with($fallbackImage, 'fronto/img/') ? asset($fallbackImage) : asset('storage/'.$fallbackImage));
                    }
                    $detailUrl = filled($card['article_slug'] ?? null) ? route('article.detail', $card['article_slug']) : route('category.activite', $card['category_slug']);
                @endphp
                <a class="chamber-card" href="{{ $detailUrl }}" aria-label="Découvrir {{ $card['name'] }}">
                    <span class="chamber-image">
                        @if ($imageUrl)<img src="{{ $imageUrl }}" alt="{{ $card['name'] }} — expertise EUNITAL" loading="lazy" decoding="async">@endif
                        <span class="chamber-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    </span>
                    <span class="chamber-body"><h3>{{ $card['name'] }}</h3><p>{{ $card['summary'] }}</p><span class="chamber-link">Découvrir la chambre <span aria-hidden="true">→</span></span></span>
                </a>
            @endforeach
        </div>
    </section>

    <section class="services-section services-contact"><div class="section-kicker">Parlons de votre besoin</div><h2>Votre projet commence par une conversation.</h2><p>Présentez-nous votre objectif, votre organisation et le résultat que vous souhaitez obtenir. Nous vous orienterons vers les compétences adaptées.</p><a href="{{ route('front.contact') }}">Contacter EUNITAL</a></section>
</main>
@endsection
