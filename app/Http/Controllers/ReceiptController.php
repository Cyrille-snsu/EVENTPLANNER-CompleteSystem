<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReceiptController extends Controller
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

        $data = compact('quote', 'packageFee', 'serviceFee', 'taxAmount', 'totalAmount', 'initialPayment');

        $pdf = Pdf::loadView('receipts.show', $data);
        return $pdf->download('receipt-QT-'.$quote->id.'.pdf');
    }
}
