<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Tour;

class TourList extends Component
{
    public $perPage = 9;

    protected $listeners = ['loadMore'];

    public function loadMore()
    {
        $this->perPage += 9;
    }

    public function render()
    {
        return view('livewire.tour-list', [
            'tours' => Tour::orderBy('created_at', 'desc')->paginate($this->perPage),
        ]);
    }
}
