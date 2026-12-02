@extends('layouts.admin')
@section('title', 'Pengaturan Website')
@section('subtitle', 'Identitas, kontak, dan publikasi website sekolah.')
@section('action')<button class="p3l-admin-primary" type="submit" form="settings-form">Simpan Perubahan</button>@endsection
@section('content')
<div class="ad-form-layout"><section class="ad-form-panel"><h2>Identitas website</h2>
    <form class="form" id="settings-form" method="post" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}">@csrf @method('PUT')
        <div class="ad-settings-section">
            <label>Nama resmi sekolah<input name="school_name" value="{{ old('school_name', \App\Support\School::setting('school_name', 'MI Al-Inayah Jakarta Timur')) }}" required></label>
            <label>Slogan sekolah<input name="school_tagline" value="{{ old('school_tagline', \App\Support\School::setting('school_tagline')) }}"></label>
            <label>Alamat sekolah<textarea name="school_address" rows="2">{{ old('school_address', \App\Support\School::setting('school_address')) }}</textarea></label>
            <div class="form-grid"><label>Email resmi<input type="email" name="school_email" value="{{ old('school_email', \App\Support\School::setting('school_email')) }}"></label><label>Telepon<input name="school_phone" value="{{ old('school_phone', \App\Support\School::setting('school_phone')) }}"></label></div>
            <label>Nomor WhatsApp sekolah<input name="school_whatsapp" value="{{ old('school_whatsapp', \App\Support\School::setting('school_whatsapp')) }}" placeholder="628..."></label>
            <label>Logo sekolah (JPG/PNG/WebP, maks. 5 MB)<input type="file" name="school_logo_file" accept="image/jpeg,image/png,image/webp">@error('school_logo_file')<small class="field-error">{{ $message }}</small>@enderror</label>
        </div>
        <div class="ad-settings-section"><h3>Informasi pendaftaran</h3>
            <div class="form-grid"><label>Tahun ajaran PPDB<input name="ppdb_year" value="{{ old('ppdb_year', \App\Support\School::setting('ppdb_year')) }}"></label><label>Status PPDB<select name="ppdb_status">@foreach(['Belum dibuka','Dibuka','Ditutup'] as $status)<option @selected(old('ppdb_status', \App\Support\School::setting('ppdb_status','Belum dibuka')) === $status)>{{ $status }}</option>@endforeach</select></label></div>
            <label>Periode pendaftaran<input name="ppdb_period" value="{{ old('ppdb_period', \App\Support\School::setting('ppdb_period')) }}"></label>
            <label>URL pendaftaran eksternal resmi<input type="url" name="ppdb_external_url" value="{{ old('ppdb_external_url', \App\Support\School::setting('ppdb_external_url')) }}"></label>
        </div>
        <div class="ad-settings-section"><h3>Tautan sekolah</h3><div class="form-grid"><label>URL peta<input type="url" name="maps_url" value="{{ old('maps_url', \App\Support\School::setting('maps_url')) }}"></label><label>URL Instagram<input type="url" name="instagram" value="{{ old('instagram', \App\Support\School::setting('instagram')) }}"></label></div></div>
        <div class="ad-settings-section"><h3>Visibilitas informasi siswa</h3><p>Aktifkan direktori publik hanya jika persetujuan dan kebijakan sekolah sudah terdokumentasi.</p>
            <label>Referensi dokumen persetujuan<input name="student_consent_reference" value="{{ old('student_consent_reference', \App\Support\School::setting('student_consent_reference')) }}" placeholder="Nomor/tanggal dokumen internal"></label>
            <label class="check"><input type="checkbox" name="student_consent_documented" value="1" @checked(old('student_consent_documented', \App\Support\School::setting('student_consent_documented')==='1'))> Dokumen kebijakan dan persetujuan telah diverifikasi</label>
            <label class="check"><input type="checkbox" name="student_directory_public_enabled" value="1" @checked(old('student_directory_public_enabled', \App\Support\School::setting('student_directory_public_enabled')==='1'))> Tampilkan direktori siswa publik</label>
        </div>
        <button class="ad-button" type="submit">Simpan Perubahan</button>
    </form>
</section><aside class="ad-form-side"><div class="ad-card ad-help-card"><h2>Privasi & keamanan</h2><ul><li>Publikasikan hanya informasi resmi sekolah.</li><li>Data siswa memerlukan kebijakan dan persetujuan yang sah.</li><li>Periksa nomor kontak sebelum menyimpan.</li></ul></div><div class="ad-card"><h2>Logo saat ini</h2><div class="ad-preview">@if(\App\Support\School::setting('school_logo'))<img src="{{ asset('storage/'.\App\Support\School::setting('school_logo')) }}" alt="Logo sekolah yang tersimpan">@else<span class="ad-crest" role="img" aria-label="Logo MI Al-Inayah"></span>@endif</div><p>Logo akan tampil di website publik setelah disimpan.</p></div></aside></div>
@endsection
