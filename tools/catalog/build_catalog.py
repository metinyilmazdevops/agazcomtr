import json, re, sys
import os
HERE = os.path.dirname(os.path.abspath(__file__))
src = open(os.path.join(HERE, 'catalog.txt'), encoding='utf-8').read().splitlines()
market = json.load(open(os.path.join(HERE, 'market.json'), encoding='utf-8'))
UP = 'https://www.agaz.com.tr/wp-content/uploads/'

def full_img(p):
    if not p: return None
    if p.startswith('http'): return p if p.startswith('https://') else None
    p = re.sub(r'-\d{2,4}x\d{2,4}(?=\.(jpe?g|png)$)', '', p)
    return UP + p

cats, products = {}, {}
top = sub = None
order = 0
for line in src:
    if not line.strip(): continue
    if line.startswith('## '):
        slug, name, img = [x.strip() for x in line[3:].split('|')]
        sub = slug; cats[slug] = dict(slug=slug, name=name, image=full_img(img), parent=top, order=order); order += 1
    elif line.startswith('# '):
        slug, name, img = [x.strip() for x in line[2:].split('|')]
        top = slug; sub = None; cats[slug] = dict(slug=slug, name=name, image=full_img(img), parent=None, order=order); order += 1
    elif line.startswith('- '):
        slug, name, img, brand = [x.strip() for x in line[2:].split('|')]
        products[slug] = dict(slug=slug, name=name, image=full_img(img), brand=brand, category=sub or top, top=top, variants=[], source='agaz.com.tr', order=order); order += 1

def add_cat(slug, name, parent, img=None):
    if slug not in cats:
        cats[slug] = dict(slug=slug, name=name, image=img, parent=parent, order=1000+len(cats))

def new_prod(slug, name, cat, brand, img=None):
    if slug not in products:
        c = cats[cat]; topc = c['parent'] or cat
        products[slug] = dict(slug=slug, name=name, image=img, brand=brand, category=cat, top=topc, variants=[], source='agazmarket', order=5000+len(products))
    return products[slug]

add_cat('siyah-doküm-fittings', 'Siyah Döküm (Temper) Fittings', 'flans-ve-fittingsler')
cats['siyah-dokum-fittings'] = cats.pop('siyah-doküm-fittings'); cats['siyah-dokum-fittings']['slug']='siyah-dokum-fittings'
add_cat('safegas-gaz-alarm-cihazlari', 'Safegas Gaz Alarm Cihazları', 'gaz-alarm-cihazlari')

SIZE = r'(\d+ \d/\d"|\d/\d"|\d+"|DN\d+|\d+ ?CM|G\d+(/\d+)?|\d+ ?[Mm]bar|\d+ ?MM|\d+ ?ml)'
def size_of(t):
    m = re.findall(SIZE, t)
    return ' '.join(x[0] if isinstance(x, tuple) else x for x in m) or t

