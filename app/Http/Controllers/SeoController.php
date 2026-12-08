<?php

namespace App\Http\Controllers;

use App\Support\Catalog;

class SeoController extends Controller
{
    public function sitemap()
    {
        $urls = [url('/'), route('products'), route('about'), route('contact'), route('brands'), route('quote')];
        foreach (Catalog::categories() as $c) {
            $urls[] = url($c['slug']);
        }
        $images = [];
        foreach (Catalog::products() as $p) {
            $urls[] = $u = url($p['slug']);
            if ($p['image']) {
                $images[$u] = ['loc' => $p['image'], 'title' => $p['name']];
            }
        }

        return response()->view('seo.sitemap', ['urls' => $urls, 'images' => $images])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots()
    {
        $body = config('agaz.noindex')
            ? "User-agent: *\nDisallow: /\n"
            : "User-agent: *\nAllow: /\nDisallow: /giris\nDisallow: /teklif/gonder\n\nSitemap: ".url('sitemap.xml')."\n";

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function llms()
    {
        return response()->view('seo.llms')->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
