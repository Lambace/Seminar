<?php

namespace App\Http\Controllers;

use App\Services\GoogleSheetService;
use Illuminate\View\View;

class RekapController extends Controller
{
    public function index(GoogleSheetService $sheet): View
    {
        $error = null;
        $rekap = collect();

        try {
            $range = config('google_sheets.sheet_nilai') . '!A1:M';

            $rows = $sheet->getRows($range);

            $rekap = collect($rows)->skip(1)->values();
        } catch (\Throwable $e) {
            $error = 'Gagal membaca Google Sheets: ' . $e->getMessage();
        }

        return view('rekap.index', [
            'rekap' => $rekap,
            'error' => $error,
        ]);
    }
}