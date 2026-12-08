@php use App\Support\Catalog; $co = Catalog::content('company'); @endphp
# Agaz Mühendislik

> {{ $co['tagline'] }}. Doğalgaz altyapı ve tesisat malzemeleri, gaz güvenlik ekipmanları, ölçüm cihazları, kombi ve yangın söndürme ekipmanlarının toptan ve perakende satışı ile teknik destek.

- Adres: {{ $co['street'] }}, {{ $co['district'] }} / {{ $co['city'] }}, Türkiye
- Telefon: {{ implode(', ', $co['phones']) }}
- E-posta: {{ $co['email'] }}
- Online mağaza: {{ $co['market'] }}
- Teklif: {{ config('agaz.canonical_host') }}/teklif-al

## Ürün grupları
@foreach (Catalog::topCategories() as $t)
- [{{ $t['name'] }}]({{ config('agaz.canonical_host') }}/{{ $t['slug'] }}): {{ \Illuminate\Support\Str::limit(Catalog::content('categories')[$t['slug']]['intro'] ?? '', 180) }}
@endforeach

## Markalar
{{ implode(', ', array_keys(Catalog::brands())) }}
