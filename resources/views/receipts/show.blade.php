<!DOCTYPE html>
<html>
<head>
    <title>Receipt</title>
    <style>
        body { font-family: sans-serif; }
        .container { max-width: 800px; margin: 0 auto; padding: 2rem; }
        .header { text-align: center; margin-bottom: 2rem; }
        .header h1 { color: #295459; }
        .details-table { width: 100%; border-collapse: collapse; margin-bottom: 2rem; }
        .details-table th, .details-table td { border: 1px solid #ddd; padding: 0.75rem; text-align: left; }
        .pricing-table { width: 100%; border-collapse: collapse; }
        .pricing-table th, .pricing-table td { border: 1px solid #ddd; padding: 0.75rem; }
        .pricing-table .total { font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Receipt</h1>
            <p><strong>Receipt ID:</strong> RCPT-{{ $quote->id }}</p>
            <p><strong>Date:</strong> {{ now()->format('F d, Y') }}</p>
        </div>

        <table class="details-table">
            <tr>
                <th>Client Information</th>
                <th>Package Details</th>
            </tr>
            <tr>
                <td>
                    <p><strong>{{ $quote->first_name }} {{ $quote->last_name }}</strong></p>
                    <p>{{ $quote->email }}</p>
                    <p>{{ $quote->phone }}</p>
                </td>
                <td>
                    <p><strong>Package:</strong> {{ $quote->package_title }}</p>
                    <p><strong>Event Date:</strong> {{ \Carbon\Carbon::parse($quote->preferred_date)->format('F d, Y') }}</p>
                </td>
            </tr>
        </table>

        <table class="pricing-table">
            <tr>
                <th>Description</th>
                <th>Amount</th>
            </tr>
            <tr>
                <td>Package Fee</td>
                <td>{{ number_format($packageFee) }} Pesos</td>
            </tr>
            <tr>
                <td>Service Fee (5%)</td>
                <td>{{ number_format($serviceFee) }} Pesos</td>
            </tr>
            <tr>
                <td>Tax (12%)</td>
                <td>{{ number_format($taxAmount) }} Pesos</td>
            </tr>
            <tr class="total">
                <td>Total Amount</td>
                <td>{{ number_format($totalAmount) }} Pesos</td>
            </tr>
            <tr class="total">
                <td>Initial Payment (50%)</td>
                <td>{{ number_format($initialPayment) }} Pesos</td>
            </tr>
        </table>
    </div>
</body>
</html>
