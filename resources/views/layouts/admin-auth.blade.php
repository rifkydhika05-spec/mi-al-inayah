<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'Ruang Kelola') · MI Al-Inayah</title>
    <link rel="stylesheet" href="{{ asset('assets/site.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/p3l.css') }}?v={{ filemtime(public_path('assets/p3l.css')) }}">
    <link rel="stylesheet" href="{{ asset('assets/admin-login.css') }}?v={{ filemtime(public_path('assets/admin-login.css')) }}">
</head>
<body class="p3l-auth-body">
<main class="p3l-auth-grid">
    <section class="p3l-auth-left" aria-label="MI Al-Inayah">
        <a class="p3l-brand" href="{{ route('home') }}">
            @if(\App\Support\School::setting('school_logo'))
                <img src="{{ asset('storage/'.\App\Support\School::setting('school_logo')) }}" alt="Logo MI Al-Inayah">
            @else
                <span class="login-crest" role="img" aria-label="Logo MI Al-Inayah"></span>
            @endif
            <span>MI AL-INAYAH<small>KALISARI · RUANG KELOLA</small></span>
        </a>
        <div class="p3l-auth-story">
            <h1>Di balik informasi baik,<br>ada pengelolaan yang rapi.</h1>
            <p>Satu ruang untuk merawat cerita, informasi, dan tumbuh kembang madrasah kita.</p>
            <div class="login-school" role="img" aria-label="Ilustrasi sekolah MI Al-Inayah"></div>
        </div>
        <div class="p3l-auth-note"><strong>Belajar, berakhlak, bertumbuh.</strong><span>Kelola website sekolah dengan mudah dan aman.</span></div>
    </section>
    <section class="p3l-auth-right">
        <div class="p3l-auth-right-inner">
            <a class="p3l-auth-back" href="{{ route('home') }}">← Kembali ke Website</a>
            <div class="p3l-auth-panel">
                <p class="p3l-auth-kicker">@yield('kicker', 'PORTAL ADMINISTRASI')</p>
                @yield('auth-content')
            </div>
            <small class="p3l-auth-copyright">© {{ date('Y') }} MI Al-Inayah Kalisari</small>
        </div>
    </section>
</main>
<script src="{{ asset('assets/site.js') }}?v={{ filemtime(public_path('assets/site.js')) }}" defer></script>
</body>
</html>
