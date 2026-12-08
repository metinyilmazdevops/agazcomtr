<?php

namespace App\Console\Commands;

use App\Support\Catalog;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * Marka logolarını yalnızca markaların resmî sitelerinden alır.
 * content.php 'brand_sites' => [Marka => [aday alan adları]]. Sayfa başlığında marka adı
 * geçmeyen siteler reddedilir. Bulunan logo kırpılır ve public/img/brands/ altına yazılır,
 * eşleme public/img/brands/map.json içindedir. Bulunamayan marka sitede yazı logosu ile görünür.
 */
class LogosCommand extends Command
{
    protected $signature = 'agaz:logos {--only= : Yalnızca bu marka} {--force} {--list : Aday logoları yalnızca listele}';

    protected $description = 'Marka logolarını resmî sitelerden indirir ve aynı ölçüye getirir';

    public function handle(): int
    {
        $dir = public_path('img/brands');
        @mkdir($dir, 0755, true);
        $mapFile = $dir.'/map.json';
        $map = is_file($mapFile) ? (json_decode(file_get_contents($mapFile), true) ?: []) : [];
        $sites = Catalog::content('brand_sites') ?? [];

        foreach ($sites as $brand => $cands) {
            if ($this->option('only') && $this->option('only') !== $brand) {
                continue;
            }
            if (! $this->option('force') && ! empty($map[$brand]['src'])) {
                continue;
            }
            $map[$brand] = ['src' => null, 'site' => null, 'note' => 'resmî site doğrulanamadı'];
            foreach ((array) $cands as $site) {
                [$html, $final] = $this->get($site, true);
                if (! $html) {
                    $this->line("  {$brand}: {$site} açılmadı");
                    continue;
                }
                $title = $this->title($html);
                if (! $this->mentions($title.' '.$this->metaSite($html), $brand) && ! $this->mentions($final, $brand)) {
                    $this->line("  {$brand}: {$site} başlık uymadı ({$title})");
                    continue;
                }
                $map[$brand] = ['src' => null, 'site' => $final, 'title' => $title, 'note' => 'logo bulunamadı'];
                $fix = (Catalog::content('brand_logo_fix') ?? [])[$brand] ?? null;
                if ($fix === 'wordmark') {
                    $map[$brand]['note'] = 'yazı logosu (elle seçildi)';
                    break;
                }
                $cands = is_string($fix) && str_starts_with($fix, 'http') ? [['url', $fix]] : $this->rank($this->logoCandidates($html, $final), $brand);
                if ($this->option('list')) {
                    foreach ($cands as [ $k, $v]) {
                        $this->line('    '.$k.' '.($k === 'svg' ? strlen($v).' bayt' : $v));
                    }
                    break;
                }
                foreach ($cands as [$kind, $val]) {
                    $saved = $kind === 'svg' ? $this->saveSvg($val, $dir, $brand) : $this->saveUrl($val, $dir, $brand);
                    if ($saved) {
                        $light = ($saved['light'] ?? false) || ($kind === 'url' && preg_match('~(white|beyaz|negative|neg[-_]|inverse|light)~i', $val)) || $fix === 'light';
                        if ($fix === 'dark') {
                            $light = false;
                        }
                        $map[$brand] = ['src' => '/img/brands/'.$saved['file'], 'site' => $final, 'title' => $title, 'from' => $kind === 'svg' ? 'inline-svg' : $val, 'light' => $light];
                        break;
                    }
                }
                break;
            }
            $this->info(sprintf('%-22s %s', $brand, $map[$brand]['src'] ? 'OK '.$map[$brand]['site'] : '-- '.$map[$brand]['note']));
        }
        file_put_contents($mapFile, json_encode($map, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        return self::SUCCESS;
    }

    private function get(string $url, bool $withFinal = false)
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_MAXREDIRS => 5,
            CURLOPT_TIMEOUT => 25, CURLOPT_CONNECTTIMEOUT => 10, CURLOPT_ENCODING => '',
            CURLOPT_USERAGENT => 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124 Safari/537.36',
            CURLOPT_HTTPHEADER => ['Accept-Language: tr,en;q=0.8'],
        ]);
        $body = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $final = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
        curl_close($ch);
        $ok = $body !== false && $code >= 200 && $code < 400 ? $body : null;

