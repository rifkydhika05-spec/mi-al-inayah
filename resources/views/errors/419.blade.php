@extends(request()->is('admin/*') ? 'layouts.admin-auth' : 'layouts.public')
@section('title', 'Sesi Berakhir')
@section('kicker', 'AKUN PENGELOLA')
@section('auth-content')
    <span class="p3l-auth-state-icon is-warning" aria-hidden="true">!</span>
    <h2>Sesi Anda telah berakhir</h2>
    <p>Demi keamanan, Anda diminta untuk masuk kembali agar dapat melanjutkan aktivitas.</p>
    <a class="p3l-login-button p3l-auth-button-link" href="{{ route('admin.login') }}">Masuk Kembali</a>
    <small class="p3l-auth-disclaimer">Jangan bagikan kata sandi kepada siapa pun.</small>
@endsection
@section('content')
    <section class="page-hero error-hero"><div class="container"><h1>Sesi Anda telah berakhir.</h1><p>Muat ulang halaman dan coba kembali.</p><div class="actions"><a class="button coral" href="{{ route('home') }}">Kembali ke beranda</a></div></div></section>
@endsection
