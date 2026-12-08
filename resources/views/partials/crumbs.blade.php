<nav class="crumbs" aria-label="Sayfa yolu">
    <ol>
        @foreach ($crumbs as $c)
            <li>@if (! $loop->last)<a href="{{ $c['url'] }}">{{ $c['name'] }}</a>@else<span aria-current="page">{{ $c['name'] }}</span>@endif</li>
        @endforeach
    </ol>
</nav>
@push('jsonld')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => array_map(fn ($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c['name'], 'item' => str_replace(url('/'), config('agaz.canonical_host'), $c['url'])], $crumbs, array_keys($crumbs)),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush
