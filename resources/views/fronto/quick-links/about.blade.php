@php
    $about = $quickLinkPage->about_data ?? [];
    $value = fn ($key, $fallback = '') => filled($about[$key] ?? null) ? $about[$key] : $fallback;
    $logo = $about['logo_path'] ?? null;
    $hub = $about['hub_photo_path'] ?? null;
    $founder = $about['founder_photo_path'] ?? null;
    $chambers = preg_split('/\r\n|\r|\n/', $value('chambers', "Ingénierie\nDéveloppement\nJuridique\nMarketing\nGraphisme\nStudios\nSécurité\nRessources humaines et commerciaux\nFormations\nSecrétariat\nDirection générale et partenariats"), -1, PREG_SPLIT_NO_EMPTY);
@endphp

@section('title', $quickLinkPage->title.' | EUNITAL — Le Hub du monde digital')
@section('seo')<meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($value('intro', 'EUNITAL est un écosystème technologique, digital et humain conçu pour accélérer la transformation numérique en Afrique.')), 155) }}">@endsection
@section('main_section')
<style>
    .about-eunital{--deep:#073e35;--green:#0b6655;--teal:#33b7a0;--gold:#c8a95b;color:#18342e;font-family:inherit;overflow:hidden}
    .about-eunital .about-hero{position:relative;background:radial-gradient(ellipse at 82% 15%,rgba(51,183,160,.24),transparent 38%),linear-gradient(125deg,#062f29 0%,#075648 57%,#0a7560 100%);color:white;min-height:600px;padding:70px max(6vw,24px);display:grid;grid-template-columns:1.04fr .96fr;align-items:center;gap:5vw}
    .about-eunital .eyebrow{font-size:.76rem;letter-spacing:.22em;text-transform:uppercase;color:#b9e8dd;font-weight:700}
    .about-eunital h1{font-size:clamp(2.8rem,6.1vw,6rem);line-height:.98;letter-spacing:-.055em;font-weight:750;max-width:780px;margin:22px 0}
    .about-eunital .hero-copy{font-size:1.12rem;line-height:1.8;color:#e0f0eb;max-width:620px}
    .about-eunital .signature{margin-top:32px;color:#d9c47f;letter-spacing:.14em;font-size:.82rem;font-weight:700}
    .about-eunital .hero-art{position:relative;min-height:390px;display:flex;align-items:center;justify-content:center}
    .about-eunital .hero-art:before{content:"";position:absolute;inset:8% 2% 2% 14%;border:1px solid rgba(255,255,255,.25);border-radius:48% 52% 12% 12%;transform:rotate(5deg)}
    .about-eunital .hero-photo{position:absolute;width:90%;height:86%;object-fit:cover;right:0;bottom:0;border-radius:48% 48% 8px 8px;box-shadow:0 28px 80px #001c1780}
    .about-eunital .hero-mark{position:absolute;left:0;top:2%;width:min(185px,42%);height:140px;padding:20px;background:#fff;border-radius:8px;display:grid;place-items:center;box-shadow:0 16px 42px #001c1760;z-index:2}
    .about-eunital .hero-mark img{max-width:100%;max-height:100%;object-fit:contain}
    .about-eunital .mark-fallback{color:var(--deep);font-size:1.8rem;font-weight:800;letter-spacing:.12em}
    .about-eunital .hero-index{position:absolute;right:2%;bottom:-17px;color:#d8c47e;font-size:4rem;font-weight:200;line-height:1}
    .about-eunital .about-section{padding:105px max(8vw,25px)}
    .about-eunital .about-section.soft{background:#f3f7f5}
    .about-eunital .section-kicker{color:#168b75;text-transform:uppercase;letter-spacing:.2em;font-size:.72rem;font-weight:800;margin-bottom:18px}
    .about-eunital h2{color:var(--deep);font-size:clamp(2rem,4vw,3.8rem);letter-spacing:-.04em;line-height:1.06;font-weight:700;margin:0 0 25px}
    .about-eunital .lead{font-size:1.12rem;line-height:1.85;color:#49615a;max-width:780px}
    .about-eunital .split{display:grid;grid-template-columns:1fr .8fr;gap:9vw;align-items:center}
    .about-eunital .quote{font-size:clamp(1.7rem,3vw,2.7rem);line-height:1.25;color:#0c6957;border-left:3px solid var(--gold);padding-left:28px;max-width:580px;font-weight:600}
    .about-eunital .vision-grid{display:grid;grid-template-columns:1fr 1fr;gap:8vw;max-width:1200px;margin:auto}
    .about-eunital .mission-list{display:flex;flex-wrap:wrap;gap:10px;margin-top:30px}
    .about-eunital .mission-list span{padding:11px 16px;border:1px solid #b9d8d0;border-radius:99px;color:#135b4e;font-size:.9rem}
    .about-eunital .ecosystem{background:#073e35;color:white;position:relative;overflow:hidden}
    .about-eunital .ecosystem h2{color:white;max-width:700px}
    .about-eunital .chamber-wrap{position:relative;margin:52px auto 0;max-width:1100px;display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
    .about-eunital .chamber-wrap:before{content:"EUNITAL";position:absolute;z-index:0;left:50%;top:50%;transform:translate(-50%,-50%);width:170px;height:170px;border:1px solid #55b8a484;border-radius:50%;display:grid;place-items:center;color:#e5cc83;letter-spacing:.18em;font-weight:800;background:#0a584a;box-shadow:0 0 0 28px #ffffff08,0 0 0 58px #ffffff05}
    .about-eunital .chamber{z-index:1;min-height:92px;border:1px solid #75bbae50;background:#ffffff0b;backdrop-filter:blur(4px);border-radius:4px;padding:18px;display:flex;align-items:center;gap:12px;color:#f0f8f6}
    .about-eunital .chamber i{font-style:normal;color:#d5bf77;font-size:.72rem}
    .about-eunital .approach-steps{display:grid;grid-template-columns:repeat(5,1fr);gap:0;margin-top:42px;border-top:1px solid #bdd4ce}
    .about-eunital .approach-step{padding:23px 18px 0 0;color:#31584e}.about-eunital .approach-step b{display:block;color:#0c6957;font-size:1.6rem;margin-bottom:12px}
    .about-eunital .founder{display:grid;grid-template-columns:.7fr 1.3fr;gap:8vw;align-items:center}
    .about-eunital .founder-frame{height:410px;background:linear-gradient(145deg,#d9eae4,#9ec9bb);position:relative;display:grid;place-items:center;overflow:hidden}
    .about-eunital .founder-frame img{width:100%;height:100%;object-fit:cover}.about-eunital .founder-placeholder{font-size:5rem;font-weight:700;color:#0a6655;opacity:.6}
    .about-eunital .founder-frame:after{content:"";position:absolute;inset:14px;border:1px solid #fff9;pointer-events:none}
    .about-eunital .founder-name{color:#0b5548;font-size:1.25rem;font-weight:800;letter-spacing:.04em}
    .about-eunital .business{background:linear-gradient(120deg,#f3f0e5,#e6f0ec);padding:75px max(8vw,25px)}
    .about-eunital .business-panel{max-width:1100px;margin:auto;display:grid;grid-template-columns:1fr auto;gap:30px;align-items:center;border-top:1px solid #bcae75;border-bottom:1px solid #bcae75;padding:48px 0}
    .about-eunital .business-button{display:inline-block;background:#0b6655;color:#fff;padding:16px 25px;border-radius:2px;font-weight:700;text-decoration:none;white-space:nowrap;transition:.2s}
    .about-eunital .business-button:hover{background:#08483d;color:white;transform:translateY(-2px)}
    .about-eunital .business-note{font-size:.9rem;color:#63746e;margin-top:14px}
    @media(max-width:800px){.about-eunital .about-hero{grid-template-columns:1fr;padding-top:55px;min-height:auto}.about-eunital .hero-art{min-height:320px}.about-eunital .about-section{padding-top:70px;padding-bottom:70px}.about-eunital .split,.about-eunital .vision-grid,.about-eunital .founder{grid-template-columns:1fr;gap:38px}.about-eunital .chamber-wrap{grid-template-columns:repeat(2,1fr);padding-top:130px}.about-eunital .chamber-wrap:before{top:73px;width:120px;height:120px}.about-eunital .approach-steps{grid-template-columns:1fr 1fr;row-gap:16px}.about-eunital .business-panel{grid-template-columns:1fr}.about-eunital .business-button{justify-self:start}}
    @media(max-width:460px){.about-eunital .hero-art{min-height:260px}.about-eunital .hero-mark{height:100px}.about-eunital .chamber{font-size:.82rem;padding:13px}.about-eunital .founder-frame{height:320px}}
    /* Keep the same reading column, Roboto typography and brand palette as article detail pages. */
    .about-eunital{--deep:var(--eunital-ink,#103e46);--green:var(--eunital-primary,#007f89);--teal:var(--eunital-accent,#00b8c7);font-family:'Roboto',sans-serif;color:#343a40;font-size:1rem;line-height:1.65}
    .about-eunital .about-hero{display:flex;flex-direction:column;gap:0;min-height:0;padding:0;margin-bottom:24px;background:#fff;color:#343a40}
    .about-eunital .hero-art{order:-1;width:100%;min-height:0;height:clamp(220px,32vw,380px);margin-bottom:0;justify-content:flex-start;background:#edf8f9;overflow:hidden}
    .about-eunital .hero-art:before{inset:12px;border:1px solid rgba(0,127,137,.32);border-radius:0;transform:none;z-index:1;pointer-events:none}
    .about-eunital .hero-photo{width:100%;height:100%;right:auto;bottom:auto;border-radius:0;box-shadow:none}
    .about-eunital .hero-mark{left:20px;top:20px;width:116px;height:96px;padding:12px;border-radius:4px;box-shadow:0 6px 20px #103e4630}
    .about-eunital .hero-index{right:18px;bottom:10px;font-size:2rem;color:#fff;text-shadow:0 2px 6px #0008;z-index:2}
    .about-eunital .about-hero>div:first-child{padding:25px 30px 28px;background:#f8f9fa;border-bottom:3px solid var(--eunital-primary,#007f89)}
    .about-eunital .eyebrow,.about-eunital .section-kicker{color:var(--eunital-primary,#007f89);font-size:.78rem;letter-spacing:.08em}
    .about-eunital h1{max-width:none;margin:8px 0 12px;color:var(--eunital-ink,#103e46);font-size:clamp(1.8rem,4vw,2.65rem);font-weight:700;letter-spacing:-.025em;line-height:1.2}
    .about-eunital h2{color:var(--eunital-ink,#103e46);font-size:clamp(1.45rem,3vw,1.9rem);font-weight:700;letter-spacing:-.015em;line-height:1.3;margin-bottom:16px}
    .about-eunital .hero-copy,.about-eunital .lead{max-width:none;color:#454f52;font-size:1rem;line-height:1.75}
    .about-eunital .hero-copy{margin-bottom:10px}.about-eunital .signature{margin-top:16px;color:var(--eunital-primary,#007f89);font-size:.78rem;letter-spacing:.1em}
    .about-eunital .about-section{padding:34px 30px;margin-bottom:22px;background:#fff;border:1px solid #e5eaeb}
    .about-eunital .about-section.soft{background:#f8f9fa}
    .about-eunital .about-section.ecosystem{background:var(--eunital-ink,#103e46);border-color:var(--eunital-ink,#103e46)}
    .about-eunital .about-section.ecosystem h2{color:#fff}.about-eunital .about-section.ecosystem .section-kicker{color:#55d5d8}
    .about-eunital .split{gap:36px}.about-eunital .quote{font-size:1.35rem;line-height:1.55;color:var(--eunital-primary,#007f89)}
    .about-eunital .vision-grid{gap:34px}
    .about-eunital .mission-list{gap:8px;margin-top:20px}.about-eunital .mission-list span{padding:7px 12px;border-color:#b9dfe1;background:#f5fbfb;color:var(--eunital-ink,#103e46);font-size:.84rem}
    .about-eunital .chamber-wrap{grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-top:30px}
    .about-eunital .chamber-wrap:before{width:120px;height:120px;background:#007f89;color:#fff;border-color:#76d5d9;box-shadow:0 0 0 20px #ffffff10,0 0 0 42px #ffffff08}
    .about-eunital .chamber{min-height:76px;padding:13px;background:#ffffff12;border-color:#ffffff30;font-size:.9rem;line-height:1.4}
    .about-eunital .approach-steps{grid-template-columns:repeat(5,minmax(0,1fr));gap:10px;border:0}
    .about-eunital .approach-step{padding:14px 12px;border-top:2px solid var(--eunital-primary,#007f89);background:#f8f9fa;font-size:.9rem;line-height:1.45}
    .about-eunital .approach-step b{color:var(--eunital-primary,#007f89);font-size:1.25rem}
    .about-eunital .founder{gap:34px}.about-eunital .founder-frame{height:300px;background:#edf8f9}
    .about-eunital .founder-frame:after{inset:10px;border-color:#007f8960}
    .about-eunital .founder-name{color:var(--eunital-primary,#007f89);font-size:1.1rem}
    .about-eunital .business{padding:0;margin-bottom:24px;background:transparent}
    .about-eunital .business-panel{grid-template-columns:1fr;gap:12px;padding:30px;background:#edf8f9;border:1px solid #cce7e9;border-top:3px solid var(--eunital-primary,#007f89)}
    .about-eunital .business-button{padding:12px 20px;background:var(--eunital-primary,#007f89);font-family:'Roboto',sans-serif;font-size:.95rem;white-space:normal}
    .about-eunital .business-button:hover{background:#005b63;transform:none}
    .about-eunital dialog{color:#343a40;font-family:'Roboto',sans-serif;max-width:min(480px,calc(100vw - 32px))}
    @media(max-width:991.98px){.about-eunital .chamber-wrap{grid-template-columns:repeat(2,minmax(0,1fr));padding-top:95px}.about-eunital .chamber-wrap:before{top:48px}.about-eunital .approach-steps{grid-template-columns:repeat(2,minmax(0,1fr))}}
    @media(max-width:767.98px){.about-eunital .about-hero>div:first-child,.about-eunital .about-section{padding:24px 20px}.about-eunital .split,.about-eunital .vision-grid,.about-eunital .founder{grid-template-columns:1fr;gap:22px}.about-eunital .founder-frame{height:320px;max-width:420px}.about-eunital .quote{font-size:1.2rem}}
    @media(max-width:460px){.about-eunital .hero-art{height:220px}.about-eunital .hero-mark{left:14px;top:14px;width:94px;height:78px}.about-eunital .chamber-wrap{grid-template-columns:1fr;padding-top:74px}.about-eunital .chamber-wrap:before{top:8px;width:104px;height:104px}.about-eunital .approach-steps{grid-template-columns:1fr}.about-eunital .business-panel{padding:22px 18px}}
</style>
<main class="about-eunital">
    <header class="about-hero">
        <div>
            <div class="eyebrow">{{ $quickLinkPage->title }}</div>
            <h1>{{ $value('tagline', 'L’Afrique de demain se construit aujourd’hui.') }}</h1>
            <p class="hero-copy">{{ $value('intro', 'EUNITAL est un écosystème technologique, digital et humain imaginé pour accélérer la transformation numérique en Afrique. Un lieu pour apprendre, créer, collaborer, innover et transformer.') }}</p>
            @if (filled($quickLinkPage->content))<p class="hero-copy">{{ $quickLinkPage->content }}</p>@endif
            <div class="signature">EUNITAL — LE HUB DU MONDE DIGITAL</div>
        </div>
        <div class="hero-art">
            @if (($about['show_hub'] ?? true))<img class="hero-photo" src="{{ $hub ? asset('storage/'.$hub) : asset('img/eunitalsalle.png') }}" alt="Espace professionnel EUNITAL">@endif
            @if (($about['show_logo'] ?? true))<div class="hero-mark">@if ($logo)<img src="{{ asset('storage/'.$logo) }}" alt="Logo EUNITAL">@else<img src="{{ asset('img/logoeunital.png') }}" alt="Logo EUNITAL">@endif</div>@endif
            <span class="hero-index">01</span>
        </div>
    </header>

    <section class="about-section">
        <div class="split"><div><div class="section-kicker">Un écosystème intégré</div><h2>Qui sommes-nous&nbsp;?</h2><p class="lead">{{ $value('who', 'EUNITAL ne se limite ni à une agence informatique ni à un centre de formation. Le projet associe une infrastructure physique à une infrastructure digitale pour rapprocher compétences, technologies, organisations et opportunités.') }}</p></div><blockquote class="quote">« Faire converger les talents et les outils pour que les idées numériques deviennent des solutions utiles. »</blockquote></div>
    </section>

    @if (($about['show_vision'] ?? true) || ($about['show_mission'] ?? true))
    <section class="about-section soft"><div class="vision-grid">
        @if ($about['show_vision'] ?? true)<div><div class="section-kicker">Notre vision</div><h2>Un ancrage local, une ambition panafricaine.</h2><p class="lead">{{ $value('vision', 'Faire d’EUNITAL un écosystème technologique et digital de référence au Burkina Faso, puis contribuer à la révolution numérique à l’échelle panafricaine.') }}</p></div>@endif
        @if ($about['show_mission'] ?? true)<div><div class="section-kicker">Notre mission</div><h2>Mettre la technologie au service du progrès.</h2><p class="lead">{{ $value('mission', 'Développer la souveraineté numérique, l’innovation, la cybersécurité, l’intelligence artificielle, les compétences et la transformation digitale des entreprises et des institutions.') }}</p><div class="mission-list"><span>Souveraineté numérique</span><span>Innovation</span><span>Cybersécurité</span><span>Intelligence artificielle</span><span>Formation</span><span>Transformation digitale</span></div></div>@endif
    </div></section>@endif

    @if ($about['show_chambers'] ?? true)
    <section class="about-section ecosystem"><div class="section-kicker">Un réseau de compétences</div><h2>Des expertises qui avancent ensemble.</h2><p class="lead" style="color:#c6ddd6">Les chambres spécialisées réunissent leurs savoir-faire autour des besoins des organisations et des porteurs de projets.</p><div class="chamber-wrap">@foreach ($chambers as $i => $chamber)<div class="chamber"><i>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</i><span>{{ trim($chamber) }}</span></div>@endforeach</div></section>
    @endif

    <section class="about-section"><div class="section-kicker">Notre approche</div><h2>De la problématique à la transformation.</h2><p class="lead">{{ $value('approach', 'EUNITAL part des besoins réels : écouter, étudier les enjeux, concevoir la réponse adaptée, développer les technologies et accompagner les équipes dans la durée.') }}</p><div class="approach-steps"><div class="approach-step"><b>01</b>Identifier les besoins</div><div class="approach-step"><b>02</b>Étudier les enjeux</div><div class="approach-step"><b>03</b>Concevoir les solutions</div><div class="approach-step"><b>04</b>Développer les technologies</div><div class="approach-step"><b>05</b>Accompagner le changement</div></div></section>

    @if ($about['show_location'] ?? true)
    <section class="about-section soft"><div class="split"><div><div class="section-kicker">Implantation envisagée</div><h2>Ziniaré, au cœur du Plateau-Central.</h2><p class="lead">{{ $value('location', 'Le projet prévoit une implantation à Ziniaré, au Burkina Faso. EUNITAL entend contribuer à décentraliser les opportunités technologiques et bâtir progressivement un rayonnement national puis panafricain.') }}</p></div><div class="quote">Une ambition qui se construit étape par étape, au plus près des talents et des réalités du territoire.</div></div></section>
    @endif

    @if ($about['show_founder'] ?? true)
    <section class="about-section"><div class="founder"><div class="founder-frame">@if ($founder)<img src="{{ asset('storage/'.$founder) }}" alt="Portrait de Josué Pawendtaoré OUEDRAOGO">@else<img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Portrait provisoire d’illustration" onerror="this.remove();this.nextElementSibling.hidden=false"><span class="founder-placeholder" hidden>JO</span>@endif</div><div><div class="section-kicker">À l’initiative du projet</div><p class="founder-name">Josué Pawendtaoré OUEDRAOGO</p><h2>Une vision pour les talents numériques africains.</h2><p class="lead">{{ $value('founder_text', 'Initiateur et promoteur du projet EUNITAL, il porte l’ambition de contribuer au développement technologique africain par la création d’un écosystème numérique intégré, ouvert aux compétences, aux entreprises et aux institutions.') }}</p></div></div></section>
    @endif

    @if ($about['show_business'] ?? true)
    <section class="business"><div class="business-panel"><div><div class="section-kicker">Document de référence</div><h2>Découvrez EUNITAL en profondeur.</h2><p class="lead">{{ $value('business_description', 'Explorez le document de référence qui présente le projet EUNITAL, sa vision, son organisation, ses orientations et ses perspectives de développement.') }}</p>
        @if (($about['download_enabled'] ?? true) && $quickLinkPage->business_plan_path && ($about['access_mode'] ?? 'paid') === 'paid')<p class="business-note">@if (is_numeric($about['price'] ?? null)) Prix : {{ number_format((float) $about['price'], 0, ',', ' ') }} {{ $about['currency'] ?? 'FCFA' }}.@else Prix à définir dans le Back-office.@endif Le paiement en ligne n’est pas encore configuré. Le PDF ne sera délivré qu’après confirmation serveur par une passerelle.</p>@endif
        @if (!empty($about['download_enabled']) && $quickLinkPage->business_plan_path && ($about['access_mode'] ?? 'paid') === 'free')<p class="business-note">Téléchargement gratuit du document PDF.</p>@endif
        </div><div>
        @if (($about['download_enabled'] ?? true) && $quickLinkPage->business_plan_path && ($about['access_mode'] ?? 'paid') === 'free')
            <a class="business-button" href="{{ route('quick-links.business-plan', $quickLinkPage) }}">{{ $value('button_text', 'Télécharger le Business Plan') }}</a>
        @elseif (($about['download_enabled'] ?? true) && $quickLinkPage->business_plan_path && ($about['access_mode'] ?? 'paid') === 'paid')
            <button type="button" class="business-button" onclick="document.getElementById('eunital-purchase-info').showModal()">{{ $value('button_text', 'Acheter le Business Plan') }}</button>
            <dialog id="eunital-purchase-info" style="max-width:480px;border:0;border-radius:8px;padding:32px;box-shadow:0 20px 70px #001c1760"><h3>Business Plan EUNITAL</h3><p>Le paiement sécurisé sera bientôt disponible. Le document reste privé et aucun téléchargement ne sera fourni avant confirmation de la transaction.</p><button class="business-button" onclick="document.getElementById('eunital-purchase-info').close()">Fermer</button></dialog>
        @else<span class="business-note">Document indisponible pour le moment.</span>@endif
        </div></div></section>
    @endif
</main>
@endsection
