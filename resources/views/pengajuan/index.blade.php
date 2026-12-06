@extends('layouts.app')
@section('title','Pengajuan Seminar')
@section('content')
@if(session('success'))<div class="card" style="background:#DCFCE7">{{ session('success') }}</div>@endif
<div class="greet-card"><div style="flex:1"><b>Pengajuan Seminar</b><p>Ajukan jadwal seminar PKL kamu di sini</p></div><span style="font-size:32px">📝</span></div>
<div class="card"><form method="POST" action="{{ route('pengajuan.store') }}">@csrf<label>Judul PKL</label><input name="judul" required placeholder="Sistem Informasi Penilaian Seminar PKL"><label>Tempat PKL</label><input name="tempat" required placeholder="PT Telkom Pomalaa"><label>Guru Pembimbing</label><input name="pembimbing" value="Pak Budi"><label>Tanggal Pengajuan</label><input type="date" name="tanggal"><button class="btn-primary">Kirim Pengajuan →</button></form></div>
<div class="card"><h4>Pengajuan Terakhir</h4>@foreach($seminars ?? [] as $s)<div class="list-row"><span style="font-size:22px">📝</span><div style="flex:1"><b style="font-size:12px">{{ $s->judul }}</b><p style="font-size:10px;color:#64748B">{{ $s->mahasiswa }} • {{ $s->status }}</p></div></div>@endforeach</div>
@endsection
