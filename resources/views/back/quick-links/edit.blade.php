@extends('back.app')

@section('title', 'Modifier « '.$quickLinkPage->title.' »')

@section('dashboard-header')
<div class="row align-items-center">
    <div class="col">
        <h3 class="page-title mt-5">Modifier « {{ $quickLinkPage->title }} »</h3>
        <p>Le contenu est affiché dans le gabarit public EUNITAL. Le texte HTML est affiché comme texte brut.</p>
    </div>
    <div class="col-auto">
        <a class="btn btn-outline-secondary" href="{{ route('admin.quick-links.index') }}">Retour aux Quick Links</a>
    </div>
</div>
@endsection

@section('dashboard-content')
@if ($quickLinkPage->slug === 'about')
@php
    $about = $quickLinkPage->about_data ?? [];
    $textFields = [
        'tagline' => 'Accroche', 'intro' => 'Introduction', 'who' => 'Qui sommes-nous ?',
        'vision' => 'Notre vision', 'mission' => 'Notre mission', 'approach' => 'Notre approche',
        'location' => 'Implantation et ambition', 'founder_text' => 'Présentation de l’initiateur',
        'chambers' => 'Chambres et écosystème', 'business_description' => 'Description du Business Plan',
    ];
    $assets = [
        'logo' => ['Logo EUNITAL', 'show_logo'],
        'hub_photo' => ['Photographie du Hub', 'show_hub'],
        'founder_photo' => ['Portrait de l’initiateur', 'show_founder'],
    ];
    $sections = ['show_vision' => 'Vision', 'show_mission' => 'Mission', 'show_chambers' => 'Chambres', 'show_location' => 'Implantation', 'show_business' => 'Business Plan'];
