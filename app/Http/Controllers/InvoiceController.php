<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;

class InvoiceController extends Controller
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
        $remainingBalance = $totalAmount - $initialPayment;

        return view('invoice', compact(
            'quote',
            'packageFee',
            'serviceFee',
            'taxAmount',
            'totalAmount',
            'initialPayment',
            'remainingBalance'
        ));
    }
}