<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create()
    {
        return view('booking-form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'passengers.*.name' => 'required|string|max:255',
            'passengers.*.phone' => 'required|string|max:20',
            'passengers.*.email' => 'required|email|max:255',
            'origin_airport' => 'required|string|max:10',
            'destination_airport' => 'required|string|max:10',
            'flight_date' => 'required|date',
            'flight_time' => 'required',
            'flight_no' => 'nullable|string|max:20',
        ]);

        // Process booking data here
        // For now, just redirect with success message
        
        return redirect()->back()->with('success', 'Booking submitted successfully!');
    }
}