@endphp
<div class="row"><div class="col-12">
    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if ($errors->any()) <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    <div class="alert alert-info">Les fichiers visuels sont enregistrés dans le stockage public Laravel. Le PDF reste privé. En mode payant, aucun téléchargement n’est délivré avant une future validation réelle par CinetPay ou PayDunya.</div>
    <form method="POST" action="{{ route('admin.quick-links.update', $quickLinkPage) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="card mb-4"><div class="card-header"><strong>Publication et contenu éditorial</strong></div><div class="card-body">
            <div class="form-group"><label>Titre de la page</label><input class="form-control" name="title" maxlength="120" value="{{ old('title', $quickLinkPage->title) }}" required></div>
            <input type="hidden" name="is_published" value="0"><div class="form-check mb-3"><input type="checkbox" class="form-check-input" id="is_published" name="is_published" value="1" @checked(old('is_published', $quickLinkPage->is_published) == 1)><label class="form-check-label" for="is_published">Publier cette page</label></div>
            @foreach ($textFields as $key => $label)
                <div class="form-group"><label for="about_{{ $key }}">{{ $label }}</label><textarea class="form-control" rows="{{ in_array($key, ['tagline'] ) ? 2 : 4 }}" id="about_{{ $key }}" name="about_data[{{ $key }}]">{{ old('about_data.'.$key, $about[$key] ?? '') }}</textarea></div>
            @endforeach
            <div class="form-group"><label>Texte existant (conservé)</label><textarea class="form-control" name="content" rows="3">{{ old('content', $quickLinkPage->content) }}</textarea></div>
        </div></div>

        <div class="card mb-4"><div class="card-header"><strong>Médias de la page</strong></div><div class="card-body"><div class="row">
            @foreach ($assets as $field => [$label, $visibility])
                @php $path = $about[$field.'_path'] ?? null; @endphp
                <div class="col-md-4 mb-3"><div class="border rounded p-3 h-100"><h6>{{ $label }}</h6>
                    @if ($path)<img src="{{ asset('storage/'.$path) }}" alt="Aperçu : {{ $label }}" class="img-fluid mb-3" style="max-height:150px;object-fit:contain">@else<div class="text-muted py-4">Aucun fichier importé</div>@endif
                    <input type="file" class="form-control-file mb-2" name="{{ $field }}" accept="image/png,image/jpeg,image/webp">
                    @if ($path)<label class="small"><input type="checkbox" name="remove_{{ $field }}" value="1"> Supprimer le fichier</label>@endif
                    <input type="hidden" name="about_data[{{ $visibility }}]" value="0"><label class="d-block mt-2"><input type="checkbox" name="about_data[{{ $visibility }}]" value="1" @checked(old('about_data.'.$visibility, $about[$visibility] ?? true))> Afficher sur la page publique</label>
                </div></div>
            @endforeach
        </div></div></div>

        <div class="card mb-4"><div class="card-header"><strong>Visibilité des sections</strong></div><div class="card-body"><div class="row">
            @foreach ($sections as $field => $label)<div class="col-sm-6 col-lg-4 mb-2"><input type="hidden" name="about_data[{{ $field }}]" value="0"><label><input type="checkbox" name="about_data[{{ $field }}]" value="1" @checked(old('about_data.'.$field, $about[$field] ?? true))> Afficher « {{ $label }} »</label></div>@endforeach
        </div></div></div>

        <div class="card mb-4"><div class="card-header"><strong>Business Plan EUNITAL</strong></div><div class="card-body">
            @if ($quickLinkPage->business_plan_path)
                <p class="mb-2">Document : <strong>{{ $about['business_plan_filename'] ?? 'business-plan.pdf' }}</strong>
                    @if (!empty($about['business_plan_imported_at'])) — importé le {{ \Illuminate\Support\Carbon::parse($about['business_plan_imported_at'])->format('d/m/Y à H:i') }}@endif
                </p><a class="btn btn-outline-secondary btn-sm mb-3" href="{{ route('admin.quick-links.business-plan.preview', $quickLinkPage) }}" target="_blank" rel="noopener">Prévisualiser le PDF</a>
                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remove_business_plan" value="1" id="remove_plan"><label class="form-check-label" for="remove_plan">Supprimer le document</label></div>
            @else<p class="text-muted">Aucun PDF importé.</p>@endif
            <div class="form-group"><label>Importer ou remplacer le PDF (20 Mo maximum)</label><input type="file" class="form-control-file" name="business_plan" accept="application/pdf"></div>
            <div class="form-row"><div class="form-group col-md-4"><label>Mode d’accès</label><select class="form-control" name="about_data[access_mode]"><option value="free" @selected(old('about_data.access_mode', $about['access_mode'] ?? 'paid') === 'free')>Téléchargement gratuit</option><option value="paid" @selected(old('about_data.access_mode', $about['access_mode'] ?? 'paid') === 'paid')>Téléchargement payant</option></select></div>
                <div class="form-group col-md-4"><label>Prix</label><input class="form-control" type="number" min="0" step="1" name="about_data[price]" value="{{ old('about_data.price', $about['price'] ?? '') }}"></div>
                <div class="form-group col-md-4"><label>Devise</label><input class="form-control" name="about_data[currency]" value="{{ old('about_data.currency', $about['currency'] ?? 'FCFA') }}" required></div></div>
            <div class="form-group"><label>Texte du bouton</label><input class="form-control" name="about_data[button_text]" value="{{ old('about_data.button_text', $about['button_text'] ?? '') }}" placeholder="Télécharger le Business Plan"></div>
            <input type="hidden" name="about_data[download_enabled]" value="0"><div class="form-check"><input class="form-check-input" type="checkbox" id="download_enabled" name="about_data[download_enabled]" value="1" @checked(old('about_data.download_enabled', $about['download_enabled'] ?? true))><label class="form-check-label" for="download_enabled">Activer le bouton d’accès</label></div>
        </div></div>
        <button class="btn btn-primary" type="submit">Enregistrer les modifications</button>
        @if ($quickLinkPage->is_published)<a class="btn btn-outline-secondary ml-2" href="{{ route('quick-links.show', $quickLinkPage) }}" target="_blank" rel="noopener">Voir la page publique</a>@endif
    </form>
</div></div>
@elseif ($quickLinkPage->slug === 'privacy-policy')
@php
    $privacy = $quickLinkPage->privacy_data ?? [];
    $privacyFields = [
        'tagline' => ['Accroche', 2, 180],
        'intro' => ['Introduction', 5, 3000],
        'controller' => ['Responsable du traitement', 5, 2000],
        'data_collected' => ['Informations collectées', 8, 5000],
        'purposes' => ['Finalités des traitements', 6, 5000],
        'legal_basis' => ['Bases et autorisations', 5, 4000],
        'sharing' => ['Destinataires et partage', 5, 4000],
        'retention' => ['Durées de conservation', 5, 4000],
        'security' => ['Sécurité des informations', 5, 4000],
        'cookies' => ['Cookies et navigation', 5, 4000],
        'rights' => ['Droits des personnes', 6, 5000],
        'contact' => ['Contact confidentialité', 4, 2000],
        'last_updated' => ['Date de mise à jour affichée', 1, 80],
    ];
