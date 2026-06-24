<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CalendarController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Calendar');
    }

    public function events(Request $request): JsonResponse
    {
        $reservations = Reservation::with('room')
            ->where('status', '!=', 'cancelled')
            ->when($request->start, fn($q) => $q->where('end_datetime', '>=', $request->start))
            ->when($request->end, fn($q) => $q->where('start_datetime', '<=', $request->end))
            ->get();

        $events = $reservations->map(fn($r) => [
            'id'    => $r->id,
            'title' => $r->room->name,
            'start' => $r->start_datetime->toIso8601String(),
            'end'   => $r->end_datetime->toIso8601String(),
            'color' => $r->status === 'confirmed' ? '#3b82f6' : '#f59e0b',
            'url'   => route('reservations.show', $r->id),
        ]);

        return response()->json($events);
    }
}
