<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Ürün kataloğu: resources/data/catalog.json + content.php
 * Veritabanı gerektirmez; istek başına bir kez yüklenir.
 */
class Catalog
{
    private static ?array $data = null;
    private static ?array $content = null;

    public static function data(): array
    {
        if (self::$data === null) {
            $raw = json_decode(file_get_contents(resource_path('data/catalog.json')), true);
            $cats = $raw['categories'];
            uasort($cats, fn ($a, $b) => $a['order'] <=> $b['order']);
            $products = $raw['products'];
            uasort($products, fn ($a, $b) => $a['order'] <=> $b['order']);
            $map = self::imageMap();
            if ($map) {
                $m = fn ($u) => (is_string($u) && isset($map[$u])) ? $map[$u] : $u;
                foreach ($cats as &$c) {
                    $c['image'] = $m($c['image'] ?? null);
                }
                unset($c);
                foreach ($products as &$p) {
                    $p['image'] = $m($p['image'] ?? null);
                    foreach ($p['variants'] ?? [] as $i => $v) {
                        if (is_array($v) && ! empty($v['image'])) {
                            $p['variants'][$i]['image'] = $m($v['image']);
                        }
                    }
                    if (! empty($p['market_images'])) {
                        $p['market_images'] = array_map($m, $p['market_images']);
                    }
                }
                unset($p);
            }
            self::$data = ['categories' => $cats, 'products' => $products, 'redirects' => $raw['redirects'] ?? []];
        }

        return self::$data;
    }

    /** php artisan agaz:images ile üretilen yerel, kırpılmış kare görseller */
    private static function imageMap(): array
    {
        $f = public_path('img/p/map.json');
        if (! is_file($f)) {
            return [];
        }
        $out = [];
        foreach (json_decode(file_get_contents($f), true) ?: [] as $url => $row) {
            $out[$url] = asset(ltrim($row['src'], '/')).'?v='.substr((string) filemtime($f), -6);
        }

        return $out;
    }

    public static function content(?string $key = null)
    {
        self::$content ??= require resource_path('data/content.php');

        return $key ? (self::$content[$key] ?? null) : self::$content;
    }

    public static function categories(): array
    {
        return self::data()['categories'];
    }

    public static function products(): array
    {
        return self::data()['products'];
    }

    public static function category(string $slug): ?array
    {
        return self::categories()[$slug] ?? null;
    }

    public static function product(string $slug): ?array
    {
        return self::products()[$slug] ?? null;
    }

    /** Kaldırılan ürünlerin 301 ile yönlendirileceği adres (genelde marka kategorisi) */
    public static function redirectFor(string $slug): ?string
    {
        return self::data()['redirects'][$slug] ?? null;
    }

    public static function topCategories(): array
    {
        return array_filter(self::categories(), fn ($c) => $c['parent'] === null);
    }

    public static function children(string $slug): array
    {
        return array_filter(self::categories(), fn ($c) => $c['parent'] === $slug);
    }

    /** Doğrudan bu kategoriye bağlı ürünler */
    public static function productsIn(string $slug): array
    {
        return array_filter(self::products(), fn ($p) => $p['category'] === $slug);
    }

    /** Kategori + alt kategorilerdeki tüm ürünler */
    public static function productsUnder(string $slug): array
    {
        $slugs = [$slug, ...array_keys(self::children($slug))];

        return array_filter(self::products(), fn ($p) => in_array($p['category'], $slugs, true));
    }

    public static function countUnder(string $slug): int
    {
        return count(self::productsUnder($slug));
    }

    public static function topOf(string $catSlug): ?array
    {
        $c = self::category($catSlug);
        while ($c && $c['parent']) {
            $c = self::category($c['parent']);
        }

        return $c;
    }

    /** Kategori görseli yoksa ilk ürün görseli */
    public static function categoryImage(string $slug): ?string
    {
        $c = self::category($slug);
        if (! empty($c['image'])) {
            return $c['image'];
        }
        foreach (self::productsUnder($slug) as $p) {
            if ($p['image']) {
                return $p['image'];
            }
        }

        return null;
    }

    public static function breadcrumbs(array $item, bool $isProduct): array
    {
        $trail = [];
        $catSlug = $isProduct ? $item['category'] : $item['parent'];
        while ($catSlug && ($c = self::category($catSlug))) {
            array_unshift($trail, ['name' => $c['name'], 'url' => url($c['slug'])]);
            $catSlug = $c['parent'];
        }
        array_unshift($trail, ['name' => 'Ürünler', 'url' => route('products')]);
        array_unshift($trail, ['name' => 'Ana Sayfa', 'url' => url('/')]);
        $trail[] = ['name' => $item['name'], 'url' => url($item['slug'])];

        return $trail;
    }

    public static function related(array $product, int $limit = 8): array
    {
        $same = array_filter(self::productsIn($product['category']), fn ($p) => $p['slug'] !== $product['slug']);
        if (count($same) < $limit) {
            $top = self::topOf($product['category']);
            if ($top) {
                $same += array_filter(self::productsUnder($top['slug']), fn ($p) => $p['slug'] !== $product['slug']);
            }
        }

        return array_slice($same, 0, $limit, true);
    }

