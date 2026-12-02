@extends('layouts.admin-auth')
@section('title', 'Atur Ulang Kata Sandi')
@section('kicker', 'AKUN PENGELOLA')
@section('auth-content')
    <h2>Buat kata sandi baru</h2>
    <p>Gunakan kata sandi yang kuat dan berbeda dari yang sebelumnya.</p>
    @if($errors->any())<div class="p3l-auth-alert" role="alert">{{ $errors->first() }}</div>@endif
    <form class="p3l-auth-form" method="post" action="{{ route('admin.reset.submit') }}" data-loading-label="Menyimpan...">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ old('email', request('email')) }}">
        <label>Kata sandi baru
            <span class="p3l-password-wrap">
                <input id="admin-password" type="password" name="password" required minlength="8" autocomplete="new-password" @error('password') aria-invalid="true" @enderror>
                <button class="p3l-password-toggle" type="button" aria-label="Tampilkan password" aria-controls="admin-password"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></button>
            </span>
            @error('password')<span class="p3l-field-error">{{ $message }}</span>@enderror
        </label>
        <span class="p3l-auth-hint">✓ Minimal 8 karakter &nbsp; ✓ Huruf dan angka</span>
        <label>Konfirmasi kata sandi baru
            <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" @error('password_confirmation') aria-invalid="true" @enderror>
            @error('password_confirmation')<span class="p3l-field-error">{{ $message }}</span>@enderror
        </label>
        <button class="p3l-login-button" type="submit">Simpan Kata Sandi</button>
    </form>
    <small class="p3l-auth-disclaimer">Hanya untuk pengelola resmi sekolah.</small>
@endsection
