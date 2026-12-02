@extends('layouts.public')
@section('title', 'Beranda')
@section('body-class', 'home-page')
@section('head')
<link rel="stylesheet" href="{{ asset('assets/home.css') }}?v={{ filemtime(public_path('assets/home.css')) }}">
@endsection
@section('content')
<section class="home-hero has-photo" style="--home-photo:url('{{ $banner && $banner->image_path ? asset('storage/'.$banner->image_path) : asset('assets/school/school-entrance.png') }}')">
    <div class="container home-hero-inner">
        <h1>@if($banner){{ $banner->title }}@else Selamat Datang<br>di MI AL-INAYAH @endif</h1>
        <p>{{ $banner->summary ?? 'Membentuk generasi berilmu, berakhlak mulia, dan siap meraih masa depan.' }}</p>
        <div class="home-hero-actions"><a href="{{ route('public.facilities') }}" class="home-button blue">Lihat Fasilitas</a><a href="{{ route('public.achievements') }}" class="home-button yellow">Prestasi Kami</a></div>
    </div>
</section>
<section class="home-ppdb"><div class="container">
    <div><span class="home-badge">Status: {{ \App\Support\School::setting('ppdb_status', 'Belum dibuka') }}</span><h2>PPDB {{ \App\Support\School::setting('ppdb_year') ?: 'Tahun Ajaran Mendatang' }}</h2><p>Informasi pendaftaran peserta didik baru.</p></div>
    <a class="home-button yellow" href="{{ route('public.ppdb') }}">Halaman PPDB</a>
</div></section>
<section class="home-intro"><div class="container home-intro-grid">
    <div class="home-intro-photo">
        @if($intro && $intro->image_path)<img src="{{ asset('storage/'.$intro->image_path) }}" alt="{{ $intro->image_alt ?: $intro->title }}" loading="lazy">@else<img src="{{ asset('assets/school/school-activities.png') }}" alt="Guru mendampingi siswa MI Al-Inayah bermain bersama di halaman sekolah" width="995" height="768" loading="lazy">@endif
        <span>Belajar bersama, tumbuh bersama.</span>
    </div>
    <div class="home-intro-copy"><p class="home-eyebrow">SALAM KENAL, KAMI MI AL-INAYAH</p><h2>Sekolah yang terasa<br>seperti rumah kedua.</h2><p>Masa sekolah dasar bukan hanya tentang nilai. Ini tentang rasa ingin tahu, persahabatan, dan kebiasaan baik yang dibawa hingga dewasa.</p><p>Di MI Al-Inayah, ilmu dan nilai Islam berjalan beriringan dalam pengalaman belajar yang hangat dan bermakna.</p></div>
</div></section>
<section class="home-explore"><div class="container"><h2>Jelajahi</h2><div class="home-explore-grid">
    @foreach([
        ['Guru dan Tenaga Pendidik','Kenali pengajar kami.','public.teachers','blue','Guru dan Tenaga Pendidik'],
        ['Data Siswa','Ringkasan siswa per kelas.','public.students','yellow','Data Siswa'],
        ['Prestasi','Pencapaian siswa dan sekolah.','public.achievements','purple','Prestasi'],
        ['Fasilitas','Lingkungan belajar sekolah.','public.facilities','pink','Fasilitas'],
        ['Jadwal Sekolah','Jadwal pelajaran dan agenda.','public.schedule','mint','Jadwal Sekolah']
    ] as $card)
    <a class="home-explore-card {{ $card[3] }}" href="{{ route($card[2]) }}"><div class="home-explore-art" aria-hidden="true">{{ $card[4] }}</div><div class="home-explore-card-copy"><h3>{{ $card[0] }}</h3><p>{{ $card[1] }}</p></div></a>
    @endforeach
</div></div></section>
<section class="home-uniforms"><div class="container"><p class="home-eyebrow">PANDUAN SERAGAM SEKOLAH</p><h2>Jadwal seragam sekolah</h2><p class="home-section-description">Tampil rapi dan bersahaja, setiap hari.</p>
    @php
        $uniformPhotos = [
            'Senin' => 'uniform-monday.png',
            'Selasa' => 'uniform-tuesday.png',
            'Rabu' => 'uniform-wednesday.png',
            'Kamis' => 'uniform-thursday.png',
            'Jumat' => 'uniform-friday.png',
            'Olahraga' => 'uniform-sports.png',
        ];
    @endphp
    <div class="home-uniform-grid">
        @if($uniforms->count())
            @foreach($uniforms as $uniform)
                <a class="home-uniform-card" href="{{ route('public.detail', ['uniforms', $uniform->slug]) }}">
                    @if($uniform->image_path)
                        <img src="{{ asset('storage/'.$uniform->image_path) }}" alt="{{ $uniform->image_alt ?: $uniform->title }}" loading="lazy">
                    @else
                        @php
                            $matchingDay = collect(array_keys($uniformPhotos))->first(fn ($day) => str_contains(strtolower($uniform->title), strtolower($day)));
                        @endphp
                        @if($matchingDay)
                            <img src="{{ asset('assets/school/'.$uniformPhotos[$matchingDay]) }}" alt="Contoh seragam {{ $matchingDay }} MI Al-Inayah" loading="lazy">
                        @else
                            <div class="home-uniform-empty">Foto seragam belum tersedia</div>
                        @endif
                    @endif
                    <h3>{{ $uniform->title }}</h3><p>{{ $uniform->category ?: 'Panduan seragam sekolah' }}</p>
                </a>
            @endforeach
        @else
            @foreach($uniformPhotos as $day => $photo)<a class="home-uniform-card" href="{{ route('public.listing', 'uniforms') }}"><img src="{{ asset('assets/school/'.$photo) }}" alt="Contoh seragam {{ $day }} MI Al-Inayah" loading="lazy"><h3>{{ $day }}</h3><p>{{ $day === 'Olahraga' ? 'Seragam olahraga' : 'Seragam sekolah' }}</p></a>@endforeach
        @endif
    </div>
</div></section>
<section class="home-greeting"><div class="container home-greeting-grid">
    <div class="home-principal"><p class="home-eyebrow">KEPALA SEKOLAH</p><h3>{{ $greeting->title ?? 'MI Al-Inayah' }}</h3>@if($greeting && $greeting->image_path)<img src="{{ asset('storage/'.$greeting->image_path) }}" alt="{{ $greeting->image_alt ?: $greeting->title }}" loading="lazy">@else<img src="{{ asset('assets/school/principal.png') }}" alt="Kepala sekolah MI Al-Inayah" width="238" height="366" loading="lazy">@endif</div>
    <div class="home-greeting-copy"><p class="home-eyebrow">ASSALAMUALAIKUM WR. WB.</p>@if($greeting)<div>{!! nl2br(e($greeting->body)) !!}</div>@else<p>Selamat datang di website MI Al-Inayah. Melalui ruang ini, kami berbagi informasi, kegiatan, dan cerita tentang keseharian madrasah.</p><p>Kami percaya bahwa pendidikan adalah perjalanan bersama antara sekolah, siswa, dan orang tua. Dengan suasana belajar yang hangat, kami mendampingi anak-anak untuk tumbuh dalam ilmu dan akhlak.</p><p>Mari mengenal lebih dekat lingkungan belajar dan keluarga besar MI Al-Inayah.</p>@endif</div>
</div></section>
@endsection
