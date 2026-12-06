@extends('layouts.app')
@section('title', 'Input Penilaian')
@section('content')

<div class="greet-card"><div style="flex:1"><b>Input Nilai Seminar PKL</b><p>Data akan disimpan ke Google Sheets</p></div><span style="font-size:32px">✍️</span></div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
@if($errors->any())
  <div class="alert alert-warn">
    <b>Terdapat kesalahan input:</b>
    <ul style="margin:6px 0 0;padding-left:18px;font-size:12px">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
  </div>
@endif

<form method="POST" action="{{ route('penilaian.store') }}" class="card">
  @csrf

  <h4 style="margin-top:4px">Identitas</h4>
  <div class="form-grid">
    <div>
      <label for="nama_siswa">Nama Siswa</label>
      <input type="text" id="nama_siswa" name="nama_siswa" value="{{ old('nama_siswa') }}" required autocomplete="off">
      @error('nama_siswa')<p class="muted" style="color:#DC2626">{{ $message }}</p>@enderror
    </div>
    <div>
      <label for="nis">NIS</label>
      <input type="text" id="nis" name="nis" value="{{ old('nis') }}" required inputmode="numeric" autocomplete="off">
      @error('nis')<p class="muted" style="color:#DC2626">{{ $message }}</p>@enderror
    </div>
    <div>
      <label for="kelas">Kelas</label>
      <input type="text" id="kelas" name="kelas" value="{{ old('kelas') }}" required autocomplete="off">
      @error('kelas')<p class="muted" style="color:#DC2626">{{ $message }}</p>@enderror
    </div>
    <div>
      <label for="judul_pkl">Judul PKL</label>
      <input type="text" id="judul_pkl" name="judul_pkl" value="{{ old('judul_pkl') }}" required autocomplete="off">
      @error('judul_pkl')<p class="muted" style="color:#DC2626">{{ $message }}</p>@enderror
    </div>
    <div class="full">
      <label for="nama_penguji">Nama Penguji</label>
      <input type="text" id="nama_penguji" name="nama_penguji" value="{{ old('nama_penguji') }}" required autocomplete="off">
      @error('nama_penguji')<p class="muted" style="color:#DC2626">{{ $message }}</p>@enderror
    </div>
  </div>

  <h4>Nilai Kriteria (0-100)</h4>
  <div class="form-grid">
    @foreach($kriteria as $key => $item)
      <div>
        <label for="nilai-{{ $key }}">{{ $item['label'] }} <span class="muted">(Bobot {{ $item['bobot'] }}%)</span></label>
        <input type="number" id="nilai-{{ $key }}" name="nilai[{{ $key }}]" value="{{ old('nilai.' . $key) }}" min="0" max="100" step="0.01" inputmode="decimal" required>
        @error('nilai.' . $key)<p class="muted" style="color:#DC2626">{{ $message }}</p>@enderror
      </div>
    @endforeach
  </div>

  <label for="catatan">Catatan</label>
  <textarea id="catatan" name="catatan" rows="4">{{ old('catatan') }}</textarea>
  @error('catatan')<p class="muted" style="color:#DC2626">{{ $message }}</p>@enderror

  <button type="submit" class="btn-primary">Simpan ke Google Sheets →</button>
</form>

@endsection
