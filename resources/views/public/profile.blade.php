@extends('layouts.public')
@section('title', 'Profil Sekolah')
@section('body-class', 'profile-page')
@section('head')
<link rel="stylesheet" href="{{ asset('assets/profile.css') }}?v={{ filemtime(public_path('assets/profile.css')) }}">
@endsection
@section('content')
@php
    $story = $items->first(fn ($item) => !str_contains(strtolower($item->category ?? ''), 'sambutan')) ?? $items->first();
    $vision = $visions->first(fn ($item) =>
        str_contains(strtolower(($item->category ?? '').' '.$item->title), 'visi')
        && !str_contains(strtolower(($item->category ?? '').' '.$item->title), 'misi')
    );
    $missions = $vision ? $visions->reject(fn ($item) => $item->id === $vision->id) : $visions;
    $defaultMissions = [
        ['Nilai Islam dalam keseharian', 'Menumbuhkan adab, kepedulian, dan kebiasaan ibadah.'],
        ['Belajar dengan rasa ingin tahu', 'Mendorong anak bertanya, mencoba, dan berkarya.'],
        ['Kolaborasi dengan keluarga', 'Membangun dukungan antara sekolah dan orang tua.'],
    ];
@endphp

<section class="profile-hero" aria-labelledby="profile-title">
    <div class="profile-hero-narrative">
        <p class="profile-eyebrow">MI AL-INAYAH / MENGENAL KAMI</p>
        <h1 id="profile-title">Bukan hanya<br>tempat belajar.<span>Tempat kisah<br>masa kecil tumbuh.</span></h1>
        <p class="profile-hero-description">Mengenal madrasah tempat ilmu, karakter, dan kebersamaan tumbuh dalam setiap langkah kecil anak.</p>
    </div>
    <div class="profile-hero-visual">
        <figure class="profile-hero-photo">
            <img src="{{ asset('assets/school/profile-entrance.png') }}" alt="Gerbang depan MI Al-Inayah dan informasi penerimaan murid baru" width="996" height="768" fetchpriority="high">
            <figcaption><span>BELAJAR · BERAKHLAK</span><strong>BERTUMBUH BERSAMA</strong></figcaption>
        </figure>
        <div class="profile-hero-caption"><span>01 / 03</span><p>Langkah kecil,<br>makna besar.</p></div>
    </div>
</section>

<section class="profile-story" aria-labelledby="profile-story-title">
    <div class="container profile-story-grid">
        <div class="profile-story-copy">
            <p class="profile-eyebrow">01 / CERITA KAMI</p>
            <h2 id="profile-story-title">Sekolah yang<br>terasa dekat.</h2>
            <h3>{{ $story->title ?? 'Tentang MI Al-Inayah' }}</h3>
            @if($story)
                <div class="profile-prose">{!! nl2br(e($story->body ?: $story->summary)) !!}</div>
            @else
                <div class="profile-prose"><p>MI Al-Inayah mendampingi anak-anak dalam pendidikan dasar yang dekat dengan nilai Islam, rasa ingin tahu, dan kebersamaan.</p><p>Di sini, belajar bukan hanya tentang pengetahuan. Setiap pengalaman menjadi kesempatan untuk membiasakan akhlak baik, mengenal diri, dan bertumbuh bersama.</p></div>
            @endif
        </div>
        <figure class="profile-story-photo">
            <img src="{{ $story && $story->image_path ? asset('storage/'.$story->image_path) : asset('assets/school/profile-activities.png') }}" alt="{{ $story && $story->image_path ? ($story->image_alt ?: $story->title) : 'Guru mendampingi siswa bermain dan belajar bersama di halaman MI Al-Inayah' }}" width="1049" height="768" loading="lazy">
            <figcaption><strong>TUMBUH</strong><span>dengan makna <span aria-hidden="true">↗</span></span></figcaption>
        </figure>
    </div>
</section>

<section class="profile-direction" aria-labelledby="profile-direction-title">
    <div class="container">
        <p class="profile-eyebrow">02 / ARAH PENDIDIKAN</p>
        <div class="profile-direction-grid">
            <div>
                <h2 id="profile-direction-title">Nilai yang kami<br>perjuangkan.</h2>
                <div class="profile-vision">
                    <p class="profile-eyebrow">{{ $vision ? 'VISI MADRASAH' : 'SEMANGAT KAMI' }}</p>
                    @if($vision)<h3>{{ $vision->title }}</h3><div class="profile-vision-body">{!! nl2br(e($vision->body ?: $vision->summary)) !!}</div>@else<p class="profile-vision-motto">Berilmu.<br>Berakhlak.<br>Bertumbuh.</p>@endif
                    <a href="{{ route('public.vision') }}">Visi & misi madrasah <span aria-hidden="true">↗</span></a>
                </div>
            </div>
            <ol class="profile-missions">
                @if($missions->count())
                    @foreach($missions as $mission)
                        <li><span class="profile-mission-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><div><h3>{{ $mission->title }}</h3><p>{{ $mission->summary ?: $mission->body }}</p></div></li>
                    @endforeach
                @else
                    @foreach($defaultMissions as [$title, $description])
                        <li><span class="profile-mission-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><div><h3>{{ $title }}</h3><p>{{ $description }}</p></div></li>
                    @endforeach
                @endif
            </ol>
        </div>
    </div>
</section>

<section class="profile-values" aria-labelledby="profile-values-title">
    <div class="container">
        <p class="profile-eyebrow">03 / KEHIDUPAN MADRASAH</p>
        <h2 id="profile-values-title">Tiga hal yang selalu<br>kami jaga.</h2>
        <div class="profile-value-grid">
            @foreach([
                ['Belajar', 'Memahami dunia lewat pengalaman dan pengetahuan.'],
                ['Berkarakter', 'Membiasakan akhlak, disiplin, dan rasa peduli.'],
                ['Bersama', 'Sekolah, keluarga, dan siswa saling mendukung.'],
            ] as [$title, $description])
                <article class="profile-value"><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><div><h3>{{ $title }}</h3><p>{{ $description }}</p></div></article>
            @endforeach
        </div>
    </div>
</section>

@if($items->count() > 1)
<section class="profile-details">
    <div class="container">
        @foreach($items as $item)
            @continue($story && $item->id === $story->id)
            <article class="profile-detail"><div><p class="profile-eyebrow">{{ $item->category ?: 'CERITA MADRASAH' }}</p><h2>{{ $item->title }}</h2></div><div>@if($item->image_path)<img src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->image_alt ?: $item->title }}" loading="lazy">@endif<div class="profile-prose">{!! nl2br(e($item->body)) !!}</div></div></article>
        @endforeach
    </div>
</section>
@endif

@if($programs->count())
<section class="profile-programs"><div class="container"><p class="profile-eyebrow">RUANG UNTUK BERTUMBUH</p><h2>Temukan ruang untuk bersinar.</h2><div class="profile-program-list">@foreach($programs as $program)<a href="{{ route('public.detail', ['program', $program->slug]) }}"><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><div><h3>{{ $program->title }}</h3><p>{{ $program->summary ?: \Illuminate\Support\Str::limit($program->body, 135) }}</p></div><span aria-hidden="true">↗</span></a>@endforeach</div></div></section>
@endif

<section class="profile-closing"><div class="container"><h2>Kisah hebat anak dimulai dari lingkungan yang mendukung.</h2><p><a href="{{ route('public.contact') }}">Mari mengenal MI Al-Inayah lebih jauh.</a></p></div></section>
@endsection
