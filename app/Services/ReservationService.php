<?php

namespace App\Services;

use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    public function checkConflict(int $roomId, Carbon $start, Carbon $end, ?int $excludeId = null): void
    {
        $query = Reservation::where('room_id', $roomId)
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($start, $end) {
                $query->whereBetween('start_datetime', [$start, $end])
                    ->orWhereBetween('end_datetime', [$start, $end])
                    ->orWhere(function ($q) use ($start, $end) {
                        $q->where('start_datetime', '<=', $start)
                          ->where('end_datetime', '>=', $end);
                    });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'room_id' => 'Sala já reservada neste horário.',
            ]);
        }
    }

    public function create(array $data): Reservation
    {
        $start = Carbon::parse($data['start_datetime']);
        $end = Carbon::parse($data['end_datetime']);

        if ($end->lte($start)) {
            throw ValidationException::withMessages([
                'end_datetime' => 'O horário final deve ser após o horário inicial.',
            ]);
        }

        $this->checkConflict($data['room_id'], $start, $end);

        return Reservation::create($data);
    }

    public function update(Reservation $reservation, array $data): Reservation
    {
        $start = Carbon::parse($data['start_datetime']);
        $end = Carbon::parse($data['end_datetime']);

        if ($end->lte($start)) {
            throw ValidationException::withMessages([
                'end_datetime' => 'O horário final deve ser após o horário inicial.',
            ]);
        }

        if ($data['status'] !== 'cancelled') {
            $this->checkConflict($data['room_id'], $start, $end, $reservation->id);
        }

        $reservation->update($data);

        return $reservation;
    }
}
