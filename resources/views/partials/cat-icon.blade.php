@php
$icons = [
    'basinc-dusurme-istasyonlari' => '<path d="M2 15h4M18 15h4"/><rect x="6" y="11" width="12" height="8" rx="1"/><circle cx="12" cy="6" r="3"/><path d="M12 9v2M12 6l1.6-1.6"/>',
    'gaz-regulatorleri' => '<path d="M2 17h5M17 17h5"/><rect x="7" y="14" width="10" height="6" rx="1"/><path d="M7.5 14a4.5 4.5 0 0 1 9 0"/><path d="M12 9.5V4"/>',
    'lpg-ve-propan-tup-sistemleri' => '<rect x="7" y="6" width="10" height="15" rx="4"/><path d="M10 6V3h4v3M7 11h10"/>',
    'selenoid-vanalar' => '<path d="M2 17h5M17 17h5"/><rect x="7" y="14" width="10" height="6" rx="1"/><rect x="9" y="3" width="6" height="7" rx="1"/><path d="M12 10v4M10.5 6h3"/>',
    'dogalgaz-filtreleri' => '<path d="M4 4h16l-6 8v6l-4 2v-8z"/>',
    'tahliye-vanalari' => '<path d="M2 17h6M16 17h6"/><rect x="8" y="14" width="8" height="6" rx="1"/><path d="M12 11V3M9 6l3-3 3 3"/>',
    'dungs-urunleri' => '<circle cx="12" cy="13" r="7"/><path d="M12 13l3.5-3.5M9 3h6M12 3v3"/>',
    'dogalgaz-sayaclari' => '<rect x="4" y="3" width="16" height="18" rx="2"/><rect x="7" y="6.5" width="10" height="4" rx="1"/><path d="M8 15h3M8 18h7"/>',
    'korrektorler' => '<rect x="5" y="3" width="14" height="18" rx="2"/><rect x="8" y="6" width="8" height="5" rx=".5"/><path d="M9 15h.01M12 15h.01M15 15h.01M9 18h.01M12 18h.01M15 18h.01"/>',
    'servis-kutusu-ve-ekipmanlari' => '<rect x="4" y="3" width="16" height="18" rx="1.5"/><path d="M12 3v18M10 12h.01M14 12h.01"/>',
    'deprem-algilama-cihazlari' => '<path d="M2 12h3l2-5 3 10 3-12 3 9 2-2h4"/>',
    'gaz-alarm-cihazlari' => '<circle cx="12" cy="12" r="5"/><path d="M12 9.5V12M12 14.5h.01"/><path d="M5 5a10 10 0 0 0 0 14M19 5a10 10 0 0 1 0 14"/>',
    'pe-fittings-ve-ek-parcalari' => '<path d="M3 8h8a5 5 0 0 1 5 5v8"/><path d="M3 3h8a10 10 0 0 1 10 10v8"/>',
    'pe80-dogalgaz-borulari' => '<ellipse cx="6" cy="12" rx="3" ry="6"/><path d="M6 6h12M6 18h12"/><path d="M18 6a3 6 0 0 1 0 12"/>',
    'dogalgaz-altyapi-malzemeleri' => '<path d="M4 16a8 8 0 0 1 16 0"/><path d="M2 16h20v3H2zM12 8v4M9 9l1 3M15 9l-1 3"/>',
    'tesisat-malzemeleri' => '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.5 2.5-2.5-.5-.5-2.5z"/>',
    'flans-ve-fittingsler' => '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="3"/><path d="M12 5.8h.01M12 18.2h.01M5.8 12h.01M18.2 12h.01"/>',
    'fleks-ve-kompansatorler' => '<path d="M3 12c1.5-3 3 3 4.5 0s3 3 4.5 0 3 3 4.5 0 3 3 4.5 0"/><path d="M3 8v8M21 8v8"/>',
    'dogalgaz-kuresel-vana' => '<path d="M2 15h6M16 15h6"/><circle cx="12" cy="15" r="4"/><path d="M12 11V6h7"/>',
    'yangin-grubu' => '<path d="M12 21a6 6 0 0 0 6-6c0-4-3-6-4-10-1 3-3 4-3 6-1-1-2-2-2-3-2 2-3 4-3 7a6 6 0 0 0 6 6z"/>',
    'isitma-sistemleri' => '<rect x="3" y="5" width="18" height="13" rx="1.5"/><path d="M7.5 5v13M12 5v13M16.5 5v13M6 21v-3M18 21v-3"/>',
];
@endphp
<span class="cat-ico" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">{!! $icons[$slug] ?? '<circle cx="12" cy="12" r="8"/>' !!}</svg></span>
