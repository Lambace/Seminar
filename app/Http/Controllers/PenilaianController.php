<?php

namespace App\Http\Controllers;

use App\Services\GoogleSheetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenilaianController extends Controller
{
    public function __construct(private GoogleSheetService $sheet)
    {
    }

    public function create(): View
    {
        return view('penilaian.create', [
            'kriteria' => config('rubrik.kriteria'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_siswa' => ['required', 'string', 'max:120'],
            'nis' => ['required', 'string', 'max:30'],
            'kelas' => ['required', 'string', 'max:20'],
            'judul_pkl' => ['required', 'string', 'max:255'],
            'nama_penguji' => ['required', 'string', 'max:120'],

            'nilai.laporan' => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai.presentasi' => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai.materi' => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai.sikap' => ['required', 'numeric', 'min:0', 'max:100'],

            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $nilaiAkhir = 0;

        foreach (config('rubrik.kriteria') as $key => $item) {
            $nilaiAkhir += ((float) $validated['nilai'][$key]) * $item['bobot'] / 100;
        }

        $nilaiAkhir = round($nilaiAkhir, 2);

        $predikat = match (true) {
            $nilaiAkhir >= 90 => 'A / Sangat Baik',
            $nilaiAkhir >= 80 => 'B / Baik',
            $nilaiAkhir >= 70 => 'C / Cukup',
            $nilaiAkhir >= 60 => 'D / Kurang',
            default => 'E / Sangat Kurang',
        };

        $row = [
            now()->timezone('Asia/Jakarta')->format('Y-m-d H:i:s'),
            $validated['nama_siswa'],
            $validated['nis'],
            $validated['kelas'],
            $validated['judul_pkl'],
            $validated['nama_penguji'],
            $validated['nilai']['laporan'],
            $validated['nilai']['presentasi'],
            $validated['nilai']['materi'],
            $validated['nilai']['sikap'],
            $nilaiAkhir,
            $predikat,
            $validated['catatan'] ?? '',
        ];

        try {
            $this->sheet->appendRow(
                config('google_sheets.sheet_nilai'),
                $row
            );
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan ke Google Sheets. Periksa konfigurasi/API. Detail: ' . $e->getMessage());
        }

        return redirect()
            ->route('penilaian.create')
            ->with('success', 'Nilai berhasil disimpan ke Google Sheets.');
    }
}