<div class="sheet-backdrop" data-close-quote hidden></div>
<section class="sheet" id="quote-sheet" role="dialog" aria-modal="true" aria-labelledby="quote-title" hidden>
    <div class="sheet-handle" data-close-quote aria-hidden="true"></div>
    <header class="sheet-head">
        <div>
            <p class="eyebrow">Ücretsiz · Bağlayıcı değildir</p>
            <h2 id="quote-title">Teklif Al</h2>
        </div>
        <button class="sheet-close" type="button" data-close-quote aria-label="Kapat">×</button>
    </header>

    <form class="quote-form" id="quote-form" novalidate>
        <fieldset class="q-items">
            <legend>1. Ürünler</legend>
            <div class="q-add">
                <label>Ürün grubu
                    <select id="q-group"><option value="">Grup seçin…</option></select>
                </label>
                <label>Ürün
                    <select id="q-product" disabled><option value="">Önce grup seçin</option></select>
                </label>
                <label>Ölçü / model
                    <select id="q-variant" disabled><option value="">—</option></select>
                    <small class="q-hint" id="q-variant-hint" hidden>Lütfen ölçü / model seçin</small>
                </label>
                <div class="q-qty">
                    <label>Miktar
                        <span class="stepper">
                            <button type="button" data-step="-1" aria-label="Azalt">−</button>
                            <input id="q-qty" type="number" inputmode="numeric" min="1" max="1000000" value="1">
                            <button type="button" data-step="1" aria-label="Artır">+</button>
                        </span>
                    </label>
                    <div class="q-unit-box"><span class="lbl-like">Birim</span>
                        <output id="q-unit" aria-live="polite">adet</output>
                    </div>
                </div>
                <button type="button" class="btn btn-dark" id="q-add">+ Listeye ekle / Yeni ürün seç</button>
            </div>
            <ol class="q-list" id="q-list" aria-live="polite"></ol>
            <p class="q-empty" id="q-empty">Listeniz boş. Ürün sayfalarındaki “Teklif listesine ekle” düğmesiyle de ekleyebilirsiniz.</p>
        </fieldset>

        <fieldset>
            <legend>2. İletişim bilgileri</legend>
            <div class="grid2">
                <label>Ad Soyad *<input name="name" required maxlength="120" autocomplete="name"></label>
                <label>Firma<input name="company" maxlength="160" autocomplete="organization"></label>
                <label>Telefon *<input name="phone" required maxlength="40" inputmode="tel" autocomplete="tel" placeholder="05xx xxx xx xx"></label>
                <label>E-posta<input name="email" type="email" maxlength="160" autocomplete="email"></label>
                <label>Şehir / İlçe<input name="city" maxlength="80" autocomplete="address-level2"></label>
                <label class="hp" aria-hidden="true">Web sitesi<input name="website" tabindex="-1" autocomplete="off"></label>
            </div>
            <label>Not (proje, teslim yeri, teknik şartname…)<textarea name="note" rows="3" maxlength="2000"></textarea></label>
        </fieldset>

        <p class="q-msg" id="q-msg" role="status"></p>

        <div class="q-send">
            <button type="button" class="btn btn-wa" data-send="wa">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2z"/></svg>
                WhatsApp ile gönder
            </button>
            <button type="button" class="btn btn-mail" data-send="mail">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M3 5h18a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zm9 7.2L4.4 7H4v.4l8 5.6 8-5.6V7h-.4L12 12.2z"/></svg>
                E-posta ile gönder
            </button>
        </div>
        <p class="fine">Bilgileriniz yalnızca teklif hazırlamak için kullanılır.</p>
    </form>
</section>
