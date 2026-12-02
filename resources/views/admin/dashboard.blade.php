@extends('layouts.admin')
@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan website sekolah berdasarkan data yang tersimpan.')
@section('action')<a class="p3l-admin-primary" href="{{ route('admin.contents.create', 'news') }}">+ Tulis Berita</a>@endsection
@section('content')
<div class="ad-dashboard">
    <div class="p3l-welcome"><div><h2>Selamat Datang, {{ auth()->user()->name }}! 👋</h2><p>Informasi yang terawat membantu orang tua tetap dekat dengan sekolah.</p></div><span>Website lokal aktif</span></div>
    <div class="p3l-dashboard-stats">@foreach($stats as $label=>$count)<div class="p3l-dashboard-stat"><span>{{ $label }}</span><strong>{{ number_format($count,0,',','.') }}</strong><small>Data saat ini</small></div>@endforeach</div>
    <div class="p3l-dashboard-main">
        <div class="p3l-dashboard-left">
            <section class="p3l-dashboard-panel p3l-analytics"><h2>Kunjungan website</h2><p>Statistik pengunjung belum tersedia. Grafik akan tampil setelah sistem pelacakan disiapkan.</p><div class="p3l-chart-placeholder" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span><span></span></div><div class="p3l-analytics-unavailable">Data belum tersedia</div></section>
            <section class="p3l-dashboard-panel"><div class="p3l-panel-heading"><h2>Konten terbaru</h2><a href="{{ route('admin.contents', 'news') }}">Lihat semua →</a></div><div class="p3l-recent-list">@forelse($recentContents as $content)<div><span><strong>{{ $content->title }}</strong><small>{{ \App\Support\School::MODULES[$content->module] ?? $content->module }}</small></span><span class="p3l-content-status {{ $content->status }}">{{ ['published'=>'Terbit','draft'=>'Draf','scheduled'=>'Terjadwal','archived'=>'Arsip'][$content->status] ?? $content->status }}</span></div>@empty<p>Belum ada konten. Mulai dengan menulis berita atau mengisi profil sekolah.</p>@endforelse</div></section>
        </div>
        <div class="p3l-dashboard-right">
            <section class="p3l-dashboard-ppdb"><h2>PPDB {{ \App\Support\School::setting('ppdb_year') ?: 'Tahun Ajaran Mendatang' }}</h2><span>{{ \App\Support\School::setting('ppdb_status', 'Belum dibuka') }}</span><p>Status dan informasi pendaftaran yang tampil di website publik.</p><a href="{{ auth()->user()->role === 'Administrator' ? route('admin.settings') : route('admin.contents', 'ppdb') }}">Kelola informasi PPDB →</a></section>
            <section class="p3l-dashboard-panel"><h2>Mulai dari sini</h2><ol class="p3l-quick-list"><li><a href="{{ route('admin.contents.create', 'news') }}"><strong>Tulis kabar terbaru</strong><small>Berita & Artikel →</small></a></li><li><a href="{{ route('admin.contents', 'profile') }}"><strong>Perbarui profil sekolah</strong><small>Profil Sekolah →</small></a></li><li><a href="{{ route('admin.contents', 'gallery') }}"><strong>Unggah dokumentasi</strong><small>Galeri →</small></a></li></ol></section>
            <section class="p3l-dashboard-panel"><h2>Aktivitas terbaru</h2>@forelse($logs->take(3) as $log)<p class="log-line">{{ $log->action }}<small>{{ $log->created_at }}</small></p>@empty<p>Belum ada aktivitas.</p>@endforelse</section>
        </div>
    </div>
</div>
@endsection
