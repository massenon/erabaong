<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'user' => ['nullable', 'integer'],
            'event' => ['nullable', 'in:created,updated,deleted'],
            'log' => ['nullable', 'string', 'max:60'],
        ]);

        $activities = Activity::query()
            ->with(['causer', 'subject'])
            ->when($request->filled('user'), fn ($q) => $q->where('causer_type', User::class)->where('causer_id', $request->integer('user')))
            ->when($request->filled('event'), fn ($q) => $q->where('event', $request->query('event')))
            ->when($request->filled('log'), fn ($q) => $q->where('log_name', $request->query('log')))
            ->latest('id')
            ->paginate(30)
            ->withQueryString();

        return view('admin.pages.activity.index', [
            'activities' => $activities,
            'users' => User::orderBy('name')->get(['id', 'name']),
            'logNames' => Activity::query()->distinct()->orderBy('log_name')->pluck('log_name')->filter()->values(),
        ]);
    }
}
