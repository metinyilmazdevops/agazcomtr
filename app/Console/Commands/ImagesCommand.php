<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Ürün görsellerini indirir, beyaz kenarları kırpar, yan yana dizilmiş
 * geniş görselleri (ör. ürün + çizim) parçalara ayırıp kareye en iyi oturacak
 * şekilde satırlara dizer ve public/img/p/ altına hafif webp olarak kaydeder.
 * Eşleme: public/img/p/map.json (kaynak URL => yerel yol). Catalog bunu okur.
 */
class ImagesCommand extends Command
{
    protected $signature = 'agaz:images {--force : Var olan dosyaları yeniden üret} {--only= : Yalnızca URL içinde bu metin geçenler} {--size=800}';

    protected $description = 'Ürün görsellerini kare, kırpılmış ve büyütülmüş webp olarak hazırlar';

    private const WHITE = 236;   // bu değerin üstü "arka plan"

    public function handle(): int
    {
        $dir = public_path('img/p');
        @mkdir($dir, 0755, true);
        $mapFile = $dir.'/map.json';
        $map = is_file($mapFile) ? (json_decode(file_get_contents($mapFile), true) ?: []) : [];
        $webp = function_exists('imagewebp');
        $size = (int) $this->option('size');
        $only = $this->option('only');

        $urls = $this->collectUrls();
        if ($only) {
            $urls = array_values(array_filter($urls, fn ($u) => str_contains($u, $only)));
        }
        $this->info(count($urls).' görsel');
        $done = $split = $fail = 0;

        foreach ($urls as $url) {
            $name = substr(md5($url), 0, 16).($webp ? '.webp' : '.jpg');
            $rel = '/img/p/'.$name;
            if (! $this->option('force') && isset($map[$url]) && is_file(public_path(ltrim($map[$url]['src'], '/')))) {
                continue;
            }
            $bin = $this->download($url);
            $im = $bin ? @imagecreatefromstring($bin) : false;
            if (! $im) {
                $fail++;
                $this->warn('indirilemedi: '.$url);
                continue;
            }
            [$out, $parts] = $this->process($im, $size, true); // saydam kaynak, sunucuda ya da CDN'de siyah zemine düşebiliyor
            $webp ? imagewebp($out, public_path(ltrim($rel, '/')), 82) : imagejpeg($out, public_path(ltrim($rel, '/')), 85);
            $map[$url] = ['src' => $rel, 'parts' => $parts, 'w' => imagesx($im), 'h' => imagesy($im)];
            imagedestroy($im);
            imagedestroy($out);
            $done++;
            if ($parts > 1) {
                $split++;
                $this->line("  {$parts} parça: {$url}");
            }
        }

        file_put_contents($mapFile, json_encode($map, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        $this->info("hazır: {$done}, bölünen: {$split}, hata: {$fail}");

        return self::SUCCESS;
    }

    private function collectUrls(): array
    {
        $raw = json_decode(file_get_contents(resource_path('data/catalog.json')), true);
        $u = [];
        foreach ($raw['categories'] as $c) {
            $u[] = $c['image'] ?? null;
        }
        foreach ($raw['products'] as $p) {
            $u[] = $p['image'] ?? null;
            foreach ($p['variants'] ?? [] as $v) {
                $u[] = is_array($v) ? ($v['image'] ?? null) : null;
            }
            foreach ($p['market_images'] ?? [] as $m) {
                $u[] = $m;
            }
        }

        return array_values(array_unique(array_filter($u, fn ($x) => is_string($x) && str_starts_with($x, 'http'))));
    }

    private function download(string $url): ?string
    {
        $ctx = stream_context_create(['http' => ['timeout' => 25, 'user_agent' => 'AgazImageBot/1.0', 'header' => "Accept: image/webp,image/png,image/*;q=0.8\r\n"], 'ssl' => ['verify_peer' => true]]);
        $bin = @file_get_contents($url, false, $ctx);

        return $bin === false ? null : $bin;
    }

    /** @return array{0:\GdImage,1:int} */
    public function process(\GdImage $src, int $size, bool $webp = false): array
    {
        $im = $this->flatten($src);
        $wb = $webp ? $this->whitenBlackBackdrop($im) : null;
        if ($wb) {
            $out = $this->compose($im, [$wb], $size);
            imagedestroy($im);

            return [$out, 1];
        }
        $box = $this->bbox($im, 0, 0, imagesx($im), imagesy($im));
        $pieces = [];
        if ($box) {
            [$x0, $y0, $x1, $y1] = $box;
            $w = $x1 - $x0;
            $h = $y1 - $y0;
            $pieces = [[$x0, $y0, $x1, $y1]];
            if ($w > $h * 1.6) {
                $pieces = $this->splitColumns($im, $x0, $y0, $x1, $y1) ?: $pieces;
            } elseif ($h > $w * 1.6) {
                $pieces = $this->splitRows($im, $x0, $y0, $x1, $y1) ?: $pieces;
            }
        } else {
            $pieces = [[0, 0, imagesx($im), imagesy($im)]];
        }

        $out = $this->compose($im, $pieces, $size);
        imagedestroy($im);

        return [$out, count($pieces)];
    }

    /**
     * Sunucudaki GD, saydam webp dosyalarında saydam alanı siyah okuyor.
     * Köşeler tam siyahsa kenardan başlayıp siyaha yakın bitişik pikselleri beyaza çevirir.
     */
    private function whitenBlackBackdrop(\GdImage $im): ?array
    {
        $w = imagesx($im);
        $h = imagesy($im);
        foreach ([[0, 0], [$w - 1, 0], [0, $h - 1], [$w - 1, $h - 1]] as [$x, $y]) {
            $c = imagecolorat($im, $x, $y);
            if ((($c >> 16) & 255) > 10 || (($c >> 8) & 255) > 10 || ($c & 255) > 10) {
                return null;
            }
        }
        $white = imagecolorallocate($im, 255, 255, 255);
        $seen = [];
        $stack = [];
        for ($x = 0; $x < $w; $x++) {
            $stack[] = [$x, 0];
            $stack[] = [$x, $h - 1];
        }
        for ($y = 0; $y < $h; $y++) {
            $stack[] = [0, $y];
            $stack[] = [$w - 1, $y];
        }
        while ($stack) {
            [$x, $y] = array_pop($stack);
            $k = $y * $w + $x;
            if (isset($seen[$k])) {
                continue;
            }
            $seen[$k] = true;
            $c = imagecolorat($im, $x, $y);
            if ((($c >> 16) & 255) > 28 || (($c >> 8) & 255) > 28 || ($c & 255) > 28) {
                continue;
            }
            imagesetpixel($im, $x, $y, $white);
            if ($x > 0) { $stack[] = [$x - 1, $y]; }
            if ($x < $w - 1) { $stack[] = [$x + 1, $y]; }
            if ($y > 0) { $stack[] = [$x, $y - 1]; }
            if ($y < $h - 1) { $stack[] = [$x, $y + 1]; }
        }
        // ürünün kutusu: arka plan olmayan pikseller
        $x0 = $w; $y0 = $h; $x1 = $y1 = 0;
        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                if (! isset($seen[$y * $w + $x]) || (imagecolorat($im, $x, $y) & 0xFFFFFF) !== 0xFFFFFF) {
                    $x0 = min($x0, $x); $y0 = min($y0, $y); $x1 = max($x1, $x + 1); $y1 = max($y1, $y + 1);
                }
            }
        }

        return $x1 > $x0 && $y1 > $y0 ? [$x0, $y0, $x1, $y1] : null;
    }

