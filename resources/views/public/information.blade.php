@extends('layouts.public')
@section('title', 'Kabar Madrasah')
@section('body-class', 'information-page')
@section('head')
<link rel="stylesheet" href="{{ asset('assets/information.css') }}?v={{ filemtime(public_path('assets/information.css')) }}">
@endsection
@section('content')
@php
    $filters = [
        'all' => 'Semua',
        'news' => 'Berita Sekolah',
        'activities' => 'Kegiatan',
        'announcements' => 'Pengumuman',
        'academic' => 'Akademik',
    ];
    $examples = collect([
        ['news', 'Berita Sekolah', 'Peringatan Hari Guru Nasional', 'Mengapresiasi para guru dalam mendampingi tumbuh kembang siswa.'],
        ['activities', 'Kegiatan', 'Pesantren Kilat Ramadan', 'Kebersamaan siswa dalam belajar Al-Qur’an, ibadah, dan akhlak.'],
        ['academic', 'Akademik', 'Informasi Penilaian Semester', 'Panduan untuk kegiatan evaluasi pembelajaran di madrasah.'],
        ['activities', 'Kegiatan', 'Semarak Hari Kemerdekaan', 'Kegiatan kebersamaan dan kreativitas dalam peringatan kemerdekaan.'],
        ['announcements', 'Pengumuman', 'Informasi Pendaftaran Siswa Baru', 'Informasi umum proses penerimaan peserta didik baru.'],
        ['activities', 'Kegiatan', 'Kegiatan Pramuka Madrasah', 'Belajar bekerja sama, mandiri, dan disiplin melalui Pramuka.'],
    ]);
    if ($activeFilter !== 'all') {
        $examples = $examples->filter(fn ($example) => $example[0] === $activeFilter);
    }
@endphp

<section class="information-intro" aria-labelledby="information-title">
    <div class="container">
        <p class="information-breadcrumb"><a href="{{ route('home') }}">Beranda</a> / Informasi</p>
        <h1 id="information-title">Kabar Madrasah</h1>
        <p class="information-subtitle">Berita, kegiatan, dan pengumuman terbaru dari lingkungan madrasah.</p>
        <nav class="information-filters" aria-label="Filter informasi">
            @foreach($filters as $key => $label)
                <a href="{{ route('public.information', $key === 'all' ? [] : ['filter' => $key]) }}" class="{{ $activeFilter === $key ? 'is-active' : '' }}" @if($activeFilter === $key) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
    </div>
</section>

<section class="information-content" aria-label="Daftar kabar madrasah">
    <div class="container">
        @if($showExamples)
            <div class="information-example-note" role="status">Contoh tampilan — berita sekolah akan muncul di sini setelah diterbitkan admin.</div>
            <div class="information-grid">
                @foreach($examples as $example)
                    <article class="information-card information-card-example">
                        <div class="information-card-image information-color-{{ $loop->index % 4 }}"><span>Dokumentasi kegiatan</span></div>
                        <div class="information-card-copy">
                            <p class="information-card-meta">{{ $example[1] }} · Contoh konten</p>
                            <h2>{{ $example[2] }}</h2>
                            <p>{{ $example[3] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        @elseif($items->isNotEmpty())
            <div class="information-grid">
                @foreach($items as $item)
                    <a class="information-card" href="{{ route('public.detail', [$item->module, $item->slug]) }}">
                        @if($item->image_path)
                            <img class="information-card-image" src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->image_alt ?: $item->title }}" loading="lazy">
                        @else
                            <div class="information-card-image information-color-{{ $loop->index % 4 }}"><span>Dokumentasi kegiatan</span></div>
                        @endif
                        <div class="information-card-copy">
                            <p class="information-card-meta">{{ $item->category ?: ($item->module === 'news' ? 'Berita Sekolah' : ($item->module === 'agenda' ? 'Kegiatan' : 'Pengumuman')) }}</p>
                            <h2>{{ $item->title }}</h2>
                            <p>{{ $item->summary ?: \Illuminate\Support\Str::limit($item->body, 130) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="information-empty">Belum ada kabar di kategori ini. Coba pilih kategori lain.</div>
        @endif

        @if($showExamples && $activeFilter === 'all')
            <div class="information-pagination" aria-label="Contoh tampilan halaman">
                <span class="is-active">1</span><span class="is-disabled">2</span><span class="is-disabled">3</span>
            </div>
        @elseif($items->lastPage() > 1)
            <nav class="information-pagination" aria-label="Halaman informasi">
                @if($items->onFirstPage())<span class="is-disabled" aria-hidden="true">‹</span>@else<a href="{{ $items->previousPageUrl() }}" aria-label="Halaman sebelumnya">‹</a>@endif
                @for($page = max(1, $items->currentPage() - 2); $page <= min($items->lastPage(), $items->currentPage() + 2); $page++)
                    <a href="{{ $items->url($page) }}" class="{{ $items->currentPage() === $page ? 'is-active' : '' }}" @if($items->currentPage() === $page) aria-current="page" @endif>{{ $page }}</a>
                @endfor
                @if($items->hasMorePages())<a href="{{ $items->nextPageUrl() }}" aria-label="Halaman berikutnya">›</a>@else<span class="is-disabled" aria-hidden="true">›</span>@endif
            </nav>
        @endif
    </div>
</section>
<div class="information-end-strip" aria-hidden="true"></div>
@endsection
