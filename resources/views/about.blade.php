@extends('layouts.app')
@section('title', 'Hakkımızda | Agaz Mühendislik – Doğalgaz ve Endüstriyel Ürünler')
@section('description', 'Agaz Mühendislik; doğalgaz, LPG, gaz güvenliği ve yangın ekipmanlarının toptan ve perakende satışını, satış sonrası hizmetlerini İstanbul Sultangazi’den sunar.')
@section('content')
<div class="wrap page narrow">
    @include('partials.crumbs', ['crumbs' => [['name' => 'Ana Sayfa', 'url' => url('/')], ['name' => 'Hakkımızda', 'url' => route('about')]]])
    <h1>Hakkımızda</h1>
    <p class="lead dark">Agaz Mühendislik, doğalgaz ve endüstriyel ürünlerin toptan ve perakende satışını ve satış sonrası hizmetlerini yapar. Yurt içi ve yurt dışı üretici firmaların ürünlerini, farklı beklentilere farklı çözümler sunarak müşterilerine ulaştırır.</p>
    <h2>Neler yapıyoruz?</h2>
    <ul class="ticks">
        <li>Basınç düşürme istasyonları, regülatörler, filtreler ve emniyet ekipmanlarının tedariki</li>
        <li>Gaz alarm, deprem algılama ve otomatik kesme sistemleri</li>
        <li>PE boru, elektrofüzyon fittings ve altyapı montaj ekipmanları</li>
        <li>Sayaç, korrektör ve ölçüm çözümleri</li>
        <li>Kombi, radyatör ve yangın söndürme ekipmanları</li>
    </ul>
    <h2>Online mağaza</h2>
    <p>Stoktaki ürünlerimizi <a href="https://www.agazmarket.com/" target="_blank" rel="noopener">agazmarket.com</a> üzerinden satın alabilirsiniz.</p>
</div>
@endsection
