<?php

namespace App\Http\Controllers\Admin\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseLevel;
use App\Models\Domain;
use App\Models\Topic;
use App\Models\Vendor;
use App\Services\FilterBuilderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;
use PhpOffice\PhpSpreadsheet\IOFactory;

class CourseController extends Controller
{
    private ?bool $objectivesHasNumber = null;

    private ?string $objectivesNumberColumnType = null;

    private ?bool $topicsHasObjectiveCode = null;

    private ?bool $topicsHasObjectiveId = null;

    /**
     * Inject dependencies.
     */
    public function __construct(
        private FilterBuilderService $filterBuilder
    ) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Course::class);

        $query = Course::query()
            ->with(['vendor:id,name,code', 'courseLevel:id,name,code'])
            ->orderBy('name');

        // Apply filters using FilterBuilderService
        $query = $this->filterBuilder->applySearch($query, $request->string('search')->trim()->toString(), ['name', 'code'], ['enrollments.user' => ['name']]);
        $query = $this->filterBuilder->applyFilter($query, $request->input('vendor_id') ?: null, 'vendor_id');
        // is_active is a boolean column, not a string status — applyStatusFilter()
        // is built for string-valued status columns, so translate here rather
        // than have it write an invalid `is_active = 'active'` comparison.
        $status = $request->string('status')->toString();
        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $courses = $query->paginate(15)->through(fn (Course $course) => $this->transformCourseRow($course));

        $vendors = Vendor::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        return Inertia::render('admin/catalog/courses/Index', [
            'courses' => $courses,
            'vendors' => $vendors,
            'filters' => [
                'search' => $request->string('search')->toString(),
                'vendor_id' => $request->input('vendor_id'),
                'status' => $request->string('status')->toString(),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/catalog/courses/Create', [
            'vendors' => Vendor::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'code']),
            'course_levels' => CourseLevel::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name', 'code']),
            'course' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:courses,code',
            'slug' => 'nullable|string|max:255|unique:courses,slug',
            'description' => 'nullable|string',
            'logo_path' => 'nullable|url|max:2048',
            'course_level_id' => 'required|exists:course_levels,id',
            'is_active' => 'boolean',
        ]);

        $validated['code'] = strtoupper($validated['code']);
        $validated['slug'] = $validated['slug'] ?? \Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active', true);

        Course::create($validated);

        return redirect()->route('admin.catalog.courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course): Response
    {
        $course->load([
            'vendor:id,name,code',
            'courseLevel:id,name,code',
            'domains' => fn ($q) => $q->orderBy('number')->with(['topics' => fn ($t) => $t->orderBy('order')]),
        ]);

        return Inertia::render('admin/catalog/courses/Show', [
            'course' => $this->transformCourseDetail($course),
        ]);
    }

    public function edit(Course $course): Response
    {
        $course->load(['vendor:id,name,code', 'courseLevel:id,name,code']);

        return Inertia::render('admin/catalog/courses/Edit', [
            'course' => $this->transformCourseRow($course),
            'vendors' => Vendor::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'code']),
            'course_levels' => CourseLevel::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name', 'code']),
        ]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:courses,code,'.$course->id,
            'slug' => 'nullable|string|max:255|unique:courses,slug,'.$course->id,
            'description' => 'nullable|string',
            'logo_path' => 'nullable|url|max:2048',
            'course_level_id' => 'required|exists:course_levels,id',
            'is_active' => 'boolean',
        ]);

        $validated['code'] = strtoupper($validated['code']);
        if ($request->filled('slug')) {
            $validated['slug'] = $validated['slug'];
        } else {
            unset($validated['slug']);
        }
        $validated['is_active'] = $request->boolean('is_active', $course->is_active);

        $course->update($validated);

        return redirect()->route('admin.catalog.courses.show', $course)
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $this->authorize('delete', $course);

        if ($course->enrollments()->exists()) {
            return redirect()->route('admin.catalog.courses.index')
                ->with('error', 'Cannot delete a course that has enrollments.');
        }

        $course->delete();

        return redirect()->route('admin.catalog.courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    public function toggleStatus(Course $course): RedirectResponse
    {
        $this->authorize('toggleStatus', $course);

        $course->update(['is_active' => ! $course->is_active]);

        return redirect()->back()
            ->with('success', 'Course status updated.');
    }

    public function importCurriculum(Course $course): Response
    {
        return Inertia::render('admin/catalog/courses/ImportCurriculum', [
            'course' => $course->only(['id', 'name', 'slug', 'code']),
        ]);
    }

    public function storeCurriculumImport(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'max:10240', 'mimes:xls,xlsx'],
            'delete_missing' => ['nullable', 'boolean'],
        ]);
        $deleteMissing = (bool) ($validated['delete_missing'] ?? false);

        $uploadedFile = $validated['file'];
        $path = $uploadedFile->storeAs(
            'imports/course-outlines',
            sprintf('%s-%s.%s', now()->format('YmdHis'), $course->id, $uploadedFile->getClientOriginalExtension()),
            'local'
        );

        $absolutePath = storage_path('app/'.$path);

        try {
            $summary = DB::transaction(function () use ($absolutePath, $course, $deleteMissing) {
                $spreadsheet = IOFactory::load($absolutePath);
                $domainsSheet = $spreadsheet->getSheetByName('Domains');
                $objectivesSheet = $spreadsheet->getSheetByName('Objectives');
                $lessonsSheet = $spreadsheet->getSheetByName('Lessons');
                $topicsSheet = $spreadsheet->getSheetByName('Topics');

                if (! $domainsSheet) {
                    throw new \RuntimeException('Domains sheet is required.');
                }
                if (! $objectivesSheet) {
                    throw new \RuntimeException('Objectives sheet is required.');
                }
                if (! $lessonsSheet) {
                    throw new \RuntimeException('Lessons sheet is required.');
                }
                if (! $topicsSheet) {
                    throw new \RuntimeException('Topics sheet is required.');
                }

                [$domainMaps, $domainStats] = $this->importDomainsSheet($course, $domainsSheet->toArray(null, true, true, true));
                [$objectiveStats, $objectiveCodeMap] = $this->importObjectivesSheet($domainMaps, $objectivesSheet->toArray(null, true, true, true));
                [$lessonStats, $lessonCodeMap] = $this->importLessonsSheet($domainMaps, $lessonsSheet->toArray(null, true, true, true));
                $topicStats = $this->importTopicsSheet($domainMaps, $lessonCodeMap, $topicsSheet->toArray(null, true, true, true));
                $deleted = ['domains' => 0, 'objectives' => 0, 'lessons' => 0, 'topics' => 0];

                if ($deleteMissing) {
                    $deleted = $this->deleteMissingCurriculumRecords(
                        $course,
                        array_values($domainMaps['byNumber']),
                        $objectiveCodeMap,
                        $lessonCodeMap,
                        $topicStats['topicIdMap']
                    );
                }

                return [
                    'domains' => $domainStats,
                    'objectives' => $objectiveStats,
                    'lessons' => $lessonStats,
                    'topics' => [
                        'created' => $topicStats['created'],
                        'updated' => $topicStats['updated'],
                    ],
                    'deleted' => $deleted,
                ];
            });
        } catch (\Throwable $exception) {
            return redirect()
                ->route('admin.catalog.courses.import-curriculum', $course)
                ->with('error', 'Curriculum import failed: '.$exception->getMessage());
        }

        $message = sprintf(
            'Import complete. Domains: %d created, %d updated. Objectives: %d created, %d updated. Lessons: %d created, %d updated. Topics: %d created, %d updated.',
            $summary['domains']['created'],
            $summary['domains']['updated'],
            $summary['objectives']['created'],
            $summary['objectives']['updated'],
            $summary['lessons']['created'],
            $summary['lessons']['updated'],
            $summary['topics']['created'],
            $summary['topics']['updated'],
        );

        if ($deleteMissing) {
            $message .= sprintf(
                ' Deleted: %d domains, %d objectives, %d lessons, %d topics not present in file.',
                $summary['deleted']['domains'],
                $summary['deleted']['objectives'],
                $summary['deleted']['lessons'],
                $summary['deleted']['topics'],
            );
        } else {
            $message .= ' Existing unrelated data was kept (no delete).';
        }

        return redirect()
            ->route('admin.catalog.courses.import-curriculum', $course)
            ->with('success', $message);
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @return array{0: array{byNumber: array<int, int>, byName: array<string, int>}, 1: array{created:int, updated:int}}
     */
    private function importDomainsSheet(Course $course, array $rows): array
    {
        $created = 0;
        $updated = 0;
        $domainByNumber = [];
        $domainByName = [];

        foreach ($rows as $row) {
            $number = isset($row['A']) ? (int) $row['A'] : 0;
            $name = trim((string) ($row['B'] ?? ''));

            if ($number <= 0 || $name === '') {
                continue;
            }

            $existing = DB::table('domains')
                ->where('course_id', $course->id)
                ->where('number', $number)
                ->first();

            $payload = [
                'name' => $name,
                'slug' => str()->slug($name),
                'updated_at' => now(),
            ];

            if ($existing) {
                DB::table('domains')->where('id', $existing->id)->update($payload);
                $domainId = (int) $existing->id;
                $updated++;
            } else {
                $domainId = (int) DB::table('domains')->insertGetId([
                    'course_id' => $course->id,
                    'number' => $number,
                    'name' => $name,
                    'slug' => str()->slug($name),
                    'weight_percentage' => 0,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $created++;
            }

            $domainByNumber[$number] = $domainId;
            $domainByName[mb_strtolower($name)] = $domainId;
        }

        return [[
            'byNumber' => $domainByNumber,
            'byName' => $domainByName,
        ], ['created' => $created, 'updated' => $updated]];
    }

    /**
     * @param  array{byNumber: array<int, int>, byName: array<string, int>}  $domainMaps
     * @param  array<int, array<string, mixed>>  $rows
     * @return array{0: array{created:int, updated:int}, 1: array<int, array<int, string>>}
     */
    private function importObjectivesSheet(array $domainMaps, array $rows): array
    {
        $created = 0;
        $updated = 0;
        $orderByDomain = [];
        $objectiveCodeMap = [];
        $hasObjectiveNumber = $this->objectivesHasNumber ??= Schema::hasColumn('objectives', 'number');
        $objectiveNumberColumnType = $this->objectivesNumberColumnType ??= ($hasObjectiveNumber ? Schema::getColumnType('objectives', 'number') : '');

        $headerMap = $this->headerMap($rows);

        foreach ($rows as $row) {
            if ($this->isHeaderRow($row)) {
                continue;
            }

            $domainRef = strtoupper(trim((string) ($this->pickCell($row, $headerMap, ['domain_number', 'domain_id', 'domain', 'domain_ref'], 'A') ?? '')));
            $objectiveCode = trim((string) ($this->pickCell($row, $headerMap, ['code', 'objective_code', 'id', 'objective_id'], 'D')));
            if ($objectiveCode === '') {
                $objectiveCode = trim((string) ($this->pickCell($row, $headerMap, ['id', 'objective_id', 'code'], 'B')));
            }
            $name = trim((string) ($this->pickCell($row, $headerMap, ['name', 'objective_name', 'title'], 'C')));
            $numberValue = $this->pickCell($row, $headerMap, ['number', 'objective_number', 'order', 'sort_order'], 'B');
            $objectiveNumberRaw = trim((string) ($numberValue ?? ''));
            if ($objectiveNumberRaw === '') {
                $objectiveNumberRaw = trim((string) ($this->pickCell($row, $headerMap, ['exam_ref', 'exam_reference', 'ref'], 'E') ?? ''));
            }
            if ($objectiveNumberRaw === '' && preg_match('/^(\d+(?:\.\d+)+)/', $objectiveCode, $matches) === 1) {
                $objectiveNumberRaw = $matches[1];
            }
            $objectiveNumber = null;
            if ($objectiveNumberRaw !== '') {
                if (in_array($objectiveNumberColumnType, ['smallint', 'integer', 'bigint'], true)) {
                    $objectiveNumber = (int) floor((float) $objectiveNumberRaw);
                } else {
                    $objectiveNumber = $objectiveNumberRaw;
                }
            }

            if ($domainRef === '' || $objectiveCode === '' || $name === '') {
                continue;
            }

            $domainId = $this->resolveDomainId($domainRef, $domainMaps);
            if (! $domainId) {
                continue;
            }
            $objectiveCodeMap[$domainId] = $objectiveCodeMap[$domainId] ?? [];
            $objectiveCodeMap[$domainId][] = $objectiveCode;

            $orderByDomain[$domainId] = ($orderByDomain[$domainId] ?? 0) + 1;
            $order = ctype_digit($objectiveNumberRaw) ? (int) $objectiveNumberRaw : $orderByDomain[$domainId];

            $existing = DB::table('objectives')
                ->where('domain_id', $domainId)
                ->where('code', $objectiveCode)
                ->first();

            if ($existing) {
                $updatePayload = [
                    'name' => $name,
                    'order' => $order,
                    'updated_at' => now(),
                ];
                if ($hasObjectiveNumber) {
                    $updatePayload['number'] = $objectiveNumber;
                }
                DB::table('objectives')
                    ->where('id', $existing->id)
                    ->update($updatePayload);
                $updated++;
            } else {
                $insertPayload = [
                    'domain_id' => $domainId,
                    'code' => $objectiveCode,
                    'name' => $name,
                    'order' => $order,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                if ($hasObjectiveNumber) {
                    $insertPayload['number'] = $objectiveNumber;
                }
                DB::table('objectives')->insert($insertPayload);
                $created++;
            }
        }

        return [['created' => $created, 'updated' => $updated], $objectiveCodeMap];
    }

    /**
     * @param  array{byNumber: array<int, int>, byName: array<string, int>}  $domainMaps
     * @param  array<int, array<string, mixed>>  $rows
     * @return array{0: array{created:int, updated:int}, 1: array<int, array<int, string>>}
     */
    private function importLessonsSheet(array $domainMaps, array $rows): array
    {
        $created = 0;
        $updated = 0;
        $lessonCodeMap = [];
        $headerMap = $this->headerMap($rows);
        $defaultOrderByCourse = [];
        $courseId = $this->resolveCourseIdFromDomainMaps($domainMaps);
        if (! $courseId) {
            return [['created' => 0, 'updated' => 0], []];
        }

        foreach ($rows as $row) {
            if ($this->isHeaderRow($row)) {
                continue;
            }

            $domainRef = strtoupper(trim((string) ($this->pickCell($row, $headerMap, ['domain_number', 'domain_id', 'domain', 'domain_ref'], 'E') ?? '')));
            $lessonCode = trim((string) ($this->pickCell($row, $headerMap, ['lesson_code', 'code', 'lesson_id', 'id'], 'C')));
            if ($lessonCode === '') {
                $lessonCode = trim((string) ($this->pickCell($row, $headerMap, ['lesson_id', 'id', 'lesson_code'], 'C')));
            }
            $lessonName = trim((string) ($this->pickCell($row, $headerMap, ['lesson_name', 'name', 'title'], 'B')));
            if ($lessonName === '') {
                $lessonName = $lessonCode;
            }
            $lessonDescription = trim((string) ($this->pickCell($row, $headerMap, ['description', 'lesson_description'], 'D')));

            if ($lessonCode === '' || $lessonName === '') {
                continue;
            }

            if ($domainRef === '' && preg_match('/^(\d+)/', $lessonCode, $matches) === 1) {
                $domainRef = $matches[1];
            }

            $existing = DB::table('lessons')
                ->where('course_id', $courseId)
                ->where(function ($query) use ($lessonCode, $lessonName) {
                    $query->where('code', $lessonCode)
                        ->orWhere('name', $lessonName);
                })
                ->first();

            $numberValue = $this->pickCell($row, $headerMap, ['lesson_number', 'number', 'order', 'sort_order'], 'A');
            $number = is_numeric($numberValue) ? (int) $numberValue : null;
            $defaultOrderByCourse[$courseId] = ($defaultOrderByCourse[$courseId] ?? 0) + 1;
            $order = $number ?? $defaultOrderByCourse[$courseId];

            $payload = [
                'name' => $lessonName,
                'slug' => str()->slug($lessonCode),
                'description' => $lessonDescription !== '' ? $lessonDescription : null,
                'number' => $order,
                'order' => $order,
                'updated_at' => now(),
            ];

            if ($existing) {
                DB::table('lessons')->where('id', $existing->id)->update($payload);
                $updated++;
            } else {
                DB::table('lessons')->insert([
                    'course_id' => $courseId,
                    'code' => $lessonCode,
                    'name' => $lessonName,
                    'slug' => str()->slug($lessonCode),
                    'description' => $lessonDescription !== '' ? $lessonDescription : null,
                    'number' => $order,
                    'order' => $order,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $created++;
            }

            foreach ($domainMaps['byNumber'] as $mappedDomainId) {
                $lessonCodeMap[$mappedDomainId] = $lessonCodeMap[$mappedDomainId] ?? [];
                $lessonCodeMap[$mappedDomainId][] = $lessonCode;
            }
        }

        return [['created' => $created, 'updated' => $updated], $lessonCodeMap];
    }

    /**
     * @param  array{byNumber: array<int, int>, byName: array<string, int>}  $domainMaps
     * @param  array<int, array<int, string>>  $lessonCodeMap
     * @param  array<int, array<string, mixed>>  $rows
     * @return array{created:int, updated:int, topicIdMap: array<int, array<int, int>>}
     */
    private function importTopicsSheet(array $domainMaps, array $lessonCodeMap, array $rows): array
    {
        $created = 0;
        $updated = 0;
        $topicIdMap = [];
        $headerMap = $this->headerMap($rows);
        $defaultOrderByLesson = [];
        $objectiveCache = [];
        $courseId = $this->resolveCourseIdFromDomainMaps($domainMaps);
        if (! $courseId) {
            return ['created' => 0, 'updated' => 0, 'topicIdMap' => []];
        }
        $hasTopicObjectiveCode = $this->topicsHasObjectiveCode ??= Schema::hasColumn('topics', 'objective_code');
        $hasTopicObjectiveId = $this->topicsHasObjectiveId ??= Schema::hasColumn('topics', 'objective_id');

        foreach ($rows as $row) {
            if ($this->isHeaderRow($row)) {
                continue;
            }

            $domainRef = strtoupper(trim((string) ($this->pickCell($row, $headerMap, ['domain_number', 'domain_id', 'domain', 'domain_ref'], 'G') ?? '')));
            $lessonRef = trim((string) ($this->pickCell($row, $headerMap, ['lesson_number', 'lesson_id', 'lesson_code', 'lesson', 'id'], 'D')));
            $topicName = trim((string) ($this->pickCell($row, $headerMap, ['topic_name', 'name', 'title'], 'B')));
            if ($topicName === '') {
                $topicName = trim((string) ($this->pickCell($row, $headerMap, ['name', 'topic'], 'B')));
            }
            $topicSlug = trim((string) ($this->pickCell($row, $headerMap, ['slug', 'topic_slug', 'code', 'topic_code'], 'C')));
            $objectiveRef = trim((string) ($this->pickCell($row, $headerMap, ['objective_number', 'objective_code', 'objective', 'objective_id'], 'E')));
            $description = trim((string) ($this->pickCell($row, $headerMap, ['description', 'topic_description'], 'F')));
            if (
                $this->normalizeHeader($topicName) === 'name'
                && $this->normalizeHeader($topicSlug) === 'slug'
            ) {
                continue;
            }

            if ($lessonRef === '' || $topicName === '') {
                continue;
            }

            $lessonQuery = DB::table('lessons')->where('course_id', $courseId);
            $resolvedDomainId = null;
            if ($domainRef !== '') {
                $resolvedDomainId = $this->resolveDomainId($domainRef, $domainMaps);
            }
            if (preg_match('/^\d+$/', $lessonRef) === 1) {
                $lesson = $lessonQuery->where('number', (int) $lessonRef)->first();
            } else {
                $lesson = $lessonQuery->where('code', $lessonRef)->first();
            }
            if (! $lesson && preg_match('/^\d+\.(\d+)$/', $lessonRef, $lessonRefMatch) === 1) {
                $lesson = $lessonQuery->where('number', (int) $lessonRefMatch[1])->first();
            }
            if (! $lesson) {
                continue;
            }
            $domainId = $resolvedDomainId ?: DB::table('topics')
                ->join('lesson_topic', 'lesson_topic.topic_id', '=', 'topics.id')
                ->where('lesson_topic.lesson_id', (int) $lesson->id)
                ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
                ->value('objectives.domain_id');
            if (! $domainId) {
                $domainId = array_values($domainMaps['byNumber'])[0] ?? null;
            }
            if (! $domainId) {
                continue;
            }
            $domainId = (int) $domainId;

            $orderValue = $this->pickCell($row, $headerMap, ['topic_order', 'order', 'sort_order', 'number'], 'A');
            $defaultOrderByLesson[(int) $lesson->id] = ($defaultOrderByLesson[(int) $lesson->id] ?? 0) + 1;
            $order = is_numeric($orderValue) ? (int) $orderValue : $defaultOrderByLesson[(int) $lesson->id];

            $slug = $topicSlug !== '' ? str()->slug($topicSlug) : str()->slug($topicName);
            $existing = DB::table('topics')
                ->where('domain_id', $domainId)
                ->where('slug', $slug)
                ->first();

            $objectiveCode = null;
            $objectiveId = null;
            if ($objectiveRef !== '') {
                if (
                    ! $resolvedDomainId
                    && preg_match('/^(\d+)\.\d+$/', $objectiveRef, $objectiveDomainMatch) === 1
                    && isset($domainMaps['byNumber'][(int) $objectiveDomainMatch[1]])
                ) {
                    $resolvedDomainId = $domainMaps['byNumber'][(int) $objectiveDomainMatch[1]];
                    $domainId = (int) $resolvedDomainId;
                }

                $objectiveQuery = DB::table('objectives');
                if ($resolvedDomainId) {
                    $objectiveQuery->where('domain_id', (int) $resolvedDomainId);
                } else {
                    $objectiveQuery->whereIn('domain_id', array_values($domainMaps['byNumber']));
                }
                if (preg_match('/^\d+\.\d+$/', $objectiveRef) === 1) {
                    $objective = $objectiveQuery
                        ->where(function ($query) use ($objectiveRef) {
                            $query->where('number', $objectiveRef)
                                ->orWhere('code', $objectiveRef);
                        })
                        ->select('id', 'code', 'domain_id')
                        ->first();
                } elseif (ctype_digit($objectiveRef)) {
                    $objective = $objectiveQuery
                        ->where(function ($query) use ($objectiveRef) {
                            $query->where('id', (int) $objectiveRef)
                                ->orWhere('number', $objectiveRef);
                        })
                        ->select('id', 'code', 'domain_id')
                        ->first();
                } else {
                    $objective = $objectiveQuery
                        ->where(function ($query) use ($objectiveRef) {
                            $query->where('code', $objectiveRef)
                                ->orWhere('number', $objectiveRef);
                        })
                        ->select('id', 'code', 'domain_id')
                        ->first();
                }
                if ($objective) {
                    $objectiveId = (int) $objective->id;
                    $objectiveCode = $objective->code;
                } else {
                    $cacheKey = $domainId.':'.$objectiveRef;
                    if (isset($objectiveCache[$cacheKey])) {
                        $objectiveId = $objectiveCache[$cacheKey];
                    } else {
                        $objectiveId = (int) DB::table('objectives')->insertGetId([
                            'domain_id' => $domainId,
                            'code' => $objectiveRef,
                            'number' => $objectiveRef,
                            'name' => $objectiveRef,
                            'order' => 0,
                            'is_active' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $objectiveCache[$cacheKey] = $objectiveId;
                    }
                    $objectiveCode = $objectiveRef;
                }
                if ($objective?->domain_id) {
                    $domainId = (int) $objective->domain_id;
                }
            }

            $payload = [
                'domain_id' => $domainId,
                'name' => $topicName,
                'slug' => $slug,
                'description' => $description !== '' ? $description : null,
                'order' => $order,
                'updated_at' => now(),
            ];
            if ($hasTopicObjectiveCode) {
                $payload['objective_code'] = $objectiveCode ?: null;
            }
            if ($hasTopicObjectiveId) {
                $payload['objective_id'] = $objectiveId ?: null;
            }

            if ($existing) {
                DB::table('topics')->where('id', $existing->id)->update($payload);
                $topicId = (int) $existing->id;
                $updated++;
            } else {
                $topicId = (int) DB::table('topics')->insertGetId([
                    ...$payload,
                    'is_active' => true,
                    'deleted_at' => null,
                    'created_at' => now(),
                ]);
                $created++;
            }

            $existingPivot = DB::table('lesson_topic')
                ->where('lesson_id', (int) $lesson->id)
                ->where('topic_id', $topicId)
                ->first();

            if ($existingPivot) {
                DB::table('lesson_topic')
                    ->where('id', $existingPivot->id)
                    ->update([
                        'order' => $order,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('lesson_topic')->insert([
                    'lesson_id' => (int) $lesson->id,
                    'topic_id' => $topicId,
                    'order' => $order,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $topicIdMap[(int) $lesson->id] = $topicIdMap[(int) $lesson->id] ?? [];
            $topicIdMap[(int) $lesson->id][] = $topicId;
        }

        return ['created' => $created, 'updated' => $updated, 'topicIdMap' => $topicIdMap];
    }

    /**
     * @param  array<int, int>  $importedDomainIds
     * @param  array<int, array<int, string>>  $objectiveCodeMap
     * @param  array<int, array<int, string>>  $lessonCodeMap
     * @param  array<int, array<int, int>>  $topicIdMap
     * @return array{domains:int, objectives:int, lessons:int, topics:int}
     */
    private function deleteMissingCurriculumRecords(
        Course $course,
        array $importedDomainIds,
        array $objectiveCodeMap,
        array $lessonCodeMap,
        array $topicIdMap
    ): array {
        $deletedObjectives = 0;
        $deletedLessons = 0;
        $deletedTopics = 0;

        foreach ($importedDomainIds as $domainId) {
            $codes = array_values(array_unique($objectiveCodeMap[$domainId] ?? []));
            if (empty($codes)) {
                $deletedObjectives += DB::table('objectives')->where('domain_id', $domainId)->delete();

                continue;
            }

            $deletedObjectives += DB::table('objectives')
                ->where('domain_id', $domainId)
                ->whereNotIn('code', $codes)
                ->delete();
        }

        $courseLessonCodes = array_values(array_unique(array_merge(...array_values($lessonCodeMap ?: [[]]))));
        $lessonDeleteQuery = DB::table('lessons')->where('course_id', $course->id);
        if (! empty($courseLessonCodes)) {
            $lessonDeleteQuery->whereNotIn('code', $courseLessonCodes);
        }
        $deletedLessons += $lessonDeleteQuery->delete();

        $lessons = DB::table('lessons')
            ->select('id')
            ->where('course_id', $course->id)
            ->get();

        foreach ($lessons as $lesson) {
            $topicIds = array_values(array_unique($topicIdMap[(int) $lesson->id] ?? []));
            $topicPivotDeleteQuery = DB::table('lesson_topic')->where('lesson_id', $lesson->id);
            if (! empty($topicIds)) {
                $topicPivotDeleteQuery->whereNotIn('topic_id', $topicIds);
            }
            $deletedTopics += $topicPivotDeleteQuery->delete();
        }

        foreach ($importedDomainIds as $domainId) {
            $deletedTopics += DB::table('topics')
                ->where('domain_id', $domainId)
                ->whereNotExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('lesson_topic')
                        ->whereColumn('lesson_topic.topic_id', 'topics.id');
                })
                ->delete();
        }

        $domainDeleteQuery = DB::table('domains')->where('course_id', $course->id);
        if (! empty($importedDomainIds)) {
            $domainDeleteQuery->whereNotIn('id', $importedDomainIds);
        }
        $deletedDomains = $domainDeleteQuery->delete();

        return [
            'domains' => $deletedDomains,
            'objectives' => $deletedObjectives,
            'lessons' => $deletedLessons,
            'topics' => $deletedTopics,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @return array<string, string>
     */
    private function headerMap(array $rows): array
    {
        $first = $rows[array_key_first($rows)] ?? null;
        if (! is_array($first)) {
            return [];
        }

        $map = [];
        foreach ($first as $col => $value) {
            if (! is_string($col) || ! is_scalar($value)) {
                continue;
            }
            $normalized = $this->normalizeHeader((string) $value);
            if ($normalized !== '') {
                $map[$normalized] = $col;
            }
        }

        return $map;
    }

    private function normalizeHeader(string $value): string
    {
        return trim((string) preg_replace('/[^a-z0-9]+/', '_', strtolower($value)), '_');
    }

    /**
     * @param  array<string, mixed>  $row
     * @param  array<string, string>  $headerMap
     * @param  array<int, string>  $keys
     */
    private function pickCell(array $row, array $headerMap, array $keys, string $fallbackCol): mixed
    {
        foreach ($keys as $key) {
            if (isset($headerMap[$key]) && array_key_exists($headerMap[$key], $row)) {
                return $row[$headerMap[$key]];
            }
        }

        return $row[$fallbackCol] ?? null;
    }

    /**
     * @param  array<string, mixed>  $row
     */
    private function isHeaderRow(array $row): bool
    {
        $values = [];
        foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $col) {
            $raw = trim((string) ($row[$col] ?? ''));
            if ($raw !== '') {
                $values[] = $this->normalizeHeader($raw);
            }
        }

        if (empty($values)) {
            return false;
        }

        $headerTokens = [
            'domain', 'domain_id', 'domain_ref', 'domain_number',
            'number', 'name', 'code', 'slug', 'description',
            'lesson_id', 'lesson_number', 'objective_id', 'objective_number',
            'objective_code', 'exam_ref',
        ];

        $matches = array_intersect($values, $headerTokens);

        return count($matches) >= 2;
    }

    /**
     * @param  array{byNumber: array<int, int>, byName: array<string, int>}  $domainMaps
     */
    private function resolveDomainId(string $domainRef, array $domainMaps): ?int
    {
        $domainNumber = (int) preg_replace('/\D+/', '', $domainRef);
        if ($domainNumber > 0 && isset($domainMaps['byNumber'][$domainNumber])) {
            return $domainMaps['byNumber'][$domainNumber];
        }

        $byName = mb_strtolower(trim($domainRef));

        return $domainMaps['byName'][$byName] ?? null;
    }

    /**
     * @param  array{byNumber: array<int, int>, byName: array<string, int>}  $domainMaps
     */
    private function resolveCourseIdFromDomainMaps(array $domainMaps): ?int
    {
        $firstDomainId = array_values($domainMaps['byNumber'])[0] ?? null;
        if (! $firstDomainId) {
            return null;
        }

        $courseId = DB::table('domains')->where('id', $firstDomainId)->value('course_id');

        return $courseId ? (int) $courseId : null;
    }

    /**
     * @return array<string, mixed>
     */
    private function transformCourseRow(Course $course): array
    {
        $course->loadMissing(['vendor:id,name,code', 'courseLevel:id,name,code', 'examSetting:id,course_id,duration_minutes,passing_percentage,question_count']);
        $data = $course->only([
            'id', 'name', 'slug', 'code', 'description', 'logo_path',
            'exam_duration_minutes', 'passing_score', 'total_questions',
            'is_active', 'vendor_id', 'course_level_id',
        ]);
        $data['vendor'] = $course->vendor;
        $data['level'] = $course->courseLevel->code
            ?? $course->courseLevel->name
            ?? '—';

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function transformCourseDetail(Course $course): array
    {
        $base = $this->transformCourseRow($course);
        $base['domains'] = $course->domains->map(function (Domain $domain): array {
            return [
                'id' => $domain->id,
                'name' => $domain->name,
                'number' => $domain->number,
                'sort_order' => $domain->number,
                'weight_percentage' => $domain->weight_percentage,
                'is_active' => $domain->is_active,
                'topics' => $domain->topics->map(fn (Topic $topic): array => [
                    'id' => $topic->id,
                    'name' => $topic->name,
                    'code' => $topic->slug,
                    'objective_id' => $topic->objective_id,
                    'objective_code' => $topic->getAttribute('objective_code'),
                    'objectives' => $topic->getAttribute('description'),
                    'sort_order' => $topic->order,
                    'is_active' => $topic->is_active,
                ])->values()->all(),
            ];
        })->values()->all();
        $base['objectives'] = DB::table('objectives')
            ->join('domains', 'domains.id', '=', 'objectives.domain_id')
            ->where('domains.course_id', $course->id)
            ->orderBy('domains.number')
            ->orderBy('objectives.order')
            ->orderBy('objectives.code')
            ->get([
                'objectives.id',
                'objectives.domain_id',
                'objectives.code',
                'objectives.name',
                'objectives.order',
                'domains.number as domain_number',
                'domains.name as domain_name',
            ])
            ->map(fn ($objective) => [
                'id' => $objective->id,
                'domain_id' => $objective->domain_id,
                'domain_number' => $objective->domain_number,
                'domain_name' => $objective->domain_name,
                'code' => $objective->code,
                'name' => $objective->name,
                'sort_order' => $objective->order,
            ])
            ->values()
            ->all();
        $lessonRows = DB::table('lessons')
            ->leftJoin('lesson_topic', 'lesson_topic.lesson_id', '=', 'lessons.id')
            ->leftJoin('topics', 'topics.id', '=', 'lesson_topic.topic_id')
            ->leftJoin('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->leftJoin('domains', 'domains.id', '=', 'objectives.domain_id')
            ->where('lessons.course_id', $course->id)
            ->orderBy('lessons.number')
            ->orderBy('lessons.order')
            ->orderBy('lessons.name')
            ->orderBy('lesson_topic.order')
            ->select([
                'lessons.id as lesson_id',
                'domains.id as domain_id',
                'lessons.name as lesson_name',
                'lessons.code as lesson_code',
                'lessons.number as lesson_number',
                'domains.number as domain_number',
                'domains.name as domain_name',
                'topics.id as topic_id',
                'topics.name as topic_name',
                'topics.slug as topic_code',
                'lesson_topic.order as topic_order',
                'topics.is_active as topic_is_active',
            ])
            ->get();
        $base['lessons'] = $lessonRows
            ->groupBy('lesson_id')
            ->map(function ($rows) {
                $first = $rows->first();

                return [
                    'id' => $first->lesson_id,
                    'domain_id' => $first->domain_id,
                    'domain_number' => $first->domain_number,
                    'domain_name' => $first->domain_name,
                    'name' => $first->lesson_name,
                    'code' => $first->lesson_code,
                    'number' => $first->lesson_number,
                    'topics' => $rows
                        ->filter(fn ($row) => $row->topic_id !== null)
                        ->map(fn ($row) => [
                            'id' => $row->topic_id,
                            'name' => $row->topic_name,
                            'code' => $row->topic_code,
                            'sort_order' => (int) ($row->topic_order ?? 0),
                            'is_active' => (bool) ($row->topic_is_active ?? true),
                        ])
                        ->values()
                        ->all(),
                ];
            })
            ->values()
            ->all();

        return $base;
    }
}
