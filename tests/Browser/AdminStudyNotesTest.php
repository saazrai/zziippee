<?php

namespace Tests\Browser;

use App\Models\Course;
use App\Models\CourseLevel;
use App\Models\Domain;
use App\Models\Lesson;
use App\Models\PrivacyConsent;
use App\Models\Product;
use App\Models\StudyNote;
use App\Models\StudyNoteBlock;
use App\Models\Topic;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Dusk\Browser;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\DuskTestCase;

class AdminStudyNotesTest extends DuskTestCase
{
    public function test_N1_study_notes_index_renders(): void
    {
        $admin = $this->createAdminUser();
        $fixture = $this->createStudyNoteFixture('N1');

        $this->browse(function (Browser $browser) use ($admin, $fixture) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/content/study-notes')
                ->assertPathIs('/admin/content/study-notes')
                ->assertSee('Study Notes Workspace')
                ->assertSee($fixture['course']->name);
        });
    }

    public function test_N2_study_notes_create_renders(): void
    {
        $admin = $this->createAdminUser();
        $fixture = $this->createStudyNoteFixture('N2');

        $this->browse(function (Browser $browser) use ($admin, $fixture) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/content/study-notes/create')
                ->assertPathIs('/admin/content/study-notes/create')
                ->assertSee('Create Study Note')
                ->assertSee($fixture['topic']->name);
        });
    }

    public function test_N3_generate_study_notes_flow(): void
    {
        $admin = $this->createAdminUser();
        $fixture = $this->createCisspGenerationFixture() ?? $this->createStudyNoteFixture('N3');

        $this->browse(function (Browser $browser) use ($admin, $fixture) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/content/study-notes/generate?course_id='.$fixture['course']->id.'&topic_id='.$fixture['topic']->id)
                ->assertPathBeginsWith('/admin/content/study-notes/generate')
                ->assertSee('Generate Study Notes')
                ->assertSee('Build Prompt')
                ->assertSee('Generate Study Notes')
                ->press('Build Prompt')
                ->pause(1200)
                ->assertDontSee('Unable to build prompt.')
                ->press('Generate Study Notes')
                // Verify the real generation phase starts and remains visible for a bit.
                ->waitForText('Generating study note', 10)
                ->assertSee('Please keep this tab open')
                ->pause(8000);
        });
    }

    public function test_N4_study_notes_workspace_renders(): void
    {
        $admin = $this->createAdminUser();
        $fixture = $this->createStudyNoteFixture('N4');

        $this->browse(function (Browser $browser) use ($admin, $fixture) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/learn/'.$fixture['product']->slug.'/study-notes')
                ->assertPathIs('/admin/learn/'.$fixture['product']->slug.'/study-notes')
                ->assertSee('Select a topic from the left sidebar');
        });
    }

    public function test_N5_edit_study_note_renders(): void
    {
        $admin = $this->createAdminUser();
        $fixture = $this->createStudyNoteFixture('N5');

        $this->browse(function (Browser $browser) use ($admin, $fixture) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/content/study-notes/'.$fixture['studyNote']->study_note_id.'/edit')
                ->assertPathIs('/admin/content/study-notes/'.$fixture['studyNote']->study_note_id.'/edit')
                ->assertSee('Edit Study Note')
                ->assertSee($fixture['topic']->name)
                ->assertSee('Save Changes');
        });
    }

    public function test_N6_show_study_note_renders(): void
    {
        $admin = $this->createAdminUser();
        $fixture = $this->createStudyNoteFixture('N6');

        $this->browse(function (Browser $browser) use ($admin, $fixture) {
            $this->clearBrowserSession($browser);
            $browser->loginAs($admin)
                ->visit('/admin/content/study-notes/'.$fixture['studyNote']->study_note_id)
                ->assertPathIs('/admin/content/study-notes/'.$fixture['studyNote']->study_note_id)
                ->assertSee($fixture['studyNote']->title)
                ->assertSee($fixture['topic']->name)
                ->assertSee('Content Preview');
        });
    }

    /**
     * @return array{course: Course, topic: Topic, product: Product, studyNote: StudyNote}
     */
    private function createStudyNoteFixture(string $prefix): array
    {
        $vendor = Vendor::create([
            'name' => $prefix.' Vendor '.uniqid(),
            'slug' => Str::slug($prefix.' vendor '.uniqid()),
            'code' => strtoupper(substr($prefix, 0, 3)).strtoupper(substr(bin2hex(random_bytes(2)), 0, 3)),
            'description' => $prefix.' vendor',
            'website' => 'https://example.test',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $courseLevelId = CourseLevel::query()->value('id') ?? CourseLevel::factory()->create()->id;
        $course = Course::create([
            'vendor_id' => $vendor->id,
            'course_level_id' => $courseLevelId,
            'name' => $prefix.' Course '.uniqid(),
            'slug' => Str::slug($prefix.' course '.uniqid()),
            'code' => strtoupper(substr($prefix, 0, 3)).strtoupper(substr(bin2hex(random_bytes(3)), 0, 5)),
            'description' => $prefix.' course description',
            'exam_duration_minutes' => 120,
            'passing_score' => 70,
            'total_questions' => 60,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $domain = Domain::factory()->create([
            'course_id' => $course->id,
            'name' => $prefix.' Domain '.uniqid(),
            'slug' => Str::slug($prefix.' domain '.uniqid()),
            'is_active' => true,
        ]);

        $lesson = Lesson::factory()->create([
            'domain_id' => $domain->id,
            'name' => $prefix.' Lesson '.uniqid(),
            'slug' => Str::slug($prefix.' lesson '.uniqid()),
            'is_active' => true,
        ]);

        $topic = Topic::factory()->create([
            'domain_id' => $domain->id,
            'name' => $prefix.' Topic '.uniqid(),
            'slug' => Str::slug($prefix.' topic '.uniqid()),
            'is_active' => true,
        ]);

        DB::table('topics')->where('id', $topic->id)->update([
            'lesson_id' => $lesson->id,
        ]);
        $topic = Topic::query()->findOrFail($topic->id);

        $product = Product::create([
            'course_id' => $course->id,
            'name' => $prefix.' Product '.uniqid(),
            'slug' => Str::slug($prefix.' product '.uniqid()),
            'short_description' => $prefix.' short description',
            'description' => $prefix.' long description',
            'is_active' => true,
        ]);

        $studyNote = StudyNote::factory()->create([
            'topic_id' => $topic->id,
            'title' => $prefix.' Study Note '.uniqid(),
            'level' => 'advanced',
            'is_active' => true,
        ]);

        StudyNoteBlock::factory()->create([
            'study_note_id' => $studyNote->study_note_id,
            'type' => 'text',
            'sort_order' => 1,
            'content' => ['markdown' => '### '.$prefix.' block'.PHP_EOL.PHP_EOL.'Generated markdown block body for dusk testing.'],
            'difficulty_levels' => ['advanced'],
            'is_active' => true,
        ]);

        return [
            'course' => $course,
            'topic' => $topic,
            'product' => $product,
            'studyNote' => $studyNote,
        ];
    }

    /**
     * Use seeded CISSP content for realistic AI generation context.
     *
     * @return array{course: Course, topic: Topic, product: Product, studyNote: StudyNote}|null
     */
    private function createCisspGenerationFixture(): ?array
    {
        $course = Course::query()->where('code', 'CISSP')->first();
        if (! $course) {
            return null;
        }

        $topic = Topic::query()
            ->select('topics.*')
            ->join('domains', 'domains.id', '=', 'topics.domain_id')
            ->where('domains.course_id', $course->id)
            ->whereNotNull('topics.lesson_id')
            ->orderBy('topics.id')
            ->first();

        if (! $topic) {
            return null;
        }

        $product = Product::query()
            ->where('course_id', $course->id)
            ->where('is_active', true)
            ->orderBy('id')
            ->first();

        if (! $product) {
            $product = Product::create([
                'course_id' => $course->id,
                'name' => 'CISSP Prep Product Dusk',
                'slug' => 'cissp-prep-product-dusk',
                'short_description' => 'CISSP dusk generation product',
                'description' => 'CISSP dusk generation product description',
                'is_active' => true,
            ]);
        }

        $studyNote = StudyNote::query()
            ->where('topic_id', $topic->id)
            ->orderByDesc('created_at')
            ->first();

        if (! $studyNote) {
            $studyNote = StudyNote::factory()->create([
                'topic_id' => $topic->id,
                'title' => 'CISSP Seeded Study Note '.uniqid(),
                'level' => 'advanced',
                'is_active' => true,
            ]);

            StudyNoteBlock::factory()->create([
                'study_note_id' => $studyNote->study_note_id,
                'type' => 'text',
                'sort_order' => 1,
                'content' => ['markdown' => '### CISSP seeded block'.PHP_EOL.PHP_EOL.'Seeded markdown block for generation context.'],
                'difficulty_levels' => ['advanced'],
                'is_active' => true,
            ]);
        }

        return [
            'course' => $course,
            'topic' => $topic,
            'product' => $product,
            'studyNote' => $studyNote,
        ];
    }

    private function createAdminUser(): User
    {
        $permissionNames = [
            'access admin panel',
            'manage catalog',
            'manage study-notes',
            'manage study notes',
        ];

        foreach ($permissionNames as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName, 'guard_name' => 'web']);
        }

        $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $role->givePermissionTo($permissionNames);

        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'is_active' => true,
        ]);
        $admin->assignRole($role);

        PrivacyConsent::factory()->given()->create([
            'user_id' => $admin->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Dusk',
        ]);

        return $admin;
    }

    private function clearBrowserSession(Browser $browser): void
    {
        $browser->driver->manage()->deleteAllCookies();
    }
}

