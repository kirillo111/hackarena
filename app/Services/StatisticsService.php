<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Усі показники для адмін-панелі рахуються тут, прямо з бази даних,
 * тому статистика завжди збігається з таблицями.
 */
class StatisticsService
{
    /**
     * Картки-показники.
     *
     * @return array<string, int>
     */
    public function totals(): array
    {
        return [
            'items' => Item::count(),
            'published' => Item::where('status', Item::STATUS_PUBLISHED)->count(),
            'actual' => Item::actual()->count(),
            'users' => User::count(),
            'participants' => User::where('role', User::ROLE_USER)->count(),
            'active' => Application::where('status', Application::STATUS_ACTIVE)->count(),
            'cancelled' => Application::where('status', Application::STATUS_CANCELLED)->count(),
            'applications' => Application::count(),
        ];
    }

    /** Топ подій за кількістю активних заявок. */
    public function topItems(int $limit = 5): Collection
    {
        return Item::query()
            ->with('category')
            ->withActiveCount()
            ->orderByDesc('active_applications_count')
            ->orderBy('starts_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Активні заявки за напрямами (для стовпчикової діаграми).
     *
     * @return Collection<int, array{category: Category, total: int}>
     */
    public function byCategory(): Collection
    {
        $totals = Application::query()
            ->join('items', 'items.id', '=', 'applications.item_id')
            ->where('applications.status', Application::STATUS_ACTIVE)
            ->selectRaw('items.category_id, COUNT(*) as total')
            ->groupBy('items.category_id')
            ->pluck('total', 'category_id');

        return Category::query()
            ->orderBy('name')
            ->get()
            ->map(fn (Category $category) => [
                'category' => $category,
                'total' => (int) ($totals[$category->id] ?? 0),
            ])
            ->sortByDesc('total')
            ->values();
    }

    /**
     * Скільки заявок подано щотижня (усі статуси), від першого тижня з заявками
     * до поточного, але не більше $maxWeeks останніх тижнів.
     * Групування — у PHP, тому однаково працює в MySQL і SQLite.
     *
     * @return Collection<int, array{start: CarbonImmutable, end: CarbonImmutable, total: int}>
     */
    public function weekly(int $maxWeeks = 12): Collection
    {
        $currentWeek = CarbonImmutable::now()->startOfWeek();
        $from = $currentWeek->subWeeks($maxWeeks - 1);

        $counts = Application::query()
            ->where('created_at', '>=', $from)
            ->pluck('created_at')
            ->countBy(fn ($date) => CarbonImmutable::parse($date)->startOfWeek()->toDateString());

        $firstWithData = $counts->keys()->sort()->first();
        $start = $firstWithData ? CarbonImmutable::parse($firstWithData) : $currentWeek;

        $weeks = collect();
        for ($week = $start; $week->lte($currentWeek); $week = $week->addWeek()) {
            $weeks->push([
                'start' => $week,
                'end' => $week->endOfWeek(),
                'total' => (int) ($counts[$week->toDateString()] ?? 0),
            ]);
        }

        return $weeks;
    }

    /** Найближчі опубліковані події зі шкалою заповнення (для «Огляду»). */
    public function upcoming(int $limit = 5): Collection
    {
        return Item::actual()
            ->with('category')
            ->withActiveCount()
            ->orderBy('starts_at')
            ->limit($limit)
            ->get();
    }

    /** Останні заявки (стрічка активності). */
    public function latestApplications(int $limit = 8): Collection
    {
        return Application::query()
            ->with(['user', 'item.category'])
            ->latest('updated_at')
            ->latest('id')
            ->limit($limit)
            ->get();
    }
}
