<?php

namespace Tests\Browser;

use App\Models\Course;
use App\Models\CourseLevel;
use App\Models\PrivacyConsent;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use Laravel\Dusk\Browser;
use Throwable;
use Tests\DuskTestCase;

/**
 * Browser test: a user browses the public catalog and selects the CISSP course.
 *
 * Dusk runs against the live database (no RefreshDatabase), so setUp/tearDown
 * must be idempotent. We use firstOrCreate/updateOrCreate to avoid unique
 * constraint violations on repeated runs, and forceDelete everything in tearDown.
 */
class CatalogCISSPTest extends DuskTestCase
{
    private Product $cissProduct;

    protected function setUp(): void
    {
        parent::setUp();

        // Purge any soft-deleted leftovers from prior failed runs so the unique
        // slug is truly free (updateOrCreate cannot see trashed rows).
        Product::withTrashed()->where('slug', 'cissp-prep-course')->forceDelete();

        $vendor = Vendor::firstOrCreate(
            ['name' => 'ISC2'],
            ['slug' => 'isc2', 'code' => 'ISC2', 'is_active' => true]
        );

        $level = CourseLevel::query()
            ->where('code', 'EXPERT')
            ->orWhere('name', 'Expert')
            ->first();

        if (! $level) {
            $level = new CourseLevel;
        }

        $level->fill([
            'name' => 'Expert',
            'code' => 'EXPERT',
            'description' => 'Expert level',
            'min_experience' => 0,
            'skill_level' => 'Advanced',
            'job_roles' => ['Security Professional'],
            'style' => ['Practical'],
            'max_bloom_level' => 6,
            'sort_order' => 0,
            'is_active' => true,
        ]);
        $level->save();

        $course = Course::updateOrCreate(
            ['code' => 'CISSP'],
            [
                'vendor_id'             => $vendor->id,
                'course_level_id'       => $level->id,
                'name'                  => 'Certified Information Systems Security Professional',
                'slug'                  => 'cissp',
                'description'           => 'CISSP certification prep.',
                'exam_duration_minutes' => 180,
                'passing_score'         => 70,
                'total_questions'       => 125,
                'is_active'             => true,
                'sort_order'            => 0,
            ]
        );

        // status is computed from starts_at/ends_at — null means 'available'
        $this->cissProduct = Product::updateOrCreate(
            ['slug' => 'cissp-prep-course'],
            [
                'course_id'         => $course->id,
                'name'              => 'CISSP Prep Course',
                'short_description' => 'Complete CISSP exam preparation.',
                'starts_at'         => null,
                'ends_at'           => null,
                'is_active'         => true,
            ]
        );
    }

    protected function tearDown(): void
    {
        Product::where('slug', 'cissp-prep-course')->forceDelete();
        Course::where('code', 'CISSP')->delete();
        Vendor::where('name', 'ISC2')->delete();

        parent::tearDown();
    }

    /**
     * A guest can browse the public catalog and navigate to the CISSP detail page.
     */
    public function test_user_can_select_cissp_course_from_catalog(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/catalog')
                ->waitForText('Certification Prep Catalog', 15)
                ->assertSee('Certification Prep Catalog')
                ->waitForText('CISSP Prep Course', 15)
                ->assertSee('CISSP Prep Course')
                ->assertSee('ISC2')
                ->assertPresent('a[href$="/catalog/cissp-prep-course"]')
                ->visit('/catalog/cissp-prep-course')
                ->assertPathIs('/catalog/cissp-prep-course')
                ->assertSee('CISSP Prep Course');
        });
    }

    /**
     * An authenticated user can browse the catalog and reach the CISSP detail page.
     */
    public function test_authenticated_user_can_select_cissp_course_from_catalog(): void
    {
        $user = User::factory()->create([
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        PrivacyConsent::create([
            'user_id' => $user->id,
            'regulation' => 'GDPR',
            'consent_version' => config('privacy.current_version', '1.0'),
            'is_consent_given' => true,
            'consent_given_at' => now(),
            'consented_at' => now(),
            'consent_preferences' => [
                'cookie_consent_given' => true,
            ],
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            try {
                $browser->loginAs($user)
                    ->visit('/catalog')
                    ->waitForText('Certification Prep Catalog', 15)
                    ->assertPathIs('/catalog')
                    ->assertPresent('a[href$="/catalog/cissp-prep-course"]')
                    ->visit('/catalog/cissp-prep-course')
                    ->assertPathIs('/catalog/cissp-prep-course')
                    ->assertSee('CISSP Prep Course');
            } catch (Throwable $e) {
                $stamp = 'catalog-cissp-auth-failure-'.now()->format('Ymd-His');
                $browser->screenshot($stamp);
                $browser->storeSource($stamp);
                throw $e;
            }
        });

        $user->delete();
    }
}
