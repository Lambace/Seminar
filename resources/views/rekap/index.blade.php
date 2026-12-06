@extends('layouts.app')

@section('title', 'Rekap Nilai')

@section('content')
    <div class="bg-white rounded shadow p-6">

        <h1 class="text-xl font-bold mb-4">
            Rekap Nilai Seminar PKL
        </h1>

        @if($error)
            <div class="mb-4 bg-red-50 border border-red-200 text-red-800 rounded p-4">
                {{ $error }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm border-collapse">
                <thead>
                    <tr class="bg-slate-100">
                        <th class="border p-2 text-left">Timestamp</th>
                        <th class="border p-2 text-left">Nama Siswa</th>
                        <th class="border p-2 text-left">NIS</th>
                        <th class="border p-2 text-left">Kelas</th>
                        <th class="border p-2 text-left">Judul PKL</th>
                        <th class="border p-2 text-left">Penguji</th>
                        <th class="border p-2 text-left">Laporan</th>
                        <th class="border p-2 text-left">Presentasi</th>
                        <th class="border p-2 text-left">Materi</th>
                        <th class="border p-2 text-left">Sikap</th>
                        <th class="border p-2 text-left">Nilai Akhir</th>
                        <th class="border p-2 text-left">Predikat</th>
                        <th class="border p-2 text-left">Catatan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($rekap as $row)
                        <tr>
                            <td class="border p-2">{{ $row[0] ?? '-' }}</td>
                            <td class="border p-2">{{ $row[1] ?? '-' }}</td>
                            <td class="border p-2">{{ $row[2] ?? '-' }}</td>
                            <td class="border p-2">{{ $row[3] ?? '-' }}</td>
                            <td class="border p-2">{{ $row[4] ?? '-' }}</td>
                            <td class="border p-2">{{ $row[5] ?? '-' }}</td>
                            <td class="border p-2">{{ $row[6] ?? '-' }}</td>
                            <td class="border p-2">{{ $row[7] ?? '-' }}</td>
                            <td class="border p-2">{{ $row[8] ?? '-' }}</td>
                            <td class="border p-2">{{ $row[9] ?? '-' }}</td>
                            <td class="border p-2 font-semibold">{{ $row[10] ?? '-' }}</td>
                            <td class="border p-2">{{ $row[11] ?? '-' }}</td>
                            <td class="border p-2">{{ $row[12] ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="13" class="border p-3 text-center text-slate-500">
                                Belum ada data penilaian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
@endsection