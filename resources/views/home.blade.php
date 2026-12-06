@extends('layouts.app')
@section('title','Dashboard Seminar PKL - Mobile')
@section('content')
<div class="phone">
  <div class="topbar"><span style="font-size:20px">☰</span><h1>Dashboard</h1><span>🔔</span><span class="ava">👤</span></div>
  <div class="search"><input placeholder="Search for seminar..."><span>🔍</span></div>
  <div class="greet-card"><img src="https://i.pravatar.cc/100?img=12"><div style="flex:1"><b>Good Evening, Rizki!</b><p>Time for your next seminar!</p><a href="{{ route('jadwal.index') }}" class="btn-play" style="text-decoration:none">▶ Lihat Jadwal</a></div></div>
  <div class="menu-scroll">
    <a href="{{ route('home') }}" class="menu-chip active">🏠 Dashboard</a>
    <a href="{{ route('pengajuan.index') }}" class="menu-chip">📝 Pengajuan Seminar</a>
    <a href="{{ route('jadwal.index') }}" class="menu-chip">🗓️ Jadwal Seminar</a>
    <a href="{{ route('hasil.index') }}" class="menu-chip">🏆 Hasil dan Nilai</a>
    <a href="{{ route('guru.index') }}" class="menu-chip">👨‍🏫 Penguji</a>
    <a href="{{ route('panduan.index') }}" class="menu-chip">📖 Panduan</a>
    <a href="{{ route('panduan.index') }}" class="menu-chip">💡 Tips Seminar</a>
  </div>
  <div class="stats">
    <div class="stat"><small>📝 Pengajuan</small><b>12</b><p>+15% this week</p></div>
    <div class="stat"><small>🏆 Nilai Rata-rata</small><b>85</b><p>+8 this week</p></div>
    <div class="stat"><small>🗓️ Seminar Selesai</small><b>3</b><p>+2 this week</p></div>
    <div class="stat"><small>🔥 Streak</small><b>7</b><p>days in a row</p></div>
  </div>
  <div class="card"><h4>Progress Seminar • This Week</h4><div class="bars"><div class="bar" style="height:30%"></div><div class="bar" style="height:50%"></div><div class="bar" style="height:40%"></div><div class="bar" style="height:80%"></div><div class="bar" style="height:60%"></div><div class="bar" style="height:90%"></div><div class="bar" style="height:70%"></div></div><p style="font-size:9px;color:#94A3B8;display:flex;justify-content:space-between"><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span></p></div>
  <div class="card"><h4>Top Nilai</h4><div class="donut"></div><p style="font-size:11px;line-height:1.8;text-align:center">🔵 Laporan 45% • 🟡 Presentasi 25%<br>🟢 Penguasaan 15% • 🟣 Tanya Jawab 10% • ⚪ Sikap 5%</p></div>
  <div class="card"><div style="display:flex;justify-content:space-between;align-items:center"><h4 style="margin:0">Seminar Terbaru</h4><a href="{{ route('jadwal.index') }}" style="font-size:11px">See All</a></div>@foreach($seminars as $s)<a href="{{ route('penilaian.show', $s->id) }}" style="text-decoration:none;color:#1E2A3A"><div class="list-row"><img src="https://picsum.photos/seed/{{ $s->id }}/80/80"><div style="flex:1"><b style="font-size:12px">{{ $s->judul }}</b><p style="font-size:10px;color:#64748B;margin:0">{{ $s->mahasiswa }} • {{ $s->status }}</p></div><span>▶</span></div></a>@endforeach</div>
  <div class="card"><h4>Tips Seminar</h4><div style="background:#3A4A5E;color:white;border-radius:12px;padding:12px"><b style="font-size:12px">Chill Vibes</b><p style="font-size:10px;opacity:.8">80 Tips • Presentasi Tenang</p><a href="{{ route('panduan.index') }}" class="btn-play" style="text-decoration:none;display:inline-block;margin-top:8px">Explore Now</a></div></div>
</div>
@endsection
