@php $img = $p['image'] ?? null; @endphp
<article class="card">
    <a class="card-link" href="{{ url($p['slug']) }}">
        <div class="card-img">
            @if ($img)
                <img src="{{ $img }}" alt="{{ $p['name'] }}" loading="lazy" decoding="async" width="400" height="400" @if (! empty($p['image_low'])) class="is-low" @endif>
            @else
                @include('partials.ph', ['p' => $p])
            @endif
            @if (! empty($p['buy']))<span class="badge">Online satışta</span>@endif
        </div>
        <div class="card-body">
            @if (! in_array($p['brand'], ['Çeşitli', 'Agaz']))<span class="card-brand">{{ $p['brand'] }}</span>@endif
            <h3>{{ $p['name'] }}</h3>
            @if (count($p['variants']) > 1)<span class="card-meta">{{ count($p['variants']) }} ölçü seçeneği</span>@endif
        </div>
    </a>
    <button class="card-add" type="button" data-add-quote="{{ $p['slug'] }}" aria-label="{{ $p['name'] }} teklif listesine ekle">+ Teklif</button>
</article>
