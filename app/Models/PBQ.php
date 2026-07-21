<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * PBQ (Performance-Based Question) Model
 *
 * Represents diagram-based interactive assessment questions.
 * Stores JSON configuration for background images, components,
 * positioning, options, scenario text, and scoring rules.
 *
 * @property string $id UUID primary key, auto-generated on create
 * @property string $title PBQ title
 * @property string $instructions User instructions (HTML allowed)
 * @property string $background_image Path to background diagram image
 * @property string|null $scenario Scenario text shown to the user (markdown)
 * @property array<int, array<string, mixed>> $components Component definitions (includes drag_item and drag_target entries)
 * @property array<int, array<string, mixed>>|null $modals Canvas hotspot overlays that open modal dialogs
 * @property array<string, mixed> $scoring Scoring configuration
 * @property array<string, mixed>|null $metadata Additional metadata (tags, difficulty, option_groups, etc.)
 * @property string $status draft | active | archived
 * @property string $description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read string $pbq_id
 * @property-read bool $is_published
 * @property-read Carbon|null $published_at
 * @property-read Carbon|null $archived_at
 * @property-read string $slug
 * @property-read array<string, mixed> $constraints
 */
class PBQ extends BaseModel
{
    protected $table = 'pbqs';

    protected $keyType = 'string';

    public $incrementing = false;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'instructions',
        'background_image',
        'scenario',
        'modals',
        'components',
        'scoring',
        'metadata',
        'status',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'modals' => 'array',
        'components' => 'array',
        'scoring' => 'array',
        'metadata' => 'array',
    ];

    protected $appends = [
        'type',
    ];

    /**
     * UI / admin list "type" (stored under metadata).
     */
    public function getTypeAttribute(): string
    {
        $meta = $this->metadata ?? [];

        return (string) ($meta['type'] ?? $meta['pbq_type'] ?? 'diagram_control_mapping');
    }

    // ── Lifecycle ─────────────────────────────────────────────────────────────

    /**
     * Auto-generate a UUID for `id` on creation.
     */
    protected static function booted(): void
    {
        static::creating(function (PBQ $pbq) {
            if (empty($pbq->id)) {
                $pbq->id = (string) Str::uuid();
            }
        });
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    /**
     * A PBQ has many attempts by users.
     *
     * @return HasMany<PBQAttempt, $this>
     */
    public function attempts(): HasMany
    {
        return $this->hasMany(PBQAttempt::class, 'pbq_id', 'id');
    }

    /**
     * A PBQ belongs to many courses (many-to-many).
     *
     * @return BelongsToMany<Course, $this, PBQCourse>
     */
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'pbq_course', 'pbq_id', 'course_id')
            ->withPivot('sort_order', 'is_required', 'assigned_at')
            ->using(PBQCourse::class);
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', 'draft');
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeArchived(Builder $query): Builder
    {
        return $query->where('status', 'archived');
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }
    // ── Actions ──────────────────────────────────────────────────────────────

    public function publish(): void
    {
        $this->update(['status' => 'active']);
    }

    public function archive(): void
    {
        $this->update(['status' => 'archived']);
    }

    public function resolveRouteBinding($value, $field = null)
    {
        if ($field !== null) {
            return parent::resolveRouteBinding($value, $field);
        }

        return static::query()->where('id', $value)->firstOrFail();
    }

    // ── Accessors ─────────────────────────────────────────────────────────────

    /** @return array<int, array<string, mixed>> */
    public function getOrderedComponentsAttribute(): array
    {
        return $this->components ?? [];
    }

    /** @return array<string, mixed> */
    public function getScoringConfigAttribute(): array
    {
        return $this->scoring ?? [];
    }
}
