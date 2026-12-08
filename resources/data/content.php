<?php

/*
 | Kategori tanıtım metinleri, kullanım alanları ve SSS.
 | Metinler genel mühendislik bilgisidir; ürün bazlı teknik değerler
 | yalnızca üreticinin resmî dokümanlarından eklenir.
 */

return [

    'company' => [
        'name' => 'Agaz Mühendislik',
        'legal' => 'Agaz Mühendislik Enerji',
        'tagline' => 'Doğalgaz, LPG ve yangın ekipmanlarında İstanbul merkezli tedarik ve teknik destek',
        'street' => 'Esentepe Mah. 2425 Sok. No:2A/1',
        'district' => 'Sultangazi',
        'city' => 'İstanbul',
        'country' => 'TR',
        'phones' => ['0212 222 38 10', '0212 222 31 16', '0555 822 85 85'],
        'email' => 'info@agaz.com.tr',
        'maps_query' => 'Agaz Mühendislik, Esentepe Mah. 2425 Sok. No:2A/1, Sultangazi, İstanbul',
        'market' => 'https://www.agazmarket.com/',
        'social' => [
            'Facebook' => 'https://www.facebook.com/agazmuhendisliik/',
            'Instagram' => 'https://www.instagram.com/agazmuhendislikenerji/',
            'LinkedIn' => 'https://www.linkedin.com/company/agaz-muhendislik/',
            'X' => 'https://twitter.com/AgazMuhendislik/',
        ],
    ],

    // Resmî üretici siteleri (yalnızca doğrulanmış olanlar)
    'brands' => [
        'Vaillant' => 'https://www.vaillant.com.tr/',
        'DemirDöküm' => 'https://www.demirdokum.com.tr/',
        'E.C.A' => 'https://www.eca.com.tr/',
        'Protherm' => 'https://www.protherm.com.tr/',
        'Kalde' => 'https://kalde.com/',
        'Seitron' => 'https://www.seitron.com/',
        'Dungs' => 'https://www.dungs.com/',
        'Itron' => 'https://na.itron.com/',
        'Elster (Honeywell)' => 'https://process.honeywell.com/',
        'Honeywell' => 'https://www.honeywell.com/',
        'Pietro Fiorentini' => 'https://www.fiorentini.com/',
        'Madas' => 'https://www.madas.it/',
        'LESER' => 'https://www.leser.com/',
        'ESKA' => null,
        'FRS' => null,
        'GECA' => null,
        'Sismik' => null,
        'İtek' => null,
        'Gastech' => null,
        'Novacomet' => null,
    ],

    'categories' => [
        'basinc-dusurme-istasyonlari' => [
            'intro' => 'Basınç düşürme ve ölçüm istasyonları (RMS), şebeke hattından gelen yüksek basınçlı doğalgazı tesisin ihtiyaç duyduğu sabit ve güvenli basınca indirir. Filtre, regülatör, emniyet kapatma (shut-off) ve tahliye vanası, sayaç ve korrektörden oluşan istasyonlar; dağıtım şirketi şartnamelerine ve TS EN 12186 / TS EN 12279 standartlarına uygun olarak projelendirilir.',
            'uses' => ['Sanayi tesisleri ve fabrikalar', 'Hastane, AVM ve büyük konut siteleri', 'Isı merkezleri ve kazan daireleri', 'CNG ve endüstriyel brülör hatları'],
            'faq' => [
                ['A, B ve C tipi RMS arasındaki fark nedir?', 'Tipler giriş basıncına, debiye ve hat sayısına göre ayrılır. A tipi daha yüksek giriş basınçlı, çift hatlı ve tam donanımlı istasyonları; B ve C tipleri daha düşük kapasiteli uygulamaları kapsar. Seçim, dağıtım şirketinin onayladığı projeye göre yapılır.'],
                ['İstasyon teklifi için hangi bilgiler gerekir?', 'Giriş ve çıkış basıncı, saatlik maksimum ve minimum debi (Sm³/h), hat sayısı, sayaç tipi ve kurulum yeri. Bu bilgileri teklif formuna yazmanız yeterli.'],
            ],
        ],
        'gaz-regulatorleri' => [
            'intro' => 'Gaz basınç regülatörleri, giriş basıncındaki dalgalanmalardan bağımsız olarak çıkış basıncını sabit tutar. Servis kutusu regülatörlerinden emniyet kapatmalı (shut-off) yüksek basınç regülatörlerine kadar konut, ticari ve endüstriyel uygulamalar için seçenekler sunuyoruz.',
            'uses' => ['Servis kutusu ve bina girişleri', 'Kazan daireleri ve brülör hatları', 'Sanayi tipi basınç düşürme hatları', 'Endüstriyel fırın ve proses ekipmanları'],
            'faq' => [
                ['Emniyet kapatmalı (shut-off) regülatör ne işe yarar?', 'Çıkış basıncı ayarlanan sınırın üzerine (bazı modellerde altına) çıktığında gaz akışını otomatik olarak keser ve tesisatı aşırı basınçtan korur. Elle yeniden kurulana kadar kapalı kalır.'],
                ['Regülatör seçiminde neye bakılır?', 'Giriş basıncı aralığı, istenen çıkış basıncı, maksimum debi, bağlantı çapı (dişli veya flanşlı) ve emniyet fonksiyonları.'],
            ],
        ],
        'lpg-ve-propan-tup-sistemleri' => [
            'intro' => 'LPG ve propan tüp sistemleri için orta ve yüksek basınç regülatörleri, çoklu tüp manifoldları, domuz kuyruğu bağlantı hortumları ve bağlantı parçaları. Ürünler, tüplü ve tanklı LPG tesisatlarında güvenli ve kesintisiz besleme için seçilir.',
            'uses' => ['Restoran ve endüstriyel mutfaklar', 'Doğalgaz olmayan bölgelerdeki ısıtma sistemleri', 'Şantiye ve geçici tesisler', 'Seracılık ve tarımsal ısıtma'],
            'faq' => [
                ['Çoklu tüp sistemi ne zaman gerekir?', 'Tek tüpün buharlaşma kapasitesi tüketimi karşılamadığında birden fazla tüp bir manifold ile paralel bağlanır. Otomatik devreli sistemlerde biten tüpten dolu tüpe geçiş kesintisiz olur.'],
            ],
        ],
        'selenoid-vanalar' => [
            'intro' => 'Gaz selenoid vanaları, gaz alarm cihazı ya da deprem sensöründen gelen sinyalle gaz akışını otomatik olarak keser. Normalde açık ve normalde kapalı, elle kurmalı ve brülör tipi otomatik seçenekleri; dişli ve flanşlı bağlantılarla sunuyoruz.',
            'uses' => ['Gaz alarm cihazı ile kazan dairesi güvenliği', 'Deprem sensörü ile bina girişi gaz kesme', 'Brülör gaz hatları', 'Endüstriyel mutfak ve proses hatları'],
            'faq' => [
                ['Normalde açık (NA) ve normalde kapalı (NK) selenoid vana arasındaki fark nedir?', 'NA vana enerjisizken açıktır ve alarm sinyaliyle kapanır; elektrik kesintisinde gaz akışı devam eder. NK vana enerjisizken kapalıdır; elektrik kesildiğinde gazı keser. Seçim, uygulamanın güvenlik senaryosuna göre yapılır.'],
                ['Elle kurmalı (manuel resetli) vana ne demek?', 'Vana kapandıktan sonra kendiliğinden açılmaz. Arıza giderildikten sonra yetkili kişinin elle kurmasıyla tekrar açılır.'],
            ],
        ],
        'dogalgaz-filtreleri' => [
            'intro' => 'Doğalgaz filtreleri; regülatör, sayaç ve selenoid vana gibi hassas ekipmanları hattaki toz, pas ve kaynak artıklarından korur. Dişli ve flanşlı gövdeler, değiştirilebilir kartuşlar ve konik filtre seçenekleri mevcuttur.',
            'uses' => ['Regülatör ve sayaç öncesi koruma', 'Brülör gaz hatları', 'Basınç düşürme istasyonları'],
            'faq' => [
                ['Filtre kartuşu ne sıklıkla değiştirilmelidir?', 'Filtre giriş ve çıkışı arasındaki fark basıncı üreticinin belirttiği sınıra ulaştığında değiştirilmelidir. Fark basınç manometresi bu takibi kolaylaştırır.'],
            ],
        ],
        'tahliye-vanalari' => [
            'intro' => 'Emniyet tahliye vanaları (relief valf), hattaki basınç ayar değerini aştığında fazla gazı güvenli şekilde atmosfere tahliye ederek regülatör ve tesisatı korur. Yaylı tip, LESER ve 3 yollu manifold seçenekleri bulunur.',
            'uses' => ['Regülatör çıkışı aşırı basınç koruması', 'RMS istasyonları', 'LPG tank ve hatları'],
            'faq' => [
                ['Tahliye vanası ile shut-off arasındaki fark nedir?', 'Tahliye vanası küçük basınç artışlarında gazı dışarı atarak hattı çalışır tutar. Shut-off ise sınır aşıldığında akışı tamamen keser. İkisi birlikte kullanılır.'],
            ],
        ],
        'dungs-urunleri' => [
            'intro' => 'Dungs multiblok gaz valfleri ve basınç prosestatları, brülör gaz hatlarında filtre, regülatör ve emniyet valflerini tek gövdede birleştirerek kompakt ve güvenli bir çözüm sunar.',
            'uses' => ['Endüstriyel ve ticari brülörler', 'Kazan ve fırın gaz hatları', 'Basınç izleme ve emniyet zincirleri'],
            'faq' => [
                ['Multiblok nedir?', 'Gaz filtresi, basınç regülatörü ve iki adet emniyet selenoid valfini tek gövdede birleştiren brülör gaz armatürüdür.'],
            ],
        ],
        'dogalgaz-sayaclari' => [
            'intro' => 'Körüklü sayaçlardan rotarymetre, türbinmetre ve quantometrelere kadar konut, ticari ve endüstriyel doğalgaz ölçüm çözümleri; akış düzenleyiciler ve pulse soketleriyle birlikte sunulur.',
            'uses' => ['Konut ve küçük ticari tüketim (G4–G25)', 'Sanayi ve RMS istasyonları', 'Uzaktan okuma ve korrektör entegrasyonu'],
            'faq' => [
                ['G4, G6, G10 gibi kodlar ne anlama gelir?', 'Sayacın nominal debi sınıfıdır. Örneğin G4 sayacın maksimum debisi 6 m³/h, G6 için 10 m³/h’dir. Seçim, tesisattaki cihazların toplam tüketimine göre yapılır.'],
            ],
        ],
        'korrektorler' => [
            'intro' => 'Elektronik hacim düzelticiler (korrektörler), sayaçtan okunan gaz hacmini ölçülen basınç ve sıcaklığa göre standart koşullara (Sm³) çevirir. Elster EK220, Itron Corus ve Elcor modelleri faturalandırmaya esas doğru ölçüm sağlar.',
            'uses' => ['Sanayi abonelikleri ve RMS istasyonları', 'Türbinmetre ve rotarymetre ile ölçüm', 'Uzaktan okuma (GSM/modem) sistemleri'],
            'faq' => [
                ['Korrektör neden gereklidir?', 'Gazın hacmi basınç ve sıcaklıkla değişir. Korrektör bu değişimi hesaplayarak faturalandırmanın standart koşullardaki gerçek tüketime göre yapılmasını sağlar.'],
            ],
        ],
        'servis-kutusu-ve-ekipmanlari' => [
            'intro' => 'Bina girişlerinde kullanılan S300, S700, S2300 ve CES200 doğalgaz servis kutuları; CAL serisi servis kutusu vanaları, dirsekler, rakorlar ve kör tapalarla eksiksiz olarak tedarik edilir.',
            'uses' => ['Konut ve ticari bina gaz girişleri', 'Dağıtım şirketi şartnameli servis hatları'],
            'faq' => [
                ['Servis kutusu seçimi neye göre yapılır?', 'Bina tipine, sayaç ve regülatör ölçüsüne ve dağıtım şirketinin onaylı ürün listesine göre seçilir.'],
            ],
        ],
        'deprem-algilama-cihazlari' => [
            'intro' => 'Deprem algılama cihazları ve mekanik deprem vanaları, belirli şiddetteki sarsıntıda gaz akışını otomatik olarak keserek deprem sonrası yangın riskini azaltır. Elektronik ve elektromekanik sensörler selenoid vana ile, mekanik vanalar ise elektriğe ihtiyaç duymadan çalışır.',
            'uses' => ['Konut ve ticari binalar', 'Asansör sistemleri (SisLiFT)', 'Okul, hastane ve kamu binaları', 'Sanayi tesisleri'],
            'faq' => [
                ['Mekanik deprem vanası ile elektronik deprem sensörü arasındaki fark nedir?', 'Mekanik vana sarsıntıyı içindeki bilye mekanizmasıyla algılar ve elektriksiz çalışır. Elektronik sensör sarsıntıyı ölçer ve bağlı selenoid vanayı ya da asansör, kazan gibi ekipmanları sinyalle kontrol eder.'],
            ],
        ],
        'gaz-alarm-cihazlari' => [
            'intro' => 'Ev tipi doğalgaz, LPG ve karbonmonoksit (CO) alarm cihazlarından ATEX sertifikalı exproof dedektörlere ve çok zonlu endüstriyel gaz kaçak sistemlerine kadar Seitron, Sismik, İtek, Safegas ve Honeywell ürünleri.',
            'uses' => ['Mutfak, kombi ve kazan daireleri', 'Otopark ve endüstriyel alanlar', 'Patlayıcı ortamlar (ATEX bölgeleri)', 'Restoran ve ticari mutfaklar'],
            'faq' => [
                ['Doğalgaz alarm cihazı nereye takılmalı?', 'Doğalgaz havadan hafif olduğu için cihaz tavana yakın (tavandan yaklaşık 30 cm aşağı) monte edilir. LPG havadan ağır olduğundan LPG dedektörü zemine yakın takılır.'],
                ['Karbonmonoksit alarmı neden ayrıca gerekir?', 'CO renksiz ve kokusuzdur; yanma verimi bozulmuş kombi, şofben veya sobalardan sızabilir. Gaz kaçak dedektörü CO algılamaz; bu nedenle ayrı bir CO dedektörü önerilir.'],
            ],
        ],
        'pe-fittings-ve-ek-parcalari' => [
            'intro' => 'Polietilen doğalgaz ve su hatları için SDR11/PN16 elektrofüzyon (EF) ek parçaları ve spigot fittingsler: manşon, dirsek, TE, redüksiyon, semer, servis TE, PE küresel vana ve geçiş adaptörleri.',
            'uses' => ['Doğalgaz dağıtım şebekeleri', 'İçme ve kullanma suyu hatları', 'Servis hattı bağlantıları ve tamirleri'],
            'faq' => [
                ['SDR11 ve PN16 ne anlama gelir?', 'SDR, boru dış çapının et kalınlığına oranıdır; SDR11 daha kalın cidarlı ve yüksek basınca dayanıklı borudur. PN16, 20 °C’de su için 16 bar nominal basınç sınıfını ifade eder.'],
            ],
        ],
        'pe80-dogalgaz-borulari' => [
            'intro' => 'PE80 SDR11 doğalgaz boruları, PE100 su boruları ve PP-R temiz su boruları; şebeke ve tesisat uygulamaları için standartlara uygun olarak tedarik edilir.',
            'uses' => ['Doğalgaz dağıtım ve servis hatları', 'Su şebekeleri', 'Bina içi temiz su tesisatı'],
            'faq' => [
                ['PE80 ile PE100 arasındaki fark nedir?', 'Rakam, malzemenin minimum gerekli dayanımını (MRS) gösterir. PE100 aynı et kalınlığında daha yüksek basınca dayanır.'],
            ],
        ],
        'dogalgaz-altyapi-malzemeleri' => [
            'intro' => 'Doğalgaz altyapı projeleri için sarf ve montaj malzemeleri ile PE boru ekipmanları: Link-Seal sızdırmazlık contaları, sıcak ve soğuk sargı bantları, ikaz bandı, boğma mengeneleri, pozisyonerler, elektrofüzyon kaynak makinaları ve daha fazlası.',
            'uses' => ['Şebeke ve servis hattı inşaatı', 'Çelik boru korozyon koruması', 'PE boru kaynak ve montajı'],
            'faq' => [
                ['Sıcak ve soğuk sargı bandı arasındaki fark nedir?', 'Sıcak sargı bandı ısıtılarak uygulanır ve boruya kaynaşarak yüksek koruma sağlar. Soğuk sargı bandı primer astar üzerine ısıtmadan sarılır.'],
            ],
        ],
        'tesisat-malzemeleri' => [
            'intro' => 'Doğalgaz tesisatında ölçüm, test ve izolasyon için manometre ve termometreler, test nipelleri, izolasyon mafsalları, izole flanş kitleri ve 3 yollu vanalar.',
            'uses' => ['Tesisat sızdırmazlık testleri', 'Basınç ve sıcaklık izleme', 'Katodik korumalı hatlarda elektriksel izolasyon'],
            'faq' => [
                ['İzolasyon mafsalı neden kullanılır?', 'Katodik korumalı yeraltı çelik hattını bina içi tesisattan elektriksel olarak ayırır ve kaçak akımların korozyona yol açmasını önler.'],
            ],
        ],
        'flans-ve-fittingsler' => [
            'intro' => 'Çelik doğalgaz tesisatı için ANSI 150 ve PN16 flanşlar, SCH40 kaynaklı fittingsler, Class 3000 dövme olet ve nipeller ile siyah döküm (temper) dişli fittingsler.',
            'uses' => ['Kazan dairesi ve endüstriyel çelik tesisat', 'Bina içi dişli doğalgaz tesisatı', 'RMS ve proses hatları'],
            'faq' => [
                ['ANSI 150 ve PN16 flanş birbirinin yerine kullanılabilir mi?', 'Hayır. Cıvata dairesi çapı ve delik sayıları farklı olabilir. Bağlanacak ekipmanın flanş standardına uygun flanş seçilmelidir.'],
            ],
        ],
        'fleks-ve-kompansatorler' => [
            'intro' => 'TS 13890’a uygun kombi, ocak, sayaç ve kutu bağlantı fleksleri ile titreşim ve genleşmeyi karşılayan kaynaklı, flanşlı ve dilatasyon tipi kompansatörler.',
            'uses' => ['Kombi, ocak ve sayaç bağlantıları', 'Brülör bağlantıları', 'Bina dilatasyon geçişleri'],
            'faq' => [
                ['Ocak fleksi kaç cm olmalı?', 'Fleks, gerilmeden ve bükülmeden bağlanabilecek en kısa boyda seçilmelidir. Gereğinden uzun fleks ezilme ve kırılma riskini artırır.'],
            ],
        ],
        'dogalgaz-kuresel-vana' => [
            'intro' => 'Doğalgaz hatlarında hızlı ve güvenli kapatma için dişli ve flanşlı, tam geçişli PN16–PN40 küresel vanalar.',
            'uses' => ['Sayaç ve cihaz önü kapatma', 'Kolon ve kazan dairesi hatları', 'Endüstriyel gaz hatları'],
            'faq' => [
                ['Tam geçişli küresel vananın avantajı nedir?', 'Vana iç çapı boru iç çapına eşittir; basınç kaybı en aza iner ve pig geçişine uygundur.'],
            ],
        ],
        'yangin-grubu' => [
            'intro' => 'Yangın pompaları, yangın dolapları, yangın tüpleri ve sprinkler başlıklarıyla binalar ve tesisler için yangın söndürme ekipmanları. Ürünler, Binaların Yangından Korunması Hakkında Yönetmelik ve ilgili TS EN standartlarına göre seçilir.',
            'uses' => ['Konut, otel ve AVM projeleri', 'Fabrika ve depolar', 'Otopark ve kamu binaları'],
            'faq' => [
                ['Yangın tüpü ne sıklıkla kontrol edilmelidir?', 'Yangın söndürme cihazları yılda en az bir kez yetkili servis tarafından bakım ve kontrolden geçirilmelidir.'],
            ],
        ],
        'isitma-sistemleri' => [
            'intro' => 'Vaillant, DemirDöküm ve E.C.A yoğuşmalı ve hermetik kombiler; panel radyatörler, denge kapları ve radyatör vanaları ile konut ve ticari ısıtma çözümleri.',
            'uses' => ['Daire ve müstakil konutlar', 'Ofis ve ticari alanlar', 'Kaskad kazan sistemleri (denge kabı ile)'],
            'faq' => [
                ['Yoğuşmalı kombi ile hermetik kombi arasındaki fark nedir?', 'Yoğuşmalı kombi baca gazındaki su buharının gizli ısısını geri kazanır ve daha yüksek verimle çalışır. Hermetik kombi yanma havasını dışarıdan alır ancak bu ısıyı geri kazanmaz.'],
            ],
        ],
    ],

    // Ana sayfa slider'ı
    // Üst menüde ürün gruplarının başlıklar altında toplanması
    'menu_groups' => [
        'Gaz kontrol ve basınç' => ['basinc-dusurme-istasyonlari', 'gaz-regulatorleri', 'dungs-urunleri', 'selenoid-vanalar', 'dogalgaz-filtreleri', 'tahliye-vanalari', 'dogalgaz-sayaclari', 'korrektorler'],
        'Altyapı ve PE sistemleri' => ['pe80-dogalgaz-borulari', 'pe-fittings-ve-ek-parcalari', 'dogalgaz-altyapi-malzemeleri', 'servis-kutusu-ve-ekipmanlari'],
        'Tesisat ve vanalar' => ['dogalgaz-kuresel-vana', 'flans-ve-fittingsler', 'fleks-ve-kompansatorler', 'tesisat-malzemeleri', 'lpg-ve-propan-tup-sistemleri'],
        'Güvenlik ve ısıtma' => ['gaz-alarm-cihazlari', 'deprem-algilama-cihazlari', 'yangin-grubu', 'isitma-sistemleri'],
    ],

    // Marka logoları için resmî site adayları (php artisan agaz:logos). Başlıkta marka adı geçmeyen site kullanılmaz.
    'brand_sites' => [
        'Vaillant' => ['https://www.vaillant.com.tr/'],
        'DemirDöküm' => ['https://www.demirdokum.com.tr/'],
        'E.C.A' => ['https://www.eca.com.tr/', 'https://eca.com.tr/'],
        'Protherm' => ['https://www.protherm.com.tr/'],
        'Seitron' => ['https://www.seitron.com/', 'https://www.seitron.it/'],
        'Dungs' => ['https://www.dungs.com/', 'https://www.dungs.com/en/'],
        'Itron' => ['https://na.itron.com/', 'https://www.itron.com/'],
        'Elster (Honeywell)' => ['https://www.elster.com/', 'https://www.honeywell.com/'],
        'Honeywell' => ['https://www.honeywell.com/'],
        'Pietro Fiorentini' => ['https://www.fiorentini.com/'],
        'Madas' => ['https://www.madas.it/'],
        'LESER' => ['https://www.leser.com/'],
        'Kalde' => ['https://www.kalde.com/', 'https://www.kalde.com.tr/'],
        'Link-Seal' => ['https://www.linkseal.com/', 'https://linkseal.com/'],
        'Viking' => ['https://www.vikingcorp.com/', 'https://www.vikinggroupinc.com/'],
        'Kalekalıp' => ['https://www.kalekalip.com.tr/', 'https://www.kalekalip.com/'],
        'Trakya Döküm' => ['https://www.trakyadokum.com.tr/', 'https://www.trakyadokum.com/'],
        'Pakkens' => ['https://www.pakkens.com/', 'https://www.pakkens.com.tr/'],
        'Technor' => ['https://www.technor.com.tr/', 'https://www.technor.com/'],
        'Elgas' => ['https://www.elgas.com.tr/', 'https://www.elgas.eu/'],
        'Ekpaş' => ['https://www.ekpas.com.tr/', 'https://www.ekpas.com/'],
        'EMS' => ['https://www.emsselenoid.com/', 'https://www.ems.com.tr/', 'https://www.emsvana.com/'],
        'ESKA' => ['https://www.eskavalve.com/', 'https://www.eska.com.tr/', 'https://www.eskavana.com/'],
        'FRS' => ['https://www.frs.com.tr/', 'https://www.frsvalf.com/', 'https://www.frsvana.com/'],
        'Fangaz' => ['https://www.fangaz.com.tr/', 'https://www.fangaz.com/'],
        'Gazkon' => ['https://www.gazkon.com.tr/', 'https://www.gazkon.com/'],
        'Safegas' => ['https://www.safegas.com.tr/', 'https://www.safegas.com/'],
        'Sismik' => ['https://www.sismik.com.tr/', 'https://www.sismik.com/'],
        'İtek' => ['https://www.itek.com.tr/', 'https://www.itekgaz.com/'],
        'GECA' => ['https://www.geca.com.tr/', 'https://www.geca.com/'],
        'Gastech' => ['https://www.gastech.com.tr/'],
        'Novacomet' => ['https://www.novacomet.com/', 'https://www.novacomet.it/'],
    ],

    // Logo düzeltmeleri: 'wordmark' = yazı logosu, 'light' = koyu zemin, ya da resmî sitedeki logo dosyasının tam adresi
    'brand_logo_fix' => [
        'Link-Seal' => 'wordmark',
        'Elgas' => 'wordmark',
        'Dungs' => 'wordmark',
        'Gazkon' => 'light',
        'GECA' => 'light',
        'İtek' => 'wordmark',
        'Pietro Fiorentini' => 'https://www.fiorentini.com/wp-content/uploads/2020/11/logo.svg',
    ],

    'slides' => [
        ['cat' => 'dogalgaz-altyapi-malzemeleri', 'kicker' => 'Altyapı Ekipmanları', 'title' => 'Doğalgaz altyapısında sahaya hazır ekipman', 'text' => 'Boru boğma, pozisyoner, sızdırmazlık ve izolasyon tek tedarikçiden.', 'products' => ['hidrolik-pe-boru-bogma-mengenesi', 'pe-boru-pozisyoneri-90-110-125-180', 'link-seal-moduler-sizdirmazlik-contasi-2', 'keson-izolator', 'pe-boru-bogma-mengenesi-20-40-63', 'boru-hatti-temizlik-dolum-ve-kurutma-pigleri', 'pe-elektrofuzyon-kaynak-makinasi', 'pe-boru-kesme-makaslari'], 'tone' => 'navy'],
        ['cat' => 'dungs-urunleri', 'kicker' => 'DUNGS', 'title' => 'DUNGS ve gaz kontrol ürünleri Agaz’da', 'text' => 'Prosestat, MultiBloc, selenoid vana ve regülatörler.', 'products' => ['dungs-multiblok-mb-dle-403-053-b01', 'dungs-prosestat-gw-a5', 'dungs-multiblok-mb-dle-415-420-b01', 'dungs-prosestat-g-a4', 'eska-selenoid-vana', 'frs-selenoid-vana', 'eska-selenoid-vana-aluminyum-govde', 'gazkon-shut-off-regulator'], 'tone' => 'teal'],
        ['cat' => 'basinc-dusurme-istasyonlari', 'kicker' => 'Basınç Düşürme', 'title' => 'Basınç düşürme ve ölçüm istasyonları', 'text' => 'RMS-A, RMS-B, RMS-C istasyonlar; regülatör, filtre ve emniyet vanaları.', 'products' => ['a-tipi-rms-a-basinc-dusurme-istasyonlari', 'b-tipi-rms-b-basinc-dusurme-istasyonlari', 'c-tipi-rms-c-basinc-dusurme-istasyonlari', 'pietro-fiorentini-emn-kapatmali-yuksek-basinc-regulatorleri', 'gastech-r-serisi-yuksek-basinc-regulatoru', 'gastech-f-serisi-yuksek-basinc-regulatoru', 'filtre-flansli', 'emniyet-tahliye-vanalari-relief-valf'], 'tone' => 'navy'],
        ['cat' => null, 'market' => true, 'kicker' => 'agazmarket.com', 'title' => 'Online mağazamız 7/24 açık', 'text' => 'Stoktaki ürünleri hemen sipariş edin, Türkiye geneline gönderim.', 'products' => ['eska-selenoid-vana', 'eska-shut-off-regulator', 'safegas-gaz-alarm-cihazi', 'dogalgaz-kuresel-vana-disli', 'frs-shut-off-regulator', 'eska-gaz-filtresi', 'safegas-exproof-gaz-alarm-cihazi', 'sayac-fleksi'], 'tone' => 'slate'],
        ['cat' => 'yangin-grubu', 'kicker' => 'Yangın Grubu', 'title' => 'Yangın güvenliğinde eksiksiz çözüm', 'text' => 'Yangın pompaları, dolaplar ve yangın tüpleri.', 'products' => ['uctan-emisli-yangin-pompasi', 'diesel-motorlu-yangin-pompasi', 'siva-ustu-cam-kapakli-sulu-sistem-yangin-dolaplari', 'elektrik-motorlu-yangin-pompasi', 'siva-alti-cam-kapakli-sulu-sistem-yangin-dolaplari', 'siva-ustu-sac-kapakli-sulu-sistem-yangin-dolaplari', 'kuru-kimyevi-tozlu-yangin-tupleri', 'kopuklu-yangin-tupleri'], 'tone' => 'red'],
        ['cat' => 'isitma-sistemleri', 'kicker' => 'Isıtma Sistemleri', 'title' => 'Kombide tüm markalar, uygun fiyatla', 'text' => 'Vaillant, DemirDöküm ve E.C.A. kombiler; radyatör ve aksesuarlarıyla.', 'products' => ['vaillant-ecotec-pure-yogusmali-kombi', 'demirdokum-nitromix-yogusmali-kombi', 'e-c-a-confeo-premix-yogusmali-kombi', 'vaillant-ecotec-plus-yogusmali-kombi', 'demirdokum-nitromix-ioni-yogusmali-kombi', 'e-c-a-proteus-premix-yogusmali-kombi', 'vaillant-ecotec-pro-yogusmali-kombi', 'demirdokum-vintomix-yogusmali-kombi'], 'tone' => 'teal'],
        ['cat' => 'pe-fittings-ve-ek-parcalari', 'kicker' => 'Polietilen Ek Parçaları', 'title' => 'Tüm PE ek parçaları tek adreste', 'text' => 'Elektrofüzyon manşon, dirsek, te ve redüksiyon; SDR11 PN16.', 'products' => ['ef-manson', 'ef-dirsek-90', 'ef-esit-te', 'ef-reduksiyon', 'ef-tamir-mansonu', 'ef-semer-sdr11-pn16', 'ef-inegal-te', 'ef-kor-tapa'], 'tone' => 'slate'],
        ['cat' => 'servis-kutusu-ve-ekipmanlari', 'kicker' => 'Servis Kutuları', 'title' => 'Servis kutusu, vana ve regülatör bir arada', 'text' => 'S300, S700 ve CES200 kutular ile CAL serisi servis vanaları.', 'products' => ['s300-servis-kutusu', 's700-servis-kutusu', 'ces200-servis-kutusu', 'cal15-cal25', 'cal15e-cal25e', 'cal15-32', 'cal15-sarjli', 's300-servis-kutusu-dirsegi'], 'tone' => 'slate'],
        ['cat' => 'gaz-alarm-cihazlari', 'kicker' => 'Gaz ve Deprem Güvenliği', 'title' => 'Gaz kaçağına ve depreme karşı koruma', 'text' => 'Gaz alarm cihazları, deprem sensörleri ve deprem vanaları.', 'products' => ['seitron-beagle-met-gaz-alarm-cihazi', 'eska-emv-serisi-mekanik-deprem-vanasi', 'seitron-segugio-met-gaz-alarm-cihazi', 'siscut-elektronik-deprem-sensoru', 'seitron-beagle-lpg-gaz-alarm-cihazi', 'frs-mekanik-deprem-vanasi', 'seitron-segugio-karbonmonoksit-alarm-cihazi', 'sislift-2-cikisli-elektronik-deprem-sensoru'], 'tone' => 'red'],
        ['cat' => 'dogalgaz-sayaclari', 'kicker' => 'Ölçüm', 'title' => 'Sayaç ve korrektörde doğru ölçüm', 'text' => 'Körüklü, rotary ve türbin sayaçlar; Elster ve Itron korrektörler.', 'products' => ['koruklu-sayaclar', 'rotarymetre', 'elster-korrektor-ek220', 'itron-corus-korrektor', 'turbinmetre', 'elcor-korrektor', 'quantometre', 'pulse-sayac-soketleri'], 'tone' => 'navy'],
    ],
];
