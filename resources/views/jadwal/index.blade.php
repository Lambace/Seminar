@extends('layouts.app')
@section('title','Jadwal Seminar')
@section('content')
<div class="greet-card"><div style="flex:1"><b>Jadwal Seminar</b><p>Semua jadwal seminar PKL</p></div><span style="font-size:32px">🗓️</span></div>
<div class="stats"><div class="stat"><small>📅 Total Jadwal</small><b>3</b><p>Minggu ini</p></div><div class="stat"><small>✅ Selesai</small><b>1</b><p>Sudah dinilai</p></div><div class="stat"><small>⏳ Menunggu</small><b>2</b><p>Belum jalan</p></div><div class="stat"><small>📍 Ruang</small><b>2</b><p>Ruang Seminar</p></div></div>
<div class="card"><h4>Daftar Jadwal</h4>@foreach($seminars ?? [] as $s)<a href="{{ route('penilaian.show', $s->id) }}" style="text-decoration:none;color:#1E2A3A"><div class="list-row"><span style="font-size:22px">🎓</span><div style="flex:1"><b style="font-size:12px">{{ $s->judul }}</b><p style="font-size:10px;color:#64748B">{{ $s->mahasiswa }} • {{ $s->tanggal }} • {{ $s->ruang ?? 'Ruang Seminar 1' }}</p></div><b style="font-size:11px">{{ $s->status }}</b></div></a>@endforeach</div>
@endsection
