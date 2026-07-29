<?php

namespace App\Http\Controllers\Admin\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Concept;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Lesson;
use App\Models\Objective;
use App\Models\Question;
use App\Models\Topic;
use App\Services\GoogleSheetsService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;
use Throwable;

class CourseCompareController extends Controller
{
    /**
     * Render the Course Comparison dashboard page.
     */
    public function index(Request $request): Response
    {
        $courses = Course::with('vendor:id,name,code')
            ->where('is_active', true)
            ->orderBy('code')
            ->get(['id', 'vendor_id', 'name', 'code', 'slug'])
            ->map(function (Course $course) {
                $course->setAttribute('stats', $this->courseStatCounts($course));

                return $course;
            });

        return Inertia::render('admin/catalog/courses/Compare', [
            'courses' => $courses,
            'initialCourseId' => $request->input('course_id') ? (int) $request->input('course_id') : null,
        ]);
    }

    /**
     * Cheap, DB-only curriculum/question counts for a course, used to render its status
     * card on the index page without contacting Google Sheets.
     *
     * @return array{domains: int, topics: int, questions_total: int, questions_published: int, questions_draft: int}
     */
    private function courseStatCounts(Course $course): array
    {
        $domainsCount = $course->domains()->count();

        $topicsCount = Topic::where(function ($q) use ($course) {
            $q->whereHas('objective.domain', fn ($d) => $d->where('course_id', $course->id))
                ->orWhereHas('lessons', fn ($l) => $l->where('course_id', $course->id));
        })->count();

        $questions = $this->courseQuestionsQuery($course)->get(['id', 'status']);

        return [
            'domains' => $domainsCount,
            'topics' => $topicsCount,
            'questions_total' => $questions->count(),
            'questions_published' => $questions->where('status', 'published')->count(),
            'questions_draft' => $questions->where('status', 'draft')->count(),
        ];
    }

    /**
     * Questions attached to a course's curriculum hierarchy, whether directly, via domains,
     * objectives, topics, or concepts. Shared by the index stat cards and the sheet compare.
     *
     * @return Builder<Question>
     */
    private function courseQuestionsQuery(Course $course): Builder
    {
        return Question::query()
            ->where(function ($q) use ($course) {
                $q->whereHas('courses', fn ($c) => $c->where('courses.id', $course->id))
                    ->orWhereHas('domains', fn ($d) => $d->where('domains.course_id', $course->id))
                    ->orWhereHas('objectives.domain', fn ($d) => $d->where('domains.course_id', $course->id))
                    ->orWhereHas('topics', fn ($t) => $t->where(function ($t2) use ($course) {
                        $t2->whereHas('objective.domain', fn ($d) => $d->where('domains.course_id', $course->id))
                            ->orWhereHas('lessons', fn ($l) => $l->where('lessons.course_id', $course->id));
                    }))
                    ->orWhereHas('concepts.topics', fn ($t) => $t->where(function ($t2) use ($course) {
                        $t2->whereHas('objective.domain', fn ($d) => $d->where('domains.course_id', $course->id))
                            ->orWhereHas('lessons', fn ($l) => $l->where('lessons.course_id', $course->id));
                    }));
            });
    }

