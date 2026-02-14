<?php

namespace App\Http\Controllers;

use App\Models\Court;
use App\Models\Booking;
use Illuminate\Http\Request;

class CourtController extends Controller
{
    public function show($id)
    {
        $court = Court::findOrFail($id);
        return view('court.detail', compact('court'));
    }

    public function booking(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'customer_name' => 'required|min:3',
            'customer_phone' => 'required|min:10',
        ]);

        // Simpan ke database
        $booking = new Booking();
        $booking->customer_name = $request->customer_name;
        $booking->customer_phone = $request->customer_phone;
        $booking->court_id = $id;
        $booking->save();

        // Redirect ke WhatsApp
        $court = Court::findOrFail($id);
        $phone = "6281234567890"; // Ganti dengan nomor admin
        $message = "Halo Admin, saya ingin booking lapangan " . $court->name;
        $whatsapp_url = "https://wa.me/{$phone}?text=" . urlencode($message);

        return redirect($whatsapp_url);
    }
}