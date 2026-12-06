@extends('layouts.app')
@section('title','Pengajuan Seminar')
@section('content')
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="greet-card"><div style="flex:1"><b>Pengajuan Seminar</b><p>Ajukan jadwal seminar PKL kamu di sini</p></div><span style="font-size:32px">📝</span></div>

<div class="duo duo-wrap">
  <div class="card">
    <h4>Form Pengajuan</h4>
    <form method="POST" action="{{ route('pengajuan.store') }}">
      @csrf
      <label for="judul">Judul PKL</label>
      <input id="judul" name="judul" required placeholder="Sistem Informasi Penilaian Seminar PKL">
      <label for="tempat">Tempat PKL</label>
      <input id="tempat" name="tempat" required placeholder="PT Telkom Pomalaa">
      <label for="pembimbing">Guru Pembimbing</label>
      <input id="pembimbing" name="pembimbing" value="Pak Budi">
      <label for="tanggal">Tanggal Pengajuan</label>
      <input type="date" id="tanggal" name="tanggal">
      <button class="btn-primary">Kirim Pengajuan →</button>
    </form>
  </div>

  <div class="card">
    <h4>Pengajuan Terakhir</h4>
    @forelse($seminars ?? [] as $s)
      <div class="list-row">
        <span style="font-size:22px">📝</span>
        <div style="flex:1;min-width:0"><b style="font-size:12px">{{ $s->judul }}</b>
        <p style="font-size:10px;color:#64748B;margin:0">{{ $s->mahasiswa }} • {{ $s->status }}</p></div>
      </div>
    @empty
      <p class="muted">Belum ada pengajuan.</p>
    @endforelse
  </div>
</div>
@endsection
