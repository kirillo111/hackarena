<?php

namespace App\Models;

use Database\Factories\ApplicationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Заявка користувача на подію (реєстрація на участь).
 * Має унікальний код квитка формату HA-XXXX-XXXX.
 */
#[Fillable(['status', 'cancelled_at'])]
class Application extends Model
{
    /** @use HasFactory<ApplicationFactory> */
    use HasFactory;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_CANCELLED = 'cancelled';

    /** Без схожих символів (0/O, 1/I), щоб код легко було продиктувати. */
    public const TICKET_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    protected $attributes = [
        'status' => self::STATUS_ACTIVE,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cancelled_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Application $application) {
            $application->ticket_code ??= static::generateTicketCode();
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('status', self::STATUS_ACTIVE);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    public function statusLabel(): string
    {
        return config('hackarena.application_statuses.'.$this->status, $this->status);
    }

    /** Новий унікальний код квитка, наприклад HA-SPDJ-ES3D. */
    public static function generateTicketCode(): string
    {
        do {
            $chars = collect(range(1, 8))
                ->map(fn () => self::TICKET_ALPHABET[random_int(0, strlen(self::TICKET_ALPHABET) - 1)])
                ->implode('');

            $code = 'HA-'.substr($chars, 0, 4).'-'.substr($chars, 4, 4);
        } while (static::where('ticket_code', $code)->exists());

        return $code;
    }

    /**
     * Приводить введений вручну код до стандартного вигляду:
     * «hanb6sg85b», «HA NB6S G85B» → «HA-NB6S-G85B».
     */
    public static function normalizeTicketCode(string $input): string
    {
        $clean = Str::upper(preg_replace('/[^A-Za-z0-9]/', '', $input) ?? '');

        if (str_starts_with($clean, 'HA')) {
            $clean = substr($clean, 2);
        }

        if (strlen($clean) !== 8) {
            return Str::upper(trim($input));
        }

        return 'HA-'.substr($clean, 0, 4).'-'.substr($clean, 4, 4);
    }
}
