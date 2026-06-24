<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Models\Room;
use Inertia\Inertia;
use Inertia\Response;

class RoomController extends Controller
{
    public function index(): Response
    {
        $rooms = Room::withCount('reservations')->latest()->paginate(10);

        return Inertia::render('Rooms/Index', compact('rooms'));
    }

    public function create(): Response
    {
        return Inertia::render('Rooms/Create');
    }

    public function store(StoreRoomRequest $request)
    {
        Room::create($request->validated());

        return redirect()->route('rooms.index')->with('success', 'Sala criada com sucesso.');
    }

    public function show(Room $room): Response
    {
        $room->load(['reservations.user']);

        return Inertia::render('Rooms/Show', compact('room'));
    }

    public function edit(Room $room): Response
    {
        return Inertia::render('Rooms/Edit', compact('room'));
    }

    public function update(UpdateRoomRequest $request, Room $room)
    {
        $room->update($request->validated());

        return redirect()->route('rooms.index')->with('success', 'Sala atualizada com sucesso.');
    }

    public function destroy(Room $room)
    {
        $room->delete();

        return redirect()->route('rooms.index')->with('success', 'Sala removida com sucesso.');
    }
}
