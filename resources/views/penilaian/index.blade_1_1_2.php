@extends('layouts.app')
@section('title','Penilaian')
@section('content')
<header class="hero small"><h1 style="color:white;margin:0">Penilaian (Dosen)</h1><p style="color:#DBEAFE">Pilih seminar yang mau dinilai</p></header>
<main class="main"><div class="course-list">@foreach($seminars ?? [] as $s)<a href="{{ route('penilaian.show', $s->id) }}" class="course-row"><span class="course-icon">⭐</span><div class="flex1"><b>{{ $s->judul }}</b><p>{{ $s->mahasiswa }} • Nilai: {{ $s->nilai ?? '-' }}</p></div><b> Nilai →</b></a>@endforeach</div></main>
@endsection
