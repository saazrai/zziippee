<?php

namespace App\Http\Controllers\Learn;

use App\Http\Controllers\Controller;
use App\Models\Domain;
use App\Models\Lesson;
use App\Models\Product;
use App\Models\Topic;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

class LearnController extends Controller
{
     /**
      * Display the learn product home page
      */
    public function show(Product $product): Response
      {
          $course = $product->course()->with(['domains' => fn ($q) => $q->orderBy('number')->orderBy('name')])->firstOrFail();
          $domainIds = $course->domains->pluck('id');

          $totalLessons = Schema::hasTable('lessons')
               ? DB::table('lessons')->whereIn('domain_id', $domainIds)->count()
               : 0;

          $totalStudyNotes = Schema::hasTable('study_notes')
               ? DB::table('study_notes')->whereIn('topic_id', function ($q) use ($domainIds) {
                   $q->select('id')->from('topics')->whereIn('domain_id', $domainIds);
               })->count()
               : 0;

          $totalVideos = Schema::hasTable('videos')
               ? DB::table('videos')->where('course_id', $course->id)->count()
               : 0;

          $totalFlashcards = Schema::hasTable('flashcards')
               ? DB::table('flashcards')->where('course_id', $course->id)->count()
               : 0;

          $routeMap = $this->productTypeRouteMap();

          $types = $product->productTypes()
               ->where('is_active', true)
               ->orderBy('product_product_type.sort_order', 'asc')
               ->orderBy('product_types.name', 'asc')
               ->get()
               ->map(fn ($type) => [
                   'id' => $type->id,
                   'name' => $type->name,
                   'slug' => $type->slug,
                   'route' => $routeMap[$type->slug] ?? null,
               ])
               ->values()
               ->all();

          return Inertia::render('Learn/ProductHome', [
               'course' => $this->courseOutlineForProduct($product),
               'product' => [
                   'id' => $product->id,
                   'name' => $product->name,
                   'slug' => $product->slug,
                   'description' => $product->description,
                   'short_description' => $product->short_description,
                   'types' => $types,
               ],
               'progress' => [
                   'completed_lessons' => 0,
                   'total_lessons' => $totalLessons,
               ],
               'stats' => [
                   'totalDomains' => $course->domains->count(),
                   'totalStudyNotes' => $totalStudyNotes,
                   'totalFlashcards' => $totalFlashcards,
                   'totalVideos' => $totalVideos,
               ],
           ]);
      }

     /**
      * Domains -> lessons -> topics -> study notes (metadata) for learner navigation.
      */
    protected function courseOutlineForProduct(Product $product): array
      {
          $course = $product->course()->firstOrFail();
          $domains = Domain::where('course_id', $course->id)
               ->orderBy('number')
               ->orderBy('name')
               ->get();

          $lessons = Lesson::whereIn('domain_id', $domains->pluck('id'))
               ->orderBy('number')
               ->orderBy('code')
               ->get()
               ->groupBy('domain_id');

          $topics = Topic::whereIn('domain_id', $domains->pluck('id'))
               ->orderBy('order')
               ->get()
               ->groupBy('lesson_id');

          $topicIds = $topics->flatten()->pluck('id')->unique()->values()->all();
          $studyNotesByTopic = collect();

          if (Schema::hasTable('study_notes') && count($topicIds) > 0) {
              $studyNotesByTopic = DB::table('study_notes')
                  ->whereIn('topic_id', $topicIds)
                  ->where('is_active', true)
                  ->orderBy('sort_order')
                  ->get()
                  ->groupBy('topic_id');
          }

          return [
              'id' => $course->id,
              'name' => $course->name,
              'code' => $course->code,
              'domains' => $domains->map(function ($domain) use ($lessons, $topics, $studyNotesByTopic) {
                  $domainLessons = ($lessons[$domain->id] ?? collect())->map(function ($lesson) use ($topics, $studyNotesByTopic) {
                      $lessonTopics = ($topics[$lesson->id] ?? collect())->map(function ($topic) use ($studyNotesByTopic) {
                          $notes = $studyNotesByTopic->get($topic->id, collect());

                          return [
                              'id' => $topic->id,
                              'name' => $topic->name,
                              'code' => $topic->code,
                              'slug' => $topic->slug,
                              'study_notes' => $notes->map(fn ($n) => [
                                  'study_note_id' => $n->study_note_id,
                                  'title' => $n->title,
                              ])->values()->all(),
                          ];
                      })->values()->all();

                      return [
                          'id' => $lesson->id,
                          'number' => $lesson->number ?? 0,
                          'code' => $lesson->code,
                          'name' => $lesson->name,
                          'slug' => $lesson->slug,
                          'topics' => $lessonTopics,
                      ];
                  })->values()->all();

                  return [
                      'id' => $domain->id,
                      'number' => $domain->number,
                      'name' => $domain->name,
                      'slug' => $domain->slug,
                      'lessons' => $domainLessons,
                  ];
              })->values()->all(),
          ];
      }

     /**
      * Map product type slugs to their route names
      */
    private function productTypeRouteMap(): array
      {
          return [
              'study-notes' => 'learn.study-notes.index',
              'lesson' => 'learn.lessons.index',
              'domain' => 'learn.domains.index',
              'exam' => 'learn.exams.index',
              'flashcards' => 'learn.resources.flashcards',
              'videos' => 'learn.resources.videos',
              'resources' => 'learn.resources.index',
              'activities' => null,
          ];
      }
}
