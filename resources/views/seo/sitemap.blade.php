{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach ($urls as $u)
<url><loc>{{ $u }}</loc>@if (isset($images[$u]))<image:image><image:loc>{{ $images[$u]['loc'] }}</image:loc><image:title>{{ $images[$u]['title'] }}</image:title></image:image>@endif</url>
@endforeach
</urlset>
