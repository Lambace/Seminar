@extends('layouts.app')
@section('title', 'Rekap Nilai')
@section('content')

<div class="panel">
  <h1>Rekap Nilai Seminar PKL</h1>

  @if($error)
    <div class="alert alert-error">{{ $error }}</div>
  @endif

  {{-- Tabel lebar: di desktop tampil penuh, di HP bisa digeser horizontal --}}
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Timestamp</th>
          <th>Nama Siswa</th>
          <th>NIS</th>
          <th>Kelas</th>
          <th>Judul PKL</th>
          <th>Penguji</th>
          <th>Laporan</th>
          <th>Presentasi</th>
          <th>Materi</th>
          <th>Sikap</th>
          <th>Nilai Akhir</th>
          <th>Predikat</th>
          <th>Catatan</th>
        </tr>
      </thead>
      <tbody>
        @forelse($rekap as $row)
          <tr>
            <td>{{ $row[0] ?? '-' }}</td>
            <td><b>{{ $row[1] ?? '-' }}</b></td>
            <td>{{ $row[2] ?? '-' }}</td>
            <td>{{ $row[3] ?? '-' }}</td>
            <td>{{ $row[4] ?? '-' }}</td>
            <td>{{ $row[5] ?? '-' }}</td>
            <td class="num">{{ $row[6] ?? '-' }}</td>
            <td class="num">{{ $row[7] ?? '-' }}</td>
            <td class="num">{{ $row[8] ?? '-' }}</td>
            <td class="num">{{ $row[9] ?? '-' }}</td>
            <td class="num"><b>{{ $row[10] ?? '-' }}</b></td>
            <td>{{ $row[11] ?? '-' }}</td>
            <td>{{ $row[12] ?? '-' }}</td>
          </tr>
        @empty
          <tr><td colspan="13" style="text-align:center;color:#64748B;padding:16px">Belum ada data penilaian.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <p class="table-caption">💡 Di layar kecil, geser tabel ke samping untuk melihat semua kolom.</p>
</div>

@endsection
