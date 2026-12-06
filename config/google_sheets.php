<?php

return [
    // ID spreadsheet diisi dari .env (GOOGLE_SPREADSHEET_ID).
    // Pastikan panjangnya 44 karakter (format ID Google Sheets yang valid).
    'spreadsheet_id' => env('GOOGLE_SPREADSHEET_ID', ''),

    'credentials_path' => env('GOOGLE_CREDENTIALS_PATH', storage_path('app/google/service-account.json')),

    'credentials_base64' => env('GOOGLE_CREDENTIALS_BASE64'),

    'sheet_nilai' => env('GOOGLE_SHEET_NILAI', 'Nilai'),
];
