@extends('layouts.public')
@section('title', 'Struktur Organisasi')
@section('content')<section class="page-hero"><div class="container"><p class="eyebrow">BERANDA / STRUKTUR ORGANISASI</p><h1>Orang-orang di balik <em>madrasah kami.</em></h1><p>Struktur organisasi yang telah diterbitkan sekolah.</p></div></section><section class="section"><div class="container">@if($members->count())<div class="org-tree">@include('public.organization_node', ['parentId'=>0])</div>@else<div class="empty">Struktur organisasi yang disahkan belum tersedia.</div>@endif</div></section>@endsection
