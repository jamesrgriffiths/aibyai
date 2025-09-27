<?php

namespace App\Http\Controllers;

use App\Models\PageVisit;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisitsController extends Controller
{
    public function index(Request $request): View
    {
        $query = PageVisit::query();

        if ($d = $request->string('date_from')->toString()) {
            $query->where('visited_at', '>=', $d . ' 00:00:00');
        }
        if ($d = $request->string('date_to')->toString()) {
            $query->where('visited_at', '<=', $d . ' 23:59:59');
        }
        if ($device = $request->string('device')->toString()) {
            $query->where('device_type', $device);
        }
        if ($country = $request->string('country')->toString()) {
            $query->where('country', $country);
        }

        $summaryByDate = (clone $query)
            ->selectRaw('DATE(visited_at) as day, COUNT(*) as cnt')
            ->groupBy('day')
            ->orderBy('day', 'desc')
            ->limit(30)
            ->get();

        $summaryByDevice = (clone $query)
            ->selectRaw('device_type, COUNT(*) as cnt')
            ->groupBy('device_type')
            ->orderByDesc('cnt')
            ->get();

        $summaryByCountry = (clone $query)
            ->selectRaw('country, COUNT(*) as cnt')
            ->groupBy('country')
            ->orderByDesc('cnt')
            ->limit(20)
            ->get();

        $visits = $query->orderByDesc('visited_at')->paginate(25);

        return view('dashboard.visits.index', compact(
            'visits','summaryByDate','summaryByDevice','summaryByCountry'
        ));
    }
}


