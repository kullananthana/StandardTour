<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'country_id',
        'cover_image',
        'banner_image',
        'airline',
        'duration',
        'price',
        'program_pdf',
        'description',
    ];

    public function images()
    {
        return $this->hasMany(TourImage::class);
    }

    public function country() { return $this->belongsTo(Country::class); }
    public function schedules()
    {
        return $this->hasMany(TourSchedule::class, 'tour_id');
    }
    public function services() { return $this->hasMany(TourService::class); }
    public function includeServices()
    {
        return $this->services()->where('type', 'include');
    }

    public function excludeServices()
    {
        return $this->services()->where('type', 'exclude');
    }
    public function flights()
    {
        return $this->hasMany(Flight::class, 'tour_id');
    }
}