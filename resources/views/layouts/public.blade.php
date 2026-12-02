<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Informasi resmi {{ \App\Support\School::setting('school_name', 'MI Al-Inayah Jakarta Timur') }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website"><meta property="og:title" content="@yield('title', 'Beranda') · {{ \App\Support\School::setting('school_name', 'MI Al-Inayah Jakarta Timur') }}">
    <title>@yield('title', 'Beranda') · {{ \App\Support\School::setting('school_name', 'MI Al-Inayah Jakarta Timur') }}</title>
    <link rel="stylesheet" href="{{ asset('assets/site.css') }}"><link rel="stylesheet" href="{{ asset('assets/p3l.css') }}?v={{ filemtime(public_path('assets/p3l.css')) }}">
    @yield('head')
</head>
<body class="@yield('body-class')"><a class="skip" href="#main">Lewati ke konten</a>
<header class="site-header p3l-header"><div class="container p3l-nav">
    <a class="p3l-brand" href="{{ route('home') }}" aria-label="MI Al-Inayah - Beranda">
        @if(\App\Support\School::setting('school_logo'))<img src="{{ asset('storage/'.\App\Support\School::setting('school_logo')) }}" alt="Logo MI Al-Inayah">@else<span class="p3l-brand-placeholder home-brand-crest" aria-hidden="true">MI</span>@endif
        <span>MI AL-INAYAH<small>JAKARTA TIMUR</small></span>
    </a>
    <button class="menu-toggle p3l-menu-button" type="button" aria-expanded="false" aria-controls="public-nav">☰ <span>Menu</span></button>
    <nav id="public-nav" aria-label="Navigasi utama">
        <a class="public-admin-link" href="{{ route('admin.login') }}">Login</a>
        <a class="{{ request()->routeIs('home') ? 'current' : '' }}" href="{{ route('home') }}">Beranda</a>
        <a class="{{ request()->routeIs('public.profile*', 'public.vision*') ? 'current' : '' }}" href="{{ route('public.profile') }}">Profil</a>
        <a class="{{ request()->routeIs('public.program*') ? 'current' : '' }}" href="{{ route('public.program') }}">Program</a>
        <a class="{{ request()->routeIs('public.information', 'public.news*', 'public.announcements*') ? 'current' : '' }}" href="{{ route('public.information') }}">Informasi</a>
        <a class="{{ request()->routeIs('public.gallery*') ? 'current' : '' }}" href="{{ route('public.gallery') }}">Galeri</a>
        <a class="{{ request()->routeIs('public.contact*') ? 'current' : '' }}" href="{{ route('public.contact') }}">Kontak</a>
    </nav>
    <a class="p3l-nav-cta" href="{{ route('public.ppdb') }}">Daftar sekarang <span aria-hidden="true">↗</span></a>
</div></header>
<main id="main">@if(session('success'))<div class="container flash" role="status">{{ session('success') }}</div>@endif @yield('content')</main>
<footer class="p3l-footer"><div class="container p3l-footer-grid">
    <div class="p3l-footer-about"><strong>MI AL-INAYAH</strong><p>{{ \App\Support\School::setting('school_tagline', 'Tempat tumbuhnya ilmu, akhlak, dan cerita masa kecil yang bermakna.') }}</p></div>
    <div><h3>Jelajahi madrasah</h3><a href="{{ route('public.profile') }}">Profil & visi misi</a><a href="{{ route('public.program') }}">Program belajar</a><a href="{{ route('public.gallery') }}">Galeri kegiatan</a></div>
    <div><h3>Untuk orang tua</h3><a href="{{ route('public.information') }}">Informasi & agenda</a><a href="{{ route('public.ppdb') }}">Panduan pendaftaran</a><a href="{{ route('public.schedule') }}">Jadwal pelajaran</a></div>
    <div><h3>Mari terhubung</h3><a href="{{ route('public.contact') }}">Hubungi kami</a>@if(\App\Support\School::setting('instagram'))<a href="{{ \App\Support\School::setting('instagram') }}" target="_blank" rel="noopener noreferrer">Instagram ↗</a>@endif</div>
</div><div class="container p3l-footer-bottom"><span>© {{ date('Y') }} {{ \App\Support\School::setting('school_name', 'MI Al-Inayah Jakarta Timur') }}</span><span>Informasi resmi diterbitkan oleh pihak sekolah.</span></div></footer>
<script src="{{ asset('assets/site.js') }}" defer></script></body></html>
