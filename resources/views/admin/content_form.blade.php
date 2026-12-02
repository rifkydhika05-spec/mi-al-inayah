@extends('layouts.admin')
@php
    $names = ['profile'=>'Profil Sekolah','ppdb'=>'Informasi PPDB','news'=>'Berita','announcements'=>'Pengumuman','teachers'=>'Data Guru','achievements'=>'Prestasi','facilities'=>'Fasilitas','extracurricular'=>'Ekstrakurikuler','gallery'=>'Album Galeri'];
    $name = $names[$module] ?? \App\Support\School::MODULES[$module];
    $single = in_array($module, ['profile','ppdb'], true);
    $formTitle = $single ? $name : ($item ? 'Kelola '.strtolower($name) : 'Tambah '.strtolower($name));
    $titleLabel = ['profile'=>'Nama sekolah','ppdb'=>'Judul informasi PPDB','teachers'=>'Nama guru','gallery'=>'Judul album','facilities'=>'Nama fasilitas','extracurricular'=>'Nama kegiatan','achievements'=>'Nama prestasi','announcements'=>'Judul pengumuman','news'=>'Judul berita'];
    $categoryLabel = ['profile'=>'Lokasi','teachers'=>'Jabatan','achievements'=>'Kategori prestasi','news'=>'Kategori berita','announcements'=>'Kategori pengumuman','gallery'=>'Kategori album','facilities'=>'Kategori fasilitas'];
