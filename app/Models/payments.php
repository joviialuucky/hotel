<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class payments extends Model
{
    //fillable properties
    protected $fillable =[
        'reservation_id',
        'amount_paid',
        'payment_method',
        'payment_date',
        'reference_number',
        'notes'

    ];
    protected $casts =[
        'payment_date'=>'datetime',
    ];

    public function reservation()
    {
        return $this->belongsTo(reservations::class);
    }
}
