@extends('layouts.app')
@section('title','Seminar PKL - MySeminar')
@section('content')
<header class="hero-dark">
  <div class="hero-top"><span>☁️</span><span class="avatar">👤</span><span>☰</span></div>
  <div class="search-dark"><input placeholder="Search.."><button>🔍</button></div>
</header>
<div class="mydocs-card">
  <div class="mydocs-row"><span class="mydocs-icon">📁</span><div><b>MySeminar</b><p>12 Dokumen, 6 Menu</p></div></div>
  <div class="mydocs-bar" style="margin-top:10px"><i style="width:65%"></i></div><small>65 GB free</small>
</div>
<div class="white-sheet">
  <div class="menu-grid">
    <a href="{{ route('pengajuan.index') }}" class="menu-item"><span class="menu-circle">📁</span><b>Pengajuan<br>Seminar</b><span>folder</span></a>
    <a href="{{ route('jadwal.index') }}" class="menu-item"><span class="menu-circle">📁</span><b>Jadwal<br>Seminar</b><span>folder</span></a>
    <a href="{{ route('hasil.index') }}" class="menu-item"><span class="menu-circle">📊</span><b>Hasil dan<br>Nilai</b><span>.xls</span></a>
    <a href="{{ route('guru.index') }}" class="menu-item"><span class="menu-circle">👨‍🏫</span><b>Penguji</b><span>Guru</span></a>
    <a href="{{ route('panduan.index') }}" class="menu-item"><span class="menu-circle">📖</span><b>Panduan</b><span>.pdf</span></a>
    <a href="{{ route('panduan.index') }}" class="menu-item"><span class="menu-circle">💡</span><b>Tips<br>Seminar</b><span>.docx</span></a>
  </div>
  <div class="center-wrap"><a href="{{ route('penilaian.index') }}" class="center-btn">↻</a></div>
  <div class="card" style="margin-top:16px"><b style="font-size:13px">Jadwal Seminar Terdekat</b>@foreach($seminars as $s)<a href="{{ route('penilaian.show', $s->id) }}" style="text-decoration:none;color:#1E2142;display:flex;gap:10px;align-items:center;padding:10px 0;border-bottom:1px solid #F1F5F9"><span style="font-size:20px">🎓</span><div style="flex:1"><b style="font-size:12px">{{ $s->judul }}</b><p style="margin:2px 0;font-size:10px;color:#64748B">{{ $s->mahasiswa }} • {{ $s->tanggal }} • {{ $s->status }}</p></div><b>→</b></a>@endforeach</div>
  <div class="card" style="margin-top:12px"><b style="font-size:13px">Guru Penguji</b><p style="font-size:11px;color:#64748B;margin:6px 0">Pak Budi (Pembimbing) • Bu Sari (Penguji 1) • Pak Andi (Penguji 2)</p><a href="{{ route('guru.index') }}" class="btn-primary" style="display:inline-block;background:#1E2142;color:white;padding:8px 14px;border-radius:99px;text-decoration:none;font-size:12px;font-weight:700">Lihat Guru Penguji →</a></div>
</div>
@endsection
