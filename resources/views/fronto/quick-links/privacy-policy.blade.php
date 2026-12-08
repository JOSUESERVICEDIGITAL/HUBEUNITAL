@php
    $privacy = $quickLinkPage->privacy_data ?? [];
    $value = fn ($key, $fallback = '') => filled($privacy[$key] ?? null) ? $privacy[$key] : $fallback;
@endphp

@section('title', $quickLinkPage->title.' | EUNITAL — Confidentialité')
@section('seo')<meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($value('intro', 'Découvrez comment EUNITAL traite et protège les informations personnelles.')), 155) }}">@endsection
@section('main_section')
<style>
    .privacy-eunital{--deep:var(--eunital-ink,#103e46);--green:var(--eunital-primary,#007f89);--teal:var(--eunital-accent,#00b8c7);font-family:'Roboto',sans-serif;color:#343a40;font-size:1rem;line-height:1.65}
    .privacy-eunital .privacy-hero{display:flex;flex-direction:column;gap:0;min-height:0;padding:0;margin-bottom:24px;background:#fff;color:#343a40}
    .privacy-eunital .privacy-art{order:-1;width:100%;height:clamp(220px,32vw,380px);display:grid;place-items:center;position:relative;overflow:hidden;margin-bottom:0;background:radial-gradient(ellipse at 72% 25%,#00b8c733,transparent 36%),linear-gradient(125deg,#103e46,#007f89)}
    .privacy-eunital .privacy-art:before{content:"";position:absolute;inset:12px;border:1px solid #ffffff55;pointer-events:none}
    .privacy-eunital .privacy-art:after{content:"EUNITAL";position:absolute;right:5%;bottom:-.24em;color:#ffffff12;font-size:clamp(5rem,15vw,12rem);line-height:1;font-weight:800;letter-spacing:.08em}
    .privacy-eunital .privacy-mark{z-index:1;width:clamp(92px,14vw,150px);height:clamp(92px,14vw,150px);border:1px solid #ffffff70;border-radius:50%;display:grid;place-items:center;color:#fff;background:#ffffff12;box-shadow:0 0 0 20px #ffffff0a,0 0 0 42px #ffffff08}
    .privacy-eunital .privacy-mark svg{width:44%;height:44%;fill:none;stroke:currentColor;stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round}
    .privacy-eunital .privacy-copy{padding:25px 30px 28px;background:#f8f9fa;border-bottom:3px solid var(--eunital-primary,#007f89)}
    .privacy-eunital .eyebrow,.privacy-eunital .section-kicker{color:var(--eunital-primary,#007f89);font-size:.78rem;letter-spacing:.08em;text-transform:uppercase;font-weight:700}
    .privacy-eunital h1{max-width:none;margin:8px 0 12px;color:var(--eunital-ink,#103e46);font-size:clamp(1.8rem,4vw,2.65rem);font-weight:700;letter-spacing:-.025em;line-height:1.2}
    .privacy-eunital h2{color:var(--eunital-ink,#103e46);font-size:clamp(1.45rem,3vw,1.9rem);font-weight:700;letter-spacing:-.015em;line-height:1.3;margin:0 0 16px}
    .privacy-eunital .privacy-intro,.privacy-eunital .privacy-lead{max-width:none;color:#454f52;font-size:1rem;line-height:1.75;white-space:pre-line}
    .privacy-eunital .privacy-updated{display:inline-flex;align-items:center;gap:8px;margin-top:8px;padding:7px 12px;border:1px solid #b9dfe1;background:#f5fbfb;color:var(--eunital-ink,#103e46);font-size:.84rem}
    .privacy-eunital .privacy-section{padding:34px 30px;margin-bottom:22px;background:#fff;border:1px solid #e5eaeb}
    .privacy-eunital .privacy-section.soft{background:#f8f9fa}
    .privacy-eunital .privacy-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:26px}
    .privacy-eunital .privacy-card{height:100%;padding:22px;border:1px solid #e5eaeb;background:#fff}
    .privacy-eunital .privacy-card p{margin:0;color:#454f52;white-space:pre-line;overflow-wrap:anywhere}
    .privacy-eunital .privacy-quote{margin:0;padding:4px 0 4px 22px;border-left:3px solid var(--eunital-accent,#00b8c7);color:var(--eunital-ink,#103e46);font-size:1.15rem;line-height:1.7;white-space:pre-line;overflow-wrap:anywhere}
    .privacy-eunital .privacy-contact{background:var(--eunital-ink,#103e46);color:#fff;border-color:var(--eunital-ink,#103e46)}
    .privacy-eunital .privacy-contact h2{color:#fff}
    .privacy-eunital .privacy-contact .section-kicker{color:#55d5d8}
    .privacy-eunital .privacy-contact p{color:#e6f0f1;white-space:pre-line}
    .privacy-eunital .privacy-contact a{display:inline-block;margin-top:8px;padding:11px 17px;border-radius:3px;background:#fff;color:var(--eunital-ink,#103e46);font-weight:700;text-decoration:none}
    @media(max-width:767px){.privacy-eunital .privacy-copy,.privacy-eunital .privacy-section{padding:22px 18px}.privacy-eunital .privacy-grid{grid-template-columns:1fr;gap:16px}.privacy-eunital .privacy-art{height:clamp(190px,55vw,300px)}.privacy-eunital .privacy-card{padding:18px}}
</style>
<main class="privacy-eunital">
    <header class="privacy-hero">
        <div class="privacy-copy">
            <div class="eyebrow">Confidentialité et données personnelles</div>
            <h1>{{ $quickLinkPage->title }}</h1>
            <p class="privacy-intro">{{ $value('tagline', 'Votre confiance compte. Vos données aussi.') }}<br>{{ $value('intro') }}</p>
            @if ($value('last_updated'))<span class="privacy-updated">Dernière mise à jour : {{ $value('last_updated') }}</span>@endif
        </div>
        <div class="privacy-art" aria-hidden="true"><div class="privacy-mark"><svg viewBox="0 0 24 24"><path d="M12 3 19 6v5c0 5-3 8-7 10-4-2-7-5-7-10V6l7-3Z"/><rect x="9" y="10" width="6" height="5" rx="1"/><path d="M10 10V8a2 2 0 0 1 4 0v2"/></svg></div></div>
    </header>

    <section class="privacy-section">
        <div class="section-kicker">Qui répond de vos données ?</div>
        <div class="privacy-grid"><div><h2>Responsable du traitement</h2><p class="privacy-lead">{{ $value('controller') }}</p></div><blockquote class="privacy-quote">« La confidentialité fait partie de la relation de confiance que nous souhaitons construire avec chaque personne. »</blockquote></div>
    </section>

    <section class="privacy-section soft"><div class="privacy-grid">
        <article class="privacy-card"><div class="section-kicker">01 · Collecte</div><h2>Les informations concernées</h2><p>{{ $value('data_collected') }}</p></article>
        <article class="privacy-card"><div class="section-kicker">02 · Utilisation</div><h2>Pourquoi les utilisons-nous ?</h2><p>{{ $value('purposes') }}</p></article>
    </div></section>

    <section class="privacy-section"><div class="section-kicker">Traitement responsable</div><h2>Cadre et circulation des données</h2><div class="privacy-grid">
        <article class="privacy-card"><h2>Base du traitement</h2><p>{{ $value('legal_basis') }}</p></article>
        <article class="privacy-card"><h2>Accès et partage</h2><p>{{ $value('sharing') }}</p></article>
        <article class="privacy-card"><h2>Durée de conservation</h2><p>{{ $value('retention') }}</p></article>
        <article class="privacy-card"><h2>Sécurité</h2><p>{{ $value('security') }}</p></article>
    </div></section>

    <section class="privacy-section soft"><div class="privacy-grid">
        <article><div class="section-kicker">Navigation</div><h2>Cookies et technologies similaires</h2><p class="privacy-lead">{{ $value('cookies') }}</p></article>
        <article><div class="section-kicker">Vos choix</div><h2>Vos droits et vos demandes</h2><p class="privacy-lead">{{ $value('rights') }}</p></article>
    </div></section>

    <section class="privacy-section privacy-contact"><div class="section-kicker">Nous contacter</div><h2>Une question sur vos informations ?</h2><p>{{ $value('contact') }}</p><a href="{{ route('front.contact') }}">Contacter EUNITAL</a></section>
</main>
@endsection
