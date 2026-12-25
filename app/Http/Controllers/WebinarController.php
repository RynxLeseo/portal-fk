<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Webinar;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WebinarController extends Controller
{
    public function index(Request $request): View
    {
        $monthStart = $this->resolveMonthStart((string) $request->query('bulan', ''));
        $monthEnd = $monthStart->copy()->endOfMonth();

        $webinars = Webinar::query()
            ->where('is_published', true)
            ->whereBetween('starts_at', [$monthStart, $monthEnd])
            ->withCount([
                'registrations as registrations_count' => fn ($query) => $query
                    ->where('status', Registration::STATUS_TERDAFTAR),
            ])
            ->orderBy('starts_at')
            ->get();

        $webinarsByDate = $webinars->groupBy(
            fn (Webinar $webinar) => $webinar->starts_at?->format('Y-m-d')
        );

        return view('webinars.index', [
            'monthStart' => $monthStart,
            'previousMonth' => $monthStart->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $monthStart->copy()->addMonth()->format('Y-m'),
            'monthLabel' => $monthStart->copy()->locale('id')->translatedFormat('F Y'),
            'webinars' => $webinars,
            'webinarsByDate' => $webinarsByDate,
        ]);
    }

    public function show(string $slug): View
    {
        $webinar = Webinar::query()
            ->where('is_published', true)
            ->where('slug', Str::lower($slug))
            ->withCount([
                'registrations as registrations_count' => fn ($query) => $query
                    ->where('status', Registration::STATUS_TERDAFTAR),
            ])
            ->firstOrFail();

        return view('webinars.show', [
            'webinar' => $webinar,
            'statusKey' => $webinar->statusKey($webinar->registrations_count),
        ]);
    }

    private function resolveMonthStart(string $raw): Carbon
    {
        if (preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $raw) === 1) {
            $parsed = Carbon::createFromFormat('Y-m', $raw);

            if ($parsed !== false && $parsed->format('Y-m') === $raw) {
                return $parsed->startOfMonth();
            }
        }

        return now()->startOfMonth();
    }
}
