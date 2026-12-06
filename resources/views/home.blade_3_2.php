@extends('layouts.app')
@section('title','Home Seminar PKL - Gaya Rizki')
@section('content')
<header class="hero">
  <div class="hero-top"><div class="profile"><img src="https://i.pravatar.cc/100?img=12" alt="Rizki"><div><h1>Halo Rizki,</h1><p>Member DPS Community</p></div></div><div style="display:flex;gap:8px;align-items:center"><div class="toggle"><span class="on">ON</span><span>OFF</span></div><button class="bell">🔔</button></div></div>
</header>
<div class="progress-card">
  <div class="circle"><div class="circle-inner">75%</div></div>
  <div class="progress-info"><b>Progres Seminar Kamu</b><p><b>3 dari 5</b> Tahap Selesai</p><div class="mini-bar"><i style="width:75%"></i></div><a href="{{ route('jadwal.index') }}" class="btn-lanjut" style="text-decoration:none">Lanjut Belajar →</a></div>
</div>
<main class="main">
  <div class="section-title">Menu Utama</div>
  <div class="grid-menu">
    <a href="{{ route('pengajuan.index') }}" class="menu-item active"><span>📖</span><small>Kategori<br>Kelas</small></a>
    <a href="{{ route('pengajuan.index') }}" class="menu-item"><span>📚</span><small>Materi</small></a>
    <a href="{{ route('panduan.index') }}" class="menu-item"><span>💬</span><small>Diskusi</small></a>
    <a href="{{ route('pengajuan.index') }}" class="menu-item"><span>📋</span><small>List<br>Setoran</small></a>
    <a href="{{ route('jadwal.index') }}" class="menu-item"><span>📢</span><small>Remin<br>Today</small></a>
    <a href="{{ route('jadwal.index') }}" class="menu-item"><span>🗓️</span><small>Jadwal<br>Seminar</small></a>
    <a href="{{ route('hasil.index') }}" class="menu-item"><span>📁</span><small>Rekapan</small></a>
    <a href="{{ route('panduan.index') }}" class="menu-item"><span>🧩</span><small>Lainnya</small></a>
  </div>
  <div class="section-head"><h3>Kategori Kelas</h3><a href="{{ route('jadwal.index') }}">Lihat Semua</a></div>
  <div class="kategori-scroll">
    <div class="kategori-card"><b>Ustuwar 1</b><p>• 5 Materi</p><div class="bar"><i style="width:75%"></i></div><p style="font-size:11px;margin-top:6px">75% Selesai</p></div>
    <div class="kategori-card"><b>Ustuwar 2</b><p>• 8 Materi</p><div class="bar"><i style="width:0%"></i></div><p style="font-size:11px;margin-top:6px">Belum Mulai</p><span class="lock">🔒</span></div>
    <div class="kategori-card"><b>Ustuwar 3</b><p>• 10 Materi</p><div class="bar"><i style="width:0%"></i></div><p style="font-size:11px;margin-top:6px">Terkunci</p><span class="lock">🔒</span></div>
  </div>
  <div class="section-head"><h3>Jadwal Seminar Terdekat</h3><a href="{{ route('jadwal.index') }}">Lihat Semua →</a></div>
  <div class="card">@foreach($seminars as $s)<a href="{{ route('penilaian.show', $s->id) }}" style="text-decoration:none;color:#0F172A;display:flex;gap:10px;align-items:center;padding:8px 0;border-bottom:1px solid #F1F5F9"><span style="font-size:22px">🎓</span><div style="flex:1"><b style="font-size:13px">{{ $s->judul }}</b><p style="margin:2px 0;font-size:11px;color:#64748B">{{ $s->mahasiswa }} • {{ $s->tanggal }} • {{ $s->status }}</p></div><b style="font-size:12px">→</b></a>@endforeach</div>
  <div class="section-title">Aktifitas Harian</div>
  <div class="card"><div class="aktivitas-row"><span class="aktivitas-icon">🏆</span><div style="flex:1"><b style="font-size:13px">Challenge Seminar</b><p style="font-size:11px;color:#64748B;margin:2px 0">Presentasi 5 menit tanpa teks</p></div><b style="font-size:12px;color:#22C55E">+50 XP</b></div><div class="aktivitas-row"><span class="aktivitas-icon">📝</span><div style="flex:1"><b style="font-size:13px">Setoran Laporan Bab 1</b><p style="font-size:11px;color:#64748B;margin:2px 0">Deadline hari ini • 17.00</p></div><b style="font-size:12px">→</b></div></div>
</main>
@endsection