        return $withFinal ? [$ok, $final] : $ok;
    }

    private function title(string $html): string
    {
        return preg_match('~<title[^>]*>(.*?)</title>~is', $html, $m) ? trim(html_entity_decode(strip_tags($m[1]))) : '';
    }

    private function metaSite(string $html): string
    {
        return preg_match('~property=["\']og:site_name["\'][^>]*content=["\']([^"\']+)~i', $html, $m) ? $m[1] : '';
    }

    private function norm(string $s): string
    {
        return preg_replace('/[^a-z0-9]/', '', Str::ascii(mb_strtolower(str_replace(['İ', 'ı'], ['i', 'i'], $s))));
    }

    private function mentions(string $text, string $brand): bool
    {
        $b = $this->norm(preg_replace('/\s*\(.*\)/', '', $brand));

        return $b !== '' && str_contains($this->norm($text), $b);
    }

    /** Sıra: başlıktaki logo img → herhangi bir "logo" img → logo içindeki satır içi svg → büyük site simgesi */
    private function logoCandidates(string $html, string $base): array
    {
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument;
        $dom->loadHTML('<?xml encoding="utf-8"?>'.$html);
        $xp = new \DOMXPath($dom);
        $out = [];
        $isLogo = "contains(translate(concat(@src,' ',@data-src,' ',@alt,' ',@class,' ',@id),'LOGO','logo'),'logo')";
        $anc = "ancestor::*[contains(translate(concat(@class,' ',@id),'LOGO','logo'),'logo')]";
        foreach (["//header//img[$isLogo or $anc]", "//img[$isLogo or $anc]"] as $q) {
            foreach ($xp->query($q) as $img) {
                $src = $img->getAttribute('data-src') ?: $img->getAttribute('src');
                if (! $src || str_starts_with($src, 'data:') && ! str_starts_with($src, 'data:image/svg')) {
                    $srcset = $img->getAttribute('srcset');
                    $src = $srcset ? trim(explode(' ', trim(explode(',', $srcset)[0]))[0]) : $src;
                }
                if ($src && ! str_starts_with($src, 'data:')) {
                    $out[] = ['url', $this->abs($src, $base)];
                }
            }
        }
        foreach ($xp->query("//*[contains(translate(concat(@class,' ',@id),'LOGO','logo'),'logo')]//svg | //header//a[@href='/' or @href='./']//svg") as $svg) {
            $out[] = ['svg', $dom->saveXML($svg)];
        }
        foreach ($xp->query("//link[contains(@rel,'apple-touch-icon')]") as $l) {
            $out[] = ['url', $this->abs($l->getAttribute('href'), $base)];
        }
        $seen = [];

        return array_values(array_filter($out, function ($c) use (&$seen) {
            $k = md5($c[1]);
            if (isset($seen[$k])) {
                return false;
            }

            return $seen[$k] = true;
        }));
    }


    /** Rozet, sertifika ve ödeme logolarını eler; adında marka geçen ve başlıktaki logoyu öne alır */
    public function rank(array $c, string $brand): array
    {
        $b = $this->norm(preg_replace('/\s*\(.*\)/', '', $brand));
        $bad = '~(ecovadis|iso[-_ ]?\d{4}|certifik|sertifika|cert[-_]|award|mastercard|visa[-_.]|troy[-_.]|iyzico|paypal|payment|odeme|google[-_]?play|app[-_]?store|facebook|instagram|linkedin|youtube|twitter|whatsapp|flag|bayrak|kvkk|etbis|30[-_]?let|anniversary|/certifikaty/)~i';
        $out = [];
        foreach ($c as $i => $cand) {
            [$kind, $val] = $cand;
            $score = 100 - $i;
            if ($kind === 'url') {
                $file = strtolower(basename(parse_url($val, PHP_URL_PATH) ?? '').' '.urldecode(parse_url($val, PHP_URL_QUERY) ?? ''));
                if (preg_match($bad, $file) || preg_match($bad, $val)) {
                    continue;
                }
                if ($b && str_contains($this->norm($file), $b)) {
                    $score += 20;
                }
                if (str_contains($file, 'logo')) {
                    $score += 60;
                }
                if (preg_match('~(white|beyaz|negative|inverse|footer)~i', $file)) {
                    $score -= 40;
                }
                if (preg_match('~(favicon|apple-touch|icon)~i', $file)) {
                    $score -= 80;
                }
            } else {
                $score -= 20;
            }
            $out[] = [$score, $cand];
        }
        usort($out, fn ($x, $y) => $y[0] <=> $x[0]);

        return array_map(fn ($x) => $x[1], $out);
    }

    private function abs(string $u, string $base): string
    {
        $u = html_entity_decode(trim($u));
        if (preg_match('~^https?://~i', $u)) {
            return $u;
        }
        $p = parse_url($base);
        $root = ($p['scheme'] ?? 'https').'://'.$p['host'];
        if (str_starts_with($u, '//')) {
            return ($p['scheme'] ?? 'https').':'.$u;
        }
        if (str_starts_with($u, '/')) {
            return $root.$u;
        }
        $path = isset($p['path']) ? preg_replace('~/[^/]*$~', '/', $p['path']) : '/';

        return $root.$path.$u;
    }

    private function slug(string $brand): string
    {
        return Str::slug(str_replace(['İ', 'ı'], ['i', 'i'], $brand)) ?: md5($brand);
    }

    private function saveSvg(string $svg, string $dir, string $brand): ?array
    {
        if (strlen($svg) < 200 || stripos($svg, '<script') !== false) {
            return null;
        }
        if (! str_contains($svg, 'xmlns=')) {
            $svg = preg_replace('/<svg\b/', '<svg xmlns="http://www.w3.org/2000/svg"', $svg, 1);
        }
        $svg = preg_replace('/\son[a-z]+="[^"]*"/i', '', $svg);
        $f = $this->slug($brand).'.svg';
        file_put_contents($dir.'/'.$f, $svg);
        preg_match_all('~(?:fill|stop-color|color)\s*[:=]\s*["\']?\s*(#[0-9a-f]{3,8}|white|black|rgb\([^)]*\))~i', $svg, $m);
        $cols = array_unique(array_map('strtolower', $m[1]));
        $light = $cols && ! array_filter($cols, fn ($c) => ! in_array($c, ['#fff', '#ffffff', 'white', '#ffffffff', 'rgb(255,255,255)', 'rgb(255, 255, 255)'], true));

        return ['file' => $f, 'light' => $light];
    }

    private function saveUrl(string $url, string $dir, string $brand): ?array
    {
        $bin = $this->get($url);
        if (! $bin) {
            return null;
        }
        if (str_contains(substr($bin, 0, 400), '<svg') || preg_match('~\.svg(\?|$)~i', $url)) {
            return stripos($bin, '<svg') !== false ? $this->saveSvg(substr($bin, stripos($bin, '<svg')), $dir, $brand) : null;
        }
        $im = @imagecreatefromstring($bin);
        if (! $im) {
            return null;
        }
        $w = imagesx($im);
        $h = imagesy($im);
        if ($w < 40 || $h < 16) {
            return null;
        }
        // saydam arka planı koru, kenarları kırp
        imagepalettetotruecolor($im);
        imagealphablending($im, false);
        imagesavealpha($im, true);
        [$x0, $y0, $x1, $y1, $lum] = $this->bbox($im);
        if ($x1 <= $x0 || $y1 <= $y0) {
            return null;
        }
        $cw = $x1 - $x0;
        $ch = $y1 - $y0;
        $k = min(1, 480 / $cw, 160 / $ch);
        $nw = max(1, (int) round($cw * $k));
        $nh = max(1, (int) round($ch * $k));
        $out = imagecreatetruecolor($nw, $nh);
        imagealphablending($out, false);
        imagesavealpha($out, true);
        imagefill($out, 0, 0, imagecolorallocatealpha($out, 0, 0, 0, 127));
        imagecopyresampled($out, $im, 0, 0, $x0, $y0, $nw, $nh, $cw, $ch);
        $f = $this->slug($brand).'.png';
        imagepng($out, $dir.'/'.$f, 9);

        return ['file' => $f, 'light' => $lum > 0.86];
    }

    /** Saydam ya da beyaza yakın olmayan piksellerin kutusu ve ortalama parlaklığı */
    private function bbox(\GdImage $im): array
    {
        $w = imagesx($im);
        $h = imagesy($im);
        $x0 = $w;
        $y0 = $h;
        $x1 = $y1 = 0;
        $sum = 0;
        $n = 0;
        $step = max(1, (int) floor(max($w, $h) / 600));
        for ($y = 0; $y < $h; $y += $step) {
            for ($x = 0; $x < $w; $x += $step) {
                $c = imagecolorat($im, $x, $y);
                $a = ($c >> 24) & 127;
                $r = ($c >> 16) & 255;
                $g = ($c >> 8) & 255;
                $b = $c & 255;
                if ($a > 100 || ($a < 10 && $r > 242 && $g > 242 && $b > 242)) {
                    continue;
                }
                $x0 = min($x0, $x);
                $y0 = min($y0, $y);
                $x1 = max($x1, $x + 1);
                $y1 = max($y1, $y + 1);
                $sum += (0.2126 * $r + 0.7152 * $g + 0.0722 * $b) / 255;
                $n++;
            }
        }

        return [$x0, $y0, min($w, $x1 + $step), min($h, $y1 + $step), $n ? $sum / $n : 0];
    }
}
