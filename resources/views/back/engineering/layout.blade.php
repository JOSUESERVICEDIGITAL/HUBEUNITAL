@extends('back.app')
@section('title', 'Ingénierie — EUNITAL CRM')
@section('dashboard-header')
<link rel="stylesheet" href="{{ asset('back_auth/assets/css/engineering.css') }}?v={{ filemtime(public_path('back_auth/assets/css/engineering.css')) }}">
<link rel="stylesheet" href="{{ asset('back_auth/assets/css/engineering-crm.css') }}?v={{ filemtime(public_path('back_auth/assets/css/engineering-crm.css')) }}">
<div class="eng-heading">
    <div><a href="{{ route('chambers.show', 'ingenierie') }}">Chambres / Ingénierie</a><h1>@yield('crm-title', 'Pilotage de la chambre')</h1><p>Architecture, études, prototypes et livraison · Montants en FCFA</p></div>
    <a class="btn btn-outline-secondary" href="{{ route('chambers.show', 'ingenierie') }}">Statut de la chambre</a>
</div>
@endsection
@section('dashboard-content')
<div class="eng-crm">
    <nav class="eng-nav" aria-label="Navigation du CRM">
        <a class="{{ request()->routeIs('engineering.dashboard') ? 'selected' : '' }}" href="{{ route('engineering.dashboard') }}">Vue d’ensemble</a>
        @foreach (config('engineering.modules') as $navKey => $navModule)
            <a class="{{ request()->route('module') === $navKey ? 'selected' : '' }}" href="{{ route('engineering.index', $navKey) }}">{{ $navModule['label'] }}</a>
        @endforeach
        <a href="{{ route('engineering.reports') }}" class="{{ request()->routeIs('engineering.reports') ? 'selected' : '' }}">Rapports</a>
        <a href="{{ route('engineering.audit') }}" class="{{ request()->routeIs('engineering.audit') ? 'selected' : '' }}">Historique</a>
    </nav>
    @if (session('success')) <div class="alert alert-success" role="status">{{ session('success') }}</div> @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert"><strong>Vérifiez les informations :</strong><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    @yield('crm-content')
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.eng-search-form input[name="q"]').forEach(function (input) {
        let timer;
        input.addEventListener('input', function () {
            window.clearTimeout(timer);
            timer = window.setTimeout(function () {
                if (input.value.trim().length === 0 || input.value.trim().length >= 2) input.form.requestSubmit();
            }, 550);
        });
    });

    document.querySelectorAll('.eng-search-form select[data-auto-filter]').forEach(function (select) {
        select.addEventListener('change', function () { select.form.requestSubmit(); });
    });

    document.querySelectorAll('[data-dialog-open]').forEach(function (button) {
        button.addEventListener('click', function () {
            const dialog = document.getElementById(button.dataset.dialogOpen);
            if (dialog && typeof dialog.showModal === 'function') dialog.showModal();
        });
    });
    document.querySelectorAll('[data-dialog-close]').forEach(function (button) {
        button.addEventListener('click', function () { button.closest('dialog')?.close(); });
    });
});
</script>
@endsection
