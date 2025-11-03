<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Tour;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // 🧾 Show all bookings (Admin Dashboard)
    public function index(Request $request)
    {
        $search = $request->input('search');

        $bookings = Booking::with('tour')
            ->when($search, fn($query) =>
                $query->where('customer_name', 'like', "%{$search}%")
                      ->orWhere('customer_email', 'like', "%{$search}%"))
            ->latest()
            ->get();

        return view('bookings.index', compact('bookings', 'search'));
    }

    // 📝 Show the booking form for a specific tour
    public function create($tour_id)
    {
        $tour = Tour::findOrFail($tour_id);
        return view('bookings.create', compact('tour'));
    }

    // 💾 Store a new booking
    public function store(Request $request)
    {
        $request->validate([
            'tour_id' => 'required|exists:tours,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'booking_date' => 'required|date',
        ]);

        Booking::create($request->only(['tour_id', 'customer_name', 'customer_email', 'booking_date']));

        return redirect()->route('tours.index')
            ->with('success', '🎉 Booking successful! We’ll contact you soon.');
    }

    // 🗑️ Delete a booking
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return redirect()->route('bookings.index')
            ->with('success', '🗑️ Booking deleted successfully!');
    }
}

