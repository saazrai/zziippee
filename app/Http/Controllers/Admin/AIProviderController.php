<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AIProviderSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class AIProviderController extends Controller
{
    public function __construct()
       {
           $this->middleware('can:manage-ai-settings')->only(['upsert', 'index']);
       }

    public function index(): Response
       {
           $settings = AIProviderSetting::query()->orderBy('priority')->get();

        return Inertia::render('admin/master/ai-providers/Index', [
               'settings' => $settings,
               'taskKeys' => ['generate', 'regenerate', 'validate', 'preprocess'],
           ]);
       }

    public function upsert(Request $request): JsonResponse
       {
           $validated = $request->validate([
               'provider' => ['required', 'string', 'max:32'],
               'is_enabled' => ['required', 'boolean'],
               'is_default' => ['required', 'boolean'],
               'models' => ['nullable', 'array'],
               'models.*' => ['string', 'max:100'],
               'task_models' => ['nullable', 'array'],
               'priority' => ['nullable', 'integer', 'min:1'],
           ]);

           $setting = DB::transaction(function () use ($validated) {
            if ($validated['is_default']) {
                AIProviderSetting::query()->update(['is_default' => false]);
               }

            return AIProviderSetting::query()->updateOrCreate(
                   ['provider' => $validated['provider']],
                   [
                       'is_enabled' => $validated['is_enabled'],
                       'is_default' => $validated['is_default'],
                       'models' => $validated['models'] ?? [],
                       'task_models' => $validated['task_models'] ?? [],
                       'priority' => $validated['priority'] ?? 100,
                   ]
               );
           });

        return response()->json(['success' => true, 'setting' => $setting]);
       }
}
