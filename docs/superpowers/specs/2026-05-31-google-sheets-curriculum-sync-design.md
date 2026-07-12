# Google Sheets Curriculum Sync — Design Spec

**Date:** 2026-05-31  
**Status:** Approved

## Overview

Add a "Sync from Google Sheets" option to the curriculum import page so admins can pull data directly from a named Google Sheets document instead of manually downloading and uploading an XLSX file. The feature uses a service account (no per-user OAuth) and reuses the entire existing async job + SSE progress pipeline.

## Architecture

### New: `GoogleSheetsService` (`app/Services/GoogleSheetsService.php`)

Authenticates using a service account JSON key file. Path configured in `.env`:

```
GOOGLE_APPLICATION_CREDENTIALS=storage/app/google/zziippee-69097baa1fb9.json
```

Two public methods:
- `findSpreadsheetByName(string $name): string` — searches Google Drive for a spreadsheet with that title, returns its spreadsheet ID. Throws `RuntimeException` if not found.
- `readTab(string $spreadsheetId, string $tabName): array` — returns all rows as a 2D array (rows × columns). Returns empty array if tab doesn't exist.

Uses `google/apiclient:^2.0` (composer package).

### New controller method: `CurriculumImportController::syncFromSheets`

- Route: `POST admin/courses/{course}/sync-from-sheets`
- Named: `admin.catalog.courses.sync-from-sheets`
- Request validation: `sheet_name` (optional string, defaults to `$course->code`)
- Flow:
  1. Call `GoogleSheetsService::findSpreadsheetByName($sheetName)` — 422 if not found
  2. Read tabs: `Domains`, `Objectives`, `Lessons`, `Topics`, `Concepts`
  3. Build a PhpSpreadsheet object in memory, one worksheet per tab
  4. Save as XLSX to `storage/app/imports/curriculum/{uuid}.xlsx`
  5. Create `CurriculumImportRun` with `original_filename = "{sheetName} (Google Sheets)"`
  6. Dispatch `ImportCurriculumJob::dispatch($importId)`
  7. Return `{importId, message}` — same shape as file upload response

### Frontend: `ImportCurriculum.vue`

- Add "Sync from Google Sheets" button below the file upload form
- On click: `window.prompt()` pre-filled with `course.code`
- If user cancels: abort. If confirms: POST to `sync-from-sheets` route
- On success: set `importId` and call existing `setupEventListener()` — progress overlay works unchanged
- On 422/500: show inline error message (no overlay)

## Data Flow

```
Admin clicks "Sync from Google Sheets"
  → prompt(course.code) → editable sheet name
  → POST /admin/courses/{course}/sync-from-sheets  {sheet_name}
  → GoogleSheetsService searches Drive by name
  → reads 5 tabs via Sheets API
  → PhpSpreadsheet writes temp XLSX to storage
  → CurriculumImportRun created (source: Google Sheets)
  → ImportCurriculumJob dispatched
  → SSE stream → existing progress overlay
  → temp file deleted in job's finally block
```

## Error Handling

| Scenario | Behaviour |
|---|---|
| Spreadsheet not found in Drive | 422 before job queued; inline error in UI |
| Auth failure (missing/invalid credentials file) | 500; no import run created |
| Missing `Domains` tab | Job fails via existing `RuntimeException` → `failed` status on overlay |
| Google API quota / network error | Caught by job's `Throwable` handler → `failed` status on overlay |

## Config

- Credentials file: `storage/app/google/zziippee-69097baa1fb9.json`
- `.env` key: `GOOGLE_APPLICATION_CREDENTIALS`
- `config/services.php`: add `google.credentials_path => env('GOOGLE_APPLICATION_CREDENTIALS')`
- New composer dependency: `google/apiclient:^2.0`

## Testing

- **Feature:** `SyncCurriculumFromSheetsTest` — mock `GoogleSheetsService`, assert `CurriculumImportRun` created, `ImportCurriculumJob` dispatched with correct path, 422 returned when spreadsheet not found
- **Unit:** `GoogleSheetsServiceTest` — mock Google HTTP client, assert Drive search query shape and tab read returns 2D array
- Existing import job/service tests are unchanged