@endphp
<div class="row"><div class="col-12 col-xl-10">
    @if (session('success')) <div class="alert alert-success" role="status">{{ session('success') }}</div> @endif
    @if ($errors->any()) <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    <div class="alert alert-info">Les champs ci-dessous alimentent la page publique avec le gabarit EUNITAL. Vérifiez que les pratiques décrites correspondent aux services réellement activés avant publication.</div>
    <form method="POST" action="{{ route('admin.quick-links.update', $quickLinkPage) }}">
        @csrf @method('PUT')
        <div class="card mb-4"><div class="card-header"><strong>Publication et identité de la page</strong></div><div class="card-body">
            <div class="form-group"><label for="privacy_title">Titre public</label><input id="privacy_title" class="form-control" name="title" maxlength="120" value="{{ old('title', $quickLinkPage->title) }}" required></div>
            <input type="hidden" name="is_published" value="0"><div class="form-check"><input type="checkbox" class="form-check-input" id="privacy_published" name="is_published" value="1" @checked(old('is_published', $quickLinkPage->is_published) == 1)><label class="form-check-label" for="privacy_published">Publier cette page dans le footer « Quick Links »</label></div>
            <input type="hidden" name="content" value="{{ old('content', $quickLinkPage->content) }}">
        </div></div>
        <div class="card mb-4"><div class="card-header"><strong>Contenu de la politique de confidentialité</strong></div><div class="card-body">
            @foreach ($privacyFields as $key => [$label, $rows, $maxLength])
                <div class="form-group"><label for="privacy_{{ $key }}">{{ $label }}</label><textarea id="privacy_{{ $key }}" class="form-control" rows="{{ $rows }}" maxlength="{{ $maxLength }}" name="privacy_data[{{ $key }}]">{{ old('privacy_data.'.$key, $privacy[$key] ?? '') }}</textarea>@error('privacy_data.'.$key)<small class="text-danger">{{ $message }}</small>@enderror</div>
            @endforeach
        </div></div>
        <button class="btn btn-primary" type="submit">Enregistrer les modifications</button>
        @if ($quickLinkPage->is_published)<a class="btn btn-outline-secondary ml-2" href="{{ route('quick-links.show', $quickLinkPage) }}" target="_blank" rel="noopener">Voir la page publique</a>@endif
    </form>
</div></div>
@elseif ($quickLinkPage->slug === 'terms-and-conditions')
@php
    $terms = $quickLinkPage->terms_data ?? [];
    $termsFields = [
        'tagline' => ['Accroche', 2, 180],
        'intro' => ['Introduction', 5, 3000],
        'scope' => ['Champ d’application', 5, 4000],
        'services' => ['Services et disponibilité', 5, 5000],
        'account' => ['Comptes et accès', 5, 4000],
        'user_conduct' => ['Règles d’utilisation', 7, 5000],
        'orders_payments' => ['Devis, commandes et paiements', 6, 5000],
        'intellectual_property' => ['Propriété intellectuelle', 5, 4000],
        'liability' => ['Disponibilité et responsabilité', 6, 4000],
        'external_services' => ['Liens et services tiers', 4, 3000],
        'changes' => ['Mise à jour des conditions', 4, 3000],
        'contact' => ['Contact', 4, 2000],
        'effective_date' => ['Date de mise à jour affichée', 1, 80],
    ];
@endphp
<div class="row"><div class="col-12 col-xl-10">
    @if (session('success')) <div class="alert alert-success" role="status">{{ session('success') }}</div> @endif
    @if ($errors->any()) <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    <div class="alert alert-info">Les champs ci-dessous alimentent la page publique avec le gabarit EUNITAL. Adaptez les modalités aux conditions réellement proposées pour chaque service.</div>
    <form method="POST" action="{{ route('admin.quick-links.update', $quickLinkPage) }}">
        @csrf @method('PUT')
        <div class="card mb-4"><div class="card-header"><strong>Publication et identité de la page</strong></div><div class="card-body">
            <div class="form-group"><label for="terms_title">Titre public</label><input id="terms_title" class="form-control" name="title" maxlength="120" value="{{ old('title', $quickLinkPage->title) }}" required></div>
            <input type="hidden" name="is_published" value="0"><div class="form-check"><input type="checkbox" class="form-check-input" id="terms_published" name="is_published" value="1" @checked(old('is_published', $quickLinkPage->is_published) == 1)><label class="form-check-label" for="terms_published">Publier cette page dans le footer « Quick Links »</label></div>
            <input type="hidden" name="content" value="{{ old('content', $quickLinkPage->content) }}">
        </div></div>
        <div class="card mb-4"><div class="card-header"><strong>Contenu des conditions d’utilisation</strong></div><div class="card-body">
            @foreach ($termsFields as $key => [$label, $rows, $maxLength])
                <div class="form-group"><label for="terms_{{ $key }}">{{ $label }}</label><textarea id="terms_{{ $key }}" class="form-control" rows="{{ $rows }}" maxlength="{{ $maxLength }}" name="terms_data[{{ $key }}]">{{ old('terms_data.'.$key, $terms[$key] ?? '') }}</textarea>@error('terms_data.'.$key)<small class="text-danger">{{ $message }}</small>@enderror</div>
            @endforeach
        </div></div>
        <button class="btn btn-primary" type="submit">Enregistrer les modifications</button>
        @if ($quickLinkPage->is_published)<a class="btn btn-outline-secondary ml-2" href="{{ route('quick-links.show', $quickLinkPage) }}" target="_blank" rel="noopener">Voir la page publique</a>@endif
    </form>
