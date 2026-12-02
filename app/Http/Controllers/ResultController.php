<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\RaceEvent;
use App\Models\Result;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index(Request $request)
    {
        // Event yang sudah punya hasil lomba (riwayat), terbaru dulu
        $events = RaceEvent::whereHas('categories.registrations.result')
            ->orderByDesc('event_date')
            ->get();

        $event = $events->first(fn ($e) => $e->year() === (string) $request->query('tahun'))
            ?? $events->first()
            ?? RaceEvent::current();
        abort_if(! $event, 404);

        $categories = Category::where('event_id', $event->id)->orderBy('distance_km')->get();
        $active = $categories->firstWhere('id', (int) $request->query('kategori')) ?? $categories->first();
        $gender = in_array($request->query('gender'), ['L', 'P'], true) ? $request->query('gender') : null;

        $results = Result::with('registration')
            ->whereHas('registration', function ($q) use ($active, $gender) {
                $q->where('category_id', $active?->id)
                    ->when($gender, fn ($q) => $q->where('gender', $gender));
            })
            ->orderBy('finish_seconds')
            ->get();

        return view('public.results', compact('events', 'event', 'categories', 'active', 'results', 'gender'));
    }
}
