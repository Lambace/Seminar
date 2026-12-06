@extends('layouts.app')
@section('title','Form Pengajuan')
@section('content')
<header class="hero small"><h1 style="color:white;margin:0">Form Pengajuan</h1></header>
<main class="main"><div class="card"><p>Form ini sama dengan halaman Pengajuan. Silakan isi di sana.</p><a href="{{ route('pengajuan.index') }}" class="btn-primary">← Ke Pengajuan</a></div></main>
@endsection
