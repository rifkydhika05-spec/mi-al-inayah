@extends('layouts.public')
@section('title', $facility['title'].' · Fasilitas')
@section('body-class', 'facilities-page facility-detail-page')
@section('head')
<link rel="stylesheet" href="{{ asset('assets/facilities.css') }}?v={{ filemtime(public_path('assets/facilities.css')) }}">
@endsection
@section('content')
<article>
    <header class="facility-detail-intro"><div class="container">
        <p class="facility-breadcrumb"><a href="{{ route('home') }}">Beranda</a> / <a href="{{ route('public.facilities') }}">Fasilitas</a> / {{ $facility['title'] }}</p>
        <span class="facility-eyebrow">{{ strtoupper($facility['category']) }}</span>
        <div class="facility-detail-heading"><h1>{{ $facility['title'] }}</h1><a href="{{ route('public.facilities') }}" class="facility-back-link"><span aria-hidden="true">←</span> Semua fasilitas</a></div>
        @if($facility['summary'])<p class="facility-detail-lead">{{ $facility['summary'] }}</p>@endif
    </div></header>

    <div class="container facility-detail-content">
        @if($facility['image_url'])
            <figure class="facility-main-photo"><img src="{{ $facility['image_url'] }}" alt="{{ $facility['image_alt'] }}"><figcaption>Suasana {{ strtolower($facility['title']) }} di MI Al-Inayah</figcaption></figure>
        @endif
        <div class="facility-story"><div><span class="facility-eyebrow">MENGENAL FASILITAS</span><h2>Ruang yang mendukung keseharian siswa.</h2></div><div class="facility-story-text">@if($facility['body'])<p>{!! nl2br(e($facility['body'])) !!}</p>@else<p>Fasilitas ini menjadi bagian dari lingkungan belajar MI Al-Inayah.</p>@endif</div></div>
        @if(count($facility['photos']))
            <section class="facility-documentation" aria-labelledby="facility-documentation-title"><div class="facility-section-top"><div><span class="facility-eyebrow">Dokumentasi foto</span><h2 id="facility-documentation-title">Lihat lebih dekat</h2></div><span>{{ count($facility['photos']) }} foto</span></div>
                <div class="facility-photo-grid">@foreach($facility['photos'] as $photo)<button class="facility-photo-button" type="button" data-lightbox-src="{{ $photo['url'] }}" data-lightbox-alt="{{ $photo['alt'] }}" aria-label="Perbesar foto: {{ $photo['alt'] }}"><img src="{{ $photo['url'] }}" alt="{{ $photo['alt'] }}" loading="lazy"><span>Lihat foto <span aria-hidden="true">↗</span></span></button>@endforeach</div>
                <dialog class="lightbox" aria-label="Foto fasilitas"><button class="lightbox-close" type="button" aria-label="Tutup">×</button><button class="lightbox-prev" type="button" aria-label="Foto sebelumnya">‹</button><img src="" alt=""><button class="lightbox-next" type="button" aria-label="Foto berikutnya">›</button></dialog>
            </section>
        @endif
    </div>
</article>

<section class="facility-related"><div class="container"><div class="facility-section-top"><div><span class="facility-eyebrow">JELAJAHI LAGI</span><h2>Fasilitas lainnya</h2></div><a href="{{ route('public.facilities') }}" class="facility-all-link">Lihat semua <span aria-hidden="true">↗</span></a></div><div class="facility-related-grid">@foreach(collect(config('facilities'))->where('slug', '!=', $facility['slug'])->take(3) as $related)<a href="{{ route('public.facilities.detail', $related['slug']) }}" class="facility-related-card"><img src="{{ asset($related['image']) }}" alt="{{ $related['image_alt'] }}" loading="lazy"><span>{{ $related['category'] }}</span><h3>{{ $related['title'] }} <span aria-hidden="true">↗</span></h3></a>@endforeach</div></div></section>
@endsection
