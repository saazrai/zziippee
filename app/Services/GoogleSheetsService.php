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

            $rows = $response->getValues() ?? [];
            if (empty($rows)) {
                return [];
            }

            // The first row is the header. Determine the meaningful column
            // boundary by finding the last non-empty header cell. The API
            // often returns trailing empty cells (e.g. from formatting or
            // merged cells), inflating count($header) well beyond the
            // actual data columns.
            $header = $rows[0];
            $headerColCount = 0;
            foreach ($header as $i => $cell) {
                if (self::cellHasContent($cell)) {
                    $headerColCount = $i + 1;
                }
            }
            if ($headerColCount === 0) {
                return [];
            }
            // Trim header itself to the meaningful columns
            $header = array_slice($header, 0, $headerColCount);

            $dataRows = array_slice($rows, 1);

            // Filter out rows that have no meaningful content within the
            // header-defined columns. This ignores stray data in distant
            // columns (notes, formulas, etc.) that inflate the row count.
            $dataRows = array_values(array_filter($dataRows, function ($row) use ($headerColCount) {
                if (! is_array($row) || empty($row)) {
                    return false;
                }
                // Only inspect cells within the header's column range
                $relevant = array_slice($row, 0, $headerColCount);
                foreach ($relevant as $cell) {
                    if (self::cellHasContent($cell)) {
                        return true;
                    }
                }

                return false;
            }));

            // Trim each data row to the header's column count so downstream
            // code never sees ghost columns beyond the header boundary.
            $dataRows = array_map(function ($row) use ($headerColCount) {
                return array_slice($row, 0, $headerColCount);
            }, $dataRows);

            return array_merge([$header], $dataRows);
        } catch (Exception $e) {
            if ($e->getCode() === 400 || $e->getCode() === 404) {
                return [];
            }
            throw $e;
        }
    }

    /**
     * Get all tab names in a Google Spreadsheet.
     *
     * @return array<int, string>
     */
    public function getTabNames(string $spreadsheetId): array
    {
        try {
            $spreadsheet = $this->sheets()->spreadsheets->get($spreadsheetId);
            $sheets = $spreadsheet->getSheets() ?? [];
            $names = [];
            foreach ($sheets as $sheet) {
                $props = $sheet->getProperties();
                if ($props && $props->getTitle()) {
                    $names[] = $props->getTitle();
                }
            }

            return $names;
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Check if a given sheet tab is a question/MCQ tab.
     *
     * @param  array<int, mixed>  $headerRow
     */
    public static function isQuestionTab(string $tabName, array $headerRow = []): bool
    {
        $lower = strtolower(trim($tabName));
        if (in_array($lower, ['mcqs', 'questions', 'question bank', 'exam questions', 'all mcqs', 'all questions', 'items', 'question'], true)) {
            return true;
        }
        if (preg_match('/^(?:d|domain|sec|section|module|unit|part|tab|sheet)\s*\d+.*$/i', $lower)) {
            return true;
        }
        if (in_array($lower, ['domains', 'objectives', 'lessons', 'topics', 'concepts', 'supporting tasks', 'supporting task', 'tasks', 'curriculum', 'overview', 'summary'], true)) {
            return false;
        }
        foreach ($headerRow as $col) {
            $colName = strtolower(trim((string) $col));
            if (in_array($colName, ['question', 'question_text', 'question text', 'stem', 'question_stem', 'correct_option', 'option_a', 'production_ready', 'bloom_id'], true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if a cell value has meaningful visible content.
     *
     * PHP's trim() only strips ASCII whitespace. Google Sheets cells can
     * contain non-breaking spaces (\xC2\xA0), zero-width spaces, and
     * other Unicode separators/control characters that look blank but
     * aren't caught by trim(). This method strips all of them.
     */
    private static function cellHasContent(mixed $cell): bool
    {
        if ($cell === null || $cell === '' || $cell === false) {
            return false;
        }

        $str = (string) $cell;

        // Strip all Unicode whitespace, separators (\p{Z}), and invisible
        // control/format characters (\p{C}) — covers non-breaking space,
        // zero-width space, BOM, soft hyphen, etc.
        $stripped = preg_replace('/[\s\p{Z}\p{C}]+/u', '', $str);

        return $stripped !== '';
    }

    /**
     * List direct subfolders of a Drive folder.
     *
     * @return array<int, array{id: string, name: string, folderId: string}>
     */
    public function listSubfolders(string $folderId): array
    {
        $results = $this->drive()->files->listFiles([
            'q' => "'{$folderId}' in parents and mimeType='application/vnd.google-apps.folder' and trashed=false",
            'fields' => 'files(id,name)',
            'pageSize' => 100,
        ]);

        $folders = [];
        foreach ($results->getFiles() ?? [] as $file) {
            $folders[] = [
                'id' => $file->getId(),
                'name' => $file->getName(),
                'folderId' => $file->getId(),
            ];
        }

        return $folders;
    }

    /**
     * List spreadsheets inside a Drive folder.
     *
     * @return array<int, array{id: string, name: string, folderId: string}>
     */
    public function listSpreadsheetsInFolder(string $folderId): array
    {
        $results = $this->drive()->files->listFiles([
            'q' => "'{$folderId}' in parents and mimeType='application/vnd.google-apps.spreadsheet' and trashed=false",
            'fields' => 'files(id,name)',
            'pageSize' => 100,
        ]);

        $spreadsheets = [];
        foreach ($results->getFiles() ?? [] as $file) {
            $spreadsheets[] = [
                'id' => $file->getId(),
                'name' => $file->getName(),
                'folderId' => $folderId,
            ];
        }

        return $spreadsheets;
    }

    /**
     * Get worksheet metadata (titles + row counts) for a spreadsheet.
     *
     * @return array<int, array{title: string, gid: string, rowCount: int}>
     */
    public function getWorksheetMetadata(string $spreadsheetId): array
    {
        $spreadsheet = $this->sheets()->spreadsheets->get($spreadsheetId, [
            'fields' => 'sheets.properties.title,sheets.properties.sheetId,sheets.properties.gridProperties.rowCount',
        ]);

        $metadata = [];
        foreach ($spreadsheet->getSheets() ?? [] as $sheet) {
            $properties = $sheet->getProperties();
            if (! $properties) {
                continue;
            }
            $gridProperties = $properties->getGridProperties();
            $metadata[] = [
                'title' => $properties->getTitle() ?? '',
                'gid' => (string) ($properties->getSheetId() ?? ''),
                'rowCount' => (int) ($gridProperties?->getRowCount() ?? 0),
            ];
        }

        return $metadata;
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

        $client = new Client;
        $client->setAuthConfig($this->resolveAuthConfig());
        $client->setScopes([
            Sheets::SPREADSHEETS_READONLY,
            Drive::DRIVE_READONLY,
        ]);

        return $this->googleClient = $client;
    }

    /**
     * Resolve the service account credentials, preferring the base64-encoded
     * JSON env var (used on hosts like Laravel Cloud with no writable file
     * storage for secrets) and falling back to a credentials file on disk
     * for local development.
     *
     * @return array<string, mixed>|string
     */
    private function resolveAuthConfig(): array|string
    {
        $encoded = config('services.google.sheets_credentials_json');

        if ($encoded) {
            $decoded = base64_decode($encoded, true);
            $credentials = $decoded !== false ? json_decode($decoded, true) : null;

            if (! is_array($credentials)) {
                throw new RuntimeException(
                    'GOOGLE_SHEETS_CREDENTIALS_JSON is not valid base64-encoded JSON.'
                );
            }

            return $credentials;
        }

        $credentialsPath = config('services.google.sheets_credentials_path');
        $absolutePath = $credentialsPath ? base_path($credentialsPath) : null;

        if (! $absolutePath || ! file_exists($absolutePath)) {
            throw new RuntimeException(
                "Google service account credentials file not found at: {$absolutePath}"
            );
        }

        return $absolutePath;
    }
}