    /**
     * Connect to Google Sheets for the given course and compare with database records.
     */
    public function compare(Request $request, Course $course): JsonResponse
    {
        if (function_exists('set_time_limit')) {
            @set_time_limit(0);
        }

        $sheetName = trim((string) $request->input('sheet_name')) ?: $course->code;
        $refresh = $request->boolean('refresh', false);
        $cacheKey = "course_sheet_compare_{$course->id}_".md5(strtolower($sheetName));

        $sheetData = null;

        if (! $refresh && Cache::has($cacheKey)) {
            $sheetData = Cache::get($cacheKey);
        } else {
            try {
                $googleSheets = app(GoogleSheetsService::class);
                $spreadsheetId = $googleSheets->findSpreadsheetByName($sheetName);

                $allTabs = [];
                try {
                    $allTabs = $googleSheets->getTabNames($spreadsheetId);
                } catch (Throwable $e) {
                    $allTabs = [];
                }
                $possibleTabs = ! empty($allTabs) ? $allTabs : [
                    'Domains', 'Objectives', 'Lessons', 'Topics', 'Concepts',
                    'Supporting Tasks', 'Supporting Task', 'Tasks',
                    'MCQs', 'Questions',
                    'D1', 'D2', 'D3', 'D4', 'D5', 'D6', 'D7', 'D8', 'D9', 'D10',
                ];

                $sheetTabs = [];
                $questionTabs = [];
                $totalSheetMcqs = 0;
                $totalSheetReadyMcqs = 0;
                $totalSheetDraftMcqs = 0;

                // Build fast lookups of existing DB questions by uuid and content stem to check per-tab presence
                $allCourseQuestions = $this->courseQuestionsQuery($course)->get(['id', 'uuid', 'content']);

                $dbUuids = [];
                $dbContents = [];
                foreach ($allCourseQuestions as $q) {
                    if (! empty($q->uuid)) {
                        $dbUuids[strtolower(trim((string) $q->uuid))] = true;
                    }
                    if (! empty($q->content)) {
                        $clean = strtolower(trim((string) preg_replace('/\s+/', ' ', strip_tags((string) $q->content))));
                        if ($clean !== '') {
                            $dbContents[$clean] = true;
                        }
                    }
                }

                foreach ($possibleTabs as $tabName) {
                    $rows = $googleSheets->readTab($spreadsheetId, $tabName);
                    if (! empty($rows)) {
                        $count = max(0, count($rows) - 1);

                        $rowsToStore = in_array($tabName, ['Domains', 'Objectives', 'Lessons', 'Topics', 'Concepts', 'Supporting Tasks', 'Supporting Task', 'Tasks'])
                            ? array_slice($rows, 1)
                            : array_slice($rows, 1, 100);

                        $sheetTabs[$tabName] = [
                            'row_count' => $count,
                            'header' => $rows[0] ?? [],
                            'rows' => $rowsToStore,
                        ];

                        if (GoogleSheetsService::isQuestionTab($tabName, $rows[0] ?? [])) {
                            $questionTabs[] = $tabName;
                            $totalSheetMcqs += $count;

                            $headerRow = $rows[0] ?? [];
                            $readyColIdx = null;
                            $freeColIdx = null;
                            $uuidColIdx = null;
                            $contentColIdx = null;
                            foreach ($headerRow as $idx => $colName) {
                                $cleanCol = strtolower(trim((string) $colName));
                                if (in_array($cleanCol, ['production_ready', 'ready', 'production ready', 'status'])) {
                                    $readyColIdx = $idx;
                                } elseif (in_array($cleanCol, ['is_free', 'is free', 'free'])) {
                                    $freeColIdx = $idx;
                                } elseif (in_array($cleanCol, ['uuid', 'guid', 'question_uuid', 'question uuid', 'id'])) {
                                    $uuidColIdx = $idx;
                                } elseif (in_array($cleanCol, ['content', 'question', 'stem', 'question_text', 'question text', 'prompt', 'text'])) {
                                    $contentColIdx = $idx;
                                }
                            }
                            if ($contentColIdx === null) {
                                foreach ($headerRow as $idx => $colName) {
                                    if (str_contains(strtolower((string) $colName), 'question') || str_contains(strtolower((string) $colName), 'content')) {
                                        $contentColIdx = $idx;
                                        break;
                                    }
                                }
                                if ($contentColIdx === null && count($headerRow) >= 2) {
                                    $contentColIdx = 1;
                                } elseif ($contentColIdx === null && count($headerRow) === 1) {
                                    $contentColIdx = 0;
                                }
                            }

                            $tabReadyCount = 0;
                            $tabDraftCount = 0;
                            $tabInDbCount = 0;
                            for ($r = 1; $r < count($rows); $r++) {
                                if ($readyColIdx !== null) {
                                    $rowVal = $rows[$r][$readyColIdx] ?? '';
                                    if (strcasecmp(trim((string) $rowVal), 'yes') === 0) {
                                        $tabReadyCount++;
                                    } else {
                                        $tabDraftCount++;
                                    }
                                } elseif ($freeColIdx !== null) {
                                    $rowVal = $rows[$r][$freeColIdx] ?? '';
                                    if (empty($rowVal) || filter_var($rowVal, FILTER_VALIDATE_BOOLEAN)) {
                                        $tabReadyCount++;
                                    } else {
                                        $tabDraftCount++;
                                    }
                                } else {
                                    $tabReadyCount++;
                                }

                                $inDb = false;
                                if ($uuidColIdx !== null && ! empty($rows[$r][$uuidColIdx])) {
                                    $rowUuid = strtolower(trim((string) $rows[$r][$uuidColIdx]));
                                    if (isset($dbUuids[$rowUuid])) {
                                        $inDb = true;
                                    }
                                }
                                if (! $inDb && $contentColIdx !== null && ! empty($rows[$r][$contentColIdx])) {
                                    $rowContent = strtolower(trim((string) preg_replace('/\s+/', ' ', strip_tags((string) $rows[$r][$contentColIdx]))));
                                    if ($rowContent !== '' && isset($dbContents[$rowContent])) {
                                        $inDb = true;
                                    }
                                }
                                if ($inDb) {
                                    $tabInDbCount++;
                                }
                            }
                            $totalSheetReadyMcqs += $tabReadyCount;
                            $totalSheetDraftMcqs += $tabDraftCount;
                            $sheetTabs[$tabName]['ready_count'] = $tabReadyCount;
                            $sheetTabs[$tabName]['draft_count'] = $tabDraftCount;
                            $sheetTabs[$tabName]['in_db_count'] = $tabInDbCount;
                        }
                    }
                }

                $sheetData = [
                    'spreadsheet_id' => $spreadsheetId,
                    'sheet_name' => $sheetName,
                    'tabs' => $sheetTabs,
                    'question_tabs' => $questionTabs,
                    'total_mcqs' => $totalSheetMcqs,
                    'ready_mcqs' => $totalSheetReadyMcqs,
                    'draft_mcqs' => $totalSheetDraftMcqs,
                    'fetched_at' => now()->toIso8601String(),
                ];

                Cache::put($cacheKey, $sheetData, now()->addMinutes(15));
            } catch (RuntimeException $e) {
                \Log::error('Course compare sync error: '.$e->getMessage(), ['exception' => $e]);

                return response()->json([
                    'error' => true,
                    'message' => 'Import failed due to a runtime error.',
                ], 422);
            } catch (Throwable $e) {
                \Log::error('Course compare sync error: '.$e->getMessage(), ['exception' => $e]);

                return response()->json([
                    'error' => true,
                    'message' => 'Failed to connect to Google Sheets.',
                ], 422);
            }
        }

        // Now query fresh database statistics for this course
        $dbDomains = $course->domains()
            ->orderBy('number')
            ->get(['id', 'number', 'name', 'weight_percentage', 'description', 'is_active']);

        $dbObjectives = Objective::with('domain:id,number,name')
            ->whereHas('domain', fn ($q) => $q->where('course_id', $course->id))
            ->orderBy('domain_id')
            ->orderBy('number')
            ->get(['id', 'domain_id', 'number', 'code', 'name']);

        $dbLessons = Lesson::where('course_id', $course->id)
            ->orderBy('number')
            ->get(['id', 'number', 'code', 'name']);

        $dbTopics = Topic::with(['objective:id,code,number', 'lessons:id,number,name'])
            ->where(function ($q) use ($course) {
                $q->whereHas('objective.domain', fn ($d) => $d->where('course_id', $course->id))
                    ->orWhereHas('lessons', fn ($l) => $l->where('course_id', $course->id));
            })
            ->orderBy('order')
            ->get(['id', 'objective_id', 'code', 'name', 'order'])
            ->map(function ($t) {
                $l = $t->lessons->first();
                $t->setAttribute('lesson', $l ? ['id' => $l->id, 'number' => $l->number, 'name' => $l->name] : null);

                return $t;
            });

        $dbConcepts = Concept::with(['topics:id,code,name'])
            ->whereHas('topics', fn ($q) => $q->where(function ($q2) use ($course) {
                $q2->whereHas('objective.domain', fn ($d) => $d->where('course_id', $course->id))
                    ->orWhereHas('lessons', fn ($l) => $l->where('course_id', $course->id));
            }))
            ->orderBy('name')
            ->get(['id', 'name', 'canonical_concept', 'is_active']);

        // A Concepts sheet row is a topic↔concept mapping, not a unique concept — the same
        // concept can legitimately be shared across multiple topics (or courses). Comparing
        // sheet row count against distinct Concept rows falsely shows "missing" concepts
        // whenever sharing is working as intended, so count topic_concept mappings instead.
        $dbConceptMappings = DB::table('topic_concept')->whereIn('topic_id', $dbTopics->pluck('id'))->count();

        $dbSupportingTasks = $course->supportingTasks()
            ->orderBy('number')
            ->get(['id', 'number', 'description', 'is_active']);

        // Query all questions linked to this course hierarchy
        $allQuestions = $this->courseQuestionsQuery($course)->get(['id', 'status', 'difficulty_id', 'bloom_id', 'is_exam']);

        $totalDbQuestions = $allQuestions->count();
        $publishedCount = $allQuestions->where('status', 'published')->count();
        $draftCount = $allQuestions->where('status', 'draft')->count();
        $retiredCount = $allQuestions->where('status', 'retired')->count();
        $examCount = $allQuestions->where('is_exam', true)->count();

        // Question breakdown by Domain
        $domainBreakdown = [];
        foreach ($dbDomains as $domain) {
            $dQuestions = Question::query()
                ->where(function ($q) use ($domain) {
                    $q->whereHas('domains', fn ($d) => $d->where('domains.id', $domain->id))
                        ->orWhereHas('objectives', fn ($o) => $o->where('objectives.domain_id', $domain->id))
                        ->orWhereHas('topics.objective', fn ($o) => $o->where('objectives.domain_id', $domain->id))
                        ->orWhereHas('concepts.topics.objective', fn ($o) => $o->where('objectives.domain_id', $domain->id));
                })
                ->get(['id', 'status']);

            $domainBreakdown[] = [
                'domain_id' => $domain->id,
                'domain_number' => $domain->number,
                'domain_name' => $domain->name,
                'total' => $dQuestions->count(),
                'published' => $dQuestions->where('status', 'published')->count(),
                'draft' => $dQuestions->where('status', 'draft')->count(),
                'retired' => $dQuestions->where('status', 'retired')->count(),
            ];
        }

        // Ensure domain tabs (D1, D2, ...) accurately reflect database domain counts or row matches
        if (! empty($sheetData['tabs']) && is_array($sheetData['tabs'])) {
            $domainCountByNum = [];
            foreach ($domainBreakdown as $dbDom) {
                $domainCountByNum[(string) $dbDom['domain_number']] = $dbDom['total'];
            }
            foreach ($sheetData['tabs'] as $tName => &$tInfo) {
                if (preg_match('/^D(\d+)$/i', $tName, $m) || preg_match('/^Domain\s*(\d+)$/i', $tName, $m)) {
                    $domNum = $m[1];
                    if (isset($domainCountByNum[$domNum])) {
                        $tInfo['in_db_count'] = max($tInfo['in_db_count'] ?? 0, $domainCountByNum[$domNum]);
                    }
                }
            }
            unset($tInfo);
        }

        // Difficulty and Bloom distributions
        $difficultyDistribution = $allQuestions->groupBy('difficulty_id')->map->count()->all();
        $bloomDistribution = $allQuestions->groupBy('bloom_id')->map->count()->all();

        return response()->json([
            'error' => false,
            'sheet' => $sheetData,
            'db' => [
                'course' => [
                    'id' => $course->id,
                    'name' => $course->name,
                    'code' => $course->code,
                    'slug' => $course->slug,
                ],
                'domains' => [
                    'count' => $dbDomains->count(),
                    'items' => $dbDomains,
                ],
                'objectives' => [
                    'count' => $dbObjectives->count(),
                    'items' => $dbObjectives,
                ],
                'lessons' => [
                    'count' => $dbLessons->count(),
                    'items' => $dbLessons,
                ],
                'topics' => [
                    'count' => $dbTopics->count(),
                    'items' => $dbTopics,
                ],
                'concepts' => [
                    'count' => $dbConcepts->count(),
                    'mapped_count' => $dbConceptMappings,
                    'items' => $dbConcepts,
                ],
                'supporting_tasks' => [
                    'count' => $dbSupportingTasks->count(),
                    'items' => $dbSupportingTasks,
                ],
                'questions' => [
                    'total' => $totalDbQuestions,
                    'published' => $publishedCount,
                    'draft' => $draftCount,
                    'retired' => $retiredCount,
                    'exam_questions' => $examCount,
                    'by_domain' => $domainBreakdown,
                    'by_difficulty' => $difficultyDistribution,
                    'by_bloom' => $bloomDistribution,
                ],
            ],
        ]);
    }
}
