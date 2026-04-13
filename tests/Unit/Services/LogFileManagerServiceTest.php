<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Services\LogFileManagerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

final class LogFileManagerServiceTest extends TestCase
{
    use RefreshDatabase;

    private LogFileManagerService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new LogFileManagerService();
    }

    public function test_get_log_files_returns_empty_array_when_directory_does_not_exist(): void
    {
        $files = $this->service->getLogFiles('/nonexistent/path');

        $this->assertEmpty($files);
    }

    public function test_get_log_files_returns_only_log_files(): void
     {
        $logPath = storage_path('logs');
         $testDir = $logPath . '/test_get_log_files';
         File::makeDirectory($testDir, 0755, true, true);

         File::put($testDir . '/test.log', 'test content');
         File::put($testDir . '/notlog.txt', 'test content');
         File::put($testDir . '/another.log', 'test content');

         $files = $this->service->getLogFiles($testDir);

         $this->assertCount(2, $files);
         $fileNames = array_column($files, 'name');
         $this->assertContains('another.log', $fileNames);
         $this->assertContains('test.log', $fileNames);
         $this->assertNotContains('notlog.txt', $fileNames);

         File::deleteDirectory($testDir);
     }

    public function test_get_log_files_returns_sorted_by_name(): void
    {
         $logPath = storage_path('logs');
         $testDir = $logPath . '/test_get_log_files_sorted';
         File::makeDirectory($testDir, 0755, true, true);

         File::put($testDir . '/c.log', 'c');
         File::put($testDir . '/a.log', 'a');
         File::put($testDir . '/b.log', 'b');

         $files = $this->service->getLogFiles($testDir);

         $fileNames = array_column($files, 'name');
         $this->assertSame(['a.log', 'b.log', 'c.log'], $fileNames);

         File::deleteDirectory($testDir);
     }

    public function test_format_bytes_formats_correctly(): void
    {
         $this->assertStringStartsWith('10 B', $this->service->formatBytes(10));
         $this->assertStringStartsWith('1024 B', $this->service->formatBytes(1024));
         $this->assertStringStartsWith('1.5 KB', $this->service->formatBytes(1536));
         $this->assertStringStartsWith('1 MB', $this->service->formatBytes(1048576));
         $this->assertStringStartsWith('1.5 MB', $this->service->formatBytes(1572864));
         $this->assertStringStartsWith('1 GB', $this->service->formatBytes(1073741824));
     }

    public function test_get_log_entries_returns_empty_array_when_file_does_not_exist(): void
     {
         $entries = $this->service->getLogEntries(storage_path('logs'), 'nonexistent.log');

         $this->assertEmpty($entries);
     }

    public function test_get_log_entries_parses_laravel_log_format(): void
     {
         $logPath = storage_path('logs');
         $testFile = $logPath . '/test.log';

         $content = "[2026-04-13 10:00:00] testing.INFO: Test message {\"key\": \"value\"}\n";
         $content .= "[2026-04-13 10:01:00] app.ERROR: Error message {\"error\": \"test\"}\n";
         File::put($testFile, $content);

         $entries = $this->service->getLogEntries($logPath, 'test.log');

         $this->assertCount(2, $entries);
         $this->assertSame('2026-04-13 10:01:00', $entries[0]['timestamp']);
         $this->assertSame('app', $entries[0]['environment']);
         $this->assertSame('ERROR', $entries[0]['level']);
         $this->assertSame('Error message', $entries[0]['message']);
         $this->assertSame(['error' => 'test'], $entries[0]['context']);

         $this->assertSame('2026-04-13 10:00:00', $entries[1]['timestamp']);
         $this->assertSame('testing', $entries[1]['environment']);
         $this->assertSame('INFO', $entries[1]['level']);
         $this->assertSame('Test message', $entries[1]['message']);
         $this->assertSame(['key' => 'value'], $entries[1]['context']);

         File::delete($testFile);
     }

    public function test_get_log_entries_handles_multiline_messages(): void
     {
         $logPath = storage_path('logs');
         $testFile = $logPath . '/test_multiline.log';

         $content = "[2026-04-13 10:00:00] app.ERROR: Error message {\"key\": \"value\"}\n";
         $content .= "  Stack trace line 1\n";
         $content .= "  Stack trace line 2\n";
         File::put($testFile, $content);

         $entries = $this->service->getLogEntries($logPath, 'test_multiline.log');

         $this->assertCount(1, $entries);
         $this->assertStringContainsString('Stack trace line 1', $entries[0]['message']);
         $this->assertStringContainsString('Stack trace line 2', $entries[0]['message']);

         File::delete($testFile);
     }

    public function test_get_log_entries_limits_to_100_entries(): void
     {
         $logPath = storage_path('logs');
         $testFile = $logPath . '/test_limit.log';

         $content = '';
         for ($i = 0; $i < 150; $i++) {
             $content .= "[2026-04-13 10:00:{$i}] app.INFO: Message {$i}\n";
         }
         File::put($testFile, $content);

         $entries = $this->service->getLogEntries($logPath, 'test_limit.log');

         $this->assertCount(100, $entries);

         File::delete($testFile);
     }

    public function test_get_log_entries_filters_by_date(): void
     {
         $logPath = storage_path('logs');
         $testFile = $logPath . '/test_date.log';

         $content = "[2026-04-10 10:00:00] app.INFO: Message 1\n";
         $content .= "[2026-04-13 10:00:00] app.INFO: Message 2\n";
         $content .= "[2026-04-15 10:00:00] app.INFO: Message 3\n";
         File::put($testFile, $content);

         $entries = $this->service->getLogEntries($logPath, 'test_date.log', null, '2026-04-11', '2026-04-14');

         $this->assertCount(1, $entries);
         $this->assertSame('Message 2', $entries[0]['message']);

         File::delete($testFile);
     }

    public function test_get_log_entries_falls_back_to_date_in_filename(): void
     {
         $logPath = storage_path('logs');
         $testFile = $logPath . '/test-2026-04-13.log';

         $content = "[2026-04-13 10:00:00] app.INFO: Message\n";
         File::put($testFile, $content);

         $entries = $this->service->getLogEntries($logPath, 'test.log', '2026-04-13');

         $this->assertCount(1, $entries);
         $this->assertSame('Message', $entries[0]['message']);

         File::delete($testFile);
     }

    public function test_parse_log_line_parses_valid_line(): void
     {
         $line = '[2026-04-13 10:00:00] app.INFO: Test message {\"key\": \"value\"}';

         $result = $this->service->parseLogLine($line);

         $this->assertSame('2026-04-13 10:00:00', $result['timestamp']);
         $this->assertSame('app', $result['environment']);
         $this->assertSame('INFO', $result['level']);
         $this->assertSame('Test message', $result['message']);
         $this->assertSame(['key' => 'value'], $result['context']);
         $this->assertSame($line, $result['raw']);
     }

    public function test_parse_log_line_handles_line_without_context(): void
     {
         $line = '[2026-04-13 10:00:00] app.WARNING: Simple warning message';

         $result = $this->service->parseLogLine($line);

         $this->assertSame('2026-04-13 10:00:00', $result['timestamp']);
         $this->assertSame('app', $result['environment']);
         $this->assertSame('WARNING', $result['level']);
         $this->assertSame('Simple warning message', $result['message']);
         $this->assertEmpty($result['context']);
     }

    public function test_parse_log_line_handles_invalid_line(): void
     {
         $line = 'This is not a valid log line';

         $result = $this->service->parseLogLine($line);

         $this->assertStringStartsWith('2026-04-13', $result['timestamp']);
         $this->assertSame('unknown', $result['environment']);
         $this->assertSame('info', $result['level']);
         $this->assertSame('This is not a valid log line', $result['message']);
         $this->assertEmpty($result['context']);
     }

    public function test_parse_log_line_handles_json_parsing_failure(): void
     {
         $line = '[2026-04-13 10:00:00] app.INFO: Message with invalid json {invalid}';

         $result = $this->service->parseLogLine($line);

         $this->assertStringContainsString('Message with invalid json {invalid}', $result['message']);
         $this->assertEmpty($result['context']);
     }
}
