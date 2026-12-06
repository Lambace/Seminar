<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title','Seminar PKL')</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<div class="app">
  <aside class="sidebar">
    <div class="ava">👤</div>
    <h3>Hi, Rizki!</h3>
    <a href="{{ route('home') }}" class="side-link {{ request()->routeIs('home') ? 'active' : '' }}"><span>🏠</span><b>Dashboard</b></a>
    <a href="{{ route('pengajuan.index') }}" class="side-link {{ request()->routeIs('pengajuan.*') ? 'active' : '' }}"><span>📝</span><b>Pengajuan Seminar</b></a>
    <a href="{{ route('jadwal.index') }}" class="side-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}"><span>🗓️</span><b>Jadwal Seminar</b></a>
    <a href="{{ route('hasil.index') }}" class="side-link {{ request()->routeIs('hasil.*') ? 'active' : '' }}"><span>🏆</span><b>Hasil dan Nilai</b></a>
    <a href="{{ route('guru.index') }}" class="side-link {{ request()->routeIs('guru.*') ? 'active' : '' }}"><span>👨‍🏫</span><b>Penguji</b></a>
    <a href="{{ route('panduan.index') }}" class="side-link {{ request()->routeIs('panduan.*') ? 'active' : '' }}"><span>📖</span><b>Panduan</b></a>
    <a href="{{ route('panduan.index') }}" class="side-link {{ request()->routeIs('panduan.*') ? 'active' : '' }}"><span>💡</span><b>Tips Seminar</b></a>
    <a href="{{ route('pengaturan.index') }}" class="side-link {{ request()->routeIs('pengaturan.*') ? 'active' : '' }}"><span>⚙️</span><b>Settings</b></a>
    <div class="premium"><div style="font-size:22px">👑</div><b>Go Premium</b><p>Fitur lengkap seminar</p></div>
  </aside>

<main class="main">
  <div class="topbar-mobile"><span>☰</span><h1>@yield('title','Dashboard')</h1><span>🔔</span><span style="width:36px;height:36px;border-radius:50%;background:#E0E7FF;display:grid;place-items:center">👤</span></div>

  <div class="topbar"><h1>@yield('title','Dashboard')</h1><span>🔔</span><span style="font-size:22px">👤</span></div>

  <main class="main">
  {{-- Desktop: ini yang tampil --}}
  <div class="topbar"><h1>@yield('title','Dashboard')</h1><span>🔔</span><span style="font-size:22px">👤</span></div>

  {{-- HP: ini yang tampil --}}
  <div class="topbar-mobile"><span>☰</span><h1>@yield('title','Dashboard')</h1><span>🔔</span><span style="width:36px;height:36px;border-radius:50%;background:#E0E7FF;display:grid;place-items:center">👤</span></div>

  {{-- SATU-SATUNYA SEARCH BAR --}}
  <div class="search"><input type="search" placeholder="Search for seminar..."><span>🔍</span></div>

  @yield('content')
</main>
</div>

<nav class="bottom-nav">
  <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">🏠<small>Home</small></a>
  <a href="{{ route('pengajuan.index') }}" class="{{ request()->routeIs('pengajuan.*') ? 'active' : '' }}">📝<small>Pengajuan</small></a>
  <a href="{{ route('penilaian.index') }}" class="{{ request()->routeIs('penilaian.*') ? 'active' : '' }}"><span class="center-btn">↻</span></a>
  <a href="{{ route('hasil.index') }}" class="{{ request()->routeIs('hasil.*') ? 'active' : '' }}">🏆<small>Hasil</small></a>
  <a href="{{ route('profil.index') }}" class="{{ request()->routeIs('profil.*') ? 'active' : '' }}">👤<small>Profil</small></a>
</nav>
</body>
</html>