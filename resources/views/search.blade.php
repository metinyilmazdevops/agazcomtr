@extends('layouts.app')
@section('title', ($q ? '“'.$q.'” arama sonuçları' : 'Ürün ara').' | Agaz Mühendislik')
@push('head')<meta name="robots" content="noindex, follow">@endpush
@section('content')
<div class="wrap page">
    <h1>@if ($q)“{{ $q }}” için {{ count($results) }} sonuç @else Ürün ara @endif</h1>
    @if ($results)
        <div class="grid">@foreach ($results as $p) @include('partials.card') @endforeach</div>
    @else
        <p class="lead dark">Sonuç bulunamadı. Farklı bir kelime deneyin ya da aradığınız ürünü teklif formuna yazın, sizin için bulalım.</p>
        <p><button class="btn btn-accent" type="button" data-open-quote>Teklif formunu aç</button></p>
    @endif
</div>
@endsection
