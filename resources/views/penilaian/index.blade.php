@extends('layouts.app')
@section('title','Penilaian')
@section('content')
<div class="greet-card"><div style="flex:1"><b>Penilaian (Guru)</b><p>Pilih seminar yang mau dinilai</p></div><span style="font-size:32px">⭐</span></div>
<div class="card"><h4>Pilih Seminar</h4>@foreach($seminars ?? [] as $s)<a href="{{ route('penilaian.show', $s->id) }}" style="text-decoration:none;color:#1E2A3A"><div class="list-row"><span style="font-size:22px">⭐</span><div style="flex:1"><b style="font-size:12px">{{ $s->judul }}</b><p style="font-size:10px;color:#64748B">{{ $s->mahasiswa }} • Nilai: {{ $s->nilai ?? '-' }}</p></div><b> Nilai →</b></div></a>@endforeach</div>
@endsection