</div></div>
@elseif ($quickLinkPage->slug === 'services')
@php
    $services = $quickLinkPage->services_data ?? [];
    $serviceCards = $services['cards'] ?? [];
@endphp
<div class="row"><div class="col-12">
    @if (session('success')) <div class="alert alert-success" role="status">{{ session('success') }}</div> @endif
    @if ($errors->any()) <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    <div class="alert alert-info">Modifiez les textes et les visuels de chaque chambre. L’image importée remplace le visuel de couverture provisoire. Formats acceptés : PNG, JPG ou WebP, 8 Mo maximum.</div>
    <form method="POST" action="{{ route('admin.quick-links.update', $quickLinkPage) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="card mb-4"><div class="card-header"><strong>Introduction et publication</strong></div><div class="card-body">
            <div class="form-group"><label for="services_title">Titre public</label><input id="services_title" class="form-control" name="title" maxlength="120" value="{{ old('title', $quickLinkPage->title) }}" required></div>
            <input type="hidden" name="is_published" value="0"><div class="form-check mb-3"><input type="checkbox" class="form-check-input" id="services_published" name="is_published" value="1" @checked(old('is_published', $quickLinkPage->is_published) == 1)><label class="form-check-label" for="services_published">Publier cette page dans le footer « Quick Links »</label></div>
            <input type="hidden" name="content" value="{{ old('content', $quickLinkPage->content) }}">
            <div class="form-group"><label for="services_tagline">Accroche</label><input id="services_tagline" class="form-control" name="services_data[tagline]" maxlength="180" value="{{ old('services_data.tagline', $services['tagline'] ?? '') }}"></div>
            <div class="form-group"><label for="services_intro">Introduction</label><textarea id="services_intro" class="form-control" name="services_data[intro]" rows="4" maxlength="3000">{{ old('services_data.intro', $services['intro'] ?? '') }}</textarea></div>
            <div class="form-group mb-0"><label for="services_purpose">Notre approche</label><textarea id="services_purpose" class="form-control" name="services_data[purpose]" rows="3" maxlength="2000">{{ old('services_data.purpose', $services['purpose'] ?? '') }}</textarea></div>
        </div></div>

        @php
            $heroImagePath = $services['hero_image_path'] ?? null;
            $heroImagePreview = $heroImagePath ? asset('storage/'.$heroImagePath) : asset('img/services/eunital-chambers-map.svg');
        @endphp
        <div class="card mb-4"><div class="card-header"><strong>Illustration principale · le Hub et toutes les chambres</strong></div><div class="card-body">
            <p class="text-muted">Cette grande illustration apparaît dans l’en-tête de la page publique. Le visuel EUNITAL est fourni par défaut ; vous pouvez le remplacer par une photographie ou une autre illustration.</p>
            <img src="{{ $heroImagePreview }}" alt="Aperçu de l’illustration principale Services EUNITAL" class="img-fluid rounded mb-3" style="width:100%;max-height:520px;object-fit:contain;background:#f1f9fa">
            <label for="services_page_image">Importer une illustration (PNG, JPG ou WebP · 12 Mo maximum)</label>
            <input id="services_page_image" class="form-control-file d-block" type="file" name="services_page_image" accept="image/png,image/jpeg,image/webp">
            @if ($heroImagePath)<input type="hidden" name="remove_services_page_image" value="0"><label class="small mt-2"><input type="checkbox" name="remove_services_page_image" value="1"> Retirer l’illustration importée et revenir au visuel EUNITAL par défaut</label>@endif
        </div></div>

        @foreach ($serviceCards as $index => $card)
            @php
                $imagePath = $card['image_path'] ?? null;
                $fallbackImage = $card['fallback_image'] ?? null;
                $preview = $imagePath ? asset('storage/'.$imagePath) : null;
                if (!$preview && $fallbackImage) {
                    $preview = filter_var($fallbackImage, FILTER_VALIDATE_URL) ? $fallbackImage : (str_starts_with($fallbackImage, 'fronto/img/') ? asset($fallbackImage) : asset('storage/'.$fallbackImage));
                }
            @endphp
            <div class="card mb-3"><div class="card-header d-flex justify-content-between align-items-center"><strong>{{ $card['name'] }}</strong><span class="text-muted">Chambre {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }} / {{ count($serviceCards) }}</span></div><div class="card-body"><div class="row align-items-start">
                <div class="col-md-4 col-lg-3 mb-3">@if ($preview)<img src="{{ $preview }}" alt="Visuel de {{ $card['name'] }}" class="img-fluid rounded" style="width:100%;height:180px;object-fit:cover">@else<div class="bg-light rounded d-flex align-items-center justify-content-center text-muted" style="height:180px">Aucun visuel</div>@endif
                    <label class="small mt-2 d-block" for="service_image_{{ $index }}">Remplacer le visuel</label><input id="service_image_{{ $index }}" class="form-control-file" type="file" name="service_images[{{ $index }}]" accept="image/png,image/jpeg,image/webp">
                    @if ($imagePath)<input type="hidden" name="remove_service_images[{{ $index }}]" value="0"><label class="small mt-2"><input type="checkbox" name="remove_service_images[{{ $index }}]" value="1"> Retirer l’image importée</label>@endif
                </div>
                <div class="col-md-8 col-lg-9">
                    <div class="form-group"><label for="service_name_{{ $index }}">Nom affiché</label><input id="service_name_{{ $index }}" class="form-control" name="services_data[cards][{{ $index }}][name]" maxlength="120" value="{{ old('services_data.cards.'.$index.'.name', $card['name']) }}" required></div>
                    <div class="form-group"><label for="service_summary_{{ $index }}">Présentation de la chambre</label><textarea id="service_summary_{{ $index }}" class="form-control" name="services_data[cards][{{ $index }}][summary]" rows="3" maxlength="500" required>{{ old('services_data.cards.'.$index.'.summary', $card['summary']) }}</textarea></div>
                    <input type="hidden" name="services_data[cards][{{ $index }}][is_visible]" value="0"><label><input type="checkbox" name="services_data[cards][{{ $index }}][is_visible]" value="1" @checked(old('services_data.cards.'.$index.'.is_visible', $card['is_visible'] ?? true))> Afficher cette chambre sur la page publique</label>
                </div>
            </div></div></div>
        @endforeach

        <button class="btn btn-primary" type="submit">Enregistrer les modifications</button>
        @if ($quickLinkPage->is_published)<a class="btn btn-outline-secondary ml-2" href="{{ route('quick-links.show', $quickLinkPage) }}" target="_blank" rel="noopener">Voir la page publique</a>@endif
    </form>
