<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AIProviderSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Manage AI provider settings (enabled, default, models, task-specific models).
 *
 * Stores provider configuration in the database so admins can toggle providers
 * and assign per-task models without touching config files.
 *
 * Requires the 'manage-ai-settings' permission.
 */
class AIProviderController extends Controller
{
     /**
     * Inject auth middleware gate for 'manage-ai-settings' permission.
      */
    public function __construct()
       {
           $this->middleware('can:manage-ai-settings')->only(['upsert', 'index']);
       }

     /**
      * Display the AI provider management page.
      *
      * @return \Inertia\Response Rendered with settings and task_keys
      */
    public function index(): Response
       {
           $settings = AIProviderSetting::query()->orderBy('priority')->get();

        return Inertia::render('admin/master/ai-providers/Index', [
               'settings' => $settings,
               'taskKeys' => ['generate', 'regenerate', 'validate', 'preprocess'],
           ]);
       }

     /**
      * Create or update an AI provider setting.
      *
      * When is_default is true, clears the default flag on all other providers
      * first. Stores provider name, enabled state, model list, task-specific
      * models, and priority order.
      *
      * @param  \Illuminate\Http\Request   $request  Validated provider data
      * @return \Illuminate\Http\JsonResponse Success response with saved setting
      */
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
