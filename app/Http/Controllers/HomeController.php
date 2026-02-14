<?php

namespace App\Http\Controllers;

use App\Models\Court;
use App\Models\Booking;
use App\Helpers\ImageHelper;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $courts = Court::all();
        $totalBookings = Booking::count();
        
        // Pass image helper to view
        return view('home', compact('courts', 'totalBookings'));
    }
}