@php
    use App\Support\Catalog;
    $co = Catalog::content('company');
    $title = trim($__env->yieldContent('title')) ?: 'Agaz Mühendislik | Doğalgaz, LPG ve Yangın Ekipmanları – İstanbul';
    $desc = trim($__env->yieldContent('description')) ?: 'Agaz Mühendislik: doğalgaz regülatörü, selenoid vana, gaz alarm cihazı, deprem vanası, korrektör, PE fittings, kombi ve yangın ekipmanları. İstanbul Sultangazi\'den Türkiye geneline tedarik ve teknik destek.';
    $canonical = config('agaz.canonical_host').'/'.ltrim(request()->path() === '/' ? '' : request()->path(), '/');
    $ogImage = trim($__env->yieldContent('og_image')) ?: asset('img/og-agaz.jpg');
    $wa = config('agaz.whatsapp');
    $call = config('agaz.call');
    $mapsUrl = 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($co['maps_query']);
@endphp
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>{{ $title }}</title>
<meta name="description" content="{{ $desc }}">
@if (config('agaz.noindex'))
<meta name="robots" content="noindex, nofollow">
@else
<meta name="robots" content="index, follow, max-image-preview:large">
@endif
<link rel="canonical" href="{{ $canonical }}">
<meta property="og:type" content="@yield('og_type', 'website')">
<meta property="og:locale" content="tr_TR">
<meta property="og:site_name" content="Agaz Mühendislik">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $desc }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#0b1f3a">
<meta name="format-detection" content="telephone=no">
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="icon" href="{{ asset('img/favicon-32.png') }}" type="image/png" sizes="32x32">
<link rel="apple-touch-icon" href="{{ asset('img/favicon-180.png') }}">
<link rel="preconnect" href="https://www.agaz.com.tr" crossorigin>
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
@stack('head')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => ['Organization', 'LocalBusiness'],
            '@id' => config('agaz.canonical_host').'/#org',
            'name' => $co['name'],
            'url' => config('agaz.canonical_host').'/',
            'logo' => asset('img/logo-agaz.png'),
            'image' => $ogImage,
            'email' => $co['email'],
            'telephone' => '+90 212 222 38 10',
            'description' => $co['tagline'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $co['street'],
                'addressLocality' => $co['district'],
                'addressRegion' => $co['city'],
                'addressCountry' => 'TR',
            ],
            'areaServed' => ['@type' => 'Country', 'name' => 'Türkiye'],
            'hasMap' => $mapsUrl,
            'sameAs' => array_values($co['social']),
            'contactPoint' => [[
                '@type' => 'ContactPoint',
                'telephone' => '+90 212 222 38 10',
                'contactType' => 'sales',
                'availableLanguage' => ['Turkish'],
            ]],
        ],
        [
            '@type' => 'WebSite',
            '@id' => config('agaz.canonical_host').'/#website',
            'url' => config('agaz.canonical_host').'/',
            'name' => 'Agaz Mühendislik',
            'inLanguage' => 'tr-TR',
            'publisher' => ['@id' => config('agaz.canonical_host').'/#org'],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => config('agaz.canonical_host').'/ara?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@stack('jsonld')
</head>
<body class="@yield('body_class')">
<a class="skip" href="#icerik">İçeriğe geç</a>

@if (config('agaz.gate.enabled'))
<div class="staging-bar">STAGING · Önizleme sürümü, arama motorlarına kapalıdır
    <form method="post" action="{{ route('gate.logout') }}">@csrf<button type="submit">Çıkış</button></form>
</div>
@endif

<header class="site-header" id="top">
    <div class="topline">
        <div class="wrap">
            <span>{{ $co['district'] }} / {{ $co['city'] }} · Türkiye geneline gönderim</span>
            <span class="topline-links">
                <a href="tel:+902122223810">0212 222 38 10</a>
                <a href="mailto:{{ $co['email'] }}">{{ $co['email'] }}</a>
                <a href="{{ $co['market'] }}" rel="noopener" target="_blank">Online Mağaza ↗</a>
            </span>
        </div>
    </div>
    <div class="wrap header-main">
        <a class="logo" href="{{ url('/') }}" aria-label="Agaz Mühendislik ana sayfa">
            <img src="{{ asset('img/logo-agaz.png') }}" alt="Agaz Mühendislik" width="195" height="42">
        </a>
        <form class="search" action="{{ route('search') }}" method="get" role="search">
            <label class="sr" for="q">Ürün ara</label>
            <input id="q" name="q" type="search" placeholder="Ürün, marka veya ölçü ara (ör. deprem vanası 1&quot;)" data-ph-short="Ürün ara" value="{{ request('q') }}" autocomplete="off" maxlength="80">
            <button type="submit" aria-label="Ara"><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M10 2a8 8 0 0 1 6.3 12.9l5.4 5.4-1.4 1.4-5.4-5.4A8 8 0 1 1 10 2zm0 2a6 6 0 1 0 0 12 6 6 0 0 0 0-12z"/></svg></button>
        </form>
        <nav class="nav" aria-label="Ana menü">
            <button class="nav-toggle" aria-expanded="false" aria-controls="menu"><span></span><span></span><span></span><b class="sr">Menü</b></button>
            <ul id="menu">
                <li class="has-mega"><a href="{{ route('products') }}">Ürünler</a>
                    <div class="mega">
                        @php
                            $tops = Catalog::topCategories();
                            $groups = Catalog::content('menu_groups') ?? [];
                            $used = array_merge(...array_values($groups ?: [[]]));
                            $rest = array_diff(array_keys($tops), $used);
                            if ($rest) { $groups['Diğer'] = array_values($rest); }
                        @endphp
                        @foreach ($groups as $gName => $slugs)
                            <div class="mega-col">
                                <p class="mega-h" role="button" tabindex="0">{{ $gName }}</p>
                                @foreach ($slugs as $s)
                                    @if (isset($tops[$s]))
                                        <a href="{{ url($s) }}">@include('partials.cat-icon', ['slug' => $s])<span>{{ $tops[$s]['name'] }}</span></a>
                                    @endif
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </li>
                <li><a href="{{ route('brands') }}">Markalar</a></li>
                <li><a href="{{ route('about') }}">Hakkımızda</a></li>
                <li><a href="{{ route('contact') }}">İletişim</a></li>
                <li class="m-only"><a href="{{ $co['market'] }}" rel="noopener" target="_blank">Online Mağaza ↗</a></li>
                <li class="m-only"><a href="tel:+902122223810">0212 222 38 10</a></li>
                <li><a class="btn btn-sm btn-accent" href="{{ route('quote') }}" data-open-quote>Teklif Al</a></li>
            </ul>
        </nav>
    </div>
</header>

<main id="icerik">
    @yield('content')
</main>

<footer class="site-footer">
    <div class="wrap footer-grid">
        <div>
            <img src="{{ asset('img/logo-agaz-white.png') }}" alt="Agaz Mühendislik" width="195" height="42" loading="lazy">
            <p>{{ $co['tagline'] }}.</p>
            <p class="muted">Ürün bilgileri üreticilerin resmî dokümanlarından derlenir. Fiyat ve stok için teklif isteyin.</p>
        </div>
        <div>
            <h2>Ürün Grupları</h2>
            <ul class="cols2">
                @foreach (Catalog::topCategories() as $t)
                    <li><a href="{{ url($t['slug']) }}">@include('partials.cat-icon', ['slug' => $t['slug']])<span>{{ $t['name'] }}</span></a></li>
                @endforeach
            </ul>
        </div>
        <div>
            <h2>İletişim</h2>
            <address>
                {{ $co['street'] }}<br>{{ $co['district'] }} / {{ $co['city'] }}<br>
                @foreach ($co['phones'] as $ph)
                    <a href="tel:+90{{ preg_replace('/\D/', '', ltrim($ph, '0')) }}">{{ $ph }}</a><br>
                @endforeach
                <a href="mailto:{{ $co['email'] }}">{{ $co['email'] }}</a>
            </address>
            <p><a class="btn btn-ghost-light btn-sm" href="{{ $mapsUrl }}" target="_blank" rel="noopener">Yol tarifi al</a></p>
            <p class="social">
                @foreach ($co['social'] as $n => $u)
                    <a href="{{ $u }}" target="_blank" rel="noopener">{{ $n }}</a>
                @endforeach
            </p>
        </div>
    </div>
    <div class="wrap footer-bottom">
        <span>© {{ date('Y') }} Agaz Mühendislik</span>
        <span><a href="{{ $co['market'] }}" target="_blank" rel="noopener">agazmarket.com</a></span>
    </div>
</footer>

{{-- Alt çubuk: solda Teklif Al, sağda WhatsApp, Ara, Konum --}}
<div class="dock" role="region" aria-label="Hızlı iletişim">
    <button class="dock-tab" type="button" data-open-quote aria-controls="quote-sheet">TEKLİF AL <span aria-hidden="true">⌃</span></button>
    <div class="dock-bar">
        <button class="dock-btn dock-quote" type="button" data-open-quote aria-controls="quote-sheet">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M6 2h9l5 5v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zm8 1.5V8h4.5L14 3.5zM8 12h8v2H8v-2zm0 4h8v2H8v-2z"/></svg>
            <span>Teklif Al <b class="dock-count" data-quote-count hidden>0</b></span>
        </button>
        <a class="dock-btn dock-wa" href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Merhaba Agaz Mühendislik, bilgi almak istiyorum.') }}" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.7-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4 5.2 5.2 0 0 0 3.2.7 2.7 2.7 0 0 0 1.8-1.3 2.2 2.2 0 0 0 .2-1.3c-.1-.1-.3-.2-.5-.3z"/></svg>
            <span>WhatsApp</span>
        </a>
        <a class="dock-btn dock-map" href="{{ $mapsUrl }}" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg>
            <span>Konum</span>
        </a>
        <a class="dock-btn dock-call" href="tel:{{ $call }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.2 11.4 11.4 0 0 0 3.6.6 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.3.2 2.5.6 3.6a1 1 0 0 1-.3 1l-2.2 2.2z"/></svg>
            <span>Ara</span>
        </a>
    </div>
</div>

@include('partials.quote-sheet')

<script type="application/json" id="quote-data">{!! json_encode(['src' => route('quote.data'), 'wa' => $wa, 'post' => route('quote.store')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
