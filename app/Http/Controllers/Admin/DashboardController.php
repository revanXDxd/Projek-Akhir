<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Court;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $courts = Court::withCount('bookings')->latest()->get();
        $totalCourts = Court::count();
        $totalBookings = Booking::count();
        $todayBookings = Booking::whereDate('created_at', today())->count();
        $totalRevenue = Court::sum(DB::raw('(SELECT COUNT(*) FROM bookings WHERE bookings.court_id = courts.id) * price'));
        
        $recentBookings = Booking::with('court')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'courts', 
            'totalCourts', 
            'totalBookings', 
            'todayBookings', 
            'totalRevenue',
            'recentBookings'
        ));
    }

    public function bookings(Request $request)
    {
        $query = Booking::with('court')->latest();
        
        // Filters
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }
        
        if ($request->filled('type')) {
            $query->whereHas('court', function($q) use ($request) {
                $q->where('type', $request->type);
            });
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }
        
        $bookings = $query->paginate(10);
        
        // Stats
        $todayCount = Booking::whereDate('created_at', today())->count();
        $basketCount = Booking::whereHas('court', function($q) {
            $q->where('type', 'Basket');
        })->count();
        
        return view('admin.bookings', compact('bookings', 'todayCount', 'basketCount'));
    }

    public function create()
    {
        return view('admin.courts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Basket,Volly,Badminton',
            'price' => 'required|integer|min:0',
            'capacity' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
        ]);

        Court::create($request->all());

        return redirect()->route('admin.dashboard')->with('success', 'Lapangan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $court = Court::withCount('bookings')->findOrFail($id);
        return view('admin.courts.edit', compact('court'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Basket,Volly,Badminton',
            'price' => 'required|integer|min:0',
            'capacity' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $court = Court::findOrFail($id);
        $court->update($request->all());

        return redirect()->route('admin.dashboard')->with('success', 'Lapangan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $court = Court::findOrFail($id);
        $court->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Lapangan berhasil dihapus.');
    }

    /**
     * Delete booking
     */
    public function destroyBooking($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return redirect()->route('admin.bookings')->with('success', 'Booking berhasil dihapus.');
    }
}