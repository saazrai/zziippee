<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderStudyNoteBlocksRequest;
use App\Http\Requests\Admin\StoreStudyNoteBlockRequest;
use App\Http\Requests\Admin\UpdateStudyNoteBlockRequest;
use App\Models\StudyNote;
use App\Models\StudyNoteBlock;
use App\Services\StudyNoteBlockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudyNoteBlockController extends Controller
{
    public function __construct(private readonly StudyNoteBlockService $blockService) {}

    public function store(StoreStudyNoteBlockRequest $request, StudyNote $studyNote): JsonResponse
    {
        $block = $this->blockService->store($studyNote, $request->validated());

        return response()->json($block, 201);
    }

    public function update(UpdateStudyNoteBlockRequest $request, StudyNote $studyNote, StudyNoteBlock $block): JsonResponse
    {
        $this->ensureOwnership($studyNote, $block);

        $payload = $request->validated();
        if ($request->has('content')) {
            // Preserve full nested content structure from the editor.
            $payload['content'] = $request->input('content');
        }

        return response()->json($this->blockService->update($block, $payload));
    }

    public function destroy(StudyNote $studyNote, StudyNoteBlock $block): JsonResponse
    {
        $this->ensureOwnership($studyNote, $block);
        $this->blockService->destroy($block);

        return response()->json([], 204);
    }

    public function reorder(ReorderStudyNoteBlocksRequest $request, StudyNote $studyNote): JsonResponse
    {
        $orderedIds = collect($request->validated('blocks'))->sortBy('sort_order')->pluck('id')->values()->all();
        $this->blockService->reorder($studyNote, $orderedIds);

        return response()->json(['success' => true]);
    }

    public function regenerate(StudyNote $studyNote, StudyNoteBlock $block): JsonResponse
    {
        $this->ensureOwnership($studyNote, $block);

        return response()->json($this->blockService->regenerate($block, $studyNote));
    }

    public function duplicate(StudyNote $studyNote, StudyNoteBlock $block): JsonResponse
    {
        $this->ensureOwnership($studyNote, $block);

        return response()->json($this->blockService->duplicate($block), 201);
    }


    public function uploadImage(Request $request, StudyNote $studyNote): JsonResponse
    {
        return $this->storeUploadedImage($request);
    }

    public function uploadImageForPreview(Request $request): JsonResponse
    {
        return $this->storeUploadedImage($request);
    }

    private function storeUploadedImage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'max:5120'],
            'course_id' => ['nullable', 'integer', 'exists:courses,id'],
        ]);

        $courseId = $validated['course_id'] ?? null;
        $disk = 'study_note_images';
        // Root is public/images/study-notes — each course gets its own subdirectory.
        $directory = $courseId ? (string) $courseId : 'general';

        $path = $validated['image']->store($directory, $disk);

        return response()->json([
            'url' => Storage::disk($disk)->url($path),
            'path' => $path,
        ], 201);
    }

    private function ensureOwnership(StudyNote $studyNote, StudyNoteBlock $block): void
    {
        abort_unless($block->study_note_id === $studyNote->study_note_id, 404);
    }
}
