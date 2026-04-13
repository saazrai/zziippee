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
 * @property int $id Auto-increment primary key
 * @property string $pbq_id UUID auto-generated on create
 * @property string $slug Human-readable ID matching the JSON "id" field (e.g. "pbq-m")
 * @property string $title PBQ title
 * @property string|null $description Short description
 * @property string $instructions User instructions (HTML allowed)
 * @property string $background_image Path to background diagram image
 * @property array $background_containers Container dimensions and positioning settings
 * @property array|null $scenario Scenario panel: {title, text, footer_note}
 * @property array|null $options Global options pool (shared across components, optional)
 * @property array $constraints Scoring/interaction constraints
 * @property array $components Component definitions with positions, options, answers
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

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'pbq_id',
        'slug',
        'title',
        'description',
        'instructions',
        'background_image',
        'background_containers',
        'scenario',
        'options',
        'zoomable_images',
        'constraints',
        'components',
        'drag_items',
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
        'background_containers' => 'array',
        'scenario' => 'array',
        'options' => 'array',
        'zoomable_images' => 'array',
        'constraints' => 'array',
        'components' => 'array',
        'drag_items' => 'array',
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
     * Auto-generate a UUID for pbq_id on creation if not provided.
     */
    protected static function booted(): void
    {
        static::creating(function (PBQ $pbq) {
            if (empty($pbq->pbq_id)) {
                $pbq->pbq_id = (string) Str::uuid();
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

    /**
     * Admin routes use integer id; API may resolve by slug.
     */
    public function resolveRouteBinding($value, $field = null)
    {
        if ($field !== null) {
            return parent::resolveRouteBinding($value, $field);
        }

        if (is_numeric($value)) {
            return static::query()->where('id', $value)->firstOrFail();
        }

        return static::query()->where('slug', $value)->firstOrFail();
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
