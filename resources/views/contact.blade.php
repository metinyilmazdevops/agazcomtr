@extends('layouts.app')
@php $co = \App\Support\Catalog::content('company'); $q = rawurlencode($co['maps_query']); @endphp
@section('title', 'İletişim ve Konum | Agaz Mühendislik – Sultangazi, İstanbul')
@section('description', 'Agaz Mühendislik iletişim: '.$co['street'].', '.$co['district'].' / '.$co['city'].'. Telefon 0212 222 38 10, e-posta '.$co['email'].'. Yol tarifi ve WhatsApp ile teklif.')
@section('content')
<div class="wrap page">
    @include('partials.crumbs', ['crumbs' => [['name' => 'Ana Sayfa', 'url' => url('/')], ['name' => 'İletişim', 'url' => route('contact')]]])
    <h1>İletişim ve konum</h1>
    <div class="contact-grid">
        <div class="contact-cards">
            <div class="ccard"><h2>Adres</h2><address>{{ $co['street'] }}<br>{{ $co['district'] }} / {{ $co['city'] }}</address>
                <a class="btn btn-dark btn-sm" href="https://www.google.com/maps/dir/?api=1&destination={{ $q }}" target="_blank" rel="noopener">Yol tarifi al</a></div>
            <div class="ccard"><h2>Telefon</h2>
                @foreach ($co['phones'] as $ph)<a class="big-link" href="tel:+90{{ preg_replace('/\D/', '', ltrim($ph, '0')) }}">{{ $ph }}</a>@endforeach</div>
            <div class="ccard"><h2>E-posta</h2><a class="big-link" href="mailto:{{ $co['email'] }}">{{ $co['email'] }}</a></div>
            <div class="ccard"><h2>Hızlı teklif</h2><p>Ürün, ölçü ve adet seçip WhatsApp ya da e-postayla gönderin.</p><button class="btn btn-accent btn-sm" type="button" data-open-quote>Teklif Al</button></div>
        </div>
        <div class="map">
            <button class="map-load" type="button" data-map="https://www.google.com/maps?q={{ $q }}&output=embed">
                <span>Haritayı göster</span><small>Google Haritalar yüklenir</small>
            </button>
        </div>
    </div>
</div>
@endsection
