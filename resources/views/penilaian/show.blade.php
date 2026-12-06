@extends('layouts.app')
@section('title','Form Penilaian')
@section('content')
<div class="greet-card"><div style="flex:1"><b>Form Penilaian</b><p>{{ $seminar->judul }} • {{ $seminar->mahasiswa }}</p></div><span style="font-size:32px">⭐</span></div>

@if($errors->any())
  <div class="alert alert-warn">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
@endif

<div class="card">
  <p style="font-size:12px">Isi nilai 0-100. Total dihitung otomatis pakai bobot.</p>
  <form method="POST" action="{{ route('penilaian.store', $seminar->id) }}">
    @csrf
    @foreach($kriteria as $k)
      <label for="nilai-{{ $k['key'] }}">{{ $k['label'] }} ({{ $k['bobot'] }}%) — {{ $k['desc'] }}</label>
      <input type="number" id="nilai-{{ $k['key'] }}" name="{{ $k['key'] }}" min="0" max="100" step="0.01" inputmode="decimal" required value="{{ old($k['key'], 85) }}">
    @endforeach
    <button class="btn-primary">Simpan Nilai & Hitung Total →</button>
  </form>
</div>
@endsection
