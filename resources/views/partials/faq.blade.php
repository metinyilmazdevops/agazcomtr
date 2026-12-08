@if (! empty($faq))
<section class="faq" aria-labelledby="sss">
    <h2 id="sss">Sık sorulan sorular</h2>
    @foreach ($faq as [$q, $a])
        <details @if ($loop->first) open @endif><summary>{{ $q }}</summary><p>{{ $a }}</p></details>
    @endforeach
</section>
@push('jsonld')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faq),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush
@endif
