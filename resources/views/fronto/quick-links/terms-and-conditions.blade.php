@php
    $terms = $quickLinkPage->terms_data ?? [];
    $value = fn ($key, $fallback = '') => filled($terms[$key] ?? null) ? $terms[$key] : $fallback;
@endphp

@section('title', $quickLinkPage->title.' | EUNITAL — Conditions d’utilisation')
@section('seo')<meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($value('intro', 'Consultez les conditions générales d’utilisation du site et des services EUNITAL.')), 155) }}">@endsection
@section('main_section')
<style>
    .terms-eunital{--deep:var(--eunital-ink,#103e46);--green:var(--eunital-primary,#007f89);--teal:var(--eunital-accent,#00b8c7);font-family:'Roboto',sans-serif;color:#343a40;font-size:1rem;line-height:1.65}
    .terms-eunital .terms-hero{display:flex;flex-direction:column;gap:0;min-height:0;padding:0;margin-bottom:24px;background:#fff;color:#343a40}
    .terms-eunital .terms-art{order:-1;width:100%;height:clamp(220px,32vw,380px);display:grid;place-items:center;position:relative;overflow:hidden;margin-bottom:0;background:radial-gradient(ellipse at 72% 25%,#00b8c733,transparent 36%),linear-gradient(125deg,#103e46,#007f89)}
    .terms-eunital .terms-art:before{content:"";position:absolute;inset:12px;border:1px solid #ffffff55;pointer-events:none}
    .terms-eunital .terms-art:after{content:"EUNITAL";position:absolute;right:5%;bottom:-.24em;color:#ffffff12;font-size:clamp(5rem,15vw,12rem);line-height:1;font-weight:800;letter-spacing:.08em}
    .terms-eunital .terms-mark{z-index:1;width:clamp(92px,14vw,150px);height:clamp(92px,14vw,150px);border:1px solid #ffffff70;border-radius:50%;display:grid;place-items:center;color:#fff;background:#ffffff12;box-shadow:0 0 0 20px #ffffff0a,0 0 0 42px #ffffff08}
    .terms-eunital .terms-mark svg{width:44%;height:44%;fill:none;stroke:currentColor;stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round}
    .terms-eunital .terms-copy{padding:25px 30px 28px;background:#f8f9fa;border-bottom:3px solid var(--eunital-primary,#007f89)}
    .terms-eunital .eyebrow,.terms-eunital .section-kicker{color:var(--eunital-primary,#007f89);font-size:.78rem;letter-spacing:.08em;text-transform:uppercase;font-weight:700}
    .terms-eunital h1{max-width:none;margin:8px 0 12px;color:var(--eunital-ink,#103e46);font-size:clamp(1.8rem,4vw,2.65rem);font-weight:700;letter-spacing:-.025em;line-height:1.2}
    .terms-eunital h2{color:var(--eunital-ink,#103e46);font-size:clamp(1.45rem,3vw,1.9rem);font-weight:700;letter-spacing:-.015em;line-height:1.3;margin:0 0 16px}
    .terms-eunital .terms-intro,.terms-eunital .terms-lead{max-width:none;color:#454f52;font-size:1rem;line-height:1.75;white-space:pre-line}
    .terms-eunital .terms-updated{display:inline-flex;align-items:center;gap:8px;margin-top:8px;padding:7px 12px;border:1px solid #b9dfe1;background:#f5fbfb;color:var(--eunital-ink,#103e46);font-size:.84rem}
    .terms-eunital .terms-section{padding:34px 30px;margin-bottom:22px;background:#fff;border:1px solid #e5eaeb}
    .terms-eunital .terms-section.soft{background:#f8f9fa}
    .terms-eunital .terms-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:26px}
    .terms-eunital .terms-card{height:100%;padding:22px;border:1px solid #e5eaeb;background:#fff}
    .terms-eunital .terms-card p{margin:0;color:#454f52;white-space:pre-line;overflow-wrap:anywhere}
    .terms-eunital .terms-quote{margin:0;padding:4px 0 4px 22px;border-left:3px solid var(--eunital-accent,#00b8c7);color:var(--eunital-ink,#103e46);font-size:1.15rem;line-height:1.7;white-space:pre-line;overflow-wrap:anywhere}
    .terms-eunital .terms-contact{background:var(--eunital-ink,#103e46);color:#fff;border-color:var(--eunital-ink,#103e46)}
    .terms-eunital .terms-contact h2{color:#fff}
    .terms-eunital .terms-contact .section-kicker{color:#55d5d8}
    .terms-eunital .terms-contact p{color:#e6f0f1;white-space:pre-line}
    .terms-eunital .terms-contact a{display:inline-block;margin-top:8px;padding:11px 17px;border-radius:3px;background:#fff;color:var(--eunital-ink,#103e46);font-weight:700;text-decoration:none}
    @media(max-width:767px){.terms-eunital .terms-copy,.terms-eunital .terms-section{padding:22px 18px}.terms-eunital .terms-grid{grid-template-columns:1fr;gap:16px}.terms-eunital .terms-art{height:clamp(190px,55vw,300px)}.terms-eunital .terms-card{padding:18px}}
</style>
<main class="terms-eunital">
    <header class="terms-hero">
        <div class="terms-copy">
            <div class="eyebrow">Conditions générales d’utilisation</div>
            <h1>{{ $quickLinkPage->title }}</h1>
            <p class="terms-intro">{{ $value('tagline', 'Des règles claires pour utiliser les services EUNITAL.') }}<br>{{ $value('intro') }}</p>
            @if ($value('effective_date'))<span class="terms-updated">Dernière mise à jour : {{ $value('effective_date') }}</span>@endif
        </div>
        <div class="terms-art" aria-hidden="true"><div class="terms-mark"><svg viewBox="0 0 24 24"><path d="M6 3h8l4 4v14H6z"/><path d="M14 3v5h5M9 13h6M9 17h6"/><path d="m9 9 1.2 1.2L12.5 8"/></svg></div></div>
    </header>

    <section class="terms-section">
        <div class="section-kicker">01 · Cadre d’utilisation</div>
        <div class="terms-grid"><div><h2>À qui s’appliquent ces conditions ?</h2><p class="terms-lead">{{ $value('scope') }}</p></div><blockquote class="terms-quote">« Des règles communes aident chacun à utiliser les services dans un cadre clair et respectueux. »</blockquote></div>
    </section>

    <section class="terms-section soft"><div class="terms-grid">
        <article class="terms-card"><div class="section-kicker">02 · Services</div><h2>Services proposés</h2><p>{{ $value('services') }}</p></article>
        <article class="terms-card"><div class="section-kicker">03 · Accès</div><h2>Comptes et accès</h2><p>{{ $value('account') }}</p></article>
    </div></section>

    <section class="terms-section"><div class="section-kicker">Utilisation du site</div><h2>Vos engagements</h2><div class="terms-grid">
        <article class="terms-card"><h2>Comportement et contenus</h2><p>{{ $value('user_conduct') }}</p></article>
        <article class="terms-card"><h2>Devis, commandes et paiements</h2><p>{{ $value('orders_payments') }}</p></article>
    </div></section>

    <section class="terms-section soft"><div class="terms-grid">
        <article class="terms-card"><div class="section-kicker">Créations et contenus</div><h2>Propriété intellectuelle</h2><p>{{ $value('intellectual_property') }}</p></article>
        <article class="terms-card"><div class="section-kicker">Fonctionnement</div><h2>Disponibilité et responsabilité</h2><p>{{ $value('liability') }}</p></article>
        <article class="terms-card"><div class="section-kicker">Liens externes</div><h2>Services tiers</h2><p>{{ $value('external_services') }}</p></article>
        <article class="terms-card"><div class="section-kicker">Évolution</div><h2>Mise à jour des conditions</h2><p>{{ $value('changes') }}</p></article>
    </div></section>

    <section class="terms-section terms-contact"><div class="section-kicker">Nous contacter</div><h2>Une question sur ces conditions ?</h2><p>{{ $value('contact') }}</p><a href="{{ route('front.contact') }}">Contacter EUNITAL</a></section>
</main>
@endsection
