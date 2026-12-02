@extends('layouts.admin')
@php
    $titles = ['news'=>'Berita & Artikel','announcements'=>'Pengumuman','teachers'=>'Data Guru','achievements'=>'Prestasi','facilities'=>'Fasilitas','extracurricular'=>'Ekstrakurikuler','gallery'=>'Galeri'];
    $title = $titles[$module] ?? \App\Support\School::MODULES[$module];
    $isGallery = in_array($module, ['gallery','facilities'], true);
    $actionLabel = ['news'=>'Tulis Berita','announcements'=>'Pengumuman','teachers'=>'Tambah Guru','achievements'=>'Tambah Prestasi','facilities'=>'Tambah Fasilitas','extracurricular'=>'Tambah Kegiatan','gallery'=>'Buat Album'];
@endphp
@section('title', $title)
@section('subtitle', 'Kelola '.strtolower($title).' yang ditampilkan di website madrasah.')
@section('action')<a class="p3l-admin-primary" href="{{ route('admin.contents.create', $module) }}">+ {{ $actionLabel[$module] ?? 'Tambah Konten' }}</a>@endsection
@section('content')
    <div class="ad-metrics" aria-label="Ringkasan {{ $title }}">
        <div class="ad-metric"><span>Total {{ strtolower($title) }}</span><strong>{{ number_format($summary['total'],0,',','.') }}</strong><small>Seluruh data</small></div>
        <div class="ad-metric"><span>Terbit</span><strong>{{ number_format($summary['published'],0,',','.') }}</strong><small>Tampil di website</small></div>
        <div class="ad-metric"><span>Draf</span><strong>{{ number_format($summary['draft'],0,',','.') }}</strong><small>Belum dipublikasikan</small></div>
    </div>
    <nav class="ad-tabs" aria-label="Filter status konten">
        <a class="{{ request('status') ? '' : 'active' }}" href="{{ route('admin.contents', ['module'=>$module, 'q'=>request('q')]) }}">Semua</a>
        <a class="{{ request('status') === 'published' ? 'active' : '' }}" href="{{ route('admin.contents', ['module'=>$module, 'status'=>'published', 'q'=>request('q')]) }}">Terbit</a>
        <a class="{{ request('status') === 'draft' ? 'active' : '' }}" href="{{ route('admin.contents', ['module'=>$module, 'status'=>'draft', 'q'=>request('q')]) }}">Draf</a>
    </nav>
    <form method="get" class="ad-toolbar" role="search">
        <div class="ad-search"><input name="q" value="{{ request('q') }}" placeholder="Cari {{ strtolower($title) }}..." aria-label="Cari {{ strtolower($title) }}"><select name="status" aria-label="Filter status"><option value="">Semua status</option>@foreach(['published'=>'Terbit','draft'=>'Draf','scheduled'=>'Terjadwal','archived'=>'Arsip'] as $value=>$label)<option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>@endforeach</select><button type="submit">Cari</button></div>
        <span class="ad-toolbar-note">{{ $items->total() }} hasil ditemukan</span>
    </form>
    @if($isGallery)
        <div class="ad-gallery-grid">
            @forelse($items as $item)
                <article class="ad-gallery-card">
                    @if($item->image_path)<img src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->image_alt ?: $item->title }}" loading="lazy">@else<div class="ad-image-fallback">Belum ada foto utama</div>@endif
                    <h2>{{ $item->title }}</h2><p>{{ $item->category ?: ($item->summary ?: 'Dokumentasi madrasah') }}</p>
                    <div class="ad-gallery-card-footer"><span class="status-chip {{ $item->status }}">{{ ['published'=>'Terbit','draft'=>'Draf','scheduled'=>'Terjadwal','archived'=>'Arsip'][$item->status] ?? $item->status }}</span><a href="{{ route('admin.contents.edit', [$module,$item->id]) }}">Kelola →</a></div>
                </article>
            @empty
                <div class="ad-card"><h2>Belum ada {{ strtolower($title) }}</h2><p>Tambahkan konten pertama melalui tombol di atas.</p></div>
            @endforelse
        </div>
    @else
        <div class="ad-table-wrap"><table class="ad-table"><thead><tr><th>Judul / Nama</th><th>Kategori</th><th>Tanggal</th><th>Status</th><th style="text-align:right">Aksi</th></tr></thead><tbody>
            @forelse($items as $item)
                <tr>
                    <td>{{ $item->title }}@if($item->summary)<small>{{ \Illuminate\Support\Str::limit($item->summary, 65) }}</small>@endif</td>
                    <td>{{ $item->category ?: '—' }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($item->updated_at)->translatedFormat('d M Y') }}</td>
                    <td><span class="status-chip {{ $item->status }}">{{ ['published'=>'Terbit','draft'=>'Draf','scheduled'=>'Terjadwal','archived'=>'Arsip'][$item->status] ?? $item->status }}</span></td>
                    <td><div class="row-actions"><a href="{{ route('admin.contents.edit', [$module,$item->id]) }}">Ubah</a>@if($item->status === 'published')<a href="{{ route('public.detail', [$module,$item->slug]) }}" target="_blank" rel="noopener">Lihat</a>@endif<form method="post" action="{{ route('admin.contents.delete', [$module,$item->id]) }}" onsubmit="return confirm('Hapus konten ini?')">@csrf @method('DELETE')<button class="text-button danger" type="submit">Hapus</button></form></div></td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada {{ strtolower($title) }}. Tambahkan konten pertama melalui tombol di atas.</td></tr>
            @endforelse
        </tbody></table></div>
    @endif
    <div class="ad-pagination">{{ $items->links() }}</div>
    <div class="ad-tip"><strong>Catatan pengelolaan</strong>Konten berstatus Terbit akan tampil di website. Simpan sebagai Draf jika belum siap dipublikasikan.</div>
@endsection
