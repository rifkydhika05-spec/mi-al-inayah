@extends('layouts.admin')
@php
    $selectedUser = request('edit') ? $users->firstWhere('id', (int) request('edit')) : null;
    $showForm = request()->boolean('create') || $selectedUser;
@endphp
@section('title', $showForm ? ($selectedUser ? 'Kelola pengguna' : 'Undang pengguna') : 'Pengguna & Hak Akses')
@section('subtitle', $showForm ? 'Atur akun dan peran pengelola dengan aman.' : 'Kelola akun pengelola serta hak akses mereka.')
@section('action')<a class="p3l-admin-primary" href="{{ $showForm ? route('admin.users') : route('admin.users', ['create'=>1]) }}">{{ $showForm ? '← Kembali ke daftar' : '+ Undang Pengguna' }}</a>@endsection
@section('content')
@if($showForm)
    <div class="ad-form-layout"><section class="ad-form-panel"><h2>{{ $selectedUser ? 'Informasi pengguna' : 'Akun pengelola baru' }}</h2>
        <form class="form" method="post" action="{{ $selectedUser ? route('admin.users.update', $selectedUser->id) : route('admin.users.store') }}">@csrf @if($selectedUser) @method('PUT') @endif
            <label>Nama pengguna<input name="name" value="{{ old('name', $selectedUser->name ?? '') }}" @if($selectedUser) readonly @else required minlength="4" @endif></label>
            <label>Email<input type="email" name="email" value="{{ old('email', $selectedUser->email ?? '') }}" @if($selectedUser) readonly @else required @endif></label>
            <label>Peran<select name="role"><option value="Editor" @selected(old('role', $selectedUser->role ?? 'Editor') === 'Editor')>Editor</option><option value="Administrator" @selected(old('role', $selectedUser->role ?? '') === 'Administrator')>Administrator</option></select></label>
            <label>{{ $selectedUser ? 'Kata sandi baru (opsional)' : 'Kata sandi awal' }}<input type="password" name="password" minlength="8" autocomplete="new-password" @if(!$selectedUser) required @endif></label>
            @if($selectedUser)<label class="check"><input type="checkbox" name="active" value="1" @checked(old('active', $selectedUser->active))> Akun aktif</label>@endif
            <div class="ad-form-actions"><button class="ad-button" type="submit">{{ $selectedUser ? 'Simpan Perubahan' : 'Buat Pengguna' }}</button><a class="ad-button ad-button-secondary" href="{{ route('admin.users') }}">Batal</a></div>
        </form>
    </section><aside class="ad-form-side"><div class="ad-card ad-help-card"><h2>Panduan pengisian</h2><p>Pilih peran sesuai tanggung jawab pengelola.</p><ul><li>Administrator dapat mengatur pengguna dan website.</li><li>Editor mengelola konten sekolah.</li><li>Gunakan kata sandi minimal 8 karakter, berisi huruf dan angka.</li></ul></div></aside></div>
@else
    <div class="ad-metrics"><div class="ad-metric"><span>Total pengguna</span><strong>{{ $users->count() }}</strong><small>Akun terdaftar</small></div><div class="ad-metric"><span>Administrator</span><strong>{{ $users->where('role','Administrator')->count() }}</strong><small>Akses penuh</small></div><div class="ad-metric"><span>Editor aktif</span><strong>{{ $users->where('role','Editor')->where('active',true)->count() }}</strong><small>Pengelola konten</small></div></div>
    <div class="ad-table-wrap"><table class="ad-table"><thead><tr><th>Nama pengguna</th><th>Peran</th><th>Email</th><th>Status</th><th style="text-align:right">Aksi</th></tr></thead><tbody>@forelse($users as $user)<tr><td>{{ $user->name }}</td><td>{{ $user->role }}</td><td>{{ $user->email }}</td><td><span class="status-chip {{ $user->active ? '' : 'archived' }}">{{ $user->active ? 'Aktif' : 'Nonaktif' }}</span></td><td><div class="row-actions"><a href="{{ route('admin.users', ['edit'=>$user->id]) }}">Ubah</a></div></td></tr>@empty<tr><td colspan="5">Belum ada pengguna.</td></tr>@endforelse</tbody></table></div>
    <div class="ad-tip"><strong>Catatan pengelolaan</strong>Jaga akun administrator tetap terbatas kepada pengelola resmi sekolah.</div>
@endif
@endsection
