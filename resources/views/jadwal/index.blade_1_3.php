@extends('layouts.app')
@section('title','Jadwal Seminar')
@section('content')
<header class="hero small"><h1 style="color:white;margin:0">Jadwal Seminar</h1><p style="color:#DBEAFE">Semua jadwal seminar PKL</p></header>
<main class="main"><div class="course-list">@foreach($seminars ?? [] as $s)<a href="{{ route('penilaian.show', $s->id) }}" class="course-row"><span class="course-icon">📅</span><div class="flex1"><b>{{ $s->judul }}</b><p>{{ $s->mahasiswa }} • {{ $s->tanggal }} • {{ $s->ruang ?? 'Ruang Seminar 1' }}</p></div><b>{{ $s->status }}</b></a>@endforeach</div></main>
@endsection
