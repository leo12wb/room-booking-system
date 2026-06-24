<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $today = now()->toDateString();

        $reservationsToday = Reservation::whereDate('start_datetime', $today)
            ->where('status', '!=', 'cancelled')
            ->count();

        $availableRooms = Room::where('status', 'active')
            ->whereDoesntHave('reservations', function ($q) use ($today) {
                $q->whereDate('start_datetime', $today)
                  ->where('status', '!=', 'cancelled');
            })
            ->count();

        $reservationsMonth = Reservation::whereMonth('start_datetime', now()->month)
            ->whereYear('start_datetime', now()->year)
            ->where('status', '!=', 'cancelled')
            ->count();

        $upcoming = Reservation::with(['room', 'user'])
            ->where('start_datetime', '>=', now())
            ->where('status', '!=', 'cancelled')
            ->orderBy('start_datetime')
            ->take(5)
            ->get();

        return Inertia::render('Dashboard', compact(
            'reservationsToday',
            'availableRooms',
            'reservationsMonth',
            'upcoming'
        ));
    }
}
