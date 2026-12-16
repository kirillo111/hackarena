<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

/** CRUD подій в адмін-панелі. */
class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $status = in_array($request->query('status'), array_keys(config('hackarena.statuses')), true)
            ? $request->query('status')
            : null;
        $search = trim((string) $request->query('q'));

        $items = Item::query()
            ->with('category')
            ->withActiveCount()
            ->withCount('applications')
            ->search($search)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('starts_at')
            ->paginate(config('hackarena.admin_per_page'))
            ->withQueryString();

        $counts = Item::query()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.items.index', [
            'items' => $items,
            'status' => $status,
            'search' => $search,
            'counts' => $counts,
            'total' => $counts->sum(),
        ]);
    }

    public function create(): View
    {
        $item = new Item([
            'format' => 'online',
            'capacity' => 20,
            'status' => Item::STATUS_DRAFT,
            'type' => 'workshop',
            'level' => 'beginner',
        ]);

        return view('admin.items.create', [
            'item' => $item,
            'categories' => Category::orderBy('name')->get(),
            'activeCount' => 0,
        ]);
    }

    public function store(StoreItemRequest $request): RedirectResponse
    {
        $item = new Item($request->safe()->except('image'));
        $item->user_id = $request->user()->id; // автора визначає сервер

        $this->saveWithImage($item, $request->file('image'));

        return redirect()->route('admin.items.show', $item)
            ->with('success', "Подію «{$item->title}» створено.");
    }

    public function show(Item $item): View
    {
        $item->load(['category', 'author'])
            ->loadCount([
                'applications as active_applications_count' => fn ($q) => $q->where('status', Application::STATUS_ACTIVE),
                'applications as cancelled_applications_count' => fn ($q) => $q->where('status', Application::STATUS_CANCELLED),
            ]);

        $applications = $item->applications()
            ->with('user')
            ->orderByRaw('CASE WHEN status = ? THEN 0 ELSE 1 END', [Application::STATUS_ACTIVE])
            ->latest()
            ->get();

        return view('admin.items.show', compact('item', 'applications'));
    }

    public function edit(Item $item): View
    {
        $item->load('category');

        return view('admin.items.edit', [
            'item' => $item,
            'categories' => Category::orderBy('name')->get(),
            'activeCount' => $item->activeApplications()->count(),
        ]);
    }

    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $item->fill($request->safe()->except(['image', 'remove_image']));

        $oldImage = $item->image_path;

        if ($request->boolean('remove_image') && ! $request->hasFile('image')) {
            $item->image_path = null;
        }

        $this->saveWithImage($item, $request->file('image'));

        // Старий файл прибираємо лише після успішного збереження
        if ($oldImage && $oldImage !== $item->image_path) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.items.show', $item)
            ->with('success', "Зміни в події «{$item->title}» збережено.");
    }

    /**
     * Видалення. Якщо на подію вже є заявки — не видаляємо, а архівуємо
     * (історія заявок і квитків учасників зберігається).
     */
    public function destroy(Item $item): RedirectResponse
    {
        $applications = $item->applications()->count();

        if ($applications > 0) {
            if ($item->isArchived()) {
                return redirect()->route('admin.items.index')
                    ->with('warning', "Подія «{$item->title}» вже в архіві. Її не можна видалити, бо є заявки ({$applications}).");
            }

            $item->update(['status' => Item::STATUS_ARCHIVED]);

            return redirect()->route('admin.items.index')
                ->with('warning', "Подія «{$item->title}» має заявки ({$applications}), тому її перенесено в архів, а не видалено.");
        }

        $item->delete();

        if ($item->image_path) {
            Storage::disk('public')->delete($item->image_path);
        }

        return redirect()->route('admin.items.index')
            ->with('success', "Подію «{$item->title}» видалено.");
    }

    /**
     * Зберігає подію разом з новим зображенням. Файл отримує випадкову назву.
     * Якщо запис у базу не вдався — щойно завантажений файл видаляється,
     * щоб на диску не залишалося «сиріт».
     */
    private function saveWithImage(Item $item, ?UploadedFile $image): void
    {
        $newPath = $image?->store('items', 'public');

        if ($newPath) {
            $item->image_path = $newPath;
        }

        try {
            $item->save();
        } catch (Throwable $e) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }

            throw $e;
        }
    }
}
