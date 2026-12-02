@extends('layouts.public')
@section('title', 'Pendaftaran Siswa Baru')
@section('body-class', 'ppdb-page')
@section('head')
<link rel="stylesheet" href="{{ asset('assets/ppdb.css') }}?v={{ filemtime(public_path('assets/ppdb.css')) }}">
@endsection
@section('content')
@php
    $ppdbStatus = \App\Support\School::setting('ppdb_status', 'Belum dibuka');
    $ppdbPeriod = \App\Support\School::setting('ppdb_period');
    $externalRegistration = \App\Support\School::setting('ppdb_external_url');
@endphp
<section class="ppdb-banner" aria-label="Penerimaan murid baru MI Al-Inayah">
    <img src="{{ asset('assets/school/ppdb-banner.png') }}" width="2011" height="768" alt="PMB: Penerimaan murid baru Madrasah Ibtidaiyah Al-Inayah, bersama keluarga besar madrasah" fetchpriority="high">
</section>

<section class="ppdb-intro" aria-labelledby="ppdb-title"><div class="container">
    <p class="ppdb-eyebrow">PENERIMAAN PESERTA DIDIK BARU</p>
    <h1 id="ppdb-title">Pendaftaran siswa baru MI Al-Inayah</h1>
    <p>Kenali alurnya, siapkan persyaratannya, dan konsultasikan kebutuhan putra-putri Anda bersama madrasah.</p>
</div></section>

<section class="ppdb-requirements" aria-labelledby="ppdb-requirements-title"><div class="container ppdb-requirements-grid">
    <div class="ppdb-requirements-card">
        <h2 id="ppdb-requirements-title">Persyaratan pendaftaran</h2>
        <p>Daftar awal untuk membantu persiapan Anda.</p>
        <ul>
            @foreach(['Identitas calon murid', 'Kartu keluarga & akta kelahiran', 'Identitas orang tua/wali', 'Dokumen pendukung sesuai arahan'] as $requirement)<li><span aria-hidden="true">✓</span>{{ $requirement }}</li>@endforeach
        </ul>
    </div>
    <div class="ppdb-transparency"><h2>Informasi yang transparan</h2><p>Jadwal, rincian biaya, dan formulir resmi akan diinformasikan langsung oleh madrasah. Silakan berkonsultasi sebelum mengambil keputusan.</p><strong>Jadwal, kuota, dan biaya mengacu<br>informasi resmi madrasah.</strong></div>
</div></section>

@if($items->count())
<section class="ppdb-official"><div class="container">
    <p class="ppdb-eyebrow">INFORMASI RESMI MADRASAH</p>
    @foreach($items as $item)
        <article><h2>{{ $item->title }}</h2>@if($item->summary)<p>{{ $item->summary }}</p>@endif<div>{!! nl2br(e($item->body)) !!}</div>@if($item->attachment_path)<a href="{{ asset('storage/'.$item->attachment_path) }}" download>Unduh brosur PDF <span aria-hidden="true">↓</span></a>@endif</article>
    @endforeach
</div></section>
@endif

<section class="ppdb-process" aria-labelledby="ppdb-process-title"><div class="container">
    <p class="ppdb-eyebrow">MUDAH, HANGAT, TERARAH</p>
    <h2 id="ppdb-process-title">Alur pendaftaran</h2>
    <ol class="ppdb-process-steps">
        @foreach([
            ['Kenalan dulu', 'Pelajari madrasah dan konsultasikan kebutuhan anak.'],
            ['Siapkan dokumen', 'Lengkapi berkas berdasarkan arahan panitia.'],
            ['Ikuti prosesnya', 'Ikuti petunjuk dan tahapan penerimaan madrasah.'],
            ['Selamat bergabung', 'Lengkapi administrasi dan bersiap menjadi keluarga madrasah.'],
        ] as [$title, $description])
            <li><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $title }}</h3><p>{{ $description }}</p></li>
        @endforeach
    </ol>
    <div class="ppdb-invitation"><h2>Yuk, bergabung bersama MI Al-Inayah!</h2><p>Pendaftaran dan konsultasi dapat dilakukan lebih mudah melalui WhatsApp pihak madrasah.</p></div>
    <div class="ppdb-whatsapp">
        <span class="ppdb-whatsapp-symbol" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 11.5a8 8 0 0 1-11.8 7L4 20l1.4-4.2A8 8 0 1 1 20 11.5Z"/><path d="M9 7.5c-.8 0-1.3.8-1 1.8.8 3.1 2.7 5 5.8 5.9 1 .3 1.8-.2 1.8-1l-2-1.1-1.1 1c-1.5-.7-2.4-1.7-3-3.1l.9-1.1L9 7.5Z"/></svg></span>
        <div class="ppdb-whatsapp-copy"><h3>Konsultasi PPDB</h3><p>Tanyakan persyaratan, biaya, dan jadwal kunjungan.</p></div>
        @if($whatsappUrl)
            <a class="ppdb-whatsapp-button" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Daftar melalui WhatsApp admin PPDB MI Al-Inayah, buka chat di tab baru"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M20 11.5a8 8 0 0 1-11.8 7L4 20l1.4-4.2A8 8 0 1 1 20 11.5Z"/><path d="m9 8 1 2-1 1c.6 1.4 1.6 2.4 3 3l1-1 2 1"/></svg>Daftar melalui WhatsApp <span aria-hidden="true">↗</span></a>
        @else
            <a class="ppdb-whatsapp-button" href="{{ route('public.contact') }}">Hubungi sekolah <span aria-hidden="true">↗</span></a>
        @endif
    </div>
    @if($externalRegistration)<a class="ppdb-external-link" href="{{ $externalRegistration }}" target="_blank" rel="noopener noreferrer">Tautan resmi pendaftaran <span aria-hidden="true">↗</span></a>@endif
</div></section>

<section class="ppdb-faq" aria-labelledby="ppdb-faq-title"><div class="container">
    <p class="ppdb-eyebrow">MASIH ADA PERTANYAAN?</p>
    <h2 id="ppdb-faq-title">Pertanyaan orang tua</h2>
    <div class="ppdb-faq-list">
        <details open name="ppdb-questions"><summary>Kapan pendaftaran dibuka?</summary><div>@if($ppdbPeriod)Periode pendaftaran: {{ $ppdbPeriod }}. @endif Status saat ini: {{ $ppdbStatus }}. Jadwal resmi akan diumumkan oleh madrasah. Hubungi tim pendaftaran untuk mendapatkan kabar terbaru.</div></details>
        <details name="ppdb-questions"><summary>Bagaimana mengetahui biaya sekolah?</summary><div>Silakan hubungi panitia PPDB untuk mendapatkan rincian biaya dan ketentuan terbaru secara langsung.</div></details>
        <details name="ppdb-questions"><summary>Bisakah berkunjung sebelum mendaftar?</summary><div>Tentu, silakan konsultasikan jadwal kunjungan dengan panitia agar pihak madrasah dapat mendampingi Anda.</div></details>
        <details name="ppdb-questions"><summary>Ke mana saya bisa berkonsultasi?</summary><div>@if($whatsappUrl)Anda dapat <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">menghubungi admin PPDB melalui WhatsApp</a> untuk menanyakan persyaratan dan alur pendaftaran.@else Silakan <a href="{{ route('public.contact') }}">hubungi sekolah</a> untuk informasi pendaftaran.@endif</div></details>
    </div>
</div></section>
@endsection
