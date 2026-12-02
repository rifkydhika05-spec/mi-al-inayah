@extends('layouts.public')
@section('title', 'Halaman tidak ditemukan')
@section('content')<section class="page-hero error-hero"><div class="container"><p class="error-number">404</p><h1>Halaman ini belum ditemukan.</h1><p>Mungkin alamatnya berubah atau informasinya belum tersedia.</p><div class="actions"><a class="button coral" href="{{ route('home') }}">Kembali ke beranda</a><a class="button outline" href="{{ route('public.information') }}">Lihat informasi</a></div></div></section>@endsection
