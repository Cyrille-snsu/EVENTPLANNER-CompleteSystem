<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Quote::where('user_id', Auth::id())->get();
        return view('bookings.index', compact('bookings'));
    }
}
