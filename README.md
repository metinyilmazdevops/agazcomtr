# agaz.com.tr — yeni site (Laravel 12)

Agaz Mühendislik kurumsal sitesi. PHP 8.2+, veritabanı yok: ürün kataloğu `resources/data/catalog.json`, metinler `resources/data/content.php`.

## Kurulum
```
composer install --no-dev --optimize-autoloader
cp .env.example .env && php artisan key:generate
php artisan config:cache && php artisan route:cache && php artisan view:cache
```
Web kökü `public/` klasörüdür.

## Önemli .env ayarları
- `AGAZ_NOINDEX=true` staging'de arama motorlarına kapalı tutar.
- `STAGING_GATE=true` siteyi giriş ekranının arkasına alır (`STAGING_USER`, `STAGING_PASSWORD_HASH`).
- `AGAZ_WHATSAPP`, `AGAZ_CALL`, `AGAZ_QUOTE_MAIL_TO`, `MAIL_*` (teklif e-postası için SMTP).

## Katalog
`tools/catalog/catalog.txt` düzenlenip şu komutla yeniden üretilir:
```
python3 tools/catalog/build_catalog.py resources/data/catalog.json
```
