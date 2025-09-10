<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourService extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_id',
        'type',
        'description',
    ];

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }
}