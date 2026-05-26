<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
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
 * @property array $background_containers Container dimensions and positioning settings
 * @property string|null $scenario Scenario text shown to the user (markdown)
 * @property array|null $options Global options pool (shared across components, optional)
 * @property array $constraints Scoring/interaction constraints
 * @property array $components Component definitions (includes drag_item and drag_target entries)
 * @property array $scoring Scoring configuration
 * @property array|null $metadata Additional metadata (tags, difficulty, etc.)
 * @property string $status draft | active | archived
 * @property bool $is_published Whether the PBQ is publicly visible
 * @property Carbon|null $published_at
 * @property Carbon|null $archived_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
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
        'options',
        'zoomable_images',
        'constraints',
        'components',
        'scoring',
        'metadata',
        'status',
        'is_published',
        'published_at',
        'archived_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'options' => 'array',
        'zoomable_images' => 'array',
        'constraints' => 'array',
        'components' => 'array',
        'scoring' => 'array',
        'metadata' => 'array',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'archived_at' => 'datetime',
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
     */
    public function attempts(): HasMany
    {
        return $this->hasMany(PBQAttempt::class, 'pbq_id', 'id');
    }

    /**
     * A PBQ belongs to many courses (many-to-many).
     */
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'pbq_course', 'pbq_id', 'course_id')
            ->withPivot('sort_order', 'is_required', 'assigned_at')
            ->using(PBQCourse::class);
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active')->where('is_published', true);
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeArchived($query)
    {
        return $query->where('status', 'archived');
    }

    // ── Actions ──────────────────────────────────────────────────────────────

    public function publish(): void
    {
        $this->update([
            'status' => 'active',
            'is_published' => true,
            'published_at' => now(),
        ]);
    }

    public function archive(): void
    {
        $this->update([
            'status' => 'archived',
            'is_published' => false,
            'archived_at' => now(),
        ]);
    }

    public function resolveRouteBinding($value, $field = null)
    {
        if ($field !== null) {
            return parent::resolveRouteBinding($value, $field);
        }

        return static::query()->where('id', $value)->firstOrFail();
    }

    // ── Accessors ─────────────────────────────────────────────────────────────

    public function getAvailableOptionsAttribute(): array
    {
        return $this->options ?? [];
    }

    public function getOrderedComponentsAttribute(): array
    {
        return $this->components ?? [];
    }

    public function getScoringConfigAttribute(): array
    {
        return $this->scoring ?? [];
    }
}