    public static function categoryContent(string $slug): array
    {
        $top = self::topOf($slug);

        return self::content('categories')[$top['slug'] ?? $slug] ?? ['intro' => '', 'uses' => [], 'faq' => []];
    }

    public static function brandUrl(?string $brand): ?string
    {
        if (! $brand) {
            return null;
        }
        $brands = self::content('brands');
        foreach ($brands as $name => $url) {
            if ($url && Str::contains($brand, $name)) {
                return $url;
            }
        }

        return null;
    }

    public static function brands(): array
    {
        $out = [];
        foreach (self::products() as $p) {
            foreach (preg_split('/\s*,\s*/', $p['brand']) as $b) {
                if ($b && $b !== 'Çeşitli' && $b !== 'Agaz') {
                    $out[$b] = ($out[$b] ?? 0) + 1;
                }
            }
        }
        ksort($out, SORT_LOCALE_STRING);

        return $out;
    }

    /** php artisan agaz:logos ile resmî sitelerden alınan marka logoları */
    public static function brandLogos(): array
    {
        $f = public_path('img/brands/map.json');
        if (! is_file($f)) {
            return [];
        }
        $v = substr((string) filemtime($f), -6);
        $out = [];
        foreach (json_decode(file_get_contents($f), true) ?: [] as $b => $r) {
            if (! empty($r['src']) && empty($r['hidden'])) {
                $out[$b] = ['src' => asset(ltrim($r['src'], '/')).'?v='.$v, 'light' => ! empty($r['light'])];
            }
        }

        return $out;
    }

    /** Ürün açıklaması: kategori bağlamından tutarlı, kısa özet */
    public static function summary(array $p): string
    {
        if (! empty($p['summary'])) {
            return $p['summary'];
        }
        $cat = self::category($p['category']);
        $brand = in_array($p['brand'], ['Çeşitli', 'Agaz'], true) ? '' : $p['brand'].' markalı ';
        $vars = count($p['variants']) > 1 ? ' '.count($p['variants']).' farklı ölçü seçeneğiyle' : '';

        return "{$p['name']}, Agaz Mühendislik tarafından {$brand}{$cat['name']} grubunda{$vars} tedarik edilir. Ölçü, adet ve teknik föy için teklif formunu kullanabilir ya da bizi arayabilirsiniz.";
    }

    /** Teklif formu için hafif JSON (grup > ürün > ölçü) */
    /** Ürün grubuna ve ürüne göre teklif birimi (kullanıcı seçmez). */
    public static function unit(array $p): string
    {
        $slug = $p['slug'];
        $map = [
            'pe80-sdr11-dogalgaz-borusu' => 'metre',
            'pe100-hdpe-sdr11-16-su-borusu' => 'metre',
            'pp-r-temiz-su-ekpas' => 'metre',
            'sicak-sargi-bandi' => 'rulo',
            'soguk-sargi-bandi' => 'rulo',
            'dogalgaz-ikaz-banti' => 'rulo',
            'primer-astar' => 'teneke',
            'solvent-mendil' => 'paket',
            'coklu-tuplu-sistemler' => 'takım',
            'borulu-flans-grubu' => 'takım',
        ];
        if (isset($map[$slug])) {
            return $map[$slug];
        }
        if (($p['top'] ?? '') === 'pe80-dogalgaz-borulari') {
            return 'metre';
        }

        return 'adet';
    }

    public static function quoteTree(): array
    {
        $tree = [];
        foreach (self::topCategories() as $top) {
            $items = [];
            foreach (self::productsUnder($top['slug']) as $p) {
                $items[] = [
                    's' => $p['slug'],
                    'n' => $p['name'],
                    'v' => array_values(array_map(fn ($v) => $v['label'], $p['variants'])),
                    'u' => self::unit($p),
                ];
            }
            $tree[] = ['s' => $top['slug'], 'n' => $top['name'], 'p' => $items];
        }

        return $tree;
    }

    public static function search(string $q, int $limit = 40): array
    {
        $q = self::norm($q);
        if (mb_strlen($q) < 2) {
            return [];
        }
        $terms = array_filter(explode(' ', $q));
        $hits = [];
        foreach (self::products() as $p) {
            $hay = self::norm($p['name'].' '.$p['brand'].' '.(self::category($p['category'])['name'] ?? '').' '.implode(' ', array_column($p['variants'], 'label')));
            $score = 0;
            foreach ($terms as $t) {
                if (! str_contains($hay, $t)) {
                    continue 2;
                }
                $score += str_contains(self::norm($p['name']), $t) ? 2 : 1;
            }
            $hits[] = [$score, $p];
        }
        usort($hits, fn ($a, $b) => $b[0] <=> $a[0]);

        return array_slice(array_column($hits, 1), 0, $limit);
    }

    public static function norm(string $s): string
    {
        $s = mb_strtolower(str_replace(['I', 'İ'], ['ı', 'i'], $s));

        return trim(preg_replace('/\s+/', ' ', strtr($s, ['ı' => 'i', 'ğ' => 'g', 'ü' => 'u', 'ş' => 's', 'ö' => 'o', 'ç' => 'c', '"' => ' ', '(' => ' ', ')' => ' '])));
    }
}
