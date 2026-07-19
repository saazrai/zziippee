<?php

namespace App\Http\Controllers;

use App\Services\CurriculumQueryService;
use Illuminate\Support\Facades\Auth;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the user's dashboard.
     */
    public function index(CurriculumQueryService $curriculumQuery): Response
    {
        return inertia('dashboard/Index', $curriculumQuery->getDashboardData(Auth::user(), withUrls: true));
    }
}
