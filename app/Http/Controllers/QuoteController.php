<?php

namespace App\Http\Controllers;

use App\Mail\QuoteRequest;
use App\Support\Catalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class QuoteController extends Controller
{
    public function store(Request $request)
    {
        // Bot tuzağı: gizli alan doluysa sessizce kabul et
        if (filled($request->input('website'))) {
            return response()->json(['ok' => true]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:40', 'regex:/^[0-9 +()\-]{7,40}$/'],
            'email' => ['nullable', 'email:rfc', 'max:160'],
            'city' => ['nullable', 'string', 'max:80'],
            'note' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.product' => ['required', 'string', 'max:160'],
            'items.*.variant' => ['nullable', 'string', 'max:120'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:1000000'],
            'items.*.unit' => ['required', 'in:adet,metre,takım,kg,paket'],
            'ts' => ['required', 'integer'],
        ], [], [
            'name' => 'Ad Soyad', 'phone' => 'Telefon', 'email' => 'E-posta', 'items' => 'Ürünler',
        ]);

        // Formun 3 saniyeden kısa sürede gönderilmesi bot işaretidir
        if ((int) (microtime(true) * 1000) - (int) $data['ts'] < 3000) {
            return response()->json(['ok' => true]);
        }

        foreach ($data['items'] as &$it) {
            $p = Catalog::product($it['product']);
            $it['name'] = $p['name'] ?? $it['product'];
            $it['url'] = $p ? url($p['slug']) : null;
        }
        unset($it);

        try {
            Mail::to(config('agaz.quote_mail_to'))->send(new QuoteRequest($data));
        } catch (\Throwable $e) {
            Log::error('Teklif e-postası gönderilemedi', ['err' => $e->getMessage()]);

            return response()->json(['ok' => false, 'message' => 'E-posta şu an gönderilemedi. Lütfen WhatsApp ile gönderin ya da bizi arayın.'], 503);
        }

        Log::channel('quotes')->info('Teklif talebi', $data);

        return response()->json(['ok' => true, 'message' => 'Talebiniz alındı. En kısa sürede size dönüş yapacağız.']);
    }
}
