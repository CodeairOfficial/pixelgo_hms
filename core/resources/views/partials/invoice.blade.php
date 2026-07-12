<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $booking->booking_number }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Noto+Sans&display=swap');
    
            * {
                font-family: 'Noto Sans', DejaVu Sans, Arial, sans-serif !important;
                font-weight: normal !important;
            }
            
            .amount, .summary-value {
                font-family: 'Noto Sans', DejaVu Sans, Arial, sans-serif !important;
            }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Noto Sans', DejaVu Sans, Arial, sans-serif !important;
            line-height: .7;
            color: #000;
            background: #fff;
            font-size: 14px;
        }
        
        .invoice-container {
            max-width: 750px;
            width: 100%;
            margin: 0 auto;
            padding: 15px;
            background: #fff;
        }
        
        /* Header */
        .invoice-header {
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .header-row {
            display: table;
            width: 100%;
        }
        
        .logo-section {
            display: table-cell;
            vertical-align: middle;
            width: 50%;
        }
        
        .logo-section img {
            max-height: 60px;
            max-width: 200px;
            object-fit: contain;
        }
        
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #000;
        }
        
        .invoice-title {
            display: table-cell;
            vertical-align: middle;
            text-align: right;
            width: 50%;
        }
        
        .invoice-title h1 {
            font-size: 32px;
            font-weight: bold;
            color: #000;
            margin-bottom: 10px;
        }
        
        .invoice-meta {
            text-align: right;
            font-size: 14px;
        }
        
        .invoice-meta p {
            margin: 3px 0;
        }
        
        /* Two Column Layout - Using Table */
        .details-table {
            width: 100%;
            margin-bottom: 30px;
            border-collapse: collapse;
        }
        
        .details-table td {
            width: 50%;
            vertical-align: top;
            padding: 0;
        }
        
        .details-table td:first-child {
            padding-right: 20px;
        }
        
        .details-box h3 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #000;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }
        
        .details-box p {
            margin: 5px 0;
            font-size: 14px;
            line-height: 1.6;
        }
        
        .label {
            font-weight: bold;
            display: inline-block;
            min-width: 80px;
        }
        
        /* Tables */
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            border: 1px solid #000;
        }
        
        .invoice-table th {
            background: #f5f5f5;
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
            font-weight: bold;
            font-size: 14px;
        }
        
        .invoice-table td {
            border: 1px solid #000;
            padding: 8px 10px;
            font-size: 14px;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .amount {
            font-weight: bold;
            color: #000;
        }
        
        /* Summary Table */
        .summary-table {
            width: 100%;
            margin: 20px 0;
        }
        
        .summary-table td {
            padding: 5px 10px;
            border: none;
            font-size: 14px;
        }
        
        .summary-table .summary-label {
            text-align: right;
            font-weight: bold;
            width: 70%;
        }
        
        .summary-table .summary-value {
            text-align: right;
            font-weight: bold;
            color: #000;
            border-bottom: 1px solid #ccc;
        }
        
        .summary-table .total-row {
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
        }
        
        .summary-table .total-row td {
            font-size: 16px;
            font-weight: bold;
            padding: 10px;
        }
        
        /* Footer */
        .invoice-footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ccc;
            font-size: 12px;
            color: #666;
        }
        
        .footer-row {
            display: table;
            width: 100%;
        }
        
        .footer-item {
            display: table-cell;
            font-size: 12px;
        }
        
        .footer-item.generated-date {
            text-align: right;
        }
        
        /* Print Styles */
        @media print {
            .invoice-container {
                max-width: 750px;
                margin: 0 auto;
                padding: 10px;
            }
            
            body {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- Header -->
        <div class="invoice-header">
            <div class="header-row">
                <div class="logo-section">
                    @php
                        $imagePath = base_path('../assets/images/logo_icon/logo.png');
                        $publicUrl = asset('assets/images/logo_icon/logo.png');

                        if (file_exists($imagePath)) {
                            $imageData = base64_encode(file_get_contents($imagePath));
                            $imageType = pathinfo($imagePath, PATHINFO_EXTENSION);
                            $base64Image = 'data:image/' . $imageType . ';base64,' . $imageData;
                        } else {
                            $base64Image = '';
                        }
                    @endphp

                    @if($base64Image)
                        <img src="{{ $base64Image }}" alt="Pixel HMS" style="max-height: 60px;">
                    @else
                        <img src="{{ $publicUrl }}" alt="Pixel HMS" style="max-height: 60px;">
                    @endif
                </div>

                <div class="invoice-title">
                    <h1>INVOICE</h1>
                    <div class="invoice-meta">
                        <p><strong>Invoice ID:</strong> {{ $booking->gst_invoice_number ?: $booking->booking_number }}</p>
                        <p><strong>Booking ID:</strong> {{ $booking->booking_number }}</p>
                        <p><strong>Date:</strong> {{ showDateTime($booking->created_at, 'd M Y') }}</p>
                        <p><strong>Status:</strong> {{ $booking->status == 1 ? 'Active' : 'Canceled' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hotel and Guest Details -->
        <table class="details-table">
            <tr>
                <td>
                    <div class="details-box">
                        <h3>Hotel Details</h3>
                        <p><span class="label">Name:</span> {{ isset($moduleSetting) && $moduleSetting->business_name ? $moduleSetting->business_name : ($booking->owner->hotelSetting->name ?? 'N/A') }}</p>
                        <p><span class="label">Phone:</span> {{ isset($moduleSetting) && $moduleSetting->phone ? $moduleSetting->phone : ($booking->owner->mobile ?: 'N/A') }}</p>
                        <p><span class="label">Email:</span> {{ isset($moduleSetting) && $moduleSetting->email ? $moduleSetting->email : (gs('email_from') ?: 'N/A') }}</p>
                        <p><span class="label">Address:</span> {{ isset($moduleSetting) && $moduleSetting->address ? $moduleSetting->address : ($booking->owner->hotelSetting->hotel_address ?? gs('address') ?: 'N/A') }}</p>
                        <p><span class="label">GSTIN:</span> {{ isset($moduleSetting) && $moduleSetting->gst_number ? $moduleSetting->gst_number : ($booking->owner->hotelSetting->gstin ?? 'N/A') }}</p>
                    </div>
                </td>
                <td>
                    <div class="details-box">
                        <h3>Guest Details</h3>
                        @if($booking->user)
                            <p><span class="label">Name:</span> {{ $booking->user->fullname }}</p>
                            <p><span class="label">Username:</span> {{ $booking->user->username }}</p>
                            <p><span class="label">Email:</span> {{ $booking->user->email }}</p>
                            <p><span class="label">Phone:</span> {{ $booking->user->mobile }}</p>
                        @elseif($booking->guest)
                            <p><span class="label">Name:</span> {{ $booking->guest->name }}</p>
                            <p><span class="label">Email:</span> {{ $booking->guest->email }}</p>
                            <p><span class="label">Phone:</span> {{ $booking->guest->mobile }}</p>
                            <p><span class="label">Address:</span> {{ $booking->guest->address }}</p>
                        @endif
                        @if(!empty($booking->customer_gstin))
                            <p><span class="label">GSTIN:</span> {{ $booking->customer_gstin }}</p>
                        @endif
                        @if(!empty($booking->place_of_supply))
                            <p><span class="label">Place of Supply:</span> {{ \App\Lib\TaxHelper::getStateList()[$booking->place_of_supply] ?? $booking->place_of_supply }}</p>
                        @endif
                    </div>
                </td>
            </tr>
        </table>

        <!-- Booking Information -->
        <h3>Booking Information</h3>
        <table class="invoice-table">
            <tr>
                <td><strong>Booking Number:</strong></td>
                <td>{{ $booking->booking_number }}</td>
                <td><strong>Check-in Date:</strong></td>
                <td>{{ showDateTime($booking->check_in, 'd M Y') }}</td>
            </tr>
            <tr>
                <td><strong>Check-out Date:</strong></td>
                <td>{{ showDateTime($booking->check_out, 'd M Y') }}</td>
                <td><strong>Booking Type:</strong></td>
                <td>{{ ucfirst($booking->booking_type) }} Booking</td>
            </tr>
            <tr>
                <td><strong>Total Nights:</strong></td>
                <td>{{ $booking->total_night }}</td>
                <td><strong>Number of Rooms:</strong></td>
                <td>{{ $booking->number_of_rooms }}</td>
            </tr>
        </table>

        <!-- Room Details -->
        @if($booking->activeBookedRooms->count() > 0)
        <h3>Room Details</h3>
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Room No.</th>
                    <th>Room Type</th>
                    <th>Booked For</th>
                    <th>Status</th>
                    <th>Fare</th>
                </tr>
            </thead>
            <tbody>
                @php $totalFare = 0; @endphp
                @foreach($booking->activeBookedRooms as $bookedRoom)
                @php $totalFare += $bookedRoom->fare; @endphp
                <tr>
                    <td>{{ $bookedRoom->room->room_number }}</td>
                    <td>{{ $bookedRoom->room->roomType->name }}</td>
                    <td>{{ showDateTime($bookedRoom->booked_for, 'd M Y') }}</td>
                    <td>{{ $bookedRoom->status == 1 ? 'Active' : 'Canceled' }}</td>
                    <td class="amount">₹{{ number_format($bookedRoom->fare, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        <!-- Extra Services -->
        @if($booking->usedExtraService->count() > 0)
        <h3>Extra Services</h3>
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Room No.</th>
                    <th>Service</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Total Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($booking->usedExtraService as $service)
                <tr>
                    <td>{{ $service->room->room_number }}</td>
                    <td>{{ $service->extraService->name }}</td>
                    <td>{{ $service->qty }}</td>
                    <td>{{ number_format($service->unit_price, 2) }}</td>
                    <td class="amount">{{ number_format($service->total_amount, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        @if(isset($booking->restaurantOrders) && $booking->restaurantOrders->count() > 0)
        <!-- Restaurant Orders -->
        <h3>Restaurant Orders</h3>
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Date</th>
                    <th>Subtotal</th>
                    <th>Tax</th>
                    <th>Total Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($booking->restaurantOrders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}</td>
                    <td>{{ number_format($order->subtotal, 2) }}</td>
                    <td>{{ number_format($order->tax, 2) }}</td>
                    <td class="amount">{{ number_format($order->total_amount, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        @if(isset($booking->barOrders) && $booking->barOrders->count() > 0)
        <!-- Bar Orders -->
        <h3>Bar Orders</h3>
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Date</th>
                    <th>Subtotal</th>
                    <th>Tax</th>
                    <th>Total Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($booking->barOrders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}</td>
                    <td>{{ number_format($order->subtotal, 2) }}</td>
                    <td>{{ number_format($order->tax, 2) }}</td>
                    <td class="amount">{{ number_format($order->total_amount, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        @if(isset($booking->eventBookings) && $booking->eventBookings->count() > 0)
        <!-- Event Bookings -->
        <h3>Event Bookings</h3>
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>BEO #</th>
                    <th>Event Name</th>
                    <th>Date</th>
                    <th>Subtotal</th>
                    <th>Total Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($booking->eventBookings as $event)
                <tr>
                    <td>{{ $event->booking_number }}</td>
                    <td>{{ $event->event_name }}</td>
                    <td>{{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</td>
                    <td>{{ number_format($event->subtotal, 2) }}</td>
                    <td class="amount">{{ number_format($event->total_amount, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        <!-- Billing Summary -->
        @php
            $canceledFare = $booking->bookedRooms->where('status', 0)->sum('fare');
            $totalFare = $booking->activeBookedRooms->sum('fare');
            $serviceCharge = $booking->usedExtraService->sum('total_amount');
            $subtotal = $totalFare + $serviceCharge;
            $discount = $booking->total_discount;
            $taxCharge = $booking->tax_charge;
            $cancellationFee = $booking->cancellation_fee;
            $otherCharges = $booking->service_cost + $booking->extra_charge;
            
            $restaurantCharge = $booking->restaurantOrders ? $booking->restaurantOrders->sum(function($q){ return $q->grand_total - $q->paid_amount; }) : 0;
            $barCharge = $booking->barOrders ? $booking->barOrders->sum(function($q){ return $q->total_amount - $q->paid_amount; }) : 0;
            $eventCharge = $booking->eventBookings ? $booking->eventBookings->sum(function($q){ return $q->total_amount - $q->paid_amount; }) : 0;
            $resortCharge = $booking->resortBookings ? $booking->resortBookings->sum(function($q){ return $q->total_amount - $q->paid_amount; }) : 0;
            
            $totalAmount = $subtotal - $discount + $taxCharge + $cancellationFee + $otherCharges + $restaurantCharge + $barCharge + $eventCharge + $resortCharge;
            $paidAmount = $booking->paid_amount;
            $dueAmount = $totalAmount - $paidAmount;
        @endphp

        <table class="summary-table">
                <tr>
                    <td class="summary-label">Room Charges:</td>
                    <td class="summary-value">₹{{ number_format($totalFare, 2) }}</td>
                </tr>
                
                @if($serviceCharge > 0)
                <tr>
                    <td class="summary-label">Service Charges:</td>
                    <td class="summary-value">₹{{ number_format($serviceCharge, 2) }}</td>
                </tr>
                @endif
                
                @if($restaurantCharge > 0)
                <tr>
                    <td class="summary-label">Restaurant Charges:</td>
                    <td class="summary-value">₹{{ number_format($restaurantCharge, 2) }}</td>
                </tr>
                @endif

                @if($barCharge > 0)
                <tr>
                    <td class="summary-label">Bar Charges:</td>
                    <td class="summary-value">₹{{ number_format($barCharge, 2) }}</td>
                </tr>
                @endif

                @if($eventCharge > 0)
                <tr>
                    <td class="summary-label">Banquet/Event Charges:</td>
                    <td class="summary-value">₹{{ number_format($eventCharge, 2) }}</td>
                </tr>
                @endif

                @if($resortCharge > 0)
                <tr>
                    <td class="summary-label">Resort Charges:</td>
                    <td class="summary-value">₹{{ number_format($resortCharge, 2) }}</td>
                </tr>
                @endif
                
                <tr>
                    <td class="summary-label">Subtotal:</td>
                    <td class="summary-value">₹{{ number_format($subtotal, 2) }}</td>
                </tr>
                
                @if($discount > 0)
                <tr>
                    <td class="summary-label">Discount:</td>
                    <td class="summary-value">-₹{{ number_format($discount, 2) }}</td>
                </tr>
                @endif
                
                @if($booking->cgst_amount > 0)
                <tr>
                    <td class="summary-label">CGST:</td>
                    <td class="summary-value">₹{{ number_format($booking->cgst_amount, 2) }}</td>
                </tr>
                @endif
                @if($booking->sgst_amount > 0)
                <tr>
                    <td class="summary-label">SGST:</td>
                    <td class="summary-value">₹{{ number_format($booking->sgst_amount, 2) }}</td>
                </tr>
                @endif
                @if($booking->igst_amount > 0)
                <tr>
                    <td class="summary-label">IGST:</td>
                    <td class="summary-value">₹{{ number_format($booking->igst_amount, 2) }}</td>
                </tr>
                @endif
                @if($booking->cgst_amount <= 0 && $booking->sgst_amount <= 0 && $taxCharge > 0)
                <tr>
                    <td class="summary-label">Tax:</td>
                    <td class="summary-value">₹{{ number_format($taxCharge, 2) }}</td>
                </tr>
                @endif
                
                @if($cancellationFee > 0)
                <tr>
                    <td class="summary-label">Cancellation Fee:</td>
                    <td class="summary-value">₹{{ number_format($cancellationFee, 2) }}</td>
                </tr>
                @endif
                
                @if($otherCharges > 0)
                <tr>
                    <td class="summary-label">Other Charges:</td>
                    <td class="summary-value">₹{{ number_format($otherCharges, 2) }}</td>
                </tr>
                @endif
                
                <tr class="total-row">
                    <td class="summary-label"><strong>Total Amount:</strong></td>
                    <td class="summary-value"><strong>₹{{ number_format($totalAmount, 2) }}</strong></td>
                </tr>
            </table>

        <!-- Footer -->
        <div class="invoice-footer">
            <!-- Greeting Message -->
            <div class="footer-greeting" style="text-align: center; margin-bottom: 20px; padding: 15px; background-color: #f8f9fa; border-radius: 5px;">
                <p style="margin: 0; font-size: 16px; color: #333; font-weight: 500;">
                    Thank you for choosing our hotel! We hope you had a wonderful stay with us.
                </p>
                <p style="margin: 5px 0 0 0; font-size: 14px; color: #666;">
                    We look forward to welcoming you back soon!
                </p>
            </div>
            
            <div class="footer-row">
                <div class="footer-item generated-date">
                    <strong>Generated:</strong> {{ now()->format('d M Y, h:i A') }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>