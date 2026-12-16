<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogFilterRequest;
use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use App\Services\ApplicationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemController extends Controller
{
    /** Підзапит «кількість активних заявок події» для фільтра й сортування. */
    private const ACTIVE_COUNT_SQL = '(select count(*) from applications as a where a.item_id = items.id and a.status = ?)';

    /** Каталог: пошук, фільтри, сортування, пагінація по 9. */
    public function index(CatalogFilterRequest $request): View
    {
        $filters = $request->filters();

        $query = Item::actual()
            ->with('category')
            ->withActiveCount()
            ->search($filters['q'] ?? null)
            ->when($filters['category'] ?? null, fn (Builder $q, string $slug) => $q->whereRelation('category', 'slug', $slug))
            ->when($filters['type'] ?? null, fn (Builder $q, string $type) => $q->where('type', $type))
            ->when($filters['date_from'] ?? null, fn (Builder $q, string $date) => $q->where('starts_at', '>=', $date.' 00:00:00'))
            ->when($filters['date_to'] ?? null, fn (Builder $q, string $date) => $q->where('starts_at', '<=', $date.' 23:59:59'))
            ->when($filters['free'] ?? false, fn (Builder $q) => $q->whereRaw('items.capacity > '.self::ACTIVE_COUNT_SQL, [Application::STATUS_ACTIVE]));

        match ($filters['sort']) {
            'popular' => $query->orderByDesc('active_applications_count')->orderBy('starts_at'),
            'free' => $query->orderByRaw('items.capacity - '.self::ACTIVE_COUNT_SQL.' desc', [Application::STATUS_ACTIVE])->orderBy('starts_at'),
            default => $query->orderBy('starts_at'),
        };

        $perPage = config('hackarena.per_page');
        $items = (clone $query)->paginate($perPage)->withQueryString();

        // ?page=99 → показуємо останню наявну сторінку замість порожньої
        if ($items->isEmpty() && $items->currentPage() > 1 && $items->total() > 0) {
            $items = (clone $query)->paginate($perPage, ['*'], 'page', $items->lastPage())->withQueryString();
        }

        $categories = Category::query()
            ->withCount(['items as actual_items_count' => fn ($q) => $q->actual()])
            ->orderBy('name')
            ->get();

        return view('items.index', [
            'items' => $items,
            'categories' => $categories,
            'filters' => $filters,
            'filterErrors' => $request->filterErrors(),
            'activeFilters' => $this->activeFilterChips($filters, $categories),
        ]);
    }

    /** Детальна сторінка події. Чернетки й архів для відвідувачів — 404. */
    public function show(Request $request, Item $item, ApplicationService $service): View
    {
        $user = $request->user();

        if (! $item->isPublished()) {
            $allowed = $user && ($user->isAdmin()
                || ($item->isArchived() && $item->applications()->where('user_id', $user->id)->exists()));

            abort_unless($allowed, 404);
        }

        $item->load(['category', 'author'])
            ->loadCount(['applications as active_applications_count' => fn ($q) => $q->where('status', Application::STATUS_ACTIVE)]);

        $application = $user ? $item->applications()->where('user_id', $user->id)->first() : null;

        $related = Item::actual()
            ->with('category')
            ->withActiveCount()
            ->where('category_id', $item->category_id)
            ->whereKeyNot($item->id)
            ->orderBy('starts_at')
            ->limit(3)
            ->get();

        return view('items.show', [
            'item' => $item,
            'application' => $application,
            'state' => $service->stateFor($item, $user, $application),
            'related' => $related,
        ]);
    }

    /**
     * «Чипи» застосованих фільтрів: кожен з посиланням, що прибирає лише його.
     *
     * @return array<int, array{label: string, url: string}>
     */
    private function activeFilterChips(array $filters, $categories): array
    {
        $labels = [
            'q' => fn ($v) => '«'.$v.'»',
            'category' => fn ($v) => $categories->firstWhere('slug', $v)?->name ?? $v,
            'type' => fn ($v) => config('hackarena.types.'.$v, $v),
            'date_from' => fn ($v) => 'від '.date('d.m.Y', strtotime($v)),
            'date_to' => fn ($v) => 'до '.date('d.m.Y', strtotime($v)),
            'free' => fn () => 'Є вільні місця',
        ];

        $query = collect($filters)->except('sort')->when($filters['sort'] !== 'soon', fn ($c) => $c->put('sort', $filters['sort']));

        return collect($labels)
            ->filter(fn ($label, $key) => isset($filters[$key]))
            ->map(fn ($label, $key) => [
                'label' => $label($filters[$key]),
                'url' => route('items.index', $query->except($key)->map(fn ($v) => $v === true ? 1 : $v)->all()),
            ])
            ->values()
            ->all();
    }
}
