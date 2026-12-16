<?php

namespace App\Services;

use App\Exceptions\ApplicationException;
use App\Models\Application;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

/**
 * Бізнес-логіка заявок.
 *
 * Перевірка вільних місць і запис заявки виконуються в ОДНІЙ транзакції
 * з блокуванням рядка події (SELECT … FOR UPDATE). Поки транзакція триває,
 * інший запит на ту саму подію чекає, тому два учасники не можуть
 * одночасно зайняти останнє місце. Додатковий захист від дубліката —
 * UNIQUE(user_id, item_id) у таблиці applications.
 */
class ApplicationService
{
    /** Стан кнопки реєстрації на сторінці події. */
    public function stateFor(Item $item, ?User $user, ?Application $application): string
    {
        return match (true) {
            (bool) $application?->isActive() => 'registered',
            ! $item->isPublished() || $item->hasStarted() => 'closed',
            $item->isFull() => 'full',
            $user === null => 'guest',
            (bool) $application?->isCancelled() => 'reapply',
            default => 'open',
        };
    }

    /**
     * Подати заявку. Якщо раніше заявку було скасовано — відновлюємо її
     * (той самий запис і той самий код квитка), нову не створюємо.
     *
     * @throws ApplicationException
     */
    public function apply(User $user, Item $item): Application
    {
        try {
            return DB::transaction(function () use ($user, $item) {
                // Блокуємо рядок події до кінця транзакції
                $locked = Item::query()->whereKey($item->getKey())->lockForUpdate()->first();

                if (! $locked || ! $locked->isPublished()) {
                    throw new ApplicationException('Реєстрація на цю подію недоступна.');
                }

                if ($locked->hasStarted()) {
                    throw new ApplicationException('Подія вже розпочалася — реєстрацію завершено.');
                }

                $existing = Application::query()
                    ->where('user_id', $user->id)
                    ->where('item_id', $locked->id)
                    ->lockForUpdate()
                    ->first();

                if ($existing?->isActive()) {
                    throw new ApplicationException('Ви вже зареєстровані на цю подію.');
                }

                $taken = Application::query()
                    ->where('item_id', $locked->id)
                    ->where('status', Application::STATUS_ACTIVE)
                    ->count();

                if ($taken >= $locked->capacity) {
                    throw new ApplicationException('На жаль, вільних місць не залишилося.');
                }

                if ($existing) {
                    $existing->update(['status' => Application::STATUS_ACTIVE, 'cancelled_at' => null]);

                    return $existing;
                }

                $application = new Application;
                $application->user_id = $user->id;
                $application->item_id = $locked->id;
                $application->status = Application::STATUS_ACTIVE;
                $application->save();

                return $application;
            });
        } catch (UniqueConstraintViolationException) {
            // Два одночасні запити одного користувача: другий упреться в UNIQUE
            throw new ApplicationException('Ви вже зареєстровані на цю подію.');
        }
    }

    /**
     * Скасувати власну активну заявку. Місце одразу звільняється.
     *
     * @throws ApplicationException
     */
    public function cancel(User $user, Item $item): Application
    {
        return DB::transaction(function () use ($user, $item) {
            $application = Application::query()
                ->where('user_id', $user->id)
                ->where('item_id', $item->id)
                ->lockForUpdate()
                ->first();

            if (! $application?->isActive()) {
                throw new ApplicationException('Активної заявки на цю подію не знайдено.');
            }

            if ($item->hasStarted()) {
                throw new ApplicationException('Подія вже розпочалася — скасувати заявку неможливо.');
            }

            $application->update(['status' => Application::STATUS_CANCELLED, 'cancelled_at' => now()]);

            return $application;
        });
    }
}
