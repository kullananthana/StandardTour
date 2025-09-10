<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Tour;

class TourFilter extends Component
{
    use WithPagination;

    public $destination;
    public $start_date;
    public $end_date;
    public $interest;
    public $country;
    public $city;
    public $airport_from;
    public $airport_to;
    public $min_price = 2000;
    public $max_price = 1000000;
    public $hotel_level;
    public $meals = 2;

    protected $queryString = [
        'destination' => ['except' => ''],
        'start_date'  => ['except' => ''],
        'end_date'    => ['except' => ''],
        'interest'    => ['except' => ''],
        'country'     => ['except' => ''],
        'city'        => ['except' => ''],
        'airport_from'=> ['except' => ''],
        'airport_to'  => ['except' => ''],
        'min_price'   => ['except' => 2000],
        'max_price'   => ['except' => 1000000],
        'hotel_level' => ['except' => ''],
        'meals'       => ['except' => 2],
        'page'        => ['except' => 1],
    ];

    public function updating($name, $value)
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Tour::query();

        if ($this->destination) {
            $query->where('destination', 'like', "%{$this->destination}%");
        }
        if ($this->country) {
            $query->where('country', $this->country);
        }
        if ($this->city) {
            $query->where('city', 'like', "%{$this->city}%");
        }
        if ($this->airport_from) {
            $query->where('airport_from', 'like', "%{$this->airport_from}%");
        }
        if ($this->airport_to) {
            $query->where('airport_to', 'like', "%{$this->airport_to}%");
        }
        if ($this->hotel_level) {
            $query->where('hotel_level', $this->hotel_level);
        }
        if ($this->meals !== null && $this->meals !== '') {
            $query->where('meals', '>=', (int) $this->meals);
        }
        if ($this->start_date && $this->end_date) {
            $query->whereBetween('travel_date', [$this->start_date, $this->end_date]);
        }
        $query->whereBetween('price', [(int) $this->min_price, (int) $this->max_price]);

        $tours = $query->latest()->paginate(9);

        $countriesWithCount = Tour::selectRaw('country, COUNT(*) as count')
            ->groupBy('country')
            ->pluck('count', 'country');

        return view('livewire.tour-filter', [
            'tours' => $tours,
            'countriesWithCount' => $countriesWithCount,
        ]);
    }
}
