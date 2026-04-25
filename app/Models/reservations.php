<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class reservations extends Model
{
    //fillable properties
    protected $fillable=[
        'guest_id',
        'room_id',
        'check_in_date',
        'check_out_date',
        'num_nights',
        'total_amount',
        'status',
        'special_requests'

    ];
    protected $casts =[
        'check_in_date',
        'check_out_date',
    ];

    public function rooms()
    {
        return $this->belongsTo(rooms::class);
    }
    public function guests()
    {
        return $this->belongsTo(guests::class);
    }
    public function payments()
    {
        return $this->hasOne(payments::class);
    }



    


}
