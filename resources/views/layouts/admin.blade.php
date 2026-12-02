<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'Dashboard') · MI Al-Inayah</title>
    <link rel="stylesheet" href="{{ asset('assets/site.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/p3l.css') }}?v={{ filemtime(public_path('assets/p3l.css')) }}">
    <link rel="stylesheet" href="{{ asset('assets/admin-design.css') }}?v={{ filemtime(public_path('assets/admin-design.css')) }}">
</head>
<body class="admin-body p3l-admin-body ad-body">
<a class="skip" href="#main">Lewati ke konten</a>
<div class="admin-shell p3l-admin-shell ad-shell">
    <aside class="admin-sidebar p3l-admin-sidebar ad-sidebar" id="admin-sidebar" aria-label="Navigasi admin">
        <a class="p3l-admin-logo ad-logo" href="{{ route('admin.dashboard') }}">
            @if(\App\Support\School::setting('school_logo'))
                <img src="{{ asset('storage/'.\App\Support\School::setting('school_logo')) }}" alt="Logo sekolah">
            @else
                <span class="ad-crest" role="img" aria-label="Logo MI Al-Inayah"></span>
            @endif
            <strong>MI AL-INAYAH<small>RUANG KELOLA</small></strong>
        </a>
        <p class="sidebar-label">MENU UTAMA</p>
        @php
            $adminMenu = [
                ['Dashboard', '▦', route('admin.dashboard'), request()->routeIs('admin.dashboard')],
                ['Profil Sekolah', '⌂', route('admin.contents', 'profile'), request()->is('admin/konten/profile*')],
                ['Berita & Artikel', '▤', route('admin.contents', 'news'), request()->is('admin/konten/news*')],
                ['Pengumuman', '◫', route('admin.contents', 'announcements'), request()->is('admin/konten/announcements*')],
                ['Informasi PPDB', '▣', route('admin.contents', 'ppdb'), request()->is('admin/konten/ppdb*')],
                ['Data Siswa', '♙', route('admin.students'), request()->routeIs('admin.students')],
                ['Data Guru', '♧', route('admin.contents', 'teachers'), request()->is('admin/konten/teachers*')],
                ['Prestasi', '✧', route('admin.contents', 'achievements'), request()->is('admin/konten/achievements*')],
                ['Fasilitas', '▥', route('admin.contents', 'facilities'), request()->is('admin/konten/facilities*')],
                ['Ekstrakurikuler', '☆', route('admin.contents', 'extracurricular'), request()->is('admin/konten/extracurricular*')],
                ['Galeri', '▧', route('admin.contents', 'gallery'), request()->is('admin/konten/gallery*')],
                ['Manajemen Media', '▧', route('admin.media'), request()->routeIs('admin.media')],
            ];
        @endphp
        <nav class="ad-nav" aria-label="Menu utama">
            @foreach($adminMenu as [$label, $icon, $url, $active])
                <a class="ad-nav-item {{ $active ? 'active' : '' }}" href="{{ $url }}" @if($active) aria-current="page" @endif><span class="ad-nav-icon" aria-hidden="true">{{ $icon }}</span><span>{{ $label }}</span></a>
            @endforeach
        </nav>
        <p class="sidebar-label">OPERASIONAL</p>
        <nav class="ad-nav" aria-label="Operasional sekolah">
            <a class="ad-nav-item {{ request()->routeIs('admin.classes') ? 'active' : '' }}" href="{{ route('admin.classes') }}"><span class="ad-nav-icon" aria-hidden="true">▦</span><span>Kelas</span></a>
            <a class="ad-nav-item {{ request()->routeIs('admin.schedules') ? 'active' : '' }}" href="{{ route('admin.schedules') }}"><span class="ad-nav-icon" aria-hidden="true">▤</span><span>Jadwal Pelajaran</span></a>
            <a class="ad-nav-item {{ request()->routeIs('admin.messages') ? 'active' : '' }}" href="{{ route('admin.messages') }}"><span class="ad-nav-icon" aria-hidden="true">✉</span><span>Pesan Masuk</span></a>
            <details class="p3l-sidebar-more ad-more"><summary>Konten lainnya</summary>@foreach(['vision','program','organization','agenda','videos','banners','uniforms'] as $key)<a href="{{ route('admin.contents', $key) }}">{{ \App\Support\School::MODULES[$key] }}</a>@endforeach</details>
            @if(auth()->user()->role === 'Administrator')
                <a class="ad-nav-item {{ request()->routeIs('admin.users') ? 'active' : '' }}" href="{{ route('admin.users') }}"><span class="ad-nav-icon" aria-hidden="true">♧</span><span>Pengguna & Hak Akses</span></a>
                <a class="ad-nav-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}"><span class="ad-nav-icon" aria-hidden="true">⚙</span><span>Pengaturan Website</span></a>
            @endif
        </nav>
        <div class="p3l-sidebar-help"><strong>Butuh bantuan?</strong><p>Kelola informasi sekolah dengan mudah dan aman.</p></div>
        <form method="post" action="{{ route('admin.logout') }}" onsubmit="return confirm('Keluar dari panel pengelola?')">@csrf<button class="p3l-sidebar-logout" type="submit">↪ &nbsp; Keluar</button></form>
    </aside>
    <div class="admin-main p3l-admin-main ad-main">
        <header class="admin-topbar p3l-admin-topbar ad-topbar">
            <button class="admin-menu" type="button" aria-label="Buka navigasi" aria-controls="admin-sidebar">☰</button>
            <span>Administrasi sekolah</span>
            <div class="ad-topbar-right"><span class="ad-topbar-badge">Ruang kelola</span><a class="p3l-view-site" href="{{ route('home') }}" target="_blank" rel="noopener">Lihat website ↗</a><div class="p3l-admin-user"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->role }}</small></div></div>
        </header>
        <main id="main" class="admin-content p3l-admin-content ad-content">
            <div class="admin-heading p3l-admin-heading ad-heading">
                <div><p class="eyebrow">PANEL PENGELOLA / MI AL-INAYAH</p><h1>@yield('title', 'Dashboard')</h1>@hasSection('subtitle')<p class="ad-heading-subtitle">@yield('subtitle')</p>@endif</div>
                @yield('action')
            </div>
            @if(session('success'))<div class="flash" role="status">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="flash error" role="alert"><strong>Periksa kembali data Anda.</strong><ul>@foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul></div>@endif
            @yield('content')
        </main>
    </div>
</div>
<script src="{{ asset('assets/site.js') }}" defer></script>
</body>
</html>
