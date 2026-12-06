@extends('layouts.app')
@section('title','Form Pengajuan')
@section('content')
<div class="greet-card"><div style="flex:1"><b>Form Pengajuan</b><p>Isi di halaman Pengajuan</p></div></div>
<div class="card"><a href="{{ route('pengajuan.index') }}" class="btn-primary">← Ke Pengajuan</a></div>
@endsection
