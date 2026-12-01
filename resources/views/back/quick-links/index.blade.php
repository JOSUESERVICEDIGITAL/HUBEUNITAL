@extends('back.app')

@section('title', 'Quick Links')

@section('dashboard-header')
<div class="row align-items-center">
    <div class="col">
        <h3 class="page-title mt-5">Quick Links</h3>
        <p>Configurez les pages affichées dans le pied de page du site.</p>
    </div>
</div>
@endsection

@section('dashboard-content')
<div class="row">
    @foreach ($pages as $page)
        <div class="col-md-6 col-xl-4 mb-4">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h5 class="card-title mb-0">{{ $page->title }}</h5>
                        <span class="badge {{ $page->is_published ? 'badge-success' : 'badge-secondary' }}">
                            {{ $page->is_published ? 'Publié' : 'Brouillon' }}
                        </span>
                    </div>
                    <p class="text-muted flex-grow-1">
                        {{ \Illuminate\Support\Str::limit($page->content ?: 'Aucun contenu renseigné.', 120) }}
                    </p>
                    <a class="btn btn-primary align-self-start" href="{{ route('admin.quick-links.edit', $page) }}">
                        Configurer la page
                    </a>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
