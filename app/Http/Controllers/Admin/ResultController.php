<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\RaceEvent;
use App\Models\Registration;
use App\Models\Result;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::whereIn('id', RaceEvent::current()?->categoryIds() ?? [])->orderBy('distance_km')->get();
        $active = $categories->firstWhere('id', (int) $request->query('kategori')) ?? $categories->first();

        $runners = Registration::with('result')
            ->where('category_id', $active?->id)
            ->where('status', 'paid')
            ->orderBy('bib_number')
            ->get();

        return view('admin.results', compact('categories', 'active', 'runners'));
    }

    /** Simpan banyak waktu finish sekaligus. Kosongkan kolom untuk menghapus hasil. */
    public function store(Request $request)
    {
        $times = (array) $request->input('times', []);
        $errors = [];
        $saved = 0;

        foreach ($times as $registrationId => $value) {
            $registration = Registration::where('status', 'paid')->find($registrationId);
            if (! $registration) {
                continue;
            }

            if (trim((string) $value) === '') {
                $registration->result()?->delete();
                continue;
            }

            $seconds = Result::parseTime($value);
            if ($seconds === null) {
                $errors[] = "BIB {$registration->bib_number}: format \"{$value}\" salah, gunakan JJ:MM:DD.";
                continue;
            }

            Result::updateOrCreate(['registration_id' => $registration->id], ['finish_seconds' => $seconds]);
            $saved++;
        }

        return back()
            ->with('success', "$saved waktu finish tersimpan.")
            ->withErrors($errors);
    }
}
