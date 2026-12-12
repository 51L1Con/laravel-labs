<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use Illuminate\Support\Facades\DB;

class TrackerController extends Controller
{
    public function index()
    {
        if (!auth()->user()?->can('tracker.view')) {
            abort(403, 'Доступ до аналітики дозволено лише адміністратору.');
        }

        $visits = Visit::with('part')->latest()->paginate(15);

        $popularParts = Visit::select('part_id', DB::raw('COUNT(*) as views_count'))
            ->whereNotNull('part_id')
            ->groupBy('part_id')
            ->orderByDesc('views_count')
            ->with('part')
            ->get();

        $routeStats = Visit::select('route_name', 'method', DB::raw('COUNT(*) as hits_count'))
            ->groupBy('route_name', 'method')
            ->orderByDesc('hits_count')
            ->get();

        return view('tracker.index', compact('visits', 'popularParts', 'routeStats'));
    }
}
