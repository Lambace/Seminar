@extends('layouts.app')
@section('title','Hasil & Nilai')
@section('content')
<header class="hero small"><h1 style="color:white;margin:0">Hasil & Nilai</h1><p style="color:#DBEAFE">Rekap penilaian seminar PKL</p></header>
<main class="main">@if(session('success'))<div class="card" style="background:#DCFCE7;margin-bottom:12px">{{ session('success') }}</div>@endif<div class="course-list">@foreach($seminars ?? [] as $s)<div class="course-row"><span class="course-icon">🏆</span><div class="flex1"><b>{{ $s->judul }}</b><p>{{ $s->mahasiswa }} • {{ $s->predikat ?? 'Belum dinilai' }}</p></div><b>{{ $s->nilai ?? '-' }}</b></div>@endforeach</div><div class="card" style="margin-top:14px"><b>Cara Hitung Nilai</b><p style="font-size:12px;color:#475569;margin-top:8px;line-height:1.6">Total = (Laporan×20%) + (Presentasi×20%) + (Penguasaan×25%) + (Tanya Jawab×20%) + (Sikap×15%)<br>85+ = A • 75+ = B • 65+ = C • &lt;65 = D / Tidak Lulus</p></div></main>
@endsection
