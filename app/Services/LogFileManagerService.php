<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\File;

class LogFileManagerService
{
    /**
     * Return metadata for all .log files under the given directory.
     *
     * @return array<int, array{name: string, size: string, modified: string}>
     */
    public function getLogFiles(string $logPath): array
    {
        $files = [];

        if (! File::exists($logPath)) {
            return $files;
        }

        foreach (File::files($logPath) as $file) {
            if (str_ends_with($file->getFilename(), '.log')) {
                $files[] = [
                    'name' => $file->getFilename(),
                    'size' => $this->formatBytes($file->getSize()),
                    'modified' => Carbon::createFromTimestamp($file->getMTime())->format('Y-m-d H:i:s'),
                ];
            }
        }

        usort($files, fn ($a, $b) => strcmp($a['name'], $b['name']));

        return $files;
    }

    /**
     * Read, parse, and optionally date-filter log entries from a file.
     *
     * Returns up to 100 entries, newest first.
     *
     * @return array<int, array{timestamp: string, environment: string, level: string, message: string, context: array, raw: string}>
     */
    public function getLogEntries(string $logPath, string $filename, ?string $date = null, ?string $dateFrom = null, ?string $dateTo = null): array
    {
        $entries = [];
        $filePath = $logPath.DIRECTORY_SEPARATOR.$filename;

        if ($date && ! str_contains($filename, $date)) {
            $baseName = str_replace('.log', '', $filename);
            $filePath = $logPath.DIRECTORY_SEPARATOR.$baseName.'-'.$date.'.log';
        }

        if (! File::exists($filePath)) {
            return $entries;
        }

        try {
            $content = File::get($filePath);
            $lines = explode("\n", $content);
            $currentEntry = null;

            foreach ($lines as $line) {
                if (empty(trim($line))) {
                    continue;
                }

                if (preg_match('/^\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\]/', $line)) {
                    if ($currentEntry) {
                        $entries[] = $currentEntry;
                    }
                    $currentEntry = $this->parseLogLine($line);
                } else {
                    if ($currentEntry) {
                        $currentEntry['message'] .= "\n".$line;
                    }
                }
            }

            if ($currentEntry) {
                $entries[] = $currentEntry;
            }

            if ($dateFrom || $dateTo) {
                $entries = array_values(array_filter($entries, function ($entry) use ($dateFrom, $dateTo) {
                    $entryDate = substr($entry['timestamp'], 0, 10);

                    return (! $dateFrom || $entryDate >= $dateFrom)
                        && (! $dateTo || $entryDate <= $dateTo);
                }));
            }

            return array_slice(array_reverse($entries), 0, 100);
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Parse a single Laravel-format log line into a structured entry.
     *
     * @return array{timestamp: string, environment: string, level: string, message: string, context: array, raw: string}
     */
    public function parseLogLine(string $line): array
    {
        $pattern = '/^\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\] (\w+)\.(\w+): (.+)$/';

        if (preg_match($pattern, $line, $matches)) {
            $message = $matches[4];
            $context = [];

            if (preg_match('/^(.+?) (\{.+\})$/', $message, $contextMatches)) {
                $message = $contextMatches[1];
                try {
                    $context = json_decode($contextMatches[2], true) ?? [];
                } catch (\Exception $e) {
                    // Keep original message if JSON parsing fails
                }
            }

            return [
                'timestamp' => $matches[1],
                'environment' => $matches[2],
                'level' => $matches[3],
                'message' => trim($message),
                'context' => $context,
                'raw' => $line,
            ];
        }

        return [
            'timestamp' => now()->format('Y-m-d H:i:s'),
            'environment' => 'unknown',
            'level' => 'info',
            'message' => $line,
            'context' => [],
            'raw' => $line,
        ];
    }

    /**
     * Format a byte count into a human-readable string (B / KB / MB / GB).
     */
    public function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision).' '.$units[$i];
    }
}
