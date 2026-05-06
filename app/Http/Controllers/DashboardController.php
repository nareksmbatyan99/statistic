<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $visits = \App\Models\Visit::all();

        // Data for Visits per hour (unique visits by IP per hour)
        $visitsPerHour = \App\Models\Visit::selectRaw('strftime("%H:00", created_at) as hour, count(DISTINCT ip_address) as count')
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        $hours = $visitsPerHour->pluck('hour');
        $hourCounts = $visitsPerHour->pluck('count');

        // Data for Visits per city (unique visits by IP per city)
        $visitsPerCity = \App\Models\Visit::selectRaw('city, count(DISTINCT ip_address) as count')
            ->groupBy('city')
            ->get();

        $cities = $visitsPerCity->pluck('city');
        $cityCounts = $visitsPerCity->pluck('count');

        return view('dashboard', compact('hours', 'hourCounts', 'cities', 'cityCounts', 'visits'));
    }
}
