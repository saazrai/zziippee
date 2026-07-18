<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StatsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        abort(501);
    }

    public function notifications(Request $request): JsonResponse
    {
        abort(501);
    }

    public function productProgress(Request $request): JsonResponse
    {
        abort(501);
    }
}
