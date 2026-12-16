<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $role = in_array($request->query('role'), [User::ROLE_USER, User::ROLE_ADMIN], true) ? $request->query('role') : null;

        $users = User::query()
            ->withCount([
                'applications as active_applications_count' => fn ($q) => $q->where('status', Application::STATUS_ACTIVE),
                'applications',
            ])
            ->when($search !== '', function (Builder $q) use ($search) {
                $like = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search).'%';
                $q->where(fn (Builder $w) => $w->whereRaw("name LIKE ? ESCAPE '!'", [$like])->orWhereRaw("email LIKE ? ESCAPE '!'", [$like]));
            })
            ->when($role, fn ($q) => $q->where('role', $role))
            ->orderByRaw('CASE WHEN role = ? THEN 0 ELSE 1 END', [User::ROLE_ADMIN])
            ->orderBy('name')
            ->paginate(config('hackarena.admin_per_page'))
            ->withQueryString();

        $counts = User::query()->selectRaw('role, COUNT(*) as total')->groupBy('role')->pluck('total', 'role');

        return view('admin.users.index', compact('users', 'search', 'role', 'counts'));
    }
}
