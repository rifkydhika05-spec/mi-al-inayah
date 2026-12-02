@extends('layouts.admin')
@php $editing = $edit || request()->boolean('create'); @endphp
@section('title', $editing ? ($edit ? 'Kelola data siswa' : 'Tambah siswa') : 'Data Siswa')
@section('subtitle', $editing ? 'Lengkapi data internal siswa dengan teliti.' : 'Data internal siswa yang tersimpan di sistem sekolah.')
@section('action')<a class="p3l-admin-primary" href="{{ $editing ? route('admin.students') : route('admin.students', ['create'=>1]) }}">{{ $editing ? '← Kembali ke daftar' : '+ Tambah Siswa' }}</a>@endsection
@section('content')
@if($editing)
    <div class="ad-form-layout"><section class="ad-form-panel"><h2>Informasi siswa</h2>
        <form class="form" method="post" action="{{ $edit ? route('admin.students.update', $edit->id) : route('admin.students.store') }}">@csrf @if($edit) @method('PUT') @endif
            <label>Nama lengkap siswa<input name="name" value="{{ old('name', $edit->name ?? '') }}" required maxlength="160"></label>
            <div class="form-grid"><label>Nomor induk internal<input name="student_number" value="{{ old('student_number', $edit->student_number ?? '') }}" placeholder="Opsional"></label><label>Kelas<select name="school_class_id" required><option value="">Pilih kelas</option>@foreach($classes as $class)<option value="{{ $class->id }}" @selected(old('school_class_id', $edit->school_class_id ?? '') == $class->id)>{{ $class->name }}</option>@endforeach</select></label></div>
            <label>Jenis kelamin<select name="gender"><option value="L" @selected(old('gender', $edit->gender ?? '') === 'L')>Laki-laki</option><option value="P" @selected(old('gender', $edit->gender ?? '') === 'P')>Perempuan</option></select></label>
            <label class="check"><input type="checkbox" name="active" value="1" @checked(old('active', $edit->active ?? true))> Siswa aktif</label>
            <div class="ad-form-actions"><button class="ad-button" type="submit">Simpan Perubahan</button><a class="ad-button ad-button-secondary" href="{{ route('admin.students') }}">Batal</a></div>
        </form>
    </section><aside class="ad-form-side"><div class="ad-card ad-help-card"><h2>Panduan pengisian</h2><p>Data siswa adalah informasi internal. Pastikan penulisan nama dan kelas sesuai dokumen sekolah.</p><ul><li>Nomor induk dapat dikosongkan jika belum tersedia.</li><li>Periksa kelas sebelum menyimpan.</li></ul></div></aside></div>
@else
    <div class="ad-metrics"><div class="ad-metric"><span>Total siswa</span><strong>{{ number_format($studentStats['total'],0,',','.') }}</strong><small>Semua data</small></div><div class="ad-metric"><span>Rombongan belajar</span><strong>{{ $studentStats['classes'] }}</strong><small>Kelas terdaftar</small></div><div class="ad-metric"><span>Siswa aktif</span><strong>{{ number_format($studentStats['active'],0,',','.') }}</strong><small>Status aktif</small></div></div>
    <form method="get" class="ad-toolbar" role="search"><div class="ad-search"><input name="q" value="{{ request('q') }}" placeholder="Cari nama siswa..." aria-label="Cari nama siswa"><select name="class" aria-label="Filter kelas"><option value="">Semua kelas</option>@foreach($classes as $class)<option value="{{ $class->id }}" @selected(request('class') == $class->id)>{{ $class->name }}</option>@endforeach</select><button type="submit">Cari</button></div><span class="ad-toolbar-note">{{ $students->total() }} hasil</span></form>
    <div class="ad-table-wrap"><table class="ad-table"><thead><tr><th>Nama siswa</th><th>Kelas</th><th>Nomor induk</th><th>Status</th><th style="text-align:right">Aksi</th></tr></thead><tbody>@forelse($students as $student)<tr><td>{{ $student->name }}<small>{{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</small></td><td>{{ $student->class_name }}</td><td>{{ $student->student_number ?: '—' }}</td><td><span class="status-chip {{ $student->active ? '' : 'archived' }}">{{ $student->active ? 'Aktif' : 'Nonaktif' }}</span></td><td><div class="row-actions"><a href="{{ route('admin.students', ['edit'=>$student->id]) }}">Ubah</a><form method="post" action="{{ route('admin.students.delete', $student->id) }}" onsubmit="return confirm('Hapus siswa ini?')">@csrf @method('DELETE')<button class="text-button danger" type="submit">Hapus</button></form></div></td></tr>@empty<tr><td colspan="5">Belum ada data siswa.</td></tr>@endforelse</tbody></table></div>
    <div class="ad-pagination">{{ $students->links() }}</div>
    <div class="ad-tip"><strong>Catatan pengelolaan</strong>Identitas siswa adalah data internal. Direktori publik hanya dapat diaktifkan setelah persetujuan terdokumentasi.</div>
@endif
@endsection
