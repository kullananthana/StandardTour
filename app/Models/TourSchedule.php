<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourSchedule extends Model
{
    protected $fillable = [
        'tour_id', 'date_range', 'price_adult', 'price_child',
        'single_room', 'total_seats', 'remaining_seats', 'status'
    ];

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }
}