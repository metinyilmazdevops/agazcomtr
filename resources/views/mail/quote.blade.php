<!DOCTYPE html><html lang="tr"><body style="font-family:Arial,sans-serif;color:#0b1f3a">
<h2>Web sitesinden teklif talebi</h2>
<p><b>Ad Soyad:</b> {{ $data['name'] }}<br>
<b>Firma:</b> {{ $data['company'] ?? '-' }}<br>
<b>Telefon:</b> {{ $data['phone'] }}<br>
<b>E-posta:</b> {{ $data['email'] ?? '-' }}<br>
<b>Şehir:</b> {{ $data['city'] ?? '-' }}</p>
<table cellpadding="6" cellspacing="0" border="1" style="border-collapse:collapse;border-color:#dfe5ee">
<tr style="background:#f3f6fa"><th align="left">Ürün</th><th align="left">Ölçü</th><th align="right">Miktar</th></tr>
@foreach ($data['items'] as $it)
<tr><td>@if ($it['url'])<a href="{{ $it['url'] }}">{{ $it['name'] }}</a>@else{{ $it['name'] }}@endif</td><td>{{ $it['variant'] ?? '-' }}</td><td align="right">{{ $it['qty'] }} {{ $it['unit'] }}</td></tr>
@endforeach
</table>
@if (! empty($data['note']))<p><b>Not:</b><br>{!! nl2br(e($data['note'])) !!}</p>@endif
</body></html>
