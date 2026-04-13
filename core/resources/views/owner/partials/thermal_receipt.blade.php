<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thermal Receipt</title>
    <style>
        @page {
            margin: 0;
            size: 80mm auto;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 72mm; /* Standard printable area for 3-inch/80mm printers */
            max-width: 72mm;
            margin: 0 auto;
            padding: 5mm 0;
            font-size: 12px;
            color: #000;
            line-height: 1.4;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .divider {
            border-top: 1px dashed #000;
            margin: 6px 0;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 3px 0; vertical-align: top; }
        th { border-bottom: 1px dashed #000; padding-bottom: 4px; margin-bottom: 4px; }
        .header { margin-bottom: 12px; }
        .footer { margin-top: 12px; font-size: 11px; }
        @media print {
            body { 
                margin: 0 auto; 
                padding: 0; 
                width: 72mm;
                max-width: 72mm;
            }
        }
    </style>
</head>
<body onload="window.print();">
    <div class="header text-center">
        <h2 style="margin: 0;">
            @if(isset($moduleSetting) && $moduleSetting->business_name)
                {{ $moduleSetting->business_name }}
            @else
                {{ $vendor->hotelSetting->hotel_name ?? $vendor->business_name ?? 'Hotel / Bar / Restaurant' }}
            @endif
        </h2>
        <p style="margin: 2px 0;">
            @if(isset($moduleSetting) && $moduleSetting->address)
                {{ $moduleSetting->address }}
            @elseif(isset($vendor->address) && is_object($vendor->address))
                {{ $vendor->address->address ?? '' }} {{ $vendor->address->city ?? '' }}
            @else
                {{ $vendor->address ?? 'Address Not Provided' }}
            @endif
        </p>
        <p style="margin: 2px 0;">Phone: 
            @if(isset($moduleSetting) && $moduleSetting->phone)
                {{ $moduleSetting->phone }}
            @else
                {{ $vendor->mobile ?? $vendor->phone ?? 'N/A' }}
            @endif
        </p>
        @if(isset($moduleSetting) && $moduleSetting->email)
            <p style="margin: 2px 0;">Email: {{ $moduleSetting->email }}</p>
        @endif
        @if(isset($moduleSetting) && $moduleSetting->gst_number)
            <p style="margin: 2px 0;">GST No: {{ $moduleSetting->gst_number }}</p>
        @endif
    </div>
    
    <div class="divider"></div>
    
    <div>
        <p style="margin: 2px 0;">Order #: {{ $order->order_number ?? 'N/A' }}</p>
        <p style="margin: 2px 0;">Date: {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y h:i A') }}</p>
        @if(isset($order->booking_id) && $order->booking_id)
        <p style="margin: 2px 0;" class="font-bold">Room Charge (Booking #{{ $order->booking_id }})</p>
        @endif
    </div>
    
    <div class="divider"></div>
    
    <table>
        <thead>
            <tr>
                <th class="text-left">Item</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Price</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td class="text-left">{{ $item->name ?? $item->item->name ?? 'Item' }}</td>
                <td class="text-center">{{ $item->quantity ?? $item->qty ?? 1 }}</td>
                <td class="text-right">{{ number_format(($item->price ?? $item->unit_price ?? 0) * ($item->quantity ?? $item->qty ?? 1), 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="divider"></div>
    
    <table>
        <tr>
            <td class="text-left font-bold">Subtotal:</td>
            <td class="text-right">{{ number_format($order->subtotal ?? 0, 2) }}</td>
        </tr>
        <tr>
            <td class="text-left">Tax/GST:</td>
            <td class="text-right">{{ number_format($order->tax ?? 0, 2) }}</td>
        </tr>
        <tr>
            <td class="text-left font-bold" style="font-size: 14px;">Total:</td>
            <td class="text-right font-bold" style="font-size: 14px;">{{ number_format($order->total_amount ?? 0, 2) }}</td>
        </tr>
    </table>
    
    <div class="divider"></div>
    
    <div class="footer text-center">
        <p style="margin: 2px 0;">Thank you for your visit!</p>
        <p style="margin: 2px 0;">Powered by PixelGo HMS</p>
    </div>
</body>
</html>