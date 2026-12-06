@extends('layouts.app')
@section('title','Home Seminar PKL')
@section('content')
<header class="hero">
  <div class="hero-top"><div class="profile"><img src="https://i.pravatar.cc/100?img=47" alt="Aimma"><div><p class="greet">Selamat Sore,</p><h1>Aimma</h1><div class="badges"><span>❤️ 4</span><span>🪙 6154</span></div></div></div><button class="bell">🔔</button></div>
  <div class="level-row"><span>Level 27 • Seminar PKL</span><span>152 / 1648 xp</span></div><div class="xp-bar"><i style="width:9%"></i></div>
  <form class="search" action="{{ route('jadwal.index') }}"><input placeholder="Cari jadwal seminar..."><button>🔍</button></form>
</header>
<main class="main">
  <div class="grid-menu">@foreach($menus as $m)<a href="{{ route($m['route']) }}" class="menu-item"><span class="menu-icon" style="background:{{ $m['color'] }}">{{ $m['icon'] }}</span><small>{{ $m['title'] }}</small></a>@endforeach</div>
  <div class="quote-card"><div><b>Seminar PKL Kamu Sudah Dekat! 🎯</b><p><b>{{ $user->judul }}</b><br>{{ $user->tempat }}<br>Status: <b style="color:#2563EB">{{ $user->status }}</b></p><small>{{ $user->tanggal }} • {{ $user->ruang }}</small></div><div class="utbk-badge">NILAI<br><b>—</b><span>Belum Dinilai</span></div></div>
  <div class="section-head"><h3>Jadwal Seminar Terdekat</h3><a href="{{ route('jadwal.index') }}">Lihat Semua →</a></div>
  <div class="course-list">@foreach($seminars as $s)<a href="{{ route('penilaian.show', $s->id) }}" class="course-row"><span class="course-icon">🎓</span><div class="flex1"><b>{{ $s->judul }}</b><p>{{ $s->mahasiswa }} • {{ $s->tempat_pkl }} • {{ $s->tanggal }}</p></div><b>{{ $s->status }}</b></a>@endforeach</div>
  <div class="banner"><div><b>Siap Seminar? Cek Panduan!</b><p>Tips presentasi + cara jawab pertanyaan penguji</p><a href="{{ route('panduan.index') }}" class="btn-white">Buka Panduan →</a></div><span class="big">🎤</span></div>
</main>
@endsection
