Web sitesinden teklif talebi

Ad Soyad: {{ $data['name'] }}
Firma: {{ $data['company'] ?? '-' }}
Telefon: {{ $data['phone'] }}
E-posta: {{ $data['email'] ?? '-' }}
Şehir: {{ $data['city'] ?? '-' }}

@foreach ($data['items'] as $it)
- {{ $it['name'] }}{{ ! empty($it['variant']) ? ' ('.$it['variant'].')' : '' }}: {{ $it['qty'] }} {{ $it['unit'] }}
@endforeach

Not: {{ $data['note'] ?? '-' }}
