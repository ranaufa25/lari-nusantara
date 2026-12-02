<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\RaceEvent;
use App\Models\Registration;

class HomeController extends Controller
{
    public function index()
    {
        $event = RaceEvent::current();
        abort_if(! $event, 404, 'Belum ada event. Jalankan: php artisan db:seed');

        $categories = Category::where('event_id', $event->id)
            ->withTaken()
            ->orderBy('distance_km')
            ->get();

        $totalRunners = Registration::whereIn('category_id', $categories->pluck('id'))
            ->where('status', '!=', 'cancelled')
            ->count();

        // Data rute untuk peta (dibaca JavaScript)
        $mapData = $categories->map(fn ($c) => [
            'id' => $c->id,
            'name' => $c->name,
            'title' => $c->title,
            'flagoff' => $c->startTimeLabel(),
            'distance' => $c->distance_km,
            'color' => $c->hexColor(),
            'points' => $c->route ?? [],
            'path' => $c->route_path ?? [],
        ])->values();

        return view('public.home', compact('event', 'categories', 'totalRunners', 'mapData'));
    }
}
