@extends('layouts.app')
@section('title','Penilaian')
@section('content')
<div class="greet-card"><div style="flex:1"><b>Penilaian (Guru)</b><p>Pilih seminar yang mau dinilai</p></div><span style="font-size:32px">⭐</span></div>
<div class="card">
  <h4>Pilih Seminar</h4>
  @forelse($seminars ?? [] as $s)
    <a href="{{ route('penilaian.show', $s->id) }}" class="plain">
      <div class="list-row">
        <span style="font-size:22px">⭐</span>
        <div style="flex:1;min-width:0"><b style="font-size:12px">{{ $s->judul }}</b>
        <p style="font-size:10px;color:#64748B;margin:0">{{ $s->mahasiswa }} • Nilai: {{ $s->nilai ?? '-' }}</p></div>
        <b style="font-size:11px">Nilai →</b>
      </div>
    </a>
  @empty
    <p class="muted">Belum ada seminar.</p>
  @endforelse
</div>
@endsection
