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
@endsection
