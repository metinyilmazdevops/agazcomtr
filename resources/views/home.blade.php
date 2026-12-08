@extends('layouts.app')
@section('body_class', 'home')
@push('head')
@if (! empty($slides[0]['ps'][0]['image']))<link rel="preload" as="image" href="{{ $slides[0]['ps'][0]['image'] }}" fetchpriority="high">@endif
@endpush
@section('content')
<section class="hero" aria-roledescription="carousel" aria-label="Öne çıkan ürünler">
    <div class="slides" id="slides">
        @foreach ($slides as $i => $s)
        <article class="slide tone-{{ $s['tone'] }} @if ($i === 0) is-active @endif" aria-roledescription="slide" aria-label="{{ $i + 1 }} / {{ count($slides) }}" @if ($i !== 0) aria-hidden="true" @endif>
            @php $href = ! empty($s['market']) ? (\App\Support\Catalog::content('company')['market'] ?? 'https://www.agazmarket.com/') : url($s['cat']); @endphp
            <div class="wrap slide-grid">
                <div class="slide-copy">
                    <p class="eyebrow">{{ $s['kicker'] }}</p>
                    @if ($i === 0)<h1>{{ $s['title'] }}</h1>@else<h2>{{ $s['title'] }}</h2>@endif
                    <p class="lead">{{ $s['text'] }}</p>
                    <div class="slide-cta">
                        <a class="btn btn-accent" href="{{ $href }}" @if (! empty($s['market'])) target="_blank" rel="noopener" @endif>{{ ! empty($s['market']) ? 'Mağazaya git' : 'Ürünleri gör' }}</a>
                        <button class="btn btn-ghost-light" type="button" data-open-quote>Teklif al</button>
                    </div>
                </div>
                <ul class="slide-tiles" role="list">
                    @foreach ($s['ps'] as $p)
                    <li>
                        <a href="{{ url($p['slug']) }}" tabindex="{{ $i === 0 ? 0 : -1 }}">
                            <span class="tile-img"><img src="{{ $p['image'] }}" alt="{{ $p['name'] }}" width="220" height="220" @if ($i === 0 && $loop->first) fetchpriority="high" @elseif ($i > 1) loading="lazy" @endif decoding="async"></span>
                            <span class="tile-name">{{ $p['name'] }}</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </article>
        @endforeach
    </div>
    <button class="sl-arrow sl-prev" type="button" aria-label="Önceki slayt"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
    <button class="sl-arrow sl-next" type="button" aria-label="Sonraki slayt"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
    <div class="wrap slider-ui">
        <div class="sl-dots" role="tablist">
            @foreach ($slides as $i => $s)
                <button type="button" role="tab" aria-label="{{ $s['title'] }}" @if ($i === 0) aria-selected="true" @endif data-go="{{ $i }}"></button>
            @endforeach
        </div>
    </div>
</section>

<section class="trust">
    <div class="wrap trust-grid">
        <div><b>{{ count(\App\Support\Catalog::products()) }}+</b><span>ürün ve model</span></div>
        <div><b>{{ count(\App\Support\Catalog::brands()) }}</b><span>marka</span></div>
        <div><b>Aynı gün</b><span>teklif dönüşü</span></div>
        <div><b>Türkiye</b><span>geneline gönderim</span></div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <header class="section-head">
            <h2>Ürün grupları</h2>
            <p>Doğalgaz altyapısından bina içi tesisata, gaz güvenliğinden yangın ekipmanlarına kadar tek noktadan tedarik.</p>
        </header>
        <div class="cat-grid">
            @foreach ($tops as $t)
                @php $img = \App\Support\Catalog::categoryImage($t['slug']); @endphp
                <a class="cat" href="{{ url($t['slug']) }}">
                    <span class="cat-img">@if ($img)<img src="{{ $img }}" alt="{{ $t['name'] }}" loading="lazy" decoding="async" width="160" height="160">@endif</span>
                    <span class="cat-name">{{ $t['name'] }}</span>
                    <span class="cat-count">{{ \App\Support\Catalog::countUnder($t['slug']) }} ürün</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section alt">
    <div class="wrap split">
        <div>
            <h2>Neden Agaz Mühendislik?</h2>
            <ul class="ticks">
                <li><b>Mühendislik desteği:</b> Regülatör, vana ve istasyon seçiminde projenize uygun ürünü birlikte belirleriz.</li>
                <li><b>Resmî kaynaklı bilgi:</b> Teknik bilgileri üreticilerin resmî dokümanlarından derleriz.</li>
                <li><b>Hızlı teklif:</b> Ürün, ölçü ve adedi seçin; WhatsApp ya da e-postayla tek tıkla gönderin.</li>
                <li><b>Online mağaza:</b> Stoktaki ürünleri <a href="https://www.agazmarket.com/" target="_blank" rel="noopener">agazmarket.com</a> üzerinden hemen satın alın.</li>
            </ul>
        </div>
        <div class="visit">
            <h2>Bizi ziyaret edin</h2>
            @php $co = \App\Support\Catalog::content('company'); @endphp
            <p>{{ $co['street'] }}, {{ $co['district'] }} / {{ $co['city'] }}</p>
            <div class="visit-actions">
                <a class="btn btn-dark" href="https://www.google.com/maps/search/?api=1&query={{ rawurlencode($co['maps_query']) }}" target="_blank" rel="noopener">Yol tarifi al</a>
                <a class="btn btn-ghost" href="tel:+902122223810">0212 222 38 10</a>
            </div>
        </div>
    </div>
</section>
@endsection
