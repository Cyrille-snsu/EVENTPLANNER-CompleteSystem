<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function show($id)
    {
        $quote = Quote::findOrFail($id);

        // For now, the package fee is hardcoded. We can make this dynamic later.
        $packageFee = 80000;
        $serviceFee = round($packageFee * 0.05);
        $taxAmount = round(($packageFee + $serviceFee) * 0.12);
        $totalAmount = $packageFee + $serviceFee + $taxAmount;
        $initialPayment = round($totalAmount * 0.5);

        return view('payment', compact('quote', 'initialPayment'));
    }

    public function store(Request $request, $id)
    {
        $quote = Quote::findOrFail($id);
        $quote->status = 'paid'; // In a real application, you'd handle payment processing here.
        $quote->save();

        return redirect()->route('payment.confirmation', ['id' => $quote->id]);
    }

    public function confirmation($id)
    {
        $quote = Quote::findOrFail($id);
        return view('payment.confirmation', compact('quote'));
    }
}
