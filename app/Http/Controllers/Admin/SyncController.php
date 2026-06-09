<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Inertia\Inertia;
use Inertia\Response;

class SyncController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/Sync', [
             'courses' => Course::where('is_active', true)
                  ->orderBy('name')
                  ->get(['id', 'name', 'code']),
         ]);
     }
}
