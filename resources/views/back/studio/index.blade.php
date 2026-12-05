@extends('back.studio.layout')
@section('crm-title', $definition['label'])
@section('crm-content')
<div class="eng-panel">
    <div class="eng-toolbar">
        <form method="GET">
            @if (request('unit'))<input type="hidden" name="unit" value="{{ request('unit') }}">@endif
            <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Rechercher…" aria-label="Rechercher">
            @if (isset($definition['fields']['status']))
                <select class="form-control" name="status" aria-label="Filtrer par statut"><option value="">Tous les statuts</option>@foreach ($definition['fields']['status']['options'] as $key => $label)<option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>@endforeach</select>
            @endif
            @foreach (['format', 'type'] as $scopeField)
                @if (isset($definition['fields'][$scopeField]))
                    @php
                        $unitOptions = request('unit')
                            ? config('studio.units.'.request('unit').'.'.($scopeField === 'format' ? 'formats' : 'session_types'), [])
                            : array_keys($definition['fields'][$scopeField]['options']);
                    @endphp
                    <select class="form-control" name="{{ $scopeField }}" aria-label="Filtrer par {{ mb_strtolower($definition['fields'][$scopeField]['label']) }}"><option value="">Tous</option>@foreach ($definition['fields'][$scopeField]['options'] as $key => $label)@if (in_array($key, $unitOptions, true))<option value="{{ $key }}" @selected(request($scopeField) === $key)>{{ $label }}</option>@endif @endforeach</select>
                @endif
            @endforeach
            @foreach ($definition['fields'] as $filterKey => $filterMeta)
                @if ($filterMeta['type'] === 'relation')
                    <select class="form-control" name="{{ $filterKey }}" aria-label="{{ $filterMeta['label'] }}"><option value="">{{ $filterMeta['label'] }} : tous</option>@foreach ($lookups[$filterKey] as $optionId => $optionLabel)<option value="{{ $optionId }}" @selected((string) request($filterKey) === (string) $optionId)>{{ $optionLabel }}</option>@endforeach</select>
                @endif
            @endforeach
            @if (request()->boolean('overdue'))<input type="hidden" name="overdue" value="1"><span class="eng-badge">En retard</span>@endif
            @if (request()->boolean('unpaid'))<input type="hidden" name="unpaid" value="1"><span class="eng-badge">Solde impayé</span>@endif
            <button class="btn btn-primary">Filtrer</button><a href="{{ route('studio.index', $module) }}">Réinitialiser</a>
        </form>
        <div class="eng-actions">
            @if ($module !== 'team' || in_array(auth()->user()->role, ['admin', 'superadmin']))<a class="btn btn-primary" href="{{ route('studio.create', array_filter(['module' => $module, 'unit' => request('unit')])) }}">+ Ajouter</a>@endif
            <a class="btn btn-outline-secondary" href="{{ route('studio.export', ['module' => $module] + request()->query()) }}">Exporter CSV</a>
        </div>
    </div>
    <p class="text-muted">{{ $records->total() }} enregistrement(s) · Cliquez sur « Voir » pour le détail et les dossiers associés.</p>
    @php($columns = array_slice($definition['fields'], 0, 5, true))
    @if ($module === 'sessions')
        @php($columns = array_intersect_key($definition['fields'], array_flip(['name', 'project_id', 'location_id', 'starts_at', 'ends_at'])))
    @endif
    @if (isset($definition['fields']['status'])) @php($columns['status'] = $definition['fields']['status']) @endif
    <div class="table-responsive"><table class="eng-table"><thead><tr><th>N°</th>@foreach ($columns as $meta)<th>{{ $meta['label'] }}</th>@endforeach<th>Actions</th></tr></thead><tbody>
    @forelse ($records as $record)
        <tr><td>#{{ $record->id }}</td>@foreach ($columns as $field => $meta)<td>@include('back.studio.value')</td>@endforeach<td><a href="{{ route('studio.show', array_filter(['module' => $module, 'record' => $record->id, 'unit' => request('unit')])) }}">Voir →</a></td></tr>
    @empty
        <tr><td colspan="{{ count($columns) + 2 }}" class="eng-empty">Aucun résultat. Ajoutez un dossier ou modifiez les filtres.</td></tr>
    @endforelse
    </tbody></table></div>
    {{ $records->links('pagination::bootstrap-4') }}
</div>
@endsection
