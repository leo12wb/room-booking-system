<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'capacity', 'location', 'description', 'status'];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}
