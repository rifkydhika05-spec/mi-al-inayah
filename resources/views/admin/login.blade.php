@extends('layouts.admin-auth')
@section('title', 'Masuk Pengelola')
@section('auth-content')
    @if(session('success'))
        <span class="p3l-auth-state-icon is-success" aria-hidden="true">✓</span>
        <h2>Kata sandi diperbarui</h2>
        <p>Hore, Anda dapat masuk kembali. Silakan masuk dengan kata sandi yang baru.</p>
        <a class="p3l-login-button p3l-auth-button-link" href="{{ route('admin.login') }}">Kembali ke Halaman Masuk</a>
    @else
        <h2>Selamat Datang, Admin!</h2>
        <p>Masuk untuk mengelola informasi dan konten website sekolah.</p>
        @if($errors->any())<div class="p3l-auth-alert" role="alert">{{ $errors->first() }}</div>@endif
        <form class="p3l-auth-form" method="post" action="{{ route('admin.login.submit') }}" data-loading-label="Sedang masuk...">
            @csrf
            <label>Email atau Username
                <input name="identity" value="{{ old('identity') }}" required autocomplete="username" @error('identity') aria-invalid="true" @enderror>
                @error('identity')<span class="p3l-field-error">{{ $message }}</span>@enderror
            </label>
            <label>Password
                <span class="p3l-password-wrap">
                    <input id="admin-password" type="password" name="password" required autocomplete="current-password" @error('password') aria-invalid="true" @enderror>
                    <button class="p3l-password-toggle" type="button" aria-label="Tampilkan password" aria-controls="admin-password"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></button>
                </span>
                @error('password')<span class="p3l-field-error">{{ $message }}</span>@enderror
            </label>
            <div class="p3l-auth-options">
                <label><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Ingat saya</label>
                <a href="{{ route('admin.forgot') }}">Lupa Password?</a>
            </div>
            <button class="p3l-login-button" type="submit">Masuk ke Dashboard</button>
        </form>
        <small class="p3l-auth-disclaimer">Hanya untuk pengelola resmi sekolah.</small>
    @endif
@endsection
