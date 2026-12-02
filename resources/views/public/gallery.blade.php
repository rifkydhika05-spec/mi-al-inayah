@extends('layouts.public')
@section('title', 'Galeri')
@section('body-class', 'gallery-page')
@section('head')
<link rel="stylesheet" href="{{ asset('assets/gallery.css') }}?v={{ filemtime(public_path('assets/gallery.css')) }}">
@endsection
@section('content')
<section class="gallery-intro" aria-labelledby="gallery-title">
    <div class="container">
        <p class="gallery-breadcrumb"><a href="{{ route('home') }}">Beranda</a> / Galeri</p>
        <h1 id="gallery-title">Ekstrakurikuler</h1>
        <p>Sedikit cuplikan dari kegiatan non pelajaran formal.</p>
    </div>
</section>

<section class="gallery-content" aria-label="Dokumentasi kegiatan">
    <div class="container">
        @if($items->count())
            <div class="gallery-grid">
                @foreach($items as $item)
                    <a class="gallery-tile" href="{{ route('public.detail', [$item->module, $item->slug]) }}">
                        @if($item->image_path)
                            <img class="gallery-photo" src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->image_alt ?: $item->title }}" loading="lazy">
                        @else
                            <div class="gallery-photo gallery-photo-placeholder" aria-hidden="true"></div>
                        @endif
                        <h2><span>{{ str_pad(($items->currentPage() - 1) * $items->perPage() + $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span> / {{ $item->title }}</h2>
                    </a>
                @endforeach
            </div>
        @elseif(!request()->filled('q') && $items->total() === 0)
            <div class="gallery-grid gallery-grid-examples">
                @foreach([
                    'Ide besar dari tangan kecil',
                    'Menyayangi alam sekitar',
                    'Teman tumbuh bersama',
                    'Bertanya, mencoba, menemukan',
                ] as $example)
                    <figure class="gallery-tile">
                        <div class="gallery-photo gallery-photo-placeholder" aria-hidden="true"></div>
                        <figcaption><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span> / {{ $example }}</figcaption>
                    </figure>
                @endforeach
            </div>
            <p class="gallery-example-note">Contoh tampilan. Foto kegiatan akan tampil setelah diunggah admin.</p>
        @else
            <p class="gallery-empty">Belum ada kegiatan yang cocok dengan pencarian ini.</p>
        @endif

        @if($items->lastPage() > 1)
            <nav class="gallery-pagination" aria-label="Halaman galeri">
                @if(!$items->onFirstPage())<a href="{{ $items->previousPageUrl() }}" aria-label="Halaman sebelumnya">‹</a>@endif
                @for($page = max(1, $items->currentPage() - 2); $page <= min($items->lastPage(), $items->currentPage() + 2); $page++)
                    <a href="{{ $items->url($page) }}" class="{{ $items->currentPage() === $page ? 'is-active' : '' }}" @if($items->currentPage() === $page) aria-current="page" @endif>{{ $page }}</a>
                @endfor
                @if($items->hasMorePages())<a href="{{ $items->nextPageUrl() }}" aria-label="Halaman berikutnya">›</a>@endif
            </nav>
        @endif
    </div>
</section>
@endsection
