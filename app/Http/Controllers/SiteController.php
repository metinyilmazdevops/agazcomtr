<?php

namespace App\Http\Controllers;

use App\Support\Catalog;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        $slides = [];
        foreach (Catalog::content('slides') as $s) {
            $ps = array_values(array_filter(array_map(fn ($slug) => Catalog::product($slug), $s['products'])));
            if ($ps) {
                $slides[] = $s + ['ps' => $ps];
            }
        }

        return view('home', [
            'slides' => $slides,
            'tops' => Catalog::topCategories(),
        ]);
    }

    public function products()
    {
        return view('products', ['tops' => Catalog::topCategories()]);
    }

    /** /{slug}: kategori ya da ürün (eski URL'lerle aynı yapı) */
    public function resolve(string $slug)
    {
        if ($cat = Catalog::category($slug)) {
            return view('category', [
                'cat' => $cat,
                'children' => Catalog::children($slug),
                'items' => Catalog::productsIn($slug),
                'content' => Catalog::categoryContent($slug),
                'crumbs' => Catalog::breadcrumbs($cat, false),
            ]);
        }

        if ($p = Catalog::product($slug)) {
            return view('product', [
                'p' => $p,
                'cat' => Catalog::category($p['category']),
                'content' => Catalog::categoryContent($p['category']),
                'related' => Catalog::related($p),
                'crumbs' => Catalog::breadcrumbs($p, true),
                'brandUrl' => Catalog::brandUrl($p['brand']),
            ]);
        }

        if ($to = Catalog::redirectFor($slug)) {
            return redirect(url($to), 301);
        }

        abort(404);
    }

    public function search(Request $request)
    {
        $q = mb_substr((string) $request->query('q', ''), 0, 80);

        return view('search', ['q' => $q, 'results' => Catalog::search($q)]);
    }

    public function contact()
    {
        return view('contact');
    }

    public function about()
    {
        return view('about');
    }

    public function brands()
    {
        return view('brands', ['brands' => Catalog::brands()]);
    }

    public function quote()
    {
        return view('quote');
    }
}
