<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'film_id',
        'schedule_id',
        'seat_number',
        'status'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
    public function isPaid(): bool
    {
        return $this->payment && $this->payment->status === 'paid';
    }
    public function seat()
    {
        return $this->belongsTo(Seat::class);
    }

}
