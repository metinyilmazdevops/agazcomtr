<!DOCTYPE html>
<html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow"><title>Staging girişi · Agaz</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}"></head>
<body class="gate-body">
<main class="gate">
    <img src="{{ asset('img/logo-agaz.svg') }}" alt="Agaz Mühendislik" width="160" height="42">
    <h1>Önizleme girişi</h1>
    <p>Bu site yayına hazırlık aşamasındadır.</p>
    <form method="post" action="{{ route('gate.login') }}">
        @csrf
        <label>Kullanıcı adı<input name="user" value="{{ old('user') }}" required autocomplete="username" autofocus></label>
        <label>Şifre<input name="password" type="password" required autocomplete="current-password"></label>
        @error('user')<p class="err">{{ $message }}</p>@enderror
        <button class="btn btn-accent" type="submit">Giriş</button>
    </form>
</main>
</body></html>
