<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Payment;
use App\Models\RaceEvent;
use App\Models\Registration;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Semua angka di dashboard hanya untuk event yang sedang berjalan
        $event = RaceEvent::current();
        $ids = $event?->categoryIds() ?? [];

        $categories = Category::whereIn('id', $ids)
            ->withTaken()
            ->withCount(['registrations as paid_count' => fn ($q) => $q->where('status', 'paid')])
            ->orderBy('distance_km')
            ->get();

        $regs = fn () => Registration::whereIn('category_id', $ids);

        $stats = [
            'total' => $regs()->where('status', '!=', 'cancelled')->count(),
            'paid' => $regs()->where('status', 'paid')->count(),
            'waiting' => $regs()->where('status', 'waiting')->count(),
            'revenue' => (int) Payment::where('status', 'approved')
                ->whereHas('registration', fn ($q) => $q->whereIn('category_id', $ids))
                ->sum('amount'),
            'overdue' => Registration::overdue()->count(),
        ];

        // Pendaftar per hari (14 hari terakhir) untuk grafik batang
        $daily = $regs()->select(DB::raw('DATE(created_at) as day'), DB::raw('COUNT(*) as total'))
            ->where('created_at', '>=', now()->subDays(13)->startOfDay())
            ->groupBy('day')
            ->pluck('total', 'day');

        $chart = collect(range(13, 0))->map(function ($ago) use ($daily) {
            $date = now()->subDays($ago);

            return [
                'label' => $date->format('d/m'),
                'total' => (int) ($daily[$date->toDateString()] ?? 0),
            ];
        });

        // Rekap ukuran jersey peserta lunas (untuk produksi kaos)
        $jerseys = $regs()->where('status', 'paid')
            ->select('jersey_size', DB::raw('COUNT(*) as total'))
            ->groupBy('jersey_size')
            ->pluck('total', 'jersey_size');
        $jerseyRecap = collect(Registration::JERSEY_SIZES)->mapWithKeys(fn ($s) => [$s => (int) ($jerseys[$s] ?? 0)]);

        $gender = $regs()->where('status', '!=', 'cancelled')
            ->select('gender', DB::raw('COUNT(*) as total'))
            ->groupBy('gender')->pluck('total', 'gender');

        $latest = $regs()->with('category')->latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'event', 'categories', 'stats', 'chart', 'jerseyRecap', 'gender', 'latest'
        ));
    }
}
