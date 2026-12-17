<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"><meta name="robots" content="noindex,nofollow"><title>Finder | Tirta Pinang</title>
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
<meta name="theme-color" content="#07528a">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="Finder">@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body><main id="map" aria-label="Peta pelanggan"></main>
<section class="search glass"><form id="search-form" role="search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg><input id="query" type="search" placeholder="No. sambungan atau nama" aria-label="Cari pelanggan" autocomplete="off" maxlength="100"><button id="clear" type="button" aria-label="Hapus pencarian" hidden>×</button></form><div id="results" hidden aria-live="polite"></div></section>
<div class="tools"><button id="layers" class="glass tool" aria-label="Layer peta" aria-expanded="false"><svg viewBox="0 0 24 24"><path d="m12 3 10 6-10 6L2 9zM2 13l10 6 10-6M2 17l10 6 10-6"/></svg></button><button id="gps" class="glass tool" aria-label="Lokasi saya"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/><path d="M12 1v3m0 16v3M1 12h3m16 0h3"/></svg></button></div>
<section id="layer-panel" class="glass" hidden><strong>Tampilan peta</strong><label><input type="radio" name="base" value="street"> Peta jalan</label><label><input type="radio" name="base" value="satellite" checked> Satelit</label><hr><label><input type="checkbox" data-boundary="kecamatan"> Kecamatan</label><label><input type="checkbox" data-boundary="kelurahan"> Kelurahan</label></section>
<div id="notice" class="glass" role="status" hidden></div><section id="detail" class="glass" hidden aria-label="Detail pelanggan"><div class="detail-head"><strong>Detail pelanggan</strong><button id="close-detail" aria-label="Tutup detail">×</button></div><dl id="fields"></dl><a id="navigate" target="_blank" rel="noopener noreferrer">Navigasi Google Maps ↗</a></section>
<div id="settings" hidden data-search="{{ route('finder.search', [], false) }}" data-geo="{{ asset('geojson') }}"></div></body></html>
