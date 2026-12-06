<?php

namespace App\Services;

use Google\Client;
use Google\Service\Sheets;
use Google\Service\Sheets\ValueRange;
use Illuminate\Support\Facades\File;

class GoogleSheetService
{
    protected Sheets $service;
    protected string $spreadsheetId;

    public function __construct()
    {
        // ID Spreadsheet diambil dari config (google_sheets.spreadsheet_id via env),
        // jangan hardcode di sini.
        $this->spreadsheetId = (string) config('google_sheets.spreadsheet_id');

        if ($this->spreadsheetId === '') {
            throw new \RuntimeException(
                'GOOGLE_SPREADSHEET_ID belum diset di .env atau config/google_sheets.php.'
            );
        }

        $client = new Client();
        $client->setApplicationName(config('app.name'));
        $client->setScopes([
            'https://www.googleapis.com/auth/spreadsheets',
        ]);

        // Path ke file JSON bisa dioverride lewat config/env.
        $path = config('google_sheets.credentials_path', storage_path('app/google/service-account.json'));

        if (!File::exists($path)) {
            throw new \RuntimeException(
                'File JSON Google belum ada. Letakkan file service-account.json di: ' . $path
            );
        }

        $client->setAuthConfig($path);
        $this->service = new Sheets($client);
    }

    public function getRows(string $range): array
    {
        $response = $this->service->spreadsheets_values->get(
            $this->spreadsheetId,
            $range
        );

        return $response->getValues() ?? [];
    }

    public function appendRow(string $sheetName, array $row): void
    {
        $body = new ValueRange();
        $body->setValues([$row]);

        $this->service->spreadsheets_values->append(
            $this->spreadsheetId,
            $sheetName . '!A1',
            $body,
            [
                'valueInputOption' => 'USER_ENTERED',
                'insertDataOption' => 'INSERT_ROWS',
            ]
        );
    }
}