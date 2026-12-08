@extends('layouts.app')
@section('title', 'Ürünler | Doğalgaz, LPG ve Yangın Ekipmanları – Agaz Mühendislik')
@section('description', 'Agaz Mühendislik ürün kataloğu: basınç düşürme istasyonları, regülatörler, selenoid vanalar, gaz alarm cihazları, deprem vanaları, sayaçlar, PE fittings, kombi ve yangın ekipmanları.')
@section('content')
<div class="wrap page">
    @include('partials.crumbs', ['crumbs' => [['name' => 'Ana Sayfa', 'url' => url('/')], ['name' => 'Ürünler', 'url' => route('products')]]])
    <h1>Ürünler</h1>
    <p class="lead dark">{{ count(\App\Support\Catalog::products()) }} ürün ve modeli {{ count($tops) }} ana grupta topladık. Grup seçin ya da üstteki arama kutusunu kullanın.</p>
    @foreach ($tops as $t)
        <section class="group-block">
            <h2><a href="{{ url($t['slug']) }}">{{ $t['name'] }}</a> <small>{{ \App\Support\Catalog::countUnder($t['slug']) }} ürün</small></h2>
            <div class="chips">
                @forelse (\App\Support\Catalog::children($t['slug']) as $c)
                    <a class="chip" href="{{ url($c['slug']) }}">{{ $c['name'] }}</a>
                @empty
                    @foreach (array_slice(\App\Support\Catalog::productsIn($t['slug']), 0, 12) as $p)
                        <a class="chip" href="{{ url($p['slug']) }}">{{ $p['name'] }}</a>
                    @endforeach
                @endforelse
            </div>
        </section>
    @endforeach
</div>
@endsection
