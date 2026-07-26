# File Upload Policy

This document fulfills ASVS 5.0 control **V5.1.1**.

## 1. Global Restrictions

All file uploads to the application must comply with the following baseline rules:
- **No Executables**: Uploads of `.php`, `.js`, `.exe`, `.sh`, or similar executable extensions are strictly forbidden.
- **Authentication**: Anonymous file uploads are not permitted.
- **Size Limits**: Enforced at the web server (Nginx/PHP-FPM) level (`upload_max_filesize = 10M`, `post_max_size = 12M`) and application level.
- **Malware Scanning**: Currently deferred as a known accepted risk pending integration with ClamAV.

## 2. Feature-Specific Policies

### Bulk Imports (PBQ, Products, Users)
- **Allowed Types**: `.xlsx` (MIME: `application/vnd.openxmlformats-officedocument.spreadsheetml.sheet`), `.csv` (`text/csv`).
- **Max File Size**: 5 MB.
- **Max Rows**: 500 rows per batch.
- **Validation**:
  - Magic byte validation to ensure true XLSX/CSV files.
  - "Zip Bomb" Protection (V5.2.3): Before parsing an `.xlsx` file (which is a ZIP archive), the system inspects the internal uncompressed size. If the uncompressed size exceeds a safe threshold (e.g., 20MB) or contains too many internal files, the upload is rejected before PhpSpreadsheet attempts to parse it.
- **Storage**: Uploaded files are streamed to memory or stored temporarily in `storage/app/tmp` and deleted immediately after the import job finishes (or fails).

### Study Note Attachments
- **Allowed Types**: `.pdf`, `.jpg`, `.png`.
- **Max File Size**: 2 MB.
- **Validation**: Strict MIME-type checking (`mimes:pdf,jpg,png`).
- **Storage**: Stored in a private, non-publicly-accessible AWS S3 bucket. Access requires an authenticated temporary signed URL or a controller-mediated download (`Content-Disposition: attachment`).

## 3. Rejection Handling

- If a file exceeds the size limit, fails MIME validation, or trips the zip-bomb threshold, the upload is rejected with an HTTP 422 Unprocessable Entity and a user-friendly error message.
- For zip-bomb rejections, a security event is logged.
