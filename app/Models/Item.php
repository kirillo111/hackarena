<?php

namespace App\Models;

use Database\Factories\ItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

/**
 * Подія (основний об'єкт предметної області).
 * user_id (автор) не входить у Fillable — його задає контролер.
 */
#[Fillable([
    'category_id', 'title', 'description', 'type', 'level', 'format',
    'location', 'starts_at', 'ends_at', 'capacity', 'status', 'image_path',
])]
class Item extends Model
{
    /** @use HasFactory<ItemFactory> */
    use HasFactory;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_ARCHIVED = 'archived';

    protected $attributes = [
        'status' => self::STATUS_DRAFT,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'capacity' => 'integer',
        ];
    }

    /* ----------------------------- Зв'язки ----------------------------- */

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function activeApplications(): HasMany
    {
        return $this->applications()->where('status', Application::STATUS_ACTIVE);
    }

    /* ------------------------- Готові вибірки -------------------------- */

    /** Лише опубліковані події. */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('status', self::STATUS_PUBLISHED);
    }

    /** Події, що ще не почалися (методичка, п. 3.2: «з майбутньою датою початку»). */
    #[Scope]
    protected function upcoming(Builder $query): void
    {
        $query->where('starts_at', '>', now());
    }

    /** Актуальні: опубліковані й майбутні — саме їх бачать відвідувачі в каталозі. */
    #[Scope]
    protected function actual(Builder $query): void
    {
        $query->published()->upcoming();
    }

    /** Додає поле active_applications_count (кількість активних заявок). */
    #[Scope]
    protected function withActiveCount(Builder $query): void
    {
        $query->withCount([
            'applications as active_applications_count' => fn (Builder $q) => $q->where('status', Application::STATUS_ACTIVE),
        ]);
    }

    /**
     * Пошук за назвою. Символи % і _ шукаються буквально:
     * їх екрановано через ESCAPE '!', що однаково працює в MySQL і SQLite.
     */
    #[Scope]
    protected function search(Builder $query, ?string $term): void
    {
        $term = trim((string) $term);

        if ($term === '') {
            return;
        }

        $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term);

        $query->whereRaw("{$query->getModel()->qualifyColumn('title')} LIKE ? ESCAPE '!'", ['%'.$escaped.'%']);
    }

    /* ---------------------------- Обчислення ---------------------------- */

    /** Кількість активних заявок (з withActiveCount або окремим запитом). */
    public function activeCount(): int
    {
        if (array_key_exists('active_applications_count', $this->attributes)) {
            return (int) $this->attributes['active_applications_count'];
        }

        return $this->activeApplications()->count();
    }

    /** Вільні місця = місткість − активні заявки (не менше 0). */
    public function freeSeats(): int
    {
        return max(0, $this->capacity - $this->activeCount());
    }

    public function isFull(): bool
    {
        return $this->freeSeats() === 0;
    }

    /** Заповненість у відсотках (0–100). */
    public function fillPercent(): int
    {
        if ($this->capacity <= 0) {
            return 100;
        }

        return (int) min(100, round($this->activeCount() / $this->capacity * 100));
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function isArchived(): bool
    {
        return $this->status === self::STATUS_ARCHIVED;
    }

    public function hasStarted(): bool
    {
        return $this->starts_at->isPast();
    }

    public function hasEnded(): bool
    {
        return ($this->ends_at ?? $this->starts_at)->isPast();
    }

    /** Чи можна зараз подати заявку (без урахування конкретного користувача). */
    public function acceptsApplications(): bool
    {
        return $this->isPublished() && ! $this->hasStarted() && ! $this->isFull();
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? Storage::disk('public')->url($this->image_path) : null;
    }

    public function typeLabel(): string
    {
        return config('hackarena.types.'.$this->type, $this->type);
    }

    public function levelLabel(): string
    {
        return config('hackarena.levels.'.$this->level, $this->level);
    }

    public function formatLabel(): string
    {
        return config('hackarena.formats.'.$this->format, $this->format);
    }

    public function statusLabel(): string
    {
        return config('hackarena.statuses.'.$this->status, $this->status);
    }
}
