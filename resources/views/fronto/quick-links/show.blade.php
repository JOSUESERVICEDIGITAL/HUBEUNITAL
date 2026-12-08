@extends('fronto.app')

@section('title', $quickLinkPage->title.' — EUNITAL')

@if ($quickLinkPage->slug === 'about')
    @include('fronto.quick-links.about')
@elseif ($quickLinkPage->slug === 'privacy-policy')
    @include('fronto.quick-links.privacy-policy')
@elseif ($quickLinkPage->slug === 'terms-and-conditions')
    @include('fronto.quick-links.terms-and-conditions')
@elseif ($quickLinkPage->slug === 'services')
    @include('fronto.quick-links.services')
@else
@section('main_section')
<div class="container-fluid py-3">
    <div class="container">
        <div class="bg-light py-2 px-4 mb-3">
            <h3 class="m-0">{{ $quickLinkPage->title }}</h3>
        </div>
        <article class="bg-white border border-top-0 p-4 mb-3">
            <div style="white-space: pre-line; line-height: 1.7;">{{ $quickLinkPage->content }}</div>

            @if ($quickLinkPage->slug === 'contact')
                <a class="btn btn-primary mt-4" href="{{ route('front.contact') }}">Ouvrir le formulaire de contact</a>
            @endif
        </article>
    </div>
</div>
@endsection
@endif
