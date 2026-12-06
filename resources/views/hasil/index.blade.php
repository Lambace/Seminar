@extends('layouts.app')
@section('title','Hasil dan Nilai')
@section('content')
<div class="greet-card"><div style="flex:1"><b>Hasil dan Nilai</b><p>Rekap penilaian seminar PKL</p></div><span style="font-size:32px">🏆</span></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="stats">
  <div class="stat"><small>🏆 Nilai Tertinggi</small><b>88</b><p>Aimma</p></div>
  <div class="stat"><small>📊 Rata-rata</small><b>85</b><p>Semua siswa</p></div>
  <div class="stat"><small>✅ Lulus</small><b>2</b><p>dari 3</p></div>
  <div class="stat"><small>⏳ Belum Dinilai</small><b>1</b><p>Menunggu</p></div>
</div>
<div class="duo duo-wrap">
  <div class="card">
    <h4>Rekap Nilai</h4>
    @forelse($seminars ?? [] as $s)
      <div class="list-row">
        <span style="font-size:22px">🏆</span>
        <div style="flex:1;min-width:0"><b style="font-size:12px">{{ $s->judul }}</b>
        <p style="font-size:10px;color:#64748B;margin:0">{{ $s->mahasiswa }} • {{ $s->predikat ?? 'Belum dinilai' }}</p></div>
        <b>{{ $s->nilai ?? '-' }}</b>
      </div>
    @empty
      <p class="muted">Belum ada data.</p>
    @endforelse
  </div>
  <div class="card">
    <h4>Cara Hitung Nilai</h4>
    <p>Total dihitung otomatis dari bobot tiap kriteria pada rubrik.<br>85+ = A • 75+ = B • 65+ = C • &lt;65 = D / Tidak Lulus</p>
    <a href="{{ route("rekap.index") }}" class="btn-play">Lihat Rekap Nilai</a>
  </div>
</div>
@endsection