@endphp
@section('title', $formTitle)
@section('subtitle', $single ? 'Perbarui informasi yang ditampilkan kepada pengunjung website.' : 'Lengkapi informasi berikut lalu simpan perubahan.')
@section('action')<a class="ad-button ad-button-secondary" href="{{ $single ? route('admin.dashboard') : route('admin.contents', $module) }}">← Kembali</a>@endsection
@section('content')
<div class="ad-form-layout">
    <div>
        <section class="ad-form-panel">
            <h2>{{ $single ? 'Informasi sekolah' : 'Informasi utama' }}</h2>
            <form class="form" method="post" enctype="multipart/form-data" action="{{ $item ? route('admin.contents.update', [$module,$item->id]) : route('admin.contents.store', $module) }}">
                @csrf @if($item) @method('PUT') @endif
                <label>{{ $titleLabel[$module] ?? 'Judul / nama' }}<input name="title" value="{{ old('title', $item->title ?? '') }}" required maxlength="255">@error('title')<small class="field-error">{{ $message }}</small>@enderror</label>
                <div class="form-grid">
                    <label>{{ $categoryLabel[$module] ?? 'Kategori / jabatan' }}<input name="category" value="{{ old('category', $item->category ?? '') }}" placeholder="Opsional"></label>
                    <label>Informasi tambahan<input name="extra" value="{{ old('extra', $item->extra ?? '') }}" placeholder="Opsional"></label>
                </div>
                <label>Ringkasan singkat<textarea name="summary" rows="3" maxlength="500" placeholder="Gambaran singkat yang tampil di website">{{ old('summary', $item->summary ?? '') }}</textarea></label>
                <label>{{ $module === 'profile' ? 'Cerita dan profil sekolah' : ($module === 'ppdb' ? 'Informasi pendaftaran' : 'Isi / deskripsi') }}<textarea name="body" rows="8" placeholder="Tulis informasi yang ingin disampaikan">{{ old('body', $item->body ?? '') }}</textarea></label>
                <div class="form-grid">
                    <label>Foto utama (JPG/PNG/WebP)<input type="file" name="image" accept="image/jpeg,image/png,image/webp">@error('image')<small class="field-error">{{ $message }}</small>@enderror</label>
                    <label>Alt teks foto<input name="image_alt" value="{{ old('image_alt', $item->image_alt ?? '') }}" placeholder="Jelaskan isi foto"></label>
                </div>
                <div class="form-grid">
                    <label>Status<select name="status">@foreach(['draft'=>'Draf','published'=>'Terbit','scheduled'=>'Terjadwal','archived'=>'Arsip'] as $value=>$label)<option value="{{ $value }}" @selected(old('status', $item->status ?? 'draft') === $value)>{{ $label }}</option>@endforeach</select></label>
                    <label>Terbit pada<input type="datetime-local" name="publish_at" value="{{ old('publish_at', isset($item->publish_at) ? str_replace(' ', 'T', substr($item->publish_at, 0, 16)) : '') }}"></label>
                </div>
                <details class="ad-extra-fields"><summary>Pengaturan lanjutan</summary>
                    <div class="form-grid">
                        <label>Slug (opsional)<input name="slug" value="{{ old('slug', $item->slug ?? '') }}" placeholder="Dibuat dari judul"></label>
                        <label>Urutan<input type="number" name="sort_order" min="0" value="{{ old('sort_order', $item->sort_order ?? 0) }}"></label>
                        <label>Tanggal mulai<input type="date" name="starts_at" value="{{ old('starts_at', $item->starts_at ?? '') }}"></label>
                        <label>Tanggal selesai<input type="date" name="ends_at" value="{{ old('ends_at', $item->ends_at ?? '') }}"></label>
                        @if($module === 'organization')<label>Jabatan atasan<select name="parent_id"><option value="">Tingkat tertinggi</option>@foreach($parents as $parent)<option value="{{ $parent->id }}" @selected(old('parent_id', $item->parent_id ?? '') == $parent->id)>{{ $parent->category ?: $parent->title }} · {{ $parent->title }}</option>@endforeach</select></label>@endif
                        <label>Lampiran PDF<input type="file" name="attachment" accept="application/pdf"></label>
                    </div>
                    <label class="check"><input type="checkbox" name="featured" value="1" @checked(old('featured', $item->featured ?? false))> Pilihan untuk beranda</label>
                </details>
                <div class="ad-form-actions"><button class="ad-button" type="submit">Simpan Perubahan</button><a class="ad-button ad-button-secondary" href="{{ $single ? route('admin.dashboard') : route('admin.contents', $module) }}">Batal</a></div>
            </form>
        </section>
        @if($item && $module === 'facilities' && $item->status === 'published' && (!$item->publish_at || \Illuminate\Support\Carbon::parse($item->publish_at)->lte(now())))
            <a class="ad-button ad-button-secondary" style="margin-top:13px" href="{{ route('public.facilities.detail', $item->slug) }}" target="_blank" rel="noopener noreferrer">Lihat detail fasilitas ↗</a>
        @endif
        @if($item && in_array($module, ['gallery','facilities'], true))
            <section class="ad-form-panel" style="margin-top:13px"><h2>Foto tambahan</h2><p>Tambahkan dokumentasi untuk album atau fasilitas ini.</p>
                <form class="form" method="post" enctype="multipart/form-data" action="{{ route('admin.contents.media.store', [$module,$item->id]) }}">@csrf
                    <label>Pilih sampai 10 foto (masing-masing maks. 5 MB)<input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple required></label>
                    <label>Alt teks bersama<input name="alt_text" placeholder="Deskripsi foto untuk aksesibilitas"></label>
                    <button class="ad-button" type="submit">Unggah Foto</button>
                </form>
                @if($media->isNotEmpty())<div class="admin-media-grid">@foreach($media as $photo)<div><img src="{{ asset('storage/'.$photo->path) }}" alt="{{ $photo->alt_text ?: $item->title }}"><form method="post" action="{{ route('admin.contents.media.delete', [$module,$item->id,$photo->id]) }}" onsubmit="return confirm('Hapus foto ini?')">@csrf @method('DELETE')<button class="text-button danger" type="submit">Hapus foto</button></form></div>@endforeach</div>@endif
            </section>
        @endif
    </div>
    <aside class="ad-form-side" aria-label="Panduan dan pratinjau">
        <div class="ad-card ad-help-card"><h2>Panduan pengisian</h2><p>Pastikan informasi mudah dibaca, akurat, dan sesuai dengan kegiatan madrasah.</p><ul><li>Gunakan judul yang singkat dan jelas.</li><li>Simpan sebagai Draf jika belum siap tampil.</li><li>Periksa kembali sebelum dipublikasikan.</li></ul></div>
        @if($module === 'profile')
            <div class="ad-card"><h2>Logo madrasah</h2><div class="ad-preview">@if(\App\Support\School::setting('school_logo'))<img src="{{ asset('storage/'.\App\Support\School::setting('school_logo')) }}" alt="Logo sekolah">@else<span class="ad-crest" role="img" aria-label="Logo MI Al-Inayah"></span>@endif</div><p>Logo dan kontak resmi dapat diperbarui di pengaturan website.</p>@if(auth()->user()->role === 'Administrator')<a class="ad-button ad-button-secondary" href="{{ route('admin.settings') }}">Lihat pengaturan</a>@endif</div>
        @elseif($module === 'ppdb')
            <div class="ad-card"><h2>Pratinjau informasi publik</h2><p>Tahun ajaran {{ \App\Support\School::setting('ppdb_year', 'belum diatur') }}</p><div class="ad-preview" style="background:#3168ff;color:#fff;font-weight:800">{{ \App\Support\School::setting('ppdb_status', 'Belum dibuka') }}</div><p>Status, tahun ajaran, dan kontak pendaftaran diatur secara terpisah.</p>@if(auth()->user()->role === 'Administrator')<a class="ad-button ad-button-secondary" href="{{ route('admin.settings') }}">Atur PPDB</a>@endif</div>
        @else
            <div class="ad-card"><h2>Foto utama</h2><div class="ad-preview">@if($item && $item->image_path)<img src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->image_alt ?: $item->title }}" style="width:100%;height:110px;object-fit:cover">@else<span style="font-size:9px;color:#9b91a4">Belum ada foto</span>@endif</div><p>Gunakan foto asli sekolah dengan kualitas yang baik.</p></div>
        @endif
    </aside>
</div>
@endsection
