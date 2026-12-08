/* Agaz Mühendislik – slider, menü, teklif listesi (localStorage), alttan açılan teklif formu */
(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const cfg = JSON.parse($('#quote-data')?.textContent || '{}');
  const KEY = 'agaz_quote_v1';
  const csrf = () => document.cookie.split('; ').find(c => c.startsWith('XSRF-TOKEN='))?.split('=')[1];

  /* Toast */
  let toastEl;
  const toast = (msg) => {
    toastEl ||= Object.assign(document.body.appendChild(document.createElement('div')), { className: 'toast', role: 'status' });
    toastEl.textContent = msg;
    toastEl.classList.add('show');
    clearTimeout(toastEl._t);
    toastEl._t = setTimeout(() => toastEl.classList.remove('show'), 2200);
  };

  /* Mobil menü */
  const nav = $('.nav');
  const setMenuTop = () => { const h = $('.site-header'); if (h) document.documentElement.style.setProperty('--menu-top', Math.max(0, h.getBoundingClientRect().bottom) + 'px'); };
  $('.nav-toggle')?.addEventListener('click', (e) => {
    setMenuTop();
    const open = nav.classList.toggle('open');
    document.documentElement.classList.toggle('menu-open', open);
    e.currentTarget.setAttribute('aria-expanded', open);
  });
  addEventListener('resize', setMenuTop);
  // Mobil menüde ürün grupları başlığa dokununca açılır/kapanır
  const mobileNav = matchMedia('(max-width:1080px)');
  const cols = $$('.mega-col');
  const shutAll = () => cols.forEach(c => c.classList.toggle('is-shut', mobileNav.matches));
  shutAll(); mobileNav.addEventListener('change', shutAll);
  cols.forEach(c => {
    const h = $('.mega-h', c);
    const t = () => { if (mobileNav.matches) c.classList.toggle('is-shut'); };
    h?.addEventListener('click', t);
    h?.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); t(); } });
  });

  /* Slider */
  const slides = $$('.slide');
  if (slides.length > 1) {
    const dots = $$('.sl-dots button');
    let i = 0, timer;
    const go = (n) => {
      slides[i].classList.remove('is-active'); slides[i].setAttribute('aria-hidden', 'true');
      dots[i]?.setAttribute('aria-selected', 'false');
      i = (n + slides.length) % slides.length;
      slides[i].classList.add('is-active'); slides[i].removeAttribute('aria-hidden');
      dots[i]?.setAttribute('aria-selected', 'true');
      slides.forEach((s, n) => $$('a,button', s).forEach(el => el.tabIndex = n === i ? 0 : -1));
    };
    slides.forEach((s, n) => $$('a,button', s).forEach(el => el.tabIndex = n === 0 ? 0 : -1));
    /* Otomatik geçiş her zaman açık (2 sn); kullanıcı etkileşiminden sonra sayaç baştan başlar */
    const play = () => { clearInterval(timer); timer = setInterval(() => go(i + 1), 2000); };
    const step = (d) => { go(i + d); play(); };
    $('.sl-next')?.addEventListener('click', () => step(1));
    $('.sl-prev')?.addEventListener('click', () => step(-1));
    dots.forEach((d, n) => d.addEventListener('click', () => { go(n); play(); }));
    const hero = $('.hero');
    /* Dokunma / fare ile sürükleme (mobil + PC) */
    let x0 = null, y0 = null, dragged = false;
    hero.addEventListener('pointerdown', e => {
      if (e.target.closest('.sl-arrow,.sl-dots')) return;
      x0 = e.clientX; y0 = e.clientY; dragged = false;
    });
    hero.addEventListener('pointermove', e => {
      if (x0 !== null && Math.abs(e.clientX - x0) > 10) { dragged = true; hero.classList.add('is-drag'); }
    });
    const end = e => {
      if (x0 === null) return;
      const dx = e.clientX - x0, dy = e.clientY - y0;
      if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) step(dx < 0 ? 1 : -1);
      x0 = null; hero.classList.remove('is-drag');
    };
    hero.addEventListener('pointerup', end);
    hero.addEventListener('pointercancel', () => { x0 = null; hero.classList.remove('is-drag'); });
    hero.addEventListener('click', e => { if (dragged) { e.preventDefault(); e.stopPropagation(); dragged = false; } }, true);
    hero.addEventListener('dragstart', e => e.preventDefault());
    /* Touchpad yatay kaydırma */
    let wheelLock = 0;
    hero.addEventListener('wheel', e => {
      if (Math.abs(e.deltaX) > Math.abs(e.deltaY) && Math.abs(e.deltaX) > 25 && Date.now() > wheelLock) {
        wheelLock = Date.now() + 600; step(e.deltaX > 0 ? 1 : -1);
      }
    }, { passive: true });
    /* Klavye */
    hero.tabIndex = -1;
    hero.addEventListener('keydown', e => { if (e.key === 'ArrowRight') step(1); if (e.key === 'ArrowLeft') step(-1); });
    document.addEventListener('visibilitychange', () => document.hidden ? clearInterval(timer) : play());
    play();
  }

  /* Ürün sayfası: varyant, görsel, adet */
  const pdpImg = $('#pdp-img');
  $$('.variant').forEach(b => b.addEventListener('click', () => {
    $$('.variant').forEach(x => { x.classList.remove('is-on'); x.setAttribute('aria-checked', 'false'); });
    b.classList.add('is-on'); b.setAttribute('aria-checked', 'true');
    if (b.dataset.img && pdpImg) pdpImg.src = b.dataset.img;
    const buy = $('#pdp-buy');
    if (buy && b.dataset.buy) buy.href = b.dataset.buy;
  }));
  $$('[data-thumb]').forEach(t => t.addEventListener('click', () => { if (pdpImg) pdpImg.src = t.dataset.thumb; }));
  const pdpQty = $('#pdp-qty');
  $$('[data-pdp-step]').forEach(b => b.addEventListener('click', () => {
    pdpQty.value = Math.max(1, (parseInt(pdpQty.value, 10) || 1) + parseInt(b.dataset.pdpStep, 10));
  }));

  /* Harita: tıklayınca yüklenir (hız + gizlilik) */
  $$('[data-map]').forEach(b => b.addEventListener('click', () => {
    const f = document.createElement('iframe');
    f.src = b.dataset.map; f.loading = 'lazy'; f.title = 'Agaz Mühendislik konum haritası';
    f.referrerPolicy = 'no-referrer-when-downgrade';
    b.replaceWith(f);
  }));

  /* ---------- Teklif listesi ---------- */
  let tree = null;
  const loadTree = async () => {
    if (tree) return tree;
    const r = await fetch(cfg.src, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
    tree = await r.json();
    return tree;
  };
  const findProduct = (slug) => {
    for (const g of tree || []) for (const p of g.p) if (p.s === slug) return { g, p };
    return null;
  };
  const read = () => { try { return JSON.parse(localStorage.getItem(KEY)) || []; } catch { return []; } };
  const write = (items) => { localStorage.setItem(KEY, JSON.stringify(items.slice(0, 50))); renderCount(); };
  const renderCount = () => {
    const n = read().length;
    $$('[data-quote-count]').forEach(el => { el.textContent = n; el.hidden = n === 0; });
  };
  const addItem = (item) => {
    const items = read();
    const same = items.find(x => x.product === item.product && x.variant === item.variant && x.unit === item.unit);
    if (same) same.qty = Math.min(1000000, same.qty + item.qty); else items.push(item);
    write(items);
  };

  const sheet = $('#quote-sheet');
  const backdrop = $('.sheet-backdrop');
  const gSel = $('#q-group'), pSel = $('#q-product'), vSel = $('#q-variant');
  const list = $('#q-list'), empty = $('#q-empty'), msg = $('#q-msg');
  let lastFocus = null;

  const opt = (v, t) => { const o = document.createElement('option'); o.value = v; o.textContent = t; return o; };
  const fillGroups = () => {
    if (gSel.options.length > 1) return;
    tree.forEach(g => gSel.append(opt(g.s, `${g.n} (${g.p.length})`)));
  };
  const fillProducts = () => {
    const g = tree.find(x => x.s === gSel.value);
    pSel.replaceChildren(opt('', g ? 'Ürün seçin…' : 'Önce grup seçin'));
    pSel.disabled = !g;
    g?.p.forEach(p => pSel.append(opt(p.s, p.n)));
    fillVariants();
  };
  const fillVariants = () => {
    const f = findProduct(pSel.value);
    const vs = f?.p.v || [];
    vSel.replaceChildren(opt('', vs.length ? 'Ölçü seçin…' : '—'));
    vs.forEach(v => vSel.append(opt(v, v)));
    vSel.disabled = !vs.length;
    if (vs.length === 1) vSel.value = vs[0];
    $('#q-unit').value = $('#q-unit').textContent = f?.p.u || 'adet';
    $('#q-variant-hint').hidden = true; vSel.classList.remove('need');
  };
  vSel?.addEventListener('change', () => { $('#q-variant-hint').hidden = true; vSel.classList.remove('need'); });
  gSel?.addEventListener('change', fillProducts);
  pSel?.addEventListener('change', fillVariants);

  const esc = (s) => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const renderList = () => {
    const items = read();
    list.innerHTML = items.map((it, n) => `
      <li>
        <div><b>${esc(it.name)}</b><small>${esc(it.variant || 'Standart')} · ${esc(it.unit)}</small></div>
        <input type="number" min="1" max="1000000" value="${it.qty}" data-qty="${n}" aria-label="Miktar">
        <button type="button" class="rm" data-rm="${n}" aria-label="Kaldır">×</button>
      </li>`).join('');
    empty.hidden = items.length > 0;
  };
  list?.addEventListener('input', e => {
    const n = e.target.dataset.qty; if (n === undefined) return;
    const items = read(); items[n].qty = Math.max(1, Math.min(1000000, parseInt(e.target.value, 10) || 1)); write(items);
  });
  list?.addEventListener('click', e => {
    const n = e.target.dataset.rm; if (n === undefined) return;
    const items = read(); items.splice(n, 1); write(items); renderList();
  });

  $('#q-add')?.addEventListener('click', () => {
    const f = findProduct(pSel.value);
    if (!f) { setMsg('Lütfen bir ürün seçin.', 'err'); pSel.focus(); return; }
    if (f.p.v.length && !vSel.value) { $('#q-variant-hint').hidden = false; vSel.classList.add('need'); vSel.focus(); return; }
    addItem({ product: f.p.s, name: f.p.n, variant: vSel.value || '', qty: Math.max(1, parseInt($('#q-qty').value, 10) || 1), unit: f.p.u || 'adet' });
    renderList(); setMsg('', '');
    toast("✓ Listeye eklendi");
    const last = list.lastElementChild;
    if (last) { last.classList.add('is-new'); setTimeout(() => last.classList.remove('is-new'), 1600); }
    /* Formun üst kısmını yeni ürün seçimi için boşalt */
    gSel.value = ''; fillProducts();
    $('#q-qty').value = 1;
    gSel.focus({ preventScroll: true });
    $('.q-add')?.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
  });
  $$('.q-qty [data-step]').forEach(b => b.addEventListener('click', () => {
    const q = $('#q-qty'); q.value = Math.max(1, (parseInt(q.value, 10) || 1) + parseInt(b.dataset.step, 10));
  }));

  const setMsg = (t, cls = '') => { msg.textContent = t; msg.className = 'q-msg ' + cls; };

  const openSheet = async (group, product) => {
    lastFocus = document.activeElement;
    sheet.hidden = false; backdrop.hidden = false;
    requestAnimationFrame(() => sheet.classList.add('is-open'));
    document.body.classList.add('sheet-open');
    setMsg('');
    renderList();
    try {
      await loadTree(); fillGroups();
      const f = product ? findProduct(product) : null;
      if (f) group = f.g.s;
      if (group) { gSel.value = group; fillProducts(); }
      if (f) {
        pSel.value = f.p.s; fillVariants();
        $('#q-qty').value = 1;
        $('.q-add')?.classList.add('is-focus'); setTimeout(() => $('.q-add')?.classList.remove('is-focus'), 1400);
        setTimeout(() => (f.p.v.length > 1 ? vSel : $('#q-qty')).focus(), 350);
        return;
      }
    } catch { setMsg('Ürün listesi yüklenemedi. Ürünleri not alanına yazabilirsiniz.', 'err'); }
    $('.sheet-close').focus();
  };
  const closeSheet = () => {
    sheet.classList.remove('is-open');
    document.body.classList.remove('sheet-open');
    setTimeout(() => { sheet.hidden = true; backdrop.hidden = true; }, 300);
    lastFocus?.focus?.();
  };
  document.addEventListener('click', (e) => {
    const o = e.target.closest('[data-open-quote]');
    if (o) { e.preventDefault(); openSheet(o.dataset.quoteGroup); return; }
    if (e.target.closest('[data-close-quote]')) closeSheet();
  });
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && !sheet.hidden) closeSheet(); });
  // Aşağı kaydırarak kapatma (mobil)
  let y0 = null;
  $('.sheet-handle')?.addEventListener('touchstart', e => { y0 = e.touches[0].clientY; }, { passive: true });
  $('.sheet-handle')?.addEventListener('touchend', e => { if (y0 !== null && e.changedTouches[0].clientY - y0 > 60) closeSheet(); y0 = null; }, { passive: true });

  /* Kartlardan: formu o ürünle açar, ölçü ve miktar orada seçilir. Ürün sayfasından: ölçü seçimi zorunlu. */
  document.addEventListener('click', async (e) => {
    const b = e.target.closest('[data-add-quote],[data-pdp-add]');
    if (!b) return;
    e.preventDefault();
    if (b.dataset.addQuote) { openSheet(null, b.dataset.addQuote); return; }
    const slug = b.dataset.pdpAdd;
    try { await loadTree(); } catch {}
    const f = findProduct(slug);
    const vb = $$('.variant');
    const on = $('.variant.is-on');
    if (vb.length > 1 && !on) {
      const box = $('#pdp-variant');
      box.classList.add('need'); box.scrollIntoView({ block: 'center', behavior: 'smooth' });
      toast('Lütfen önce ölçü / model seçin');
      setTimeout(() => box.classList.remove('need'), 1800);
      vb[0].focus({ preventScroll: true });
      return;
    }
    const name = f?.p.n || document.querySelector('h1')?.textContent || slug;
    const variant = on?.dataset.label || (f && f.p.v.length === 1 ? f.p.v[0] : '');
    const qty = Math.max(1, parseInt($('#pdp-qty').value, 10) || 1);
    const unit = f?.p.u || 'adet';
    addItem({ product: slug, name, variant, qty, unit });
    b.classList.add('done');
    toast(`✓ ${qty} ${unit} listeye eklendi`);
  });

  /* Gönderim */
  const formData = () => {
    const f = $('#quote-form');
    const get = n => f.elements[n].value.trim();
    return { name: get('name'), company: get('company'), phone: get('phone'), email: get('email'), city: get('city'), note: get('note'), website: get('website') };
  };
  const validate = (d, items) => {
    if (!items.length && !d.note) return 'Lütfen en az bir ürün ekleyin ya da not alanına yazın.';
    if (!d.name) return 'Lütfen adınızı yazın.';
    if (!/^[0-9 +()\-]{7,40}$/.test(d.phone)) return 'Lütfen geçerli bir telefon numarası yazın.';
    if (d.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(d.email)) return 'E-posta adresi geçersiz.';
    return null;
  };
  const opened = Date.now();

  $$('[data-send]').forEach(btn => btn.addEventListener('click', async () => {
    const d = formData(), items = read();
    const err = validate(d, items);
    if (err) { setMsg(err, 'err'); return; }

    if (btn.dataset.send === 'wa') {
      const lines = ['*Teklif talebi – agaz.com.tr*', ''];
      items.forEach((it, n) => lines.push(`${n + 1}. ${it.name}${it.variant ? ' – ' + it.variant : ''}: ${it.qty} ${it.unit}`));
      lines.push('', `Ad Soyad: ${d.name}`);
      if (d.company) lines.push(`Firma: ${d.company}`);
      lines.push(`Telefon: ${d.phone}`);
      if (d.email) lines.push(`E-posta: ${d.email}`);
      if (d.city) lines.push(`Şehir: ${d.city}`);
      if (d.note) lines.push('', `Not: ${d.note}`);
      window.open(`https://wa.me/${cfg.wa}?text=${encodeURIComponent(lines.join('\n'))}`, '_blank', 'noopener');
      setMsg('WhatsApp açıldı. Mesajı göndermeyi unutmayın.', 'ok');
      return;
    }

    btn.disabled = true; setMsg('Gönderiliyor…');
    try {
      const r = await fetch(cfg.post, {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-XSRF-TOKEN': decodeURIComponent(csrf() || '') },
        body: JSON.stringify({ ...d, items: items.length ? items : [{ product: 'genel', variant: '', qty: 1, unit: 'adet' }], ts: opened }),
      });
      const j = await r.json().catch(() => ({}));
      if (r.ok && j.ok) { setMsg(j.message || 'Talebiniz alındı.', 'ok'); write([]); renderList(); }
      else if (r.status === 422) setMsg(Object.values(j.errors || {})[0]?.[0] || 'Lütfen bilgileri kontrol edin.', 'err');
      else if (r.status === 429) setMsg('Çok sık gönderim yapıldı. Lütfen biraz sonra tekrar deneyin ya da WhatsApp kullanın.', 'err');
      else setMsg(j.message || 'Gönderilemedi. Lütfen WhatsApp ile gönderin.', 'err');
    } catch { setMsg('Bağlantı hatası. Lütfen WhatsApp ile gönderin.', 'err'); }
    btn.disabled = false;
  }));

  renderCount();
  if ($('[data-autoopen]')) openSheet();
})();

// Mobilde arama kutusu logo ile menü arasında: kısa yer tutucu
(() => {
    const q = document.getElementById('q');
    if (!q || !q.dataset.phShort) return;
    const long = q.placeholder, mq = matchMedia('(max-width:820px)');
    const set = () => { q.placeholder = mq.matches ? q.dataset.phShort : long; };
    set(); mq.addEventListener('change', set);
})();

// Ürünler menüsü: fare çaprazına giderken hemen kapanmasın (kısa gecikme)
(() => {
    const li = document.querySelector('.has-mega');
    if (!li || !matchMedia('(hover:hover)').matches) return;
    let t;
    li.addEventListener('mouseenter', () => { clearTimeout(t); li.classList.add('is-open'); });
    li.addEventListener('mouseleave', () => { clearTimeout(t); t = setTimeout(() => li.classList.remove('is-open'), 450); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') li.classList.remove('is-open'); });
})();
