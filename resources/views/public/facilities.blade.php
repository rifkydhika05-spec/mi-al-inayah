@extends('layouts.public')
@section('title', 'Fasilitas Madrasah')
@section('body-class', 'facilities-page')
@section('head')
<link rel="stylesheet" href="{{ asset('assets/facilities.css') }}?v={{ filemtime(public_path('assets/facilities.css')) }}">
@endsection
@section('content')
<section class="facility-intro" aria-labelledby="facilities-title">
    <div class="container">
        <p class="facility-breadcrumb"><a href="{{ route('home') }}">Beranda</a> / Fasilitas</p>
        <div class="facility-intro-grid">
            <div>
                <span class="facility-eyebrow">LINGKUNGAN MADRASAH</span>
                <h1 id="facilities-title">Ruang untuk belajar, bermain, dan bertumbuh.</h1>
            </div>
            <p>Kenali ruang-ruang di MI Al-Inayah yang menemani kegiatan siswa setiap hari, dari belajar di kelas hingga beraktivitas bersama.</p>
        </div>
    </div>
</section>

<section class="facility-list" aria-label="Daftar fasilitas madrasah">
    <div class="container">
        <div class="facility-section-top"><h2>Jelajahi fasilitas kami</h2><span>{{ str_pad($facilities->count(), 2, '0', STR_PAD_LEFT) }} ruang &amp; area</span></div>
        @if($facilities->isNotEmpty())
            <div class="facility-grid">
                @foreach($facilities as $facility)
                    <a class="facility-card" href="{{ route('public.facilities.detail', $facility['slug']) }}" aria-label="Lihat detail {{ $facility['title'] }}">
                        <div class="facility-card-image">
                            @if($facility['image_url'])<img src="{{ $facility['image_url'] }}" alt="{{ $facility['image_alt'] }}" loading="lazy">
                            @else<span class="facility-image-empty">MI AL-INAYAH</span>@endif
                            <span class="facility-card-count">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="facility-card-body">
                            <span class="facility-card-category">{{ $facility['category'] }}</span>
                            <div class="facility-card-title"><h3>{{ $facility['title'] }}</h3><span aria-hidden="true">↗</span></div>
                            <p>{{ $facility['summary'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <p class="facility-empty">Belum ada fasilitas yang cocok dengan pencarian ini. <a href="{{ route('public.facilities') }}">Lihat semua fasilitas</a>.</p>
        @endif
    </div>
</section>

<section class="facility-outro"><div class="container facility-outro-inner"><div><span class="facility-eyebrow">MI AL-INAYAH</span><h2>Ingin melihat suasana madrasah lebih dekat?</h2><p>Kenali kegiatan siswa dan informasi pendaftaran di MI Al-Inayah.</p></div><a href="{{ route('public.ppdb') }}" class="facility-outro-link">Lihat pendaftaran <span aria-hidden="true">↗</span></a></div></section>
@endsection
