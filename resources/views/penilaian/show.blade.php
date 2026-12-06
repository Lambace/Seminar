@extends('layouts.app')
@section('title','Form Penilaian')
@section('content')
<div class="greet-card"><div style="flex:1"><b>Form Penilaian</b><p>{{ $seminar->judul }} • {{ $seminar->mahasiswa }}</p></div><span style="font-size:32px">⭐</span></div>
<div class="card"><p style="font-size:12px">Isi nilai 0-100. Total dihitung otomatis pakai bobot.</p><form method="POST" action="{{ route('penilaian.store', $seminar->id) }}">@csrf @foreach($kriteria as $k)<label>{{ $k['label'] }} ({{ $k['bobot'] }}%) - {{ $k['desc'] }}</label><input type="number" min="0" max="100" name="{{ $k['key'] }}" required value="85">@endforeach<button class="btn-primary">Simpan Nilai & Hitung Total →</button></form></div>
@endsection
