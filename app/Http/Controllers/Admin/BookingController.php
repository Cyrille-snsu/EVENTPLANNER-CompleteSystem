<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Quote::all();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function approve(Request $request, $id)
    {
        $booking = Quote::findOrFail($id);
        $booking->status = 'approved';
        $booking->save();
        return redirect()->route('admin.bookings.index')->with('success', 'Booking approved!');
    }

    public function reject(Request $request, $id)
    {
        $booking = Quote::findOrFail($id);
        $booking->status = 'rejected';
        $booking->save();
        return redirect()->route('admin.bookings.index')->with('success', 'Booking rejected!');
    }

    public function destroy($id)
    {
        $booking = Quote::findOrFail($id);
        if ($booking->status === 'approved') {
            return redirect()->route('admin.bookings.index')->with('error', 'Cannot delete approved booking.');
        }
        $booking->delete();
        return redirect()->route('admin.bookings.index')->with('success', 'Booking deleted!');
    }
}
