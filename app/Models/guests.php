<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class guests extends Model
{
    //fillable properties

    protected $fillable  =[
        'full_name',
        'email',
        'phone',
        'nationality',
        'id_number'
    ];
        public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    
}
