<?php

namespace App\Services;

use Google\Client;
use Google\Service\Drive;
use Google\Service\Exception;
use Google\Service\Sheets;
use RuntimeException;

class GoogleSheetsService
{
    private ?Client $googleClient = null;

    private ?Drive $driveService = null;

    private ?Sheets $sheetsService = null;

    public function findSpreadsheetByName(string $name): string
    {
        $escapedName = str_replace("'", "\\'", $name);

        $results = $this->drive()->files->listFiles([
            'q' => "name='{$escapedName}' and mimeType='application/vnd.google-apps.spreadsheet' and trashed=false",
            'fields' => 'files(id,name)',
            'pageSize' => 1,
        ]);

        $files = $results->getFiles();

        if (empty($files)) {
            throw new RuntimeException("Google Sheets document '{$name}' not found in Drive.");
        }

        return $files[0]->getId();
    }

    /** @return array<int, array<int, mixed>> */
    public function readTab(string $spreadsheetId, string $tabName): array
    {
        try {
            // Append "!A:ZZ" so the API treats $tabName as a sheet name, not a cell
            // reference. Without it, a name like "D2" is parsed as cell D2 in the
            // default sheet instead of the tab named "D2".
            $range = $tabName.'!A:ZZ';
            $response = $this->sheets()->spreadsheets_values->get($spreadsheetId, $range);

            return $response->getValues() ?? [];
        } catch (Exception $e) {
            if ($e->getCode() === 400 || $e->getCode() === 404) {
                return [];
            }
            throw $e;
        }
    }

    private function drive(): Drive
    {
        return $this->driveService ??= new Drive($this->client());
    }

    private function sheets(): Sheets
    {
        return $this->sheetsService ??= new Sheets($this->client());
    }

    private function client(): Client
    {
        if ($this->googleClient !== null) {
            return $this->googleClient;
        }

        $credentialsPath = config('services.google.sheets_credentials_path');
        $absolutePath = $credentialsPath ? base_path($credentialsPath) : null;

        if (! $absolutePath || ! file_exists($absolutePath)) {
            throw new RuntimeException(
                "Google service account credentials file not found at: {$absolutePath}"
            );
        }

        $client = new Client;
        $client->setAuthConfig($absolutePath);
        $client->setScopes([
            Sheets::SPREADSHEETS_READONLY,
            Drive::DRIVE_READONLY,
        ]);

        return $this->googleClient = $client;
    }
}
