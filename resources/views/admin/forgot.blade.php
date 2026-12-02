@extends('layouts.admin-auth')
@section('title', 'Lupa Kata Sandi')
@section('kicker', 'AKUN PENGELOLA')
@section('auth-content')
    @if(session('notice'))
        <span class="p3l-auth-state-icon is-mail" aria-hidden="true">✉</span>
        <h2>{{ session('reset_link_sent') ? 'Periksa email Anda' : 'Pemulihan kata sandi' }}</h2>
        <p>{{ session('notice') }}</p>
        <a class="p3l-login-button p3l-auth-button-link" href="{{ route('admin.login') }}">Kembali ke Halaman Masuk</a>
        @if(session('reset_link_sent'))<a class="p3l-auth-secondary-link" href="{{ route('admin.forgot') }}">Kirim ulang tautan</a>@endif
    @else
        <h2>Lupa kata sandi?</h2>
        <p>Tidak apa-apa. Masukkan email akun Anda dan kami akan mengirimkan tautan pemulihan.</p>
        @if($errors->any())<div class="p3l-auth-alert" role="alert">{{ $errors->first() }}</div>@endif
        <form class="p3l-auth-form" method="post" action="{{ route('admin.forgot.submit') }}" data-loading-label="Mengirim tautan...">
            @csrf
            <label>Email akun pengelola
                <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" @error('email') aria-invalid="true" @enderror>
                @error('email')<span class="p3l-field-error">{{ $message }}</span>@enderror
            </label>
            <button class="p3l-login-button" type="submit">Kirim Tautan Pemulihan</button>
        </form>
        <a class="p3l-auth-secondary-link" href="{{ route('admin.login') }}">← Kembali ke halaman masuk</a>
    @endif
    <small class="p3l-auth-disclaimer">Hanya untuk pengelola resmi sekolah.</small>
@endsection
