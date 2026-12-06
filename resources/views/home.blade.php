@extends('layouts.app')
@section('title','Dashboard Seminar PKL')
@section('content')

  {{-- Kartu sambutan --}}
  <div class="greet-card">
    <img src="https://i.pravatar.cc/100?img=12" alt="Foto profil">
    <div style="flex:1">
      <b>Good Evening, Rizki!</b>
      <p>Time for your next seminar!</p>
      <a href="{{ route('jadwal.index') }}" class="btn-play">▶ Lihat Jadwal</a>
    </div>
  </div>

  {{-- Statistik (4 kolom di desktop, 2 kolom di HP — diatur CSS) --}}
  <div class="stats">
    <div class="stat"><small>📝 Pengajuan</small><b>12</b><p>+15% this week</p></div>
    <div class="stat"><small>🏆 Nilai Rata-rata</small><b>85</b><p>+8 this week</p></div>
    <div class="stat"><small>🗓️ Seminar Selesai</small><b>3</b><p>+2 this week</p></div>
    <div class="stat"><small>🔥 Streak</small><b>7</b><p>days in a row</p></div>
  </div>

  {{-- Desktop lebar: dua kartu grafik berdampingan; HP: bertumpuk --}}
  <div class="duo duo-wrap">
    <div class="card">
      <h4>Progress Seminar • This Week</h4>
      <div class="bars">
        <div class="bar" style="height:30%"></div><div class="bar" style="height:50%"></div>
        <div class="bar" style="height:40%"></div><div class="bar" style="height:80%"></div>
        <div class="bar" style="height:60%"></div><div class="bar" style="height:90%"></div>
        <div class="bar" style="height:70%"></div>
      </div>
      <p class="muted" style="display:flex;justify-content:space-between;margin:6px 0 0">
        <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
      </p>
    </div>
    <div class="card">
      <h4>Top Nilai</h4>
      <div class="donut"></div>
      <p style="font-size:11px;line-height:1.8;text-align:center;color:#475569">
        🔵 Laporan 45% • 🟡 Presentasi 25%<br>🟢 Penguasaan 15% • 🟣 Tanya Jawab 10% • ⚪ Sikap 5%
      </p>
    </div>
  </div>

  <div class="duo duo-wrap">
    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:center">
        <h4 style="margin:0">Seminar Terbaru</h4>
        <a href="{{ route('jadwal.index') }}" style="font-size:11px">See All</a>
      </div>
      @foreach($seminars as $s)
        <a href="{{ route('penilaian.show', $s->id) }}" class="plain">
          <div class="list-row">
            <img src="https://picsum.photos/seed/{{ $s->id }}/80/80" alt="">
            <div style="flex:1;min-width:0">
              <b style="font-size:12px">{{ $s->judul }}</b>
              <p style="font-size:10px;color:#64748B;margin:0">{{ $s->mahasiswa }} • {{ $s->status }}</p>
            </div>
            <span>▶</span>
          </div>
        </a>
      @endforeach
    </div>

    <div class="card">
      <h4>Tips Seminar</h4>
      <div style="background:#3A4A5E;color:white;border-radius:12px;padding:12px">
        <b style="font-size:12px">Chill Vibes</b>
        <p style="font-size:10px;opacity:.8;margin:4px 0 0">80 Tips • Presentasi Tenang</p>
        <a href="{{ route('panduan.index') }}" class="btn-play" style="margin-top:8px">Explore Now</a>
      </div>
    </div>
  </div>

@endsection
