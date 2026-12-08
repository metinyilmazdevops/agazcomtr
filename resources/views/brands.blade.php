@extends('layouts.app')
@section('title', 'Markalar | Agaz Mühendislik')
@section('description', 'Agaz Mühendislik’in tedarik ettiği markalar: Vaillant, DemirDöküm, E.C.A, Seitron, Dungs, Elster, Itron, Sismik, İtek, ESKA, FRS, GECA ve daha fazlası.')
@section('content')
<div class="wrap page">
    @include('partials.crumbs', ['crumbs' => [['name' => 'Ana Sayfa', 'url' => url('/')], ['name' => 'Markalar', 'url' => route('brands')]]])
    <h1>Markalar</h1>
    <div class="brand-grid">
        @php $logos = \App\Support\Catalog::brandLogos(); @endphp
        @foreach ($brands as $b => $n)
            @php $lg = $logos[$b] ?? null; @endphp
            <a class="brand @if ($lg && $lg['light']) is-light @endif" href="{{ route('search', ['q' => $b]) }}">
                <span class="brand-logo">
                    @if ($lg)<img src="{{ $lg['src'] }}" alt="{{ $b }} logosu" loading="lazy" decoding="async">@else<span class="brand-word">{{ $b }}</span>@endif
                </span>
                <span class="brand-name">{{ $b }}</span>
            </a>
        @endforeach
    </div>
</div>
@endsection