# (regex on title, action)  action: ('attach', slug) or ('new', slug, name, cat, brand)
R = [
 (r'^Dirsek \(Siyah\)', ('new','siyah-dokum-dirsek','Siyah Döküm Dirsek','siyah-dokum-fittings','Trakya Döküm')),
 (r'^Eşit TE \(Siyah\)', ('new','siyah-dokum-esit-te','Siyah Döküm Eşit TE','siyah-dokum-fittings','Trakya Döküm')),
 (r'^Nipel \(Siyah\)', ('new','siyah-dokum-nipel','Siyah Döküm Nipel','siyah-dokum-fittings','Trakya Döküm')),
 (r'^Manşon', ('new','siyah-dokum-manson','Siyah Döküm Manşon','siyah-dokum-fittings','Trakya Döküm')),
 (r'^Kuyruklu Dirsek', ('new','siyah-dokum-kuyruklu-dirsek','Siyah Döküm Kuyruklu Dirsek','siyah-dokum-fittings','Trakya Döküm')),
 (r'^Konik Rakor', ('new','siyah-dokum-konik-rakor','Siyah Döküm Konik Rakor','siyah-dokum-fittings','Trakya Döküm')),
 (r'^Dış Vidalı Tapa', ('new','siyah-dokum-dis-vidali-tapa','Siyah Döküm Dış Vidalı Tapa','siyah-dokum-fittings','Trakya Döküm')),
 (r'^Redüksiyon \(Siyah\)', ('new','siyah-dokum-reduksiyon','Siyah Döküm Redüksiyon','siyah-dokum-fittings','Trakya Döküm')),
 (r'^Dirsek Redüksiyon', ('new','siyah-dokum-dirsek-reduksiyon','Siyah Döküm Dirsek Redüksiyon','siyah-dokum-fittings','Trakya Döküm')),
 (r'Test Dirseği', ('new','dogalgaz-test-dirsegi','Doğalgaz Test Dirseği (Siyah)','siyah-dokum-fittings','Trakya Döküm')),
 (r'^ESKA Gaz Filtresi', ('new','eska-gaz-filtresi','ESKA Doğalgaz Filtresi (Dişli)','dogalgaz-filtreleri','ESKA')),
 (r'^FRS Gaz Filtresi', ('new','frs-gaz-filtresi','FRS Doğalgaz Filtresi PN6 (Dişli)','dogalgaz-filtreleri','FRS')),
 (r'^ESKA Mekanik Deprem', ('attach','eska-emv-serisi-mekanik-deprem-vanasi')),
 (r'^FRS Mekanik Deprem', ('attach','frs-mekanik-deprem-vanasi')),
 (r'^ESKA Selenoid', ('new','eska-selenoid-vana','ESKA Doğalgaz Selenoid Vana (Dişli)','eska-selenoid-vanalar','ESKA')),
 (r'^FRS Selenoid', ('new','frs-selenoid-vana','FRS Doğalgaz Selenoid Vana (Dişli)','selenoid-vanalar','FRS')),
 (r'^FANGAZ Tahliye', ('new','fangaz-tahliye-vanasi','Fangaz Tahliye Vanası (Relief Valf)','tahliye-vanalari','Fangaz')),
 (r'^GAZKON', ('new','gazkon-shut-off-regulator','Gazkon GTR-MX Emniyet Kapatmalı Regülatör','servis-regulatorleri','Gazkon')),
 (r'^ESKA Shut', ('new','eska-shut-off-regulator','ESKA Emniyet Kapatmalı (Shut-off) Regülatör','servis-regulatorleri','ESKA')),
 (r'^FRS Shut', ('new','frs-shut-off-regulator','FRS Emniyet Kapatmalı (Shut-off) Regülatör','servis-regulatorleri','FRS')),
 (r'^KALDE', ('new','kalde-kose-radyator-vanasi','Kalde Köşe Radyatör Vanası 1/2"','radyator-ve-denge-kabi','Kalde')),
 (r'Körüklü Sayaç', ('attach','koruklu-sayaclar')),
 (r'^Ocak Fleksi', ('attach','ocak-flex-yeni-tip')),
 (r'^Kombi Fleksi', ('attach','kombi-flex')),
 (r'^Kutu Bağlantı Fleksi', ('attach','kutu-flex-grubu')),
 (r'^Kompansatör \(Dilatasyon\)', ('new','dilatasyon-kompansator-fleksi','Kompansatör (Dilatasyon) Fleksi K+K TS 13890','fleks-ve-kompansatorler','Çeşitli')),
 (r'^Brülör Bağlantı Fleksi', ('new','brulor-baglanti-fleksi','Brülör Bağlantı Fleksi N+N TS 13890','fleks-ve-kompansatorler','Çeşitli')),
 (r'Sayaç Fleksi', ('new','sayac-fleksi','Sayaç Fleksi TS 13890','fleks-ve-kompansatorler','Çeşitli')),
 (r'^PE EF MANŞON', ('attach','ef-manson')),
 (r'^PE EF DİRSEK 90', ('attach','ef-dirsek-90')),
 (r'^PE EF EŞİT TE', ('attach','ef-esit-te')),
 (r'^PE EF İNEGAL TE', ('attach','ef-inegal-te')),
 (r'^PE EF REDÜKSİYON', ('attach','ef-reduksiyon')),
 (r'^PE EF KÖR TAPA', ('attach','ef-kor-tapa')),
 (r'^PE KÜRESEL VANA', ('attach','pe-kuresel-vana')),
 (r'^PE VANA ANAHTARI', ('attach','pe-vana-anahtari-ve-muhafazasi')),
 (r'^PPRC Boru Makası', ('new','pprc-boru-makasi','PPRC Boru Makası 42 mm','pe-boru-ekipmanlari','Çeşitli')),
 (r'^S700', ('attach','s700-servis-kutusu')),
 (r'^S300', ('attach','s300-servis-kutusu')),
 (r'GaSis-M', ('attach','sismik-gasis-gaz-alarm-cihazi')),
 (r'SisCuT', ('attach','siscut-elektronik-deprem-sensoru')),
 (r'SisLift İki', ('attach','sislift-2-cikisli-elektronik-deprem-sensoru')),
 (r'SisLift Dört', ('attach','sislift-4-cikisli-elektronik-deprem-sensoru')),
 (r'NOFIRE', ('attach','nofire-elektromekanik-deprem-sensoru')),
 (r'GaSis-Ex', ('attach','sismik-exproof-gaz-alarm-cihazi')),
 (r'NYS', ('attach','itek-nys-gaz-alarm-cihazi')),
 (r'HSS2000', ('attach','itek-exproof-gaz-alarm-cihazi')),
 (r'Tammy', ('attach','tammy-2-elektromekanik-deprem-sensoru')),
 (r'FXD-CO1', ('attach','itek-fxd-co-karbonmonoksit-alarm-cihazi')),
 (r'^Safegas Exproof', ('new','safegas-exproof-gaz-alarm-cihazi','Safegas Exproof Gaz Alarm Cihazı','safegas-gaz-alarm-cihazlari','Safegas')),
 (r'^Safegas Gaz', ('new','safegas-gaz-alarm-cihazi','Safegas Gaz Alarm Cihazı','safegas-gaz-alarm-cihazlari','Safegas')),
 (r'^CAL15 Doğalgaz', ('attach','cal15-cal25')),
 (r'^CAL25 Doğalgaz', ('attach','cal15-cal25')),
 (r'^CAL15/32', ('attach','cal15-32')),
 (r'Redüksiyon$', ('new','cal-reduksiyon','CAL15x32 / CAL25x32 Redüksiyon','dogalgaz-servis-kutusu-baglanti-elemanlari','Çeşitli')),
 (r'^CAL15 Kör', ('attach','cal15-kor-tapa')),
 (r'^CAL25 Kör', ('attach','cal25-kor-tapa')),
 (r'^Doğalgaz Küresel Vana', ('new','dogalgaz-kuresel-vana-disli','Doğalgaz Küresel Vana (Dişli)','dogalgaz-kuresel-vana','Çeşitli')),
 (r'^İzolasyon Mafsalı', ('attach','izolasyon-mafsali-pn10-yerli')),
 (r'EMS FORCE', ('new','ems-force-5543-sizdirmazlik','EMS Force 5543 Boru Sızdırmazlık Elemanı 250 ml','tesisat-diger','EMS')),
]
unmatched = []
for m in market:
    t = m['title'].replace('&quot;','"').replace('&#039;',"'")
    for rx, act in R:
        if re.search(rx, t):
            if act[0] == 'attach': p = products[act[1]]
            else: p = new_prod(act[1], act[2], act[3], act[4])
            label = size_of(t)
            if act[1] in ('cal15-cal25',): label = t.split(' ')[0]
            if 'Safegas' in t or 'EMS' in t or 'PPRC' in t or 'KALDE' in t or 'GaSis' in t or 'SisCuT' in t or 'NYS' in t or 'HSS' in t or 'Tammy' in t or 'FXD' in t or 'NOFIRE' in t or 'SisLift' in t or 'S700' in t or 'S300' in t or 'VANA ANAHTARI' in t:
                label = t
            if 'KALDE' in t: label = 'Hafif Tip' if 'HAFİF TİP' in t else 'PE-X Hafif'
            p['variants'].append(dict(label=label.strip(), title=t, buy=m['url'], image=m['img']))
            if m['img'] and (p['source']=='agazmarket' or not p['image']): p['image'] = m['img']
            p.setdefault('market_images', []).append(m['img'])
            break
    else:
        unmatched.append(t)

