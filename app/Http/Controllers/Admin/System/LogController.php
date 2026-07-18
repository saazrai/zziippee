<?php

namespace App\Http\Controllers\Admin\System;

use App\Http\Controllers\Controller;
use App\Services\LogFileManagerService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LogController extends Controller
{
    public function __construct(private readonly LogFileManagerService $logFileManager) {}

    /**
     * Display log files and their contents
     */
    public function index(Request $request): Response
    {
        $this->authorize('view system logs');

        $logPath = storage_path('logs');
        $selectedFile = $request->get('file', 'security.log');
        $selectedDate = $request->get('date');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        return Inertia::render('admin/system/logs/Index', [
            'logFiles' => $this->logFileManager->getLogFiles($logPath),
            'selectedFile' => $selectedFile,
            'selectedDate' => $selectedDate,
            'entries' => $this->logFileManager->getLogEntries($logPath, $selectedFile, $selectedDate, $dateFrom, $dateTo),
            'filters' => $request->only(['file', 'date', 'date_preset', 'date_from', 'date_to', 'level']),
        ]);
    }
}
