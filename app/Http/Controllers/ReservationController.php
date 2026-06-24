<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Http\Requests\UpdateReservationRequest;
use App\Mail\ReservationCreatedMail;
use App\Models\Reservation;
use App\Models\Room;
use App\Services\ReservationService;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use Inertia\Response;

class ReservationController extends Controller
{
    public function __construct(private ReservationService $service) {}

    public function index(): Response
    {
        $reservations = Reservation::with(['room', 'user'])
            ->latest()
            ->paginate(10);

        return Inertia::render('Reservations/Index', compact('reservations'));
    }

    public function create(): Response
    {
        $rooms = Room::where('status', 'active')->orderBy('name')->get();

        return Inertia::render('Reservations/Create', compact('rooms'));
    }

    public function store(StoreReservationRequest $request)
    {
        $data = array_merge($request->validated(), ['user_id' => auth()->id(), 'status' => 'confirmed']);

        $reservation = $this->service->create($data);
        $reservation->load('room');

        Mail::to(auth()->user()->email)->send(new ReservationCreatedMail($reservation));

        return redirect()->route('reservations.index')->with('success', 'Reserva criada com sucesso.');
    }

    public function show(Reservation $reservation): Response
    {
        $reservation->load(['room', 'user']);

        return Inertia::render('Reservations/Show', compact('reservation'));
    }

    public function edit(Reservation $reservation): Response
    {
        $rooms = Room::where('status', 'active')->orderBy('name')->get();
        $reservation->load('room');

        return Inertia::render('Reservations/Edit', compact('reservation', 'rooms'));
    }

    public function update(UpdateReservationRequest $request, Reservation $reservation)
    {
        $this->service->update($reservation, $request->validated());

        return redirect()->route('reservations.index')->with('success', 'Reserva atualizada com sucesso.');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return redirect()->route('reservations.index')->with('success', 'Reserva removida com sucesso.');
    }
}
