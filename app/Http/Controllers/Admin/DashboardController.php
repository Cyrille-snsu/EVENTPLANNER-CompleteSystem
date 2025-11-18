<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Quote;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalClients = User::count();
        $totalBookings = Quote::count();
        $pendingBookings = Quote::where('status', 'pending')->count();
        $totalRevenue = Quote::whereIn('status', ['paid', 'confirmed'])->count() * 80000; // Use fixed fee

        return view('admin.dashboard', compact('totalClients', 'totalBookings', 'pendingBookings', 'totalRevenue'));
    }
}
