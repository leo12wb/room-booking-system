<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; background: #f3f4f6; padding: 24px; }
        .card { background: #fff; border-radius: 8px; padding: 32px; max-width: 520px; margin: auto; }
        h1 { color: #1d4ed8; margin-top: 0; }
        .row { margin-bottom: 12px; }
        .label { font-weight: bold; color: #6b7280; }
        .value { color: #111827; }
    </style>
</head>
<body>
<div class="card">
    <h1>Reserva Confirmada</h1>
    <div class="row">
        <div class="label">Sala:</div>
        <div class="value">{{ $reservation->room->name }}</div>
    </div>
    <div class="row">
        <div class="label">Data:</div>
        <div class="value">{{ $reservation->start_datetime->format('d/m/Y') }}</div>
    </div>
    <div class="row">
        <div class="label">Horário:</div>
        <div class="value">{{ $reservation->start_datetime->format('H:i') }} às {{ $reservation->end_datetime->format('H:i') }}</div>
    </div>
    @if($reservation->notes)
    <div class="row">
        <div class="label">Observações:</div>
        <div class="value">{{ $reservation->notes }}</div>
    </div>
    @endif
</div>
</body>
</html>
