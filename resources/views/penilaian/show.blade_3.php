@extends('layouts.app')
@section('title','Form Nilai')
@section('content')
<header class="hero small"><h1 style="color:white;margin:0">Form Penilaian</h1><p style="color:#DBEAFE">{{ $seminar->judul }} • {{ $seminar->mahasiswa }}</p></header>
<main class="main"><div class="card"><p style="font-size:12px;color:#64748B">Isi nilai 0-100 untuk tiap kriteria. Total dihitung otomatis pakai bobot.</p><form method="POST" action="{{ route('penilaian.store', $seminar->id) }}">@csrf @foreach($kriteria as $k)<label style="display:block;margin-top:14px"><b>{{ $k['label'] }} ({{ $k['bobot'] }}%)</b><br><small style="color:#64748B">{{ $k['desc'] }}</small><br><input type="number" min="0" max="100" name="{{ $k['key'] }}" required value="85" style="width:100%;padding:10px;border:1px solid #E2E8F0;border-radius:10px;margin-top:6px"></label>@endforeach<button class="btn-primary" style="border:0;cursor:pointer;margin-top:18px">Simpan Nilai & Hitung Total →</button></form></div></main>
@endsection
