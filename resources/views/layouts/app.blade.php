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

  {{-- ================= SIDEBAR (desktop / layar besar) ================= --}}
  <aside class="sidebar">
    <div class="ava">👤</div>
    <h3>Hi, Rizki!</h3>
    <a href="{{ route('home') }}" class="side-link {{ request()->routeIs('home') ? 'active' : '' }}"><span>🏠</span><b>Dashboard</b></a>
    <a href="{{ route('pengajuan.index') }}" class="side-link {{ request()->routeIs('pengajuan.*') ? 'active' : '' }}"><span>📝</span><b>Pengajuan Seminar</b></a>
    <a href="{{ route('jadwal.index') }}" class="side-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}"><span>🗓️</span><b>Jadwal Seminar</b></a>
    <a href="{{ route('hasil.index') }}" class="side-link {{ request()->routeIs('hasil.*') ? 'active' : '' }}"><span>🏆</span><b>Hasil dan Nilai</b></a>
    <a href="{{ route('guru.index') }}" class="side-link {{ request()->routeIs('guru.*') ? 'active' : '' }}"><span>👨‍🏫</span><b>Penguji</b></a>
    <a href="{{ route('panduan.index') }}" class="side-link {{ request()->routeIs('panduan.*') ? 'active' : '' }}"><span>📖</span><b>Panduan</b></a>
    <a href="{{ route('pengaturan.index') }}" class="side-link {{ request()->routeIs('pengaturan.*') ? 'active' : '' }}"><span>⚙️</span><b>Settings</b></a>
    <div class="premium"><div style="font-size:22px">👑</div><b>Go Premium</b><p>Fitur lengkap seminar</p></div>
  </aside>

  {{-- ================= MAIN ================= --}}
  <main class="main">

    {{-- Topbar desktop --}}
    <div class="topbar">
      <h1>@yield('title','Dashboard')</h1>
      <div class="topbar-actions"><span title="Notifikasi">🔔</span><span class="avatar-sm" title="Profil">👤</span></div>
    </div>

    {{-- Topbar mobile --}}
    <div class="topbar-mobile">
      <a href="#menu-mobile" class="icon-btn" aria-label="Buka menu">☰</a>
      <h1>@yield('title','Dashboard')</h1>
      <div class="topbar-actions"><span class="icon-btn" aria-label="Notifikasi">🔔</span><a href="{{ route('profil.index') }}" class="avatar-sm" aria-label="Profil">👤</a></div>
    </div>

    {{-- Search --}}
    <div class="search"><input type="search" placeholder="Search for seminar..."><span>🔍</span></div>

    {{-- Chip navigasi horizontal (mobile saja) --}}
    <nav class="menu-scroll" id="menu-mobile" aria-label="Navigasi halaman">
      <a href="{{ route('home') }}" class="menu-chip {{ request()->routeIs('home') ? 'active' : '' }}">🏠 Dashboard</a>
      <a href="{{ route('pengajuan.index') }}" class="menu-chip {{ request()->routeIs('pengajuan.*') ? 'active' : '' }}">📝 Pengajuan</a>
      <a href="{{ route('jadwal.index') }}" class="menu-chip {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">🗓️ Jadwal</a>
      <a href="{{ route('hasil.index') }}" class="menu-chip {{ request()->routeIs('hasil.*') ? 'active' : '' }}">🏆 Hasil</a>
      <a href="{{ route('guru.index') }}" class="menu-chip {{ request()->routeIs('guru.*') ? 'active' : '' }}">👨‍🏫 Penguji</a>
      <a href="{{ route('penilaian.index') }}" class="menu-chip {{ request()->routeIs('penilaian.*') ? 'active' : '' }}">⭐ Penilaian</a>
      <a href="{{ route('rekap.index') }}" class="menu-chip {{ request()->routeIs('rekap.*') ? 'active' : '' }}">📊 Rekap</a>
      <a href="{{ route('rubrik.index') }}" class="menu-chip {{ request()->routeIs('rubrik.*') ? 'active' : '' }}">📋 Rubrik</a>
      <a href="{{ route('panduan.index') }}" class="menu-chip {{ request()->routeIs('panduan.*') ? 'active' : '' }}">💡 Tips</a>
      <a href="{{ route('profil.index') }}" class="menu-chip {{ request()->routeIs('profil.*') ? 'active' : '' }}">👤 Profil</a>
    </nav>

    @yield('content')
  </main>
</div>

{{-- Bottom navigation (mobile saja) --}}
<nav class="bottom-nav">
  <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">🏠<small>Home</small></a>
  <a href="{{ route('pengajuan.index') }}" class="{{ request()->routeIs('pengajuan.*') ? 'active' : '' }}">📝<small>Pengajuan</small></a>
  <a href="{{ route('penilaian.index') }}" class="{{ request()->routeIs('penilaian.*') ? 'active' : '' }}" aria-label="Penilaian"><span class="center-btn">↻</span></a>
  <a href="{{ route('hasil.index') }}" class="{{ request()->routeIs('hasil.*') ? 'active' : '' }}">🏆<small>Hasil</small></a>
  <a href="{{ route('profil.index') }}" class="{{ request()->routeIs('profil.*') ? 'active' : '' }}">👤<small>Profil</small></a>
</nav>
</body>
</html>