    private function flatten(\GdImage $src): \GdImage
    {
        $sw = imagesx($src);
        $sh = imagesy($src);
        $k = min(1, 1600 / max($sw, $sh));
        $w = max(1, (int) round($sw * $k));
        $h = max(1, (int) round($sh * $k));
        $im = imagecreatetruecolor($w, $h);
        imagefill($im, 0, 0, imagecolorallocate($im, 255, 255, 255));
        imagealphablending($im, true);
        imagecopyresampled($im, $src, 0, 0, 0, 0, $w, $h, $sw, $sh);

        return $im;
    }

    private function ink(\GdImage $im, int $x, int $y): bool
    {
        $c = imagecolorat($im, $x, $y);

        return (($c >> 16) & 255) < self::WHITE || (($c >> 8) & 255) < self::WHITE || ($c & 255) < self::WHITE;
    }

    /** Mürekkep içeren en küçük kutu (gürültüye karşı satır/sütunda en az 2 piksel) */
    private function bbox(\GdImage $im, int $x0, int $y0, int $x1, int $y1): ?array
    {
        $cols = array_fill($x0, $x1 - $x0, 0);
        $rows = array_fill($y0, $y1 - $y0, 0);
        for ($y = $y0; $y < $y1; $y++) {
            for ($x = $x0; $x < $x1; $x++) {
                if ($this->ink($im, $x, $y)) {
                    $cols[$x]++;
                    $rows[$y]++;
                }
            }
        }
        $fx = $this->firstLast($cols, 2);
        $fy = $this->firstLast($rows, 2);
        if (! $fx || ! $fy) {
            return null;
        }

        return [$fx[0], $fy[0], $fx[1] + 1, $fy[1] + 1];
    }

    private function firstLast(array $a, int $min): ?array
    {
        $first = $last = null;
        foreach ($a as $i => $v) {
            if ($v >= $min) {
                $first ??= $i;
                $last = $i;
            }
        }

        return $first === null ? null : [$first, $last];
    }

    private function splitColumns(\GdImage $im, int $x0, int $y0, int $x1, int $y1): ?array
    {
        $prof = [];
        for ($x = $x0; $x < $x1; $x++) {
            $n = 0;
            for ($y = $y0; $y < $y1; $y++) {
                $n += $this->ink($im, $x, $y) ? 1 : 0;
            }
            $prof[$x] = $n;
        }
        $spans = $this->spans($prof, $x1 - $x0, $y1 - $y0);
        if (count($spans) < 2) {
            return null;
        }
        $out = [];
        foreach ($spans as [$a, $b]) {
            $bb = $this->bbox($im, $a, $y0, $b, $y1);
            if ($bb) {
                $out[] = $bb;
            }
        }

        return count($out) >= 2 ? $out : null;
    }

