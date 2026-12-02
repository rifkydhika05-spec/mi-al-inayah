@extends('layouts.public')
@section('title', 'Visi - Misi')
@section('body-class', 'program-page')
@section('head')
<link rel="stylesheet" href="{{ asset('assets/program.css') }}?v={{ filemtime(public_path('assets/program.css')) }}">
@endsection
@section('content')
@php
    $vision = $visionItems->first(fn ($item) =>
        str_contains(strtolower(($item->category ?? '').' '.$item->title), 'visi')
        && !str_contains(strtolower(($item->category ?? '').' '.$item->title), 'misi')
    );
    $missions = $visionItems->filter(fn ($item) =>
        str_contains(strtolower(($item->category ?? '').' '.$item->title), 'misi')
    );
    $referenceMissions = [
        ['Melakukan Pembelajaran dan bimbingan', 'secara efektif'],
        ['Menumbuh kembangkan semangat berprestasi', 'baik dalam bidang akademis maupun non akademis.'],
        ['Menumbuh kembangkan penghayat dan', 'pengalaman ajaran islam serta budaya bangsa'],
        ['Menumbuh kembangkan penghayat dan', 'pengalaman ajaran islam serta budaya bangsa'],
    ];
@endphp
<section class="program-vision-hero" aria-labelledby="program-title">
    <div class="container">
        <nav class="program-breadcrumb" aria-label="Jejak halaman"><a href="{{ route('home') }}">BERANDA</a><span aria-hidden="true">/</span><span aria-current="page">PROGRAM BELAJAR</span></nav>
        <h1 id="program-title">Visi - Misi</h1>
        <h2>Visi Madrasah Ibtidaiyah Al-Inayah.</h2>
        <div class="program-vision-copy">@if($vision){!! nl2br(e($vision->body ?: $vision->summary ?: $vision->title)) !!}@else“Sekolah Islam yang Unggul dan Berprestasi Berlandaskan pada Nilai-Nilai Keimanan dan<br class="program-quote-break"> Ketaqwaan”@endif</div>
    </div>
</section>

<section class="program-missions-section" aria-labelledby="program-missions-title">
    <div class="container">
        <h2 id="program-missions-title">Misi Madrasah Ibtidaiyah Al-Inayah.</h2>
        <ol class="program-missions">
            @if($missions->count())
                @foreach($missions as $mission)
                    <li><span class="program-mission-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><div class="program-mission-copy"><h3>{{ $mission->title }}</h3>@if($mission->body || $mission->summary)<p>{!! nl2br(e($mission->body ?: $mission->summary)) !!}</p>@endif</div></li>
                @endforeach
            @else
                @foreach($referenceMissions as [$firstLine, $secondLine])
                    <li><span class="program-mission-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><div class="program-mission-copy"><h3>{{ $firstLine }}<br class="program-mission-break"> {{ $secondLine }}</h3></div></li>
                @endforeach
            @endif
        </ol>
    </div>
</section>

<section class="program-values-section" aria-labelledby="program-values-title">
    <div class="container">
        <p class="program-eyebrow">SEHARI PENUH MAKNA</p>
        <h2 id="program-values-title">Nilai yang tumbuh bersama setiap langkah.</h2>
        <ol class="program-values">
            @foreach(['Keimanan & Ketakwaan', 'Prestasi & Keunggulan', 'Akhlak Mulia', 'Kreativitas & Kemandirian'] as $value)
                <li><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $value }}</h3></li>
            @endforeach
        </ol>
    </div>
</section>
@endsection
