@extends('layouts.app')

@section('title', 'Input Penilaian')

@section('content')
    <div class="max-w-3xl mx-auto">

        @if(session('success'))
            <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded p-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 bg-red-50 border border-red-200 text-red-800 rounded p-4">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded p-4">
                <p class="font-semibold mb-2">
                    Terdapat kesalahan input:
                </p>

                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('penilaian.store') }}"
              class="bg-white rounded shadow p-6 space-y-6">

            @csrf

            <div>
                <h1 class="text-xl font-bold">
                    Input Nilai Seminar PKL
                </h1>

                <p class="text-sm text-slate-600">
                    Data akan disimpan ke Google Sheets.
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label for="nama_siswa" class="block font-medium mb-1">
                        Nama Siswa
                    </label>

                    <input type="text"
                           id="nama_siswa"
                           name="nama_siswa"
                           value="{{ old('nama_siswa') }}"
                           required
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500">

                    @error('nama_siswa')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nis" class="block font-medium mb-1">
                        NIS
                    </label>

                    <input type="text"
                           id="nis"
                           name="nis"
                           value="{{ old('nis') }}"
                           required
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500">

                    @error('nis')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="kelas" class="block font-medium mb-1">
                        Kelas
                    </label>

                    <input type="text"
                           id="kelas"
                           name="kelas"
                           value="{{ old('kelas') }}"
                           required
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500">

                    @error('kelas')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="judul_pkl" class="block font-medium mb-1">
                        Judul PKL
                    </label>

                    <input type="text"
                           id="judul_pkl"
                           name="judul_pkl"
                           value="{{ old('judul_pkl') }}"
                           required
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500">

                    @error('judul_pkl')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="nama_penguji" class="block font-medium mb-1">
                        Nama Penguji
                    </label>

                    <input type="text"
                           id="nama_penguji"
                           name="nama_penguji"
                           value="{{ old('nama_penguji') }}"
                           required
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500">

                    @error('nama_penguji')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <h2 class="font-semibold text-lg mb-3">
                    Nilai Kriteria
                </h2>

                <div class="space-y-4">
                    @foreach($kriteria as $key => $item)
                        <div>
                            <label for="nilai-{{ $key }}" class="block font-medium mb-1">
                                {{ $item['label'] }}
                                <span class="text-slate-500 text-sm">
                                    (Bobot {{ $item['bobot'] }}%)
                                </span>
                            </label>

                            <input type="number"
                                   id="nilai-{{ $key }}"
                                   name="nilai[{{ $key }}]"
                                   value="{{ old('nilai.' . $key) }}"
                                   min="0"
                                   max="100"
                                   step="0.01"
                                   required
                                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500">

                            @error('nilai.' . $key)
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="catatan" class="block font-medium mb-1">
                    Catatan
                </label>

                <textarea id="catatan"
                          name="catatan"
                          rows="4"
                          class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('catatan') }}</textarea>

                @error('catatan')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-5 py-2 rounded">
                    Simpan ke Google Sheets
                </button>
            </div>

        </form>
    </div>
@endsection