    private function splitRows(\GdImage $im, int $x0, int $y0, int $x1, int $y1): ?array
    {
        $prof = [];
        for ($y = $y0; $y < $y1; $y++) {
            $n = 0;
            for ($x = $x0; $x < $x1; $x++) {
                $n += $this->ink($im, $x, $y) ? 1 : 0;
            }
            $prof[$y] = $n;
        }
        $spans = $this->spans($prof, $y1 - $y0, $x1 - $x0);
        if (count($spans) < 2) {
            return null;
        }
        $out = [];
        foreach ($spans as [$a, $b]) {
            $bb = $this->bbox($im, $x0, $a, $x1, $b);
            if ($bb) {
                $out[] = $bb;
            }
        }

        return count($out) >= 2 ? $out : null;
    }

    /**
     * Profilde boşluklarla ayrılmış dolu aralıklar. Boşluk: uzunluğun %1,1'i (en az 5 px)
     * kadar neredeyse boş sütun. Çok küçük parçalar (yazı kırıntısı vb.) komşusuna katılır.
     */
    private function spans(array $prof, int $len, int $cross): array
    {
        $gapMin = max(5, (int) round($len * 0.011));
        $thr = max(1, (int) round($cross * 0.004));
        $spans = [];
        $start = null;
        $gap = 0;
        $lastInk = null;
        foreach ($prof as $i => $v) {
            if ($v > $thr) {
                if ($start === null) {
                    $start = $i;
                } elseif ($gap >= $gapMin) {
                    $spans[] = [$start, $lastInk + 1];
                    $start = $i;
                }
                $gap = 0;
                $lastInk = $i;
            } elseif ($start !== null) {
                $gap++;
            }
        }
        if ($start !== null) {
            $spans[] = [$start, $lastInk + 1];
        }
        // küçük parçaları en yakın komşuyla birleştir
        $minW = $len * 0.08;
        $changed = true;
        while ($changed && count($spans) > 1) {
            $changed = false;
            foreach ($spans as $k => [$a, $b]) {
                if ($b - $a < $minW) {
                    $prevGap = $k > 0 ? $a - $spans[$k - 1][1] : PHP_INT_MAX;
                    $nextGap = $k < count($spans) - 1 ? $spans[$k + 1][0] - $b : PHP_INT_MAX;
                    if ($prevGap <= $nextGap) {
                        $spans[$k - 1][1] = $b;
                    } else {
                        $spans[$k + 1][0] = $a;
                    }
                    array_splice($spans, $k, 1);
                    $changed = true;
                    break;
                }
            }
        }

        return $spans;
    }

    /** Parçaları kareye en yakın düzende (satır sayısı seçilerek) dizer */
    private function compose(\GdImage $im, array $pieces, int $size): \GdImage
    {
        $n = count($pieces);
        $best = null;
        $gap = 0;
        foreach ($pieces as [$a, $b, $c, $d]) {
            $gap = max($gap, (int) round(max($c - $a, $d - $b) * 0.08));
        }
        for ($r = 1; $r <= $n; $r++) {
            $perRow = (int) ceil($n / $r);
            $rows = array_chunk($pieces, $perRow);
            $W = 0;
            $H = 0;
            foreach ($rows as $row) {
                $rw = array_sum(array_map(fn ($p) => $p[2] - $p[0], $row)) + $gap * (count($row) - 1);
                $rh = max(array_map(fn ($p) => $p[3] - $p[1], $row));
                $W = max($W, $rw);
                $H += $rh;
            }
            $H += $gap * (count($rows) - 1);
            $score = max($W, $H); // kareye sığınca en büyük görünen düzen
            if (! $best || $score < $best[0]) {
                $best = [$score, $rows, $W, $H];
            }
        }
        [, $rows, $W, $H] = $best;

        $out = imagecreatetruecolor($size, $size);
        imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255));
        $inner = $size * 0.90;
        // küçük görselleri en fazla 3 kat büyüt (aşırı bulanıklığı önlemek için)
        $scale = min($inner / $W, $inner / $H, 3.0);
        $oy = ($size - $H * $scale) / 2;
        foreach ($rows as $row) {
            $rw = array_sum(array_map(fn ($p) => $p[2] - $p[0], $row)) + $gap * (count($row) - 1);
            $rh = max(array_map(fn ($p) => $p[3] - $p[1], $row));
            $ox = ($size - $rw * $scale) / 2;
            foreach ($row as [$a, $b, $c, $d]) {
                $pw = $c - $a;
                $ph = $d - $b;
                $dy = $oy + ($rh - $ph) * $scale / 2;
                imagecopyresampled($out, $im, (int) round($ox), (int) round($dy), $a, $b, (int) round($pw * $scale), (int) round($ph * $scale), $pw, $ph);
                $ox += ($pw + $gap) * $scale;
            }
            $oy += ($rh + $gap) * $scale;
        }

        return $out;
    }
}
