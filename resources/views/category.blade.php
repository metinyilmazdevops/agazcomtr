@extends('layouts.app')
@php
    use App\Support\Catalog;
    $all = Catalog::productsUnder($cat['slug']);
    $metaDesc = \Illuminate\Support\Str::limit(($content['intro'] ?: $cat['name'].' ürünleri').' Teklif ve teknik destek: Agaz Mühendislik, İstanbul.', 158, '');
@endphp
@section('title', $cat['name'].' | Agaz Mühendislik – İstanbul')
@section('description', $metaDesc)
@if ($img = Catalog::categoryImage($cat['slug']))
    @section('og_image', $img)
@endif
@section('content')
<div class="wrap page">
    @include('partials.crumbs')
    <header class="cat-head">
        <div>
            <h1>{{ $cat['name'] }}</h1>
            @if (! $cat['parent'] && $content['intro'])<p class="lead dark">{{ $content['intro'] }}</p>@endif
            @if ($cat['parent'])<p class="lead dark">{{ $cat['name'] }} grubunda {{ count($all) }} ürün. Ölçü ve adet seçerek teklif isteyebilirsiniz.</p>@endif
        </div>
        <button class="btn btn-accent" type="button" data-open-quote data-quote-group="{{ Catalog::topOf($cat['slug'])['slug'] }}">Bu gruptan teklif al</button>
    </header>

    @if ($children)
        <nav class="chips" aria-label="Alt gruplar">
            @foreach ($children as $c)
                <a class="chip" href="#{{ $c['slug'] }}">{{ $c['name'] }} <small>{{ count(Catalog::productsIn($c['slug'])) }}</small></a>
            @endforeach
        </nav>
    @endif

    @if ($items)
        <div class="grid">
            @foreach ($items as $p) @include('partials.card') @endforeach
        </div>
    @endif

    @foreach ($children as $c)
        <section class="sub" id="{{ $c['slug'] }}">
            <h2><a href="{{ url($c['slug']) }}">{{ $c['name'] }}</a></h2>
            <div class="grid">
                @foreach (Catalog::productsIn($c['slug']) as $p) @include('partials.card') @endforeach
            </div>
        </section>
    @endforeach

    @if (! empty($content['uses']) && ! $cat['parent'])
        <section class="uses">
            <h2>Kullanım alanları</h2>
            <ul class="ticks cols2">@foreach ($content['uses'] as $u)<li>{{ $u }}</li>@endforeach</ul>
        </section>
    @endif

    @if (! $cat['parent']) @include('partials.faq', ['faq' => $content['faq'] ?? []]) @endif
</div>
@push('jsonld')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'CollectionPage',
    'name' => $cat['name'],
    'url' => config('agaz.canonical_host').'/'.$cat['slug'],
    'inLanguage' => 'tr-TR',
    'isPartOf' => ['@id' => config('agaz.canonical_host').'/#website'],
    'mainEntity' => [
        '@type' => 'ItemList',
        'numberOfItems' => count($all),
        'itemListElement' => array_values(array_map(fn ($p, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'url' => config('agaz.canonical_host').'/'.$p['slug'], 'name' => $p['name']], $all, range(0, max(0, count($all) - 1)))),
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush
@endsection
