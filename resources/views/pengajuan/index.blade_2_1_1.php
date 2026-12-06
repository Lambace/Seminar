@extends('layouts.app')
@section('title','Pengajuan Seminar')
@section('content')
<header class="hero small"><h1 style="color:white;margin:0">Pengajuan Seminar</h1><p style="color:#DBEAFE">Ajukan jadwal seminar PKL kamu</p></header>
<main class="main">
@if(session('success'))<div class="card" style="background:#DCFCE7;margin-bottom:12px">{{ session('success') }}</div>@endif
<div class="card"><form method="POST" action="{{ route('pengajuan.store') }}">@csrf<label>Judul PKL<br><input name="judul" required style="width:100%;padding:10px;border:1px solid #E2E8F0;border-radius:10px;margin:6px 0 12px" placeholder="Contoh: Sistem Informasi Penilaian Seminar PKL"></label><label>Tempat PKL<br><input name="tempat" required style="width:100%;padding:10px;border:1px solid #E2E8F0;border-radius:10px;margin:6px 0 12px" placeholder="PT Telkom Pomalaa"></label><label>Pembimbing<br><input name="pembimbing" style="width:100%;padding:10px;border:1px solid #E2E8F0;border-radius:10px;margin:6px 0 12px" value="Pak Budi"></label><label>Tanggal Pengajuan<br><input type="date" name="tanggal" style="width:100%;padding:10px;border:1px solid #E2E8F0;border-radius:10px;margin:6px 0 12px"></label><button class="btn-primary" style="border:0;cursor:pointer">Kirim Pengajuan →</button></form></div>
<div class="section-head"><h3>Pengajuan Terakhir</h3></div><div class="course-list">@foreach($seminars ?? [] as $s)<div class="course-row"><span class="course-icon">📝</span><div class="flex1"><b>{{ $s->judul }}</b><p>{{ $s->mahasiswa }} • {{ $s->status }}</p></div></div>@endforeach</div>
</main>
@endsection
