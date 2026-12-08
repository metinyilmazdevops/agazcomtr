@extends('layouts.app')
@section('title', 'Markalar | Agaz Mühendislik')
@section('description', 'Agaz Mühendislik’in tedarik ettiği markalar: Vaillant, DemirDöküm, E.C.A, Seitron, Dungs, Elster, Itron, Sismik, İtek, ESKA, FRS, GECA ve daha fazlası.')
@section('content')
<div class="wrap page">
    @include('partials.crumbs', ['crumbs' => [['name' => 'Ana Sayfa', 'url' => url('/')], ['name' => 'Markalar', 'url' => route('brands')]]])
    <h1>Markalar</h1>
    <div class="brand-grid">
        @foreach ($brands as $b => $n)
            <a class="brand" href="{{ route('search', ['q' => $b]) }}"><b>{{ $b }}</b><small>{{ $n }} ürün</small></a>
        @endforeach
    </div>
</div>
@endsection
