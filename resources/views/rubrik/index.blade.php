@extends('layouts.app')
@section('title', 'Rubrik Penilaian')
@section('content')

<div class="greet-card"><div style="flex:1"><b>Rubrik Penilaian</b><p>Bobot kriteria penilaian seminar PKL</p></div><span style="font-size:32px">📋</span></div>

<div class="panel">
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr><th>Kriteria</th><th>Bobot</th><th>Deskripsi</th></tr>
      </thead>
      <tbody>
        @forelse($kriteria as $item)
          <tr>
            <td><b>{{ $item['label'] }}</b></td>
            <td class="num">{{ $item['bobot'] }}%</td>
            <td>{{ $item['deskripsi'] }}</td>
          </tr>
        @empty
          <tr><td colspan="3" style="text-align:center;color:#64748B;padding:16px">Belum ada kriteria penilaian.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <p class="table-caption">Nilai tiap kriteria menggunakan skala 0-100. Nilai akhir dihitung dari total nilai dikali bobot masing-masing kriteria.</p>
</div>

@endsection
