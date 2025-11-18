<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuoteController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'package_title' => 'required|string|max:255',
            'package_summary' => 'required|string|max:255',
            'preferred_date' => 'required|date',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'special_request' => 'nullable|string',
        ]);

        $quote = Quote::create(array_merge($validated, ['user_id' => Auth::id()]));

        return redirect()->route('invoice.show', ['id' => $quote->id]);
    }
}
