<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'customer_id',
        'reservation_number',
        'reservation_date',
        'number_of_guests',
        'status',
        'special_requests',
        'subtotal',
        'service_charge',
        'discount',
        'total',
        'payment_status'
    ];

    public function items() {
        return $this->hasMany(ReservationItem::class);
    }

    public function customer() {
        return $this->belongsTo(Customer::class);
    }
}

