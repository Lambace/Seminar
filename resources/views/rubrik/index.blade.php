@extends('layouts.app')

@section('title', 'Rubrik Penilaian')

@section('content')
    <div class="bg-white rounded shadow p-6">
        <h1 class="text-xl font-bold mb-4">
            Rubrik Penilaian Seminar PKL
        </h1>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm border-collapse">
                <thead>
                    <tr class="bg-slate-100">
                        <th class="border p-2 text-left">Kriteria</th>
                        <th class="border p-2 text-left">Bobot</th>
                        <th class="border p-2 text-left">Deskripsi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kriteria as $item)
                        <tr>
                            <td class="border p-2 font-medium">
                                {{ $item['label'] }}
                            </td>

                            <td class="border p-2">
                                {{ $item['bobot'] }}%
                            </td>

                            <td class="border p-2">
                                {{ $item['deskripsi'] }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="border p-2 text-center">
                                Belum ada kriteria penilaian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="mt-4 text-sm text-slate-600">
            Nilai tiap kriteria menggunakan skala 0-100.
            Nilai akhir dihitung dari total nilai dikali bobot masing-masing kriteria.
        </p>
    </div>
@endsection