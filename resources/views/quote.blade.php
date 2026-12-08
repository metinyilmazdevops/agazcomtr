@extends('layouts.app')
@section('title', 'Teklif Al | Agaz Mühendislik')
@section('description', 'Ürün grubu, ürün, ölçü ve adet seçerek Agaz Mühendislik’ten ücretsiz teklif alın. WhatsApp veya e-posta ile tek tıkla gönderin.')
@section('content')
<div class="wrap page narrow">
    <h1>Teklif Al</h1>
    <p class="lead dark">Teklif paneli sayfanın altından açılır. Açılmadıysa düğmeye dokunun.</p>
    <p><button class="btn btn-accent" type="button" data-open-quote data-autoopen>Teklif panelini aç</button></p>
</div>
@endsection