def skey(l):
    m=re.match(r'(\d+) (\d)/(\d)"',l)
    if m: return (0,int(m[1])+int(m[2])/int(m[3]),l)
    m=re.match(r'(\d)/(\d)"',l)
    if m: return (0,int(m[1])/int(m[2]),l)
    m=re.search(r'(\d+)',l)
    return (0,float(m[1]),l) if m else (1,0,l)
for p in products.values():
    p['variants'].sort(key=lambda v: skey(v['label']))
    p['buy'] = p['variants'][0]['buy'] if p['variants'] else None

# Resmî marka sitelerinden derlenen ürünler (resmi_urunler.json): ekle / güncelle / kaldır
resmi = json.load(open(os.path.join(HERE, 'resmi_urunler.json'), encoding='utf-8'))
for c in resmi.get('categories', []):
    add_cat(c['slug'], c['name'], c['parent'], c.get('image'))
for slug, url in resmi.get('category_images', {}).items():
    cats[slug]['image'] = url
redirects = {}
for slug, target in resmi.get('remove', {}).items():
    if products.pop(slug, None) is not None:
        redirects[slug] = target
for r in resmi['products']:
    p = products.get(r['slug']) or new_prod(r['slug'], r['name'], r['category'], r['brand'])
    p.update(name=r['name'], brand=r['brand'], category=r['category'], top=cats[r['category']]['parent'] or r['category'],
             summary=r['summary'], features=r['features'], specs=r['specs'], source_url=r['source_url'])
    if r['variants'] and not p['variants']:
        p['variants'] = [dict(label=v, title=r['name']+' '+v, buy=None, image=None) for v in r['variants']]
    p['buy'] = p['variants'][0]['buy'] if p['variants'] else None
    if r.get('image'):
        p['image'] = r['image']
        p.pop('image_low', None)

import unicodedata as _u
sys.path.insert(0, HERE)
from imgcheck import BAD, LOW
_n=lambda x:_u.normalize('NFC',x or '').rsplit('/',1)[-1]
BADS={_u.normalize('NFC',b) for b in BAD}; LOWS={_u.normalize('NFC',b) for b in LOW}
lowcount=0
for p in products.values():
    if p['image'] and _n(p['image']) in BADS: p['image']=None
    mi=[x for x in (p.get('market_images') or []) if x]
    if mi and (not p['image'] or _n(p['image']) in LOWS):
        p['image']=mi[0]
    if p['image'] and _n(p['image']) in LOWS: p['image_low']=True; lowcount+=1
for c in cats.values():
    if c['image'] and _n(c['image']) in BADS: c['image']=None
print('still low-res', lowcount)
json.dump(dict(categories=cats, products=products, redirects=redirects), open(sys.argv[1], 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print('cats', len(cats), 'products', len(products), 'with buy', sum(1 for p in products.values() if p['buy']), 'unmatched', unmatched)
print('no image', [p['slug'] for p in products.values() if not p['image']])
