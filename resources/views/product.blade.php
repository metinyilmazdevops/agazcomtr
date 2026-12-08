@extends('layouts.app')
@php
    use App\Support\Catalog;
    $summary = Catalog::summary($p);
    $brandName = in_array($p['brand'], ['Çeşitli', 'Agaz']) ? null : $p['brand'];
    $gallery = array_values(array_unique(array_filter([$p['image'], ...array_slice($p['market_images'] ?? [], 0, 5)])));
    $top = Catalog::topOf($p['category']);
@endphp
@section('title', $p['name'].' | '.($cat['name'] ?? 'Ürün').' – Agaz Mühendislik')
@section('description', \Illuminate\Support\Str::limit($p['name'].' – '.($brandName ? $brandName.' ' : '').$cat['name'].'. '.(count($p['variants']) > 1 ? count($p['variants']).' ölçü seçeneği. ' : '').'Teklif, teknik destek ve hızlı tedarik: Agaz Mühendislik, İstanbul.', 158, ''))
@section('og_type', 'product')
@if ($p['image']) @section('og_image', $p['image']) @endif
@section('content')
<div class="wrap page">
    @include('partials.crumbs')

    <article class="pdp">
        <div class="pdp-media">
            <div class="pdp-main">
                @if ($p['image'])
                    <img id="pdp-img" src="{{ $p['image'] }}" alt="{{ $p['name'] }}" width="640" height="640" fetchpriority="high" decoding="async" @if (! empty($p['image_low'])) class="is-low" @endif>
                @else
                    @include('partials.ph', ['p' => $p])
                @endif
            </div>
            @if (count($gallery) > 1)
                <div class="thumbs">
                    @foreach ($gallery as $g)
                        <button type="button" data-thumb="{{ $g }}" aria-label="Görsel {{ $loop->iteration }}"><img src="{{ $g }}" alt="" width="72" height="72" loading="lazy"></button>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="pdp-info">
            @if ($brandName)<p class="eyebrow dark">{{ $brandName }}</p>@endif
            <h1>{{ $p['name'] }}</h1>
            <p class="lead dark">{{ $summary }}</p>

            <div class="buybox">
                @if (count($p['variants']) > 0)
                    <label class="lbl" for="pdp-variant">Ölçü / model @if (count($p['variants']) > 1)<span class="req">seçin</span>@endif</label>
                    <div class="variants" id="pdp-variant" role="radiogroup">
                        @foreach ($p['variants'] as $v)
                            @php $on = count($p['variants']) === 1; @endphp
                            <button type="button" role="radio" class="variant @if ($on) is-on @endif" aria-checked="{{ $on ? 'true' : 'false' }}" data-label="{{ $v['label'] }}" data-buy="{{ $v['buy'] }}" data-img="{{ $v['image'] }}">{{ $v['label'] }}</button>
                        @endforeach
                    </div>
                @endif
                <div class="buy-row">
                    <span class="stepper">
                        <button type="button" data-pdp-step="-1" aria-label="Azalt">−</button>
                        <input id="pdp-qty" type="number" inputmode="numeric" min="1" value="1" aria-label="Miktar ({{ \App\Support\Catalog::unit($p) }})">
                        <button type="button" data-pdp-step="1" aria-label="Artır">+</button>
                    </span>
                    <span class="unit-tag">{{ \App\Support\Catalog::unit($p) }}</span>
                    <button type="button" class="btn btn-accent grow" data-pdp-add="{{ $p['slug'] }}">Teklif listesine ekle</button>
                </div>
                <div class="buy-row">
                    @if ($p['buy'])
                        <a class="btn btn-dark grow" id="pdp-buy" href="{{ $p['buy'] }}" target="_blank" rel="noopener">agazmarket.com’da satın al ↗</a>
                    @endif
                    <a class="btn btn-wa grow" href="https://wa.me/{{ config('agaz.whatsapp') }}?text={{ rawurlencode('Merhaba, "'.$p['name'].'" için fiyat ve stok bilgisi almak istiyorum: '.config('agaz.canonical_host').'/'.$p['slug']) }}" target="_blank" rel="noopener">WhatsApp’tan sor</a>
                </div>
                <ul class="assure">
                    <li>Aynı gün teklif dönüşü</li>
                    <li>Türkiye geneline gönderim</li>
                    <li>Teknik seçim desteği</li>
                </ul>
            </div>
        </div>
    </article>

    <div class="pdp-details">
        <section>
            <h2>Ürün bilgisi</h2>
            <dl class="spec">
                <div><dt>Ürün</dt><dd>{{ $p['name'] }}</dd></div>
                @if ($brandName)<div><dt>Marka</dt><dd>{{ $brandName }}</dd></div>@endif
                <div><dt>Ürün grubu</dt><dd><a href="{{ url($cat['slug']) }}">{{ $cat['name'] }}</a></dd></div>
                @if ($top && $top['slug'] !== $cat['slug'])<div><dt>Ana grup</dt><dd><a href="{{ url($top['slug']) }}">{{ $top['name'] }}</a></dd></div>@endif
                @if (count($p['variants']) > 0)<div><dt>Ölçü / model</dt><dd>{{ implode(' · ', array_column($p['variants'], 'label')) }}</dd></div>@endif
                <div><dt>Teknik föy</dt><dd>@if (! empty($p['source_url']))<a href="{{ $p['source_url'] }}" target="_blank" rel="noopener nofollow">Üreticinin resmî ürün sayfası ↗</a> · @elseif ($brandUrl)<a href="{{ $brandUrl }}" target="_blank" rel="noopener nofollow">Üreticinin resmî sitesi ↗</a> · @endif Teklifle birlikte gönderilir</dd></div>
            </dl>
            @if (! empty($p['features']))
                <h3>Öne çıkan özellikler</h3>
                <ul class="ticks">@foreach ($p['features'] as $f)<li>{{ $f }}</li>@endforeach</ul>
            @endif
            @if (! empty($p['specs']['rows']))
                <h3>Teknik özellikler</h3>
                <div class="spec-scroll" role="region" aria-label="Teknik özellikler tablosu" tabindex="0">
                    <table class="spec-table @if (count($p['specs']['cols']) > 2) is-wide @endif">
                        @if (! empty($p['specs']['cols']))
                            <thead><tr><th scope="col">Özellik</th>@foreach ($p['specs']['cols'] as $c)<th scope="col">{{ $c }}</th>@endforeach</tr></thead>
                        @endif
                        <tbody>
                            @foreach ($p['specs']['rows'] as $r)
                                <tr><th scope="row">{{ $r[0] }}</th>@foreach (array_slice($r, 1) as $v)<td>{{ $v }}</td>@endforeach</tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="spec-note">Değerler üreticinin resmî sitesinden alınmıştır. Kesin bilgi için teknik föyü isteyin.</p>
            @endif
            @if ($content['intro'])
                <h3>Bu ürün grubu hakkında</h3>
                <p>{{ $content['intro'] }}</p>
            @endif
            @if (! empty($content['uses']))
                <h3>Kullanım alanları</h3>
                <ul class="ticks">@foreach ($content['uses'] as $u)<li>{{ $u }}</li>@endforeach</ul>
            @endif
        </section>
        <aside>
            @include('partials.faq', ['faq' => array_merge([['“'.$p['name'].'” için nasıl teklif alırım?', 'Ölçü ve adedi seçip “Teklif listesine ekle” deyin. Ardından alttaki Teklif Al panelinden WhatsApp ya da e-posta ile gönderin. Ekibimiz aynı gün dönüş yapar.']], $content['faq'] ?? [])])
        </aside>
    </div>

    @if ($related)
        <section class="sub">
            <h2>Benzer ürünler</h2>
            <div class="grid">@foreach ($related as $p2) @include('partials.card', ['p' => $p2]) @endforeach</div>
        </section>
    @endif
</div>

@push('jsonld')
<script type="application/ld+json">{!! json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $p['name'],
    'url' => config('agaz.canonical_host').'/'.$p['slug'],
    'image' => $gallery ?: null,
    'description' => $summary,
    'category' => $cat['name'],
    'brand' => $brandName ? ['@type' => 'Brand', 'name' => $brandName] : null,
    'seller' => ['@id' => config('agaz.canonical_host').'/#org'],
]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush
@endsection
