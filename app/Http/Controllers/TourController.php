<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tour;
use Illuminate\Support\Facades\DB;

class TourController extends Controller
{
    /**
     * แสดงรายการทัวร์
     */
    public function index(Request $request)
    {
        $query = Tour::query();

        if ($request->filled('country')) {
            $query->whereHas('country', function ($q) use ($request) {
                $q->where('name', $request->country);
            });
        }

        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->filled('airline')) {
            $query->where('airline', $request->airline);
        }

        if ($request->filled('hotel_level')) {
            $query->where('hotel_level', $request->hotel_level);
        }

        if ($request->filled('meals')) {
            $query->where('meals', '>=', (int) $request->meals);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', (int) $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', (int) $request->max_price);
        }

        if ($request->filled('start_date')) {
            $query->whereHas('schedules', function($q) use ($request) {
                $q->whereDate('date_range', '>=', $request->start_date);
            });
        }

        if ($request->filled('end_date')) {
            $query->whereHas('schedules', function($q) use ($request) {
                $q->whereDate('date_range', '<=', $request->end_date);
            });
        }


        switch ($request->get('sort')) {
            case 'hot':
                $query->where('is_hot', true);
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'date':
                $query->orderBy('start_date', 'asc');
                break;
            case 'popular':
                $query->orderBy('popularity', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $tours = $query->paginate(9);

        $countriesWithCount = DB::table('tours')
            ->join('countries', 'tours.country_id', '=', 'countries.id')
            ->select('countries.name as country', DB::raw('COUNT(*) as total'))
            ->groupBy('countries.name')
            ->pluck('total', 'country')
            ->toArray();

        $countries = DB::table('countries')->pluck('name')->toArray();
        $airlines = Tour::distinct()->pluck('airline')->toArray();
        $hotelLevels = Tour::distinct()->pluck('hotel_level')->toArray();

        return view('tours.index', compact(
            'tours',
            'countriesWithCount',
            'countries',
            'airlines',
            'hotelLevels'
        ));
    }

    public function show($id)
{
    $tour = Tour::with(['country', 'images', 'schedules', 'services'])->findOrFail($id);

    $relatedTours = Tour::where('country_id', $tour->country_id)
                        ->where('id', '!=', $tour->id)
                        ->inRandomOrder()
                        ->take(4)
                        ->get();

    return view('tours.show', compact('tour', 'relatedTours'));
}
}