<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PBQ;
use App\Services\PBQComponentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * PBQAdminController
 *
 * Handles PBQ (Performance-Based Question) creation, editing, and management
 * in the admin panel. Supports drag-and-drop positioning and JSON-driven
 * configuration for diagram-based interactive assessments.
 */
class PBQAdminController extends Controller
{
    public function __construct(private readonly PBQComponentService $pbqComponentService) {}

    /**
     * Display PBQ builder interface.
     *
     * Loads an existing PBQ for editing or returns a fresh builder config.
     *
     * @param  string|null  $id  PBQ ID to load, or null for new PBQ
     */
    public function builder(?string $id = null): JsonResponse
    {
        $pbq = null;

        // Load existing PBQ if editing
        if ($id) {
            $pbq = PBQ::where('pbq_id', $id)->first();
        }

        return response()->json([
            'pbq' => $pbq,
            'builderConfig' => [
                'supportsDragDrop' => true,
                'supportsPercentagePosition' => true,
                'supportsPixelPosition' => true,
                'defaultPositionMode' => 'percentage',
            ],
        ]);
    }

    /**
     * Store a new PBQ.
     *
     * Creates a new PBQ with validated configuration including title,
     * instructions, background image, components, constraints, and scoring.
     */
    public function store(Request $request): JsonResponse
    {
        // Validate PBQ data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'instructions' => 'required|string',
            'background_image' => 'required|string',
            'background_containers' => 'required|array',
            'options' => 'required|array',
            'constraints' => 'required|array',
            'components' => 'required|array|min:1',
            'components.*.id' => 'required|string',
            'components.*.type' => 'required|string',
            'components.*.label' => 'required|string',
            'components.*.position' => 'required|array',
            'components.*.position.x' => 'required|numeric',
            'components.*.position.y' => 'required|numeric',
            'scoring' => 'array',
            'metadata' => 'array',
        ]);

        // Generate unique PBQ ID
        $pbqId = 'pbq_'.uniqid().'_'.strtolower(substr($validated['title'], 0, 8));

        // Create PBQ
        $pbq = PBQ::create([
            'pbq_id' => $pbqId,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'instructions' => $validated['instructions'],
            'background_image' => $validated['background_image'],
            'background_containers' => $validated['background_containers'],
            'options' => $validated['options'],
            'constraints' => $validated['constraints'],
            'components' => $validated['components'],
            'scoring' => $validated['scoring'] ?? [],
            'metadata' => $validated['metadata'] ?? [],
            'status' => 'draft',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'PBQ created successfully.',
            'pbq' => $pbq,
            'pbqId' => $pbqId,
        ], 201);
    }

    /**
     * Update an existing PBQ.
     *
     * Updates PBQ fields that are provided in the request.
     * All fields are optional except they must be present if specified.
     *
     * @param  string  $id  PBQ ID to update
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $pbq = PBQ::where('pbq_id', $id)->firstOrFail();

        // Validate PBQ data
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'instructions' => 'sometimes|required|string',
            'background_image' => 'sometimes|string',
            'background_containers' => 'sometimes|array',
            'options' => 'sometimes|array',
            'constraints' => 'sometimes|array',
            'components' => 'sometimes|array',
            'scoring' => 'sometimes|array',
            'metadata' => 'sometimes|array',
        ]);

        // Update PBQ
        $pbq->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'PBQ updated successfully.',
            'pbq' => $pbq,
        ]);
    }

    /**
     * Delete a PBQ.
     *
     * Removes the PBQ and its associated background image from storage.
     *
     * @param  string  $id  PBQ ID to delete
     */
    public function destroy(string $id): JsonResponse
    {
        $pbq = PBQ::where('pbq_id', $id)->firstOrFail();

        // Delete background image if exists
        if ($pbq->background_image) {
            $this->deleteBackgroundImage($pbq->background_image);
        }

        $pbq->delete();

        return response()->json([
            'success' => true,
            'message' => 'PBQ deleted successfully.',
        ]);
    }

    /**
     * Upload background image for PBQ.
     *
     * Stores PNG, JPG, or JPEG images up to 5MB.
     */
    public function uploadBackground(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:png,jpg,jpeg|max:5120', // Max 5MB — SVG excluded (XSS risk)
        ]);

        $path = $request->file('image')->store('pbq/backgrounds', 'public');
        $url = Storage::url($path);

        return response()->json([
            'success' => true,
            'url' => $url,
            'path' => $path,
        ]);
    }

    /**
     * Delete a background image from storage.
     *
     * @param  string  $path  Path to the image in public disk
     */
    private function deleteBackgroundImage(string $path): void
    {
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Preview PBQ with component positioning.
     *
     * Returns PBQ data with preview configuration including background
     * image, components, and position mode (percentage or pixels).
     *
     * @param  string  $id  PBQ ID to preview
     */
    public function preview(string $id): JsonResponse
    {
        $pbq = PBQ::where('pbq_id', $id)->firstOrFail();

        return response()->json([
            'pbq' => $pbq,
            'previewConfig' => [
                'backgroundImage' => $pbq->background_image,
                'components' => $pbq->components,
                'positionMode' => $pbq->background_containers['use_percentage'] ?? true ? 'percentage' : 'pixels',
            ],
        ]);
    }

    /**
     * Save component position for drag-and-drop builder.
     *
     * Updates a specific component's position and optionally size
     * within the PBQ configuration.
     *
     * @param  string  $id  PBQ ID to update
     */
    public function saveComponentPosition(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'componentId' => 'required|string',
            'position' => 'required|array',
            'position.x' => 'required|numeric',
            'position.y' => 'required|numeric',
            'size' => 'sometimes|array',
            'size.width' => 'sometimes|numeric',
            'size.height' => 'sometimes|numeric',
            'usePercentage' => 'sometimes|boolean',
        ]);

        $pbq = PBQ::where('pbq_id', $id)->firstOrFail();

        $updated = $this->pbqComponentService->updateComponentPosition(
            $pbq,
            $request->input('componentId'),
            $request->input('position'),
            $request->input('size'),
        );

        return response()->json([
            'success' => true,
            'message' => 'Component position saved.',
            'component' => $updated,
        ]);
    }

    /**
     * Duplicate a PBQ.
     *
     * Creates a copy of an existing PBQ with a new ID and "(Copy)" suffix.
     * All configuration including components, constraints, and scoring is duplicated.
     *
     * @param  string  $id  PBQ ID to duplicate
     */
    public function duplicate(string $id): JsonResponse
    {
        $pbq = PBQ::where('pbq_id', $id)->firstOrFail();

        // Generate new PBQ ID
        $newPbqId = 'pbq_'.uniqid().'_dup_'.strtolower(substr($pbq->title, 0, 8));

        // Duplicate PBQ
        $duplicated = PBQ::create([
            'pbq_id' => $newPbqId,
            'title' => $pbq->title.' (Copy)',
            'description' => $pbq->description,
            'instructions' => $pbq->instructions,
            'background_image' => $pbq->background_image,
            'background_containers' => $pbq->background_containers,
            'options' => $pbq->options,
            'constraints' => $pbq->constraints,
            'components' => $pbq->components,
            'scoring' => $pbq->scoring,
            'metadata' => $pbq->metadata,
            'status' => 'draft',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'PBQ duplicated successfully.',
            'pbq' => $duplicated,
            'pbqId' => $newPbqId,
        ]);
    }
}
