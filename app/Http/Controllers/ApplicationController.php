<?php

namespace App\Http\Controllers;

use App\Exceptions\ApplicationException;
use App\Models\Item;
use App\Services\ApplicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Подання і скасування заявки. Уся логіка (транзакція, блокування, ліміт місць)
 * — в ApplicationService, контролер лише показує результат.
 */
class ApplicationController extends Controller
{
    public function store(Request $request, Item $item, ApplicationService $service): RedirectResponse
    {
        $wasCancelled = $item->applications()->where('user_id', $request->user()->id)->exists();

        try {
            $application = $service->apply($request->user(), $item);
        } catch (ApplicationException $e) {
            return $this->back($item)->with('error', $e->getMessage());
        }

        $free = $item->freeSeats();
        $message = $wasCancelled
            ? "Заявку відновлено. Ваш квиток: {$application->ticket_code}."
            : "Ви зареєстровані на «{$item->title}». Код квитка: {$application->ticket_code}.";

        return $this->back($item)->with('success', $message.' Вільних місць залишилося: '.$free.'.');
    }

    public function destroy(Request $request, Item $item, ApplicationService $service): RedirectResponse
    {
        try {
            $service->cancel($request->user(), $item);
        } catch (ApplicationException $e) {
            return $this->back($item)->with('error', $e->getMessage());
        }

        return $this->back($item)->with('success', "Заявку на «{$item->title}» скасовано. Місце звільнено.");
    }

    /** Повертаємо туди, звідки прийшли (сторінка події або кабінет). */
    private function back(Item $item): RedirectResponse
    {
        return redirect()->to(url()->previous(route('items.show', $item)));
    }
}
