<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Flight;
use App\Models\Tour;

class FlightController extends Controller
{
    public function index()
    {
        $flights = Flight::with('tour')->paginate(10);

        return view('flights.index', compact('flights'));
    }

    public function create()
    {
        $tours = Tour::all();
        return view('flights.create', compact('tours'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tour_id' => 'required|exists:tours,id',
            'flight_code' => 'required|string|max:50',
            'depart_from' => 'required|string|max:50',
            'depart_time' => 'required',
            'arrive_to' => 'required|string|max:50',
            'arrive_time' => 'required',
        ]);

        Flight::create($request->all());

        return redirect()->route('flights.index')->with('success', 'เพิ่มไฟลท์ใหม่สำเร็จ');
    }

    public function show($id)
    {
        $flight = Flight::with('tour')->findOrFail($id);
        return view('flights.show', compact('flight'));
    }

    public function edit($id)
    {
        $flight = Flight::findOrFail($id);
        $tours = Tour::all();
        return view('flights.edit', compact('flight', 'tours'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tour_id' => 'required|exists:tours,id',
            'flight_code' => 'required|string|max:50',
            'depart_from' => 'required|string|max:50',
            'depart_time' => 'required',
            'arrive_to' => 'required|string|max:50',
            'arrive_time' => 'required',
        ]);

        $flight = Flight::findOrFail($id);
        $flight->update($request->all());

        return redirect()->route('flights.index')->with('success', 'อัพเดทไฟลท์สำเร็จ');
    }

    public function destroy($id)
    {
        $flight = Flight::findOrFail($id);
        $flight->delete();

        return redirect()->route('flights.index')->with('success', 'ลบไฟลท์สำเร็จ');
    }
}
