@extends('layouts.app')
@section('title', 'Sayfa bulunamadı | Agaz Mühendislik')
@section('content')
<div class="wrap page narrow">
    <h1>Aradığınız sayfa bulunamadı</h1>
    <p class="lead dark">Ürün adını arayabilir ya da ürün gruplarına göz atabilirsiniz.</p>
    <p><a class="btn btn-dark" href="{{ route('products') }}">Ürünlere git</a> <a class="btn btn-ghost" href="{{ url('/') }}">Ana sayfa</a></p>
</div>
@endsection
