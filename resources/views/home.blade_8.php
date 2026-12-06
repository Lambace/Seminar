@extends('layouts.app')
@section('title','Dashboard Seminar PKL')
@section('content')
<div class="app">
  <aside class="sidebar">
    <div class="ava">👤</div><h3>Hi, Rizki!</h3>
    <a href="{{ route('home') }}" class="side-link active"><span>🏠</span><b>Dashboard</b></a>
    <a href="{{ route('pengajuan.index') }}" class="side-link"><span>📝</span><b>Pengajuan Seminar</b></a>
    <a href="{{ route('jadwal.index') }}" class="side-link"><span>🗓️</span><b>Jadwal Seminar</b></a>
    <a href="{{ route('hasil.index') }}" class="side-link"><span>🏆</span><b>Hasil dan Nilai</b></a>
    <a href="{{ route('guru.index') }}" class="side-link"><span>👨‍🏫</span><b>Penguji</b></a>
    <a href="{{ route('panduan.index') }}" class="side-link"><span>📖</span><b>Panduan</b></a>
    <a href="{{ route('panduan.index') }}" class="side-link"><span>💡</span><b>Tips Seminar</b></a>
    <a href="{{ route('pengaturan.index') }}" class="side-link"><span>⚙️</span><b>Settings</b></a>
    <div class="premium"><div style="font-size:22px">👑</div><b>Go Premium</b><p>Fitur lengkap seminar</p></div>
  </aside>
  <main class="main">
    <div class="topbar"><h1>Dashboard</h1><div class="search"><input placeholder="Search for seminar..."><span>🔍</span></div><span>🔔</span><span style="font-size:22px">👤</span></div>
    <div class="greet-card"><img src="https://i.pravatar.cc/100?img=12"><div style="flex:1"><b>Good Evening, Rizki!</b><p>Time for your next seminar!</p><a href="{{ route('jadwal.index') }}" class="btn-play" style="text-decoration:none">▶ Lihat Jadwal</a></div><span style="font-size:32px">🪴</span></div>
    <div class="stats">
      <div class="stat"><small>📝 Pengajuan</small><b>12</b><p>+15% this week</p></div>
      <div class="stat"><small>🏆 Nilai Rata-rata</small><b>85</b><p>+8 this week</p></div>
      <div class="stat"><small>🗓️ Seminar Selesai</small><b>3</b><p>+2 this week</p></div>
      <div class="stat"><small>🔥 Streak</small><b>7</b><p>days in a row</p></div>
    </div>
    <div class="charts">
      <div class="chart-card"><h4>Progress Seminar • This Week</h4><div class="bars"><div class="bar" style="height:30%"></div><div class="bar" style="height:50%"></div><div class="bar" style="height:40%"></div><div class="bar" style="height:80%"></div><div class="bar" style="height:60%"></div><div class="bar" style="height:90%"></div><div class="bar" style="height:70%"></div></div><p style="font-size:9px;color:#94A3B8;display:flex;justify-content:space-between"><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span></p></div>
      <div class="chart-card"><h4>Top Nilai</h4><div class="donut"></div><p style="font-size:10px;margin:8px 0 0;line-height:1.8">🔵 Laporan 45%<br>🟡 Presentasi 25%<br>🟢 Penguasaan 15%<br>🟣 Tanya Jawab 10%<br>⚪ Sikap 5%</p></div>
    </div>
    <div class="two">
      <div class="list-card"><div style="display:flex;justify-content:space-between"><h4 style="margin:0;font-size:12px">Seminar Terbaru</h4><a href="{{ route('jadwal.index') }}" style="font-size:11px">See All</a></div>@foreach($seminars as $s)<a href="{{ route('penilaian.show', $s->id) }}" style="text-decoration:none;color:#1E2A3A"><div class="list-row"><img src="https://picsum.photos/seed/{{ $s->id }}/80/80"><div style="flex:1"><b style="font-size:12px">{{ $s->judul }}</b><p style="font-size:10px;color:#64748B;margin:0">{{ $s->mahasiswa }} • {{ $s->status }}</p></div><span>▶</span></div></a>@endforeach</div>
      <div class="list-card"><div style="display:flex;justify-content:space-between"><h4 style="margin:0;font-size:12px">Tips Seminar</h4><a href="{{ route('panduan.index') }}" style="font-size:11px">See All</a></div><div style="background:#3A4A5E;color:white;border-radius:12px;padding:12px;margin-top:8px"><b style="font-size:12px">Chill Vibes</b><p style="font-size:10px;opacity:.8">80 Tips • Presentasi Tenang</p><a href="{{ route('panduan.index') }}" class="btn-play" style="text-decoration:none;display:inline-block;margin-top:8px">Explore Now</a></div></div>
    </div>
  </main>
</div>
@endsection