</div></div>
@else
<div class="row">
    <div class="col-lg-10">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.quick-links.update', $quickLinkPage) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="title">Titre affiché</label>
                        <input
                            id="title"
                            class="form-control"
                            type="text"
                            name="title"
                            maxlength="120"
                            value="{{ old('title', $quickLinkPage->title) }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="content">Contenu de la page</label>
                        <textarea
                            id="content"
                            class="form-control"
                            name="content"
                            rows="14"
                            maxlength="50000"
                            placeholder="Rédigez le contenu de cette page."
                        >{{ old('content', $quickLinkPage->content) }}</textarea>
                        <small class="form-text text-muted">
                            Le contenu est du texte simple. Il sera échappé et mis en forme dans la page publique.
                            Un contenu est obligatoire pour publier.
                        </small>
                    </div>

                    @php
                        $publishedValue = old('is_published', $quickLinkPage->is_published ? '1' : '0');
                    @endphp
                    <div class="form-group form-check">
                        <input type="hidden" name="is_published" value="0">
                        <input
                            id="is_published"
                            class="form-check-input"
                            type="checkbox"
                            name="is_published"
                            value="1"
                            {{ (string) $publishedValue === '1' ? 'checked' : '' }}
                        >
                        <label class="form-check-label" for="is_published">
                            Publier cette page dans le footer « Quick Links »
                        </label>
                    </div>

                    <button class="btn btn-primary" type="submit">Enregistrer</button>
                    @if ($quickLinkPage->is_published)
                        <a
                            class="btn btn-outline-secondary ml-2"
                            href="{{ route('quick-links.show', $quickLinkPage) }}"
                            target="_blank"
                            rel="noopener"
                        >Voir la page publique</a>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
