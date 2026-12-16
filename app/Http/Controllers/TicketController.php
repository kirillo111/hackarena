<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Support\QrCode;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TicketController extends Controller
{
    /** Електронний квиток з QR-кодом. Чужий квиток — 403 (ApplicationPolicy). */
    public function show(Application $application): View
    {
        Gate::authorize('view', $application);

        $application->load(['user', 'item.category']);

        return view('tickets.show', [
            'application' => $application,
            'qr' => $application->isActive()
                ? QrCode::svg(route('admin.tickets.show', $application->ticket_code))
                : null,
        ]);
    }
}
