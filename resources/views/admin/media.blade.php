@extends('layouts.admin')
@section('title', 'Manajemen Media')
@section('subtitle', 'Kumpulan foto yang digunakan dalam dokumentasi sekolah.')
@section('action')<a class="p3l-admin-primary" href="{{ route('admin.contents.create', 'gallery') }}">+ Unggah Media</a>@endsection
@section('content')
    <div class="ad-toolbar"><span class="ad-toolbar-note">{{ $media->total() }} foto dokumentasi tersimpan</span><a class="ad-button ad-button-secondary" href="{{ route('admin.contents', 'gallery') }}">Lihat album galeri</a></div>
    <div class="ad-gallery-grid">
        @forelse($media as $photo)
            <article class="ad-gallery-card"><img src="{{ asset('storage/'.$photo->path) }}" alt="{{ $photo->alt_text ?: $photo->content_title }}" loading="lazy"><h2>{{ $photo->content_title }}</h2><p>{{ $photo->alt_text ?: 'Foto dokumentasi madrasah' }}</p><div class="ad-gallery-card-footer"><span class="ad-toolbar-note">{{ \App\Support\School::MODULES[$photo->content_module] ?? $photo->content_module }}</span><a href="{{ route('admin.contents.edit', [$photo->content_module,$photo->owner_id]) }}">Kelola →</a></div></article>
        @empty
            <div class="ad-card"><h2>Belum ada foto tambahan</h2><p>Tambahkan foto melalui album Galeri atau Fasilitas.</p></div>
        @endforelse
    </div>
    <div class="ad-pagination">{{ $media->links() }}</div>
@endsection
