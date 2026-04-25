<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rooms extends Model
{
    protected $fillable = [
        'room_number',
        'room_type',
        'price_per_night',
        'capacity',
        'status',
        'description'
    ];
     public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
    

}
