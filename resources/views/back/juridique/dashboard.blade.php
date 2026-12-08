@extends('back.juridique.layout')
@section('crm-title', 'Chambre Juridique')
@section('crm-content')
<div class="eng-panel"><h2>Protéger EUNITAL et accompagner les clients du Hub</h2><p>Contrats, création d’entreprise, conformité, propriété intellectuelle, démarches institutionnelles et information juridique générale.</p><h3>Organisation et responsabilités</h3><p>Président-Fondateur Général : <strong>Josué Pawendtaoré OUEDRAOGO</strong></p><p>Founder des Affaires juridiques et institutionnelles : orientation et supervision stratégique du pôle fondateur.</p><p>Chambre Juridique : responsable opérationnel, juristes, assistants administratifs et partenaires juridiques.</p><small>Cette représentation illustre les responsabilités sans remplacer les liens hiérarchiques prévus par la direction générale et les statuts.</small></div>
<div class="eng-panel">
    <h2>Créer un dossier</h2>
    <p>Choisissez le type de mission pour ouvrir directement son formulaire de suivi.</p>
    <div class="eng-actions juridique-quick-actions">
        @foreach (['contracts' => 'Nouveau contrat', 'formalities' => 'Nouvelle formalité', 'compliance' => 'Suivi conformité', 'intellectual_property' => 'Protéger une création'] as $module => $label)
            <a class="btn btn-outline-secondary" href="{{ route('juridique.create', $module) }}">{{ $label }}</a>
        @endforeach
    </div>
</div>
@include('back.juridique.statistics')
<div class="eng-panel"><h2>Un accompagnement coordonné</h2><p>Pour une société de commerce électronique, la chambre prépare le dossier d’entreprise, suit les contrats, la protection de marque et la conformité du site. La Chambre Développement réalise la plateforme, la Chambre Graphisme crée l’identité visuelle et la Chambre Marketing prépare la communication.</p></div>
@endsection
