@extends('layouts.app')
@section('title','MySeminar - Seminar PKL')
@section('content')
<header class="hero-dark">
  <div class="hero-top"><span>☁️</span><span class="avatar">👤</span><span>☰</span></div>
  <div class="search-dark"><input placeholder="Cari dokumen seminar..."><button>🔍</button></div>
</header>
<div class="mydocs-card">
  <span class="mydocs-icon">📁</span>
  <div style="flex:1"><b>MySeminar</b><p>12 Dokumen, 3 Seminar</p><div class="mydocs-bar"><i style="width:80%"></i></div><small>80% Selesai • 12 GB Tersisa</small></div>
</div>
<main class="main">
  <div class="section-title">Folder Seminar</div>
  <div class="folder-grid">
    <a href="{{ route('pengajuan.index') }}" class="folder-card"><span class="folder-icon" style="background:#FEF3C7">📁</span><b>Pengajuan</b><p>3 Dokumen</p></a>
    <a href="{{ route('pengajuan.index') }}" class="folder-card"><span class="folder-icon" style="background:#FFEDD5">📂</span><b>Laporan</b><p>5 Dokumen</p></a>
    <a href="{{ route('panduan.index') }}" class="folder-card"><span class="folder-icon" style="background:#DBEAFE">📚</span><b>Materi</b><p>8 Materi</p></a>
    <a href="{{ route('penilaian.index') }}" class="folder-card"><span class="folder-icon" style="background:#FCE7F3">🎙️</span><b>Nilai</b><p>3 Nilai</p></a>
    <a href="{{ route('hasil.index') }}" class="folder-card"><span class="folder-icon" style="background:#DCFCE7">📊</span><b>Rekapan</b><p>2 Rekap</p></a>
    <a href="{{ route('jadwal.index') }}" class="folder-card"><span class="folder-icon" style="background:#E0E7FF">🗓️</span><b>Jadwal</b><p>3 Jadwal</p></a>
  </div>
  <div class="section-title">✦ Recents</div>
  <div class="recents-grid">
    <a href="{{ route('arsip.index') }}" class="recent-card"><span style="font-size:24px">🧊</span><br><b>Archive</b><p>12 File</p></a>
    <a href="{{ route('penilaian.index') }}" class="recent-card"><span style="font-size:24px">💡</span><br><b>Penilaian</b><p>3 Nilai</p></a>
    <a href="{{ route('hasil.index') }}" class="recent-card"><span style="font-size:24px">🎨</span><br><b>Rekapan</b><p>2 File</p></a>
    <a href="{{ route('guru.index') }}" class="recent-card"><span style="font-size:24px">👨‍🏫</span><br><b>Guru Penguji</b><p>3 Guru</p></a>
    <a href="{{ route('jadwal.index') }}" class="recent-card"><span style="font-size:24px">📅</span><br><b>Jadwal</b><p>3 Jadwal</p></a>
    <a href="{{ route('panduan.index') }}" class="recent-card"><span style="font-size:24px">📱</span><br><b>Lainnya</b><p>5 File</p></a>
  </div>
  <div class="section-title">Guru Penguji</div>
  <div class="card">
    <div class="guru-row"><span class="guru-ava">👨‍🏫</span><div style="flex:1"><b style="font-size:13px">Pak Budi</b><p style="font-size:11px;color:#64748B;margin:2px 0">Guru Pembimbing • Informatika</p></div><b style="font-size:11px;color:#22C55E">● Aktif</b></div>
    <div class="guru-row"><span class="guru-ava">👩‍🏫</span><div style="flex:1"><b style="font-size:13px">Bu Sari</b><p style="font-size:11px;color:#64748B;margin:2px 0">Guru Penguji 1 • Sistem Informasi</p></div><b style="font-size:11px;color:#22C55E">● Aktif</b></div>
    <div class="guru-row"><span class="guru-ava">👨‍🏫</span><div style="flex:1"><b style="font-size:13px">Pak Andi</b><p style="font-size:11px;color:#64748B;margin:2px 0">Guru Penguji 2 • Jaringan</p></div><b style="font-size:11px">→</b></div>
  </div>
  <div class="section-title">Jadwal Seminar Terdekat</div>
  <div class="card">@foreach($seminars as $s)<a href="{{ route('penilaian.show', $s->id) }}" style="text-decoration:none;color:#1E2142;display:flex;gap:10px;align-items:center;padding:8px 0;border-bottom:1px solid #F1F5F9"><span style="font-size:22px">🎓</span><div style="flex:1"><b style="font-size:13px">{{ $s->judul }}</b><p style="margin:2px 0;font-size:11px;color:#64748B">{{ $s->mahasiswa }} • {{ $s->tanggal }} • {{ $s->status }}</p></div><b>→</b></a>@endforeach</div>
  <div class="calendar-dark"><div style="display:flex;justify-content:space-between;align-items:center;padding:0 6px 10px"><b style="font-size:13px">Jadwal Desember</b><span style="font-size:11px;opacity:.7">Seminar PKL</span></div><div class="calendar-row"><div class="cal-day"><b>11</b><p>DES</p></div><div class="cal-day"><b>12</b><p>DES</p></div><div class="cal-day"><b>13</b><p>DES</p></div><div class="cal-day"><b>14</b><p>DES</p></div><div class="cal-day active"><b>15</b><p>DES</p></div></div></div>
</main>
@endsection
