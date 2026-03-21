<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banquet Event Invoice</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; padding: 20px; color: #333; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, .15); }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #ddd; padding-bottom: 20px; }
        .header h1 { margin: 0; color: #555; font-size: 24px; }
        .details { margin-top: 20px; display: flex; justify-content: space-between; }
        .details h3 { margin: 0 0 10px 0; font-size: 16px; }
        .items-table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        .items-table th, .items-table td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        .items-table th { background-color: #f9f9f9; font-weight: bold; }
        .total-section { display: flex; justify-content: flex-end; margin-top: 20px; }
        .total-section table { width: 300px; }
        .total-section th { text-align: right; padding-right: 15px; }
        .total-section td { text-align: right; }
        .total-section .grand-total { font-size: 18px; font-weight: bold; color: #d9534f; }
        @media print { .invoice-box { box-shadow: none; border: none; } }
    </style>
</head>
<body onload="window.print();">
    <div class="invoice-box">
        <div class="header">
            <div>
                <h1>{{ $vendor->business_name ?? 'Banquet / Event Hall' }}</h1>
                <p>{{ $vendor->address ?? 'Address Not Provided' }}<br>Phone: {{ $vendor->phone ?? 'N/A' }}</p>
            </div>
            <div style="text-align: right;">
                <h1 style="color: #333;">INVOICE</h1>
                <p>Invoice #: {{ $eventBooking->invoice_number ?? 'INV-'.time() }}<br>Date: {{ date('Y-m-d') }}</p>
            </div>
        </div>

        <div class="details">
            <div>
                <h3>Billed To:</h3>
                <p>{{ $eventBooking->guest->name ?? 'Guest Name' }}<br>{{ $eventBooking->guest->phone ?? 'Guest Phone' }}<br>{{ $eventBooking->guest->email ?? 'Guest Email' }}</p>
            </div>
            <div style="text-align: right;">
                <h3>Event Details:</h3>
                <p>Event: {{ $eventBooking->event_name ?? 'Banquet Event' }}<br>Date: {{ \Carbon\Carbon::parse($eventBooking->event_date)->format('d M Y') }}<br>Guests: {{ $eventBooking->guest_count ?? 0 }}</p>
            </div>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Rate</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Hall/Lawn Booking Fee</td>
                    <td>{{ number_format($eventBooking->hall_price ?? 0, 2) }}</td>
                    <td>{{ number_format($eventBooking->hall_price ?? 0, 2) }}</td>
                </tr>
                @if(isset($eventBooking->catering_price) && $eventBooking->catering_price > 0)
                <tr>
                    <td>Catering Services</td>
                    <td>{{ number_format($eventBooking->catering_price, 2) }}</td>
                    <td>{{ number_format($eventBooking->catering_price, 2) }}</td>
                </tr>
                @endif
                @if(isset($eventBooking->decoration_price) && $eventBooking->decoration_price > 0)
                <tr>
                    <td>Decoration Services</td>
                    <td>{{ number_format($eventBooking->decoration_price, 2) }}</td>
                    <td>{{ number_format($eventBooking->decoration_price, 2) }}</td>
                </tr>
                @endif
            </tbody>
        </table>

        <div class="total-section">
            <table>
                <tr>
                    <th>Subtotal:</th>
                    <td>{{ number_format($eventBooking->subtotal ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <th>Tax/GST:</th>
                    <td>{{ number_format($eventBooking->tax ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <th>Discount:</th>
                    <td>-{{ number_format($eventBooking->discount ?? 0, 2) }}</td>
                </tr>
                <tr class="grand-total">
                    <th>Total Due:</th>
                    <td>{{ number_format($eventBooking->total_amount ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <th>Amount Paid:</th>
                    <td>{{ number_format($eventBooking->paid_amount ?? 0, 2) }}</td>
                </tr>
            </table>
        </div>

        <div style="margin-top: 50px; text-align: center; color: #777; font-size: 12px;">
            <p>Thank you for choosing us for your event!</p>
            <p>Powered by PixelGo HMS</p>
        </div>
    </div>
</body>
</html>