<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Перевірка квитків на вході: за QR-кодом або ручним введенням коду. */
class TicketCheckController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->filled('code')) {
            return redirect()->route('admin.tickets.show', Application::normalizeTicketCode((string) $request->query('code')));
        }

        return view('admin.tickets.index', ['application' => null, 'code' => null, 'result' => null]);
    }

    public function show(string $code): View
    {
        $code = Application::normalizeTicketCode($code);

        $application = Application::query()
            ->with(['user', 'item.category'])
            ->where('ticket_code', $code)
            ->first();

        $result = match (true) {
            $application === null => 'not_found',
            $application->isActive() && ! $application->item->hasEnded() => 'valid',
            default => 'invalid',
        };

        return view('admin.tickets.index', compact('application', 'code', 'result'));
    }
}
