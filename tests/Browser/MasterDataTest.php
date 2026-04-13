<?php

namespace Tests\Browser;

use App\Models\Bloom;
use App\Models\DifficultyLevel;
use App\Models\QuestionLevel;
use App\Models\QuestionType;
use App\Models\User;
use Laravel\Dusk\Browser;
use Spatie\Permission\Models\Role;
use Tests\DuskTestCase;

class MasterDataTest extends DuskTestCase
{
    /**
     * Admin user for testing
     */
    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Clean up any existing test users
        User::where('email', 'admin@masterdata.test')->delete();
        User::where('email', 'user@masterdata.test')->delete();

        // Clean up existing master data to avoid constraint violations
        Bloom::query()->delete();
        DifficultyLevel::query()->delete();
        QuestionLevel::query()->delete();
        QuestionType::query()->delete();
        // Reset sequence for blooms table to avoid duplicate key errors
        \DB::statement('ALTER SEQUENCE blooms_id_seq RESTART WITH 1');

        // Create admin user for testing
        $this->adminUser = User::factory()->create([
            'email' => 'admin@masterdata.test',
            'password' => bcrypt('Password123!'),
            'is_active' => true,
        ]);

        $role = Role::firstOrCreate(['name' => 'admin']);
        $role->givePermissionTo(['manage master data']);
        $this->adminUser->assignRole('admin');
    }

    protected function tearDown(): void
    {
        // Clean up test users
        User::where('email', 'admin@masterdata.test')->delete();
        User::where('email', 'user@masterdata.test')->delete();

        parent::tearDown();
    }

    /**
     * Question Types Browser Tests
     */
    public function test_admin_can_visit_question_types_index(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.question-types.index')
                ->assertPathIs('/admin/master/question-types')
                ->assertSee('Question Types');
        });
    }

    public function test_admin_can_create_question_type(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.question-types.create')
                ->type('code', 'TEST')
                ->type('name', 'Test Question Type')
                ->type('description', 'This is a test question type')
                ->select('status', 'active')
                ->press('Submit')
                ->assertPathIs('/admin/master/question-types')
                ->assertSee('Question type created successfully');
        });
    }

    public function test_admin_can_edit_question_type(): void
    {
        $questionType = QuestionType::factory()->create([
            'code' => 'EDIT',
            'name' => 'Edit Test',
            'description' => 'Original description',
            'is_active' => true,
        ]);

        $this->browse(function (Browser $browser) use ($questionType) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.question-types.edit', $questionType)
                ->type('code', 'UPDATED')
                ->type('name', 'Updated Test')
                ->type('description', 'Updated description')
                ->select('status', 'inactive')
                ->press('Submit')
                ->assertPathIs('/admin/master/question-types')
                ->assertSee('Question type updated successfully');
        });
    }

    public function test_admin_can_delete_question_type(): void
    {
        $questionType = QuestionType::factory()->create();

        $this->browse(function (Browser $browser) use ($questionType) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.question-types.edit', $questionType)
                ->press('Delete')
                ->assertPathIs('/admin/master/question-types')
                ->assertSee('Question type deleted successfully');
        });
    }

    public function test_admin_can_search_question_types(): void
    {
        QuestionType::factory()->create([
            'code' => 'SEARCH',
            'name' => 'Search Test',
            'description' => 'Searchable description',
        ]);

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.question-types.index')
                ->type('search', 'Search')
                ->press('Filter')
                ->assertSee('Search Test');
        });
    }

    public function test_admin_can_filter_question_types_by_status(): void
    {
        QuestionType::factory()->active()->create();
        QuestionType::factory()->inactive()->create();

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.question-types.index')
                ->select('status', 'inactive')
                ->press('Filter')
                ->assertSee('inactive');
        });
    }

    /**
     * Question Levels Browser Tests
     */
    public function test_admin_can_visit_question_levels_index(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.question-levels.index')
                ->assertPathIs('/admin/master/question-levels')
                ->assertSee('Question Levels');
        });
    }

    public function test_admin_can_create_question_level(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.question-levels.create')
                ->type('name', 'Test Level')
                ->type('code', 'TL')
                ->type('description', 'Test description')
                ->type('level', '3')
                ->type('sort_order', '3')
                ->check('is_active')
                ->press('Submit')
                ->assertPathIs('/admin/master/question-levels')
                ->assertSee('Question level created successfully');
        });
    }

    public function test_admin_can_edit_question_level(): void
    {
        $level = QuestionLevel::factory()->create([
            'name' => 'Edit Level',
            'code' => 'EDL',
            'level' => 2,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $this->browse(function (Browser $browser) use ($level) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.question-levels.edit', $level)
                ->type('name', 'Updated Level')
                ->type('code', 'UPL')
                ->type('level', '4')
                ->type('sort_order', '4')
                ->uncheck('is_active')
                ->press('Submit')
                ->assertPathIs('/admin/master/question-levels')
                ->assertSee('Question level updated successfully');
        });
    }

    public function test_admin_can_toggle_question_level_status(): void
    {
        $level = QuestionLevel::factory()->active()->create();

        $this->browse(function (Browser $browser) use ($level) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.question-levels.edit', $level)
                ->press('Toggle Status')
                ->assertSee('Question level status updated successfully');
        });
    }

    public function test_admin_can_update_sort_order(): void
    {
        $level = QuestionLevel::factory()->create([
            'name' => 'Sort Level',
            'code' => 'SL',
            'level' => 1,
            'sort_order' => 1,
        ]);

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.question-levels.index')
                ->type("input[name='levels[0][sort_order]']", '10')
                ->press('Update Sort Order')
                ->assertSee('Sort order updated successfully');
        });
    }

    public function test_admin_can_search_question_levels(): void
    {
        QuestionLevel::factory()->create([
            'name' => 'Search Level',
            'code' => 'SQL',
            'description' => 'Searchable description',
        ]);

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.question-levels.index')
                ->type('search', 'Search')
                ->press('Filter')
                ->assertSee('Search Level');
        });
    }

    /**
     * Difficulty Levels Browser Tests
     */
    public function test_admin_can_visit_difficulty_levels_index(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.difficulty-levels.index')
                ->assertPathIs('/admin/master/difficulty-levels')
                ->assertSee('Difficulty Levels');
        });
    }

    public function test_admin_can_create_difficulty_level(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.difficulty-levels.create')
                ->type('name', 'Test Difficulty')
                ->type('difficulty_score', '3')
                ->type('description', 'Test description')
                ->type('sort_order', '3')
                ->check('is_active')
                ->press('Submit')
                ->assertPathIs('/admin/master/difficulty-levels')
                ->assertSee('Difficulty level created successfully');
        });
    }

    public function test_admin_can_edit_difficulty_level(): void
    {
        $level = DifficultyLevel::factory()->create([
            'name' => 'Edit Difficulty',
            'difficulty_score' => 2,
            'is_active' => true,
        ]);

        $this->browse(function (Browser $browser) use ($level) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.difficulty-levels.edit', $level)
                ->type('name', 'Updated Difficulty')
                ->type('difficulty_score', '4')
                ->type('sort_order', '4')
                ->uncheck('is_active')
                ->press('Submit')
                ->assertPathIs('/admin/master/difficulty-levels')
                ->assertSee('Difficulty level updated successfully');
        });
    }

    public function test_admin_can_toggle_difficulty_level_status(): void
    {
        $level = DifficultyLevel::factory()->active()->create();

        $this->browse(function (Browser $browser) use ($level) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.difficulty-levels.edit', $level)
                ->press('Toggle Status')
                ->assertSee('Difficulty level status updated successfully');
        });
    }

    public function test_admin_can_update_difficulty_sort_order(): void
    {
        $level = DifficultyLevel::factory()->create([
            'name' => 'Sort Difficulty',
            'difficulty_score' => 1,
            'sort_order' => 1,
        ]);

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.difficulty-levels.index')
                ->type("input[name='levels[0][sort_order]']", '10')
                ->press('Update Sort Order')
                ->assertSee('Sort order updated successfully');
        });
    }

    public function test_admin_can_search_difficulty_levels(): void
    {
        DifficultyLevel::factory()->create([
            'name' => 'Search Difficulty',
            'description' => 'Searchable description',
        ]);

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.difficulty-levels.index')
                ->type('search', 'Search')
                ->press('Filter')
                ->assertSee('Search Difficulty');
        });
    }

    /**
     * Bloom Levels Browser Tests
     */
    public function test_admin_can_visit_bloom_levels_index(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.blooms.index')
                ->assertPathIs('/admin/master/blooms')
                ->assertSee('Bloom Levels');
        });
    }

    public function test_admin_can_edit_bloom_level(): void
    {
        $bloom = Bloom::factory()->create([
            'name' => 'Edit Bloom',
            'code' => 'EBL',
            'description' => 'Original description',
            'is_active' => true,
        ]);

        $this->browse(function (Browser $browser) use ($bloom) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.blooms.index')
                ->click('.edit-bloom-'.$bloom->id)
                ->type('name', 'Updated Bloom')
                ->type('description', 'Updated description')
                ->select('status', 'inactive')
                ->press('Update')
                ->assertSee('Bloom level updated successfully');
        });
    }

    public function test_admin_can_toggle_bloom_level_status(): void
    {
        $bloom = Bloom::factory()->active()->create();

        $this->browse(function (Browser $browser) use ($bloom) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.blooms.index')
                ->click('.toggle-status-'.$bloom->id)
                ->assertSee('Bloom level status updated successfully');
        });
    }

    public function test_admin_can_search_bloom_levels(): void
    {
        Bloom::factory()->create([
            'name' => 'Search Bloom',
            'code' => 'SBL',
            'description' => 'Searchable description',
        ]);

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.blooms.index')
                ->type('search', 'Search')
                ->press('Filter')
                ->assertSee('Search Bloom');
        });
    }

    public function test_admin_can_filter_bloom_levels_by_status(): void
    {
        Bloom::factory()->active()->create();
        Bloom::factory()->inactive()->create();

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->adminUser)
                ->visitRoute('admin.master.blooms.index')
                ->select('status', 'inactive')
                ->press('Filter')
                ->assertSee('inactive');
        });
    }

    /**
     * Unauthenticated Access Tests
     */
    public function test_unauthenticated_user_cannot_access_question_types(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visitRoute('admin.master.question-types.index')
                ->assertPathIs('/login');
        });
    }

    public function test_unauthenticated_user_cannot_access_question_levels(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visitRoute('admin.master.question-levels.index')
                ->assertPathIs('/login');
        });
    }

    public function test_unauthenticated_user_cannot_access_difficulty_levels(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visitRoute('admin.master.difficulty-levels.index')
                ->assertPathIs('/login');
        });
    }

    public function test_unauthenticated_user_cannot_access_bloom_levels(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visitRoute('admin.master.blooms.index')
                ->assertPathIs('/login');
        });
    }

    /**
     * Regular User Access Tests
     */
    public function test_regular_user_cannot_access_question_types(): void
    {
        $regularUser = User::factory()->create([
            'email' => 'user@masterdata.test',
            'password' => bcrypt('Password123!'),
            'is_active' => true,
        ]);

        $this->browse(function (Browser $browser) use ($regularUser) {
            $browser->loginAs($regularUser)
                ->visitRoute('admin.master.question-types.index')
                ->assertStatus(403);
        });
    }

    public function test_regular_user_cannot_access_question_levels(): void
    {
        $regularUser = User::factory()->create([
            'email' => 'user@masterdata.test',
            'password' => bcrypt('Password123!'),
            'is_active' => true,
        ]);

        $this->browse(function (Browser $browser) use ($regularUser) {
            $browser->loginAs($regularUser)
                ->visitRoute('admin.master.question-levels.index')
                ->assertStatus(403);
        });
    }

    public function test_regular_user_cannot_access_difficulty_levels(): void
    {
        $regularUser = User::factory()->create([
            'email' => 'user@masterdata.test',
            'password' => bcrypt('Password123!'),
            'is_active' => true,
        ]);

        $this->browse(function (Browser $browser) use ($regularUser) {
            $browser->loginAs($regularUser)
                ->visitRoute('admin.master.difficulty-levels.index')
                ->assertStatus(403);
        });
    }

    public function test_regular_user_cannot_access_bloom_levels(): void
    {
        $regularUser = User::factory()->create([
            'email' => 'user@masterdata.test',
            'password' => bcrypt('Password123!'),
            'is_active' => true,
        ]);

        $this->browse(function (Browser $browser) use ($regularUser) {
            $browser->loginAs($regularUser)
                ->visitRoute('admin.master.blooms.index')
                ->assertStatus(403);
        });
    }
}
