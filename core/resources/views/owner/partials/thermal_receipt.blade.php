@php
    $general = gs();
    $sym = $general->cur_sym ?? '';
    $isRestaurant = $order instanceof \App\Models\Restaurant\RestaurantOrder
        || (isset($module) && $module === 'restaurant');
    $isBar = $order instanceof \App\Models\BarOrder
        || (isset($module) && $module === 'bar');
    $outletLabel = $isBar ? 'BAR' : ($isRestaurant ? 'RESTAURANT' : 'RECEIPT');

    $outletName = null;
    $outletAddress = null;
    $outletPhone = null;
    $outletEmail = null;
    $outletGst = null;
    if (isset($moduleSetting) && $moduleSetting) {
        $outletName = $moduleSetting->business_name ?: null;
        $outletAddress = $moduleSetting->address ?: null;
        $outletPhone = $moduleSetting->phone ?: null;
        $outletEmail = $moduleSetting->email ?: null;
        $outletGst = $moduleSetting->gst_number ?: null;
    }
    if (!$outletName) {
        $outletName = ($vendor->hotelSetting->hotel_name ?? null)
            ?: ($vendor->business_name ?? null)
            ?: ($isBar ? 'Bar' : 'Restaurant');
    }
    if (!$outletPhone) {
        $outletPhone = $vendor->mobile ?? $vendor->phone ?? null;
    }
    if (!$outletAddress) {
        if (isset($vendor->address) && is_object($vendor->address)) {
            $parts = array_filter([
                $vendor->address->address ?? null,
                $vendor->address->city ?? null,
                $vendor->address->state ?? null,
            ]);
            $outletAddress = $parts ? implode(', ', $parts) : null;
        } elseif (isset($vendor->address) && is_string($vendor->address)) {
            $outletAddress = $vendor->address;
        }
    }

    $orderRef = $order->order_number ?? ('#' . $order->id);
    $tableName = null;
    if (method_exists($order, 'table') && $order->table) {
        $tableName = $order->table->name ?? null;
    } elseif (isset($order->table_no)) {
        $tableName = $order->table_no;
    } elseif (isset($order->table_name)) {
        $tableName = $order->table_name;
    }
    $guestName = $order->guest_name_snapshot
        ?? $order->guest_name
        ?? (isset($order->guest) ? ($order->guest->name ?? null) : null)
        ?? null;

    $subtotal = (float) ($order->subtotal ?? 0);
    $tax = (float) ($order->tax_total ?? $order->tax ?? 0);
    $discount = (float) ($order->discount_total ?? $order->discount ?? 0);
    $tip = (float) ($order->tip_amount ?? 0);
    $service = (float) ($order->service_charge_amount ?? 0);
    $grand = (float) ($order->grand_total ?? $order->total_amount ?? 0);
    $paid = (float) ($order->paid_amount ?? 0);
    $due = max(0, $grand - $paid);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $outletName }} — {{ $orderRef }}</title>
    <style>
        @page { margin: 0; size: 80mm auto; }
        html, body {
            background: #fff;
            color: #000;
            font-family: 'Courier New', Courier, monospace;
            margin: 0;
            padding: 0;
        }
        body {
            width: 72mm;
            max-width: 72mm;
            margin: 0 auto;
            padding: 4mm 2mm;
            font-size: 12px;
            line-height: 1.35;
        }
        .center { text-align: center; }
        .right { text-align: right; }
        .left { text-align: left; }
        .bold { font-weight: bold; }
        .sm { font-size: 11px; }
        .xs { font-size: 10px; }
        .big { font-size: 14px; }
        .xxl { font-size: 16px; }
        .mt2 { margin-top: 2px; }
        .mt4 { margin-top: 4px; }
        .mt8 { margin-top: 8px; }
        .divider {
            border: 0;
            border-top: 1px dashed #000;
            margin: 6px 0;
        }
        .solid {
            border-top: 1px solid #000;
            margin: 6px 0;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 2px 0; vertical-align: top; }
        thead th {
            border-bottom: 1px dashed #000;
            text-align: left;
            padding-bottom: 3px;
        }
        .col-qty { width: 14%; text-align: center; }
        .col-amt { width: 28%; text-align: right; white-space: nowrap; }
        .variant { font-size: 10px; color: #333; }

        @media print {
            html, body { width: 72mm; max-width: 72mm; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body onload="window.print();">
    <div class="center">
        <div class="xs bold">{{ $outletLabel }}</div>
        <div class="xxl bold" style="margin-top:2px;">{{ $outletName }}</div>
        @if($outletAddress)
            <div class="sm mt2">{{ $outletAddress }}</div>
        @endif
        @if($outletPhone)
            <div class="sm mt2">Tel: {{ $outletPhone }}</div>
        @endif
        @if($outletEmail)
            <div class="xs mt2">{{ $outletEmail }}</div>
        @endif
        @if($outletGst)
            <div class="sm mt2">GSTIN: {{ $outletGst }}</div>
        @endif
    </div>

    <hr class="solid">

    <div>
        <div><span class="bold">Bill #</span> {{ $orderRef }}</div>
        <div class="sm">Date: {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y h:i A') }}</div>
        @if($tableName)
            <div class="sm">Table: {{ $tableName }}</div>
        @endif
        @if($guestName)
            <div class="sm">Guest: {{ $guestName }}</div>
        @endif
        @if(!empty($custGstin))
            <div class="sm">Guest GSTIN: {{ $custGstin }}</div>
        @endif
        @if(!empty($order->place_of_supply))
            <div class="sm">Place of Supply: {{ \App\Lib\TaxHelper::getStateList()[$order->place_of_supply] ?? $order->place_of_supply }}</div>
        @endif
        @if(!empty($hsn))
            <div class="sm">HSN/SAC: {{ $hsn }}</div>
        @endif
        @if(isset($order->mode) && $order->mode)
            <div class="sm">Mode: {{ ucwords(str_replace('_',' ', $order->mode)) }}</div>
        @endif
    </div>

    <hr class="divider">

    <table>
        <thead>
            <tr>
                <th class="left">Item</th>
                <th class="col-qty">Qty</th>
                <th class="col-amt">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $line)
                @php
                    $lineName = $line->name
                        ?? optional($line->item ?? null)->name
                        ?? 'Item';
                    $lineQty = $line->qty ?? $line->quantity ?? 1;
                    $lineUnit = $line->price ?? $line->unit_price ?? 0;
                    $lineTotal = $line->total ?? $line->total_price ?? ($lineUnit * $lineQty);
                    $variantName = null;
                    if (isset($line->variant) && $line->variant) {
                        $variantName = $line->variant->name ?? null;
                    }
                @endphp
                <tr>
                    <td class="left">
                        {{ $lineName }}
                        @if($variantName)
                            <div class="variant">({{ $variantName }})</div>
                        @endif
                        <div class="variant">@ {{ $sym }}{{ number_format((float)$lineUnit, 2) }}</div>
                    </td>
                    <td class="col-qty">{{ $lineQty }}</td>
                    <td class="col-amt">{{ $sym }}{{ number_format((float)$lineTotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <hr class="divider">

    <table>
        <tr>
            <td class="left">Subtotal</td>
            <td class="right">{{ $sym }}{{ number_format($subtotal, 2) }}</td>
        </tr>
        @if($discount > 0)
            <tr>
                <td class="left">Discount</td>
                <td class="right">- {{ $sym }}{{ number_format($discount, 2) }}</td>
            </tr>
        @endif
        @php
            $cgst = (float) ($order->cgst_amount ?? 0);
            $sgst = (float) ($order->sgst_amount ?? 0);
            $igst = (float) ($order->igst_amount ?? 0);
            $vat = (float) ($order->vat_amount ?? 0);
            $custGstin = $order->customer_gstin ?? null;
            $hsn = $order->hsn_code ?? null;
        @endphp
        @if($cgst > 0)
            <tr>
                <td class="left">CGST ({{ ($order->tax_percent ?? 0) / 2 }}%)</td>
                <td class="right">{{ $sym }}{{ number_format($cgst, 2) }}</td>
            </tr>
        @endif
        @if($sgst > 0)
            <tr>
                <td class="left">SGST ({{ ($order->tax_percent ?? 0) / 2 }}%)</td>
                <td class="right">{{ $sym }}{{ number_format($sgst, 2) }}</td>
            </tr>
        @endif
        @if($igst > 0)
            <tr>
                <td class="left">IGST ({{ $order->tax_percent ?? 0 }}%)</td>
                <td class="right">{{ $sym }}{{ number_format($igst, 2) }}</td>
            </tr>
        @endif
        @if($vat > 0)
            <tr>
                <td class="left">Excise VAT ({{ $order->vat_percent ?? 0 }}%)</td>
                <td class="right">{{ $sym }}{{ number_format($vat, 2) }}</td>
            </tr>
        @endif
        @if($cgst <= 0 && $sgst <= 0 && $igst <= 0 && $vat <= 0 && $tax > 0)
            <tr>
                <td class="left">Tax / GST</td>
                <td class="right">{{ $sym }}{{ number_format($tax, 2) }}</td>
            </tr>
        @endif
        @if($service > 0)
            <tr>
                <td class="left">Service Charge</td>
                <td class="right">{{ $sym }}{{ number_format($service, 2) }}</td>
            </tr>
        @endif
        @if($tip > 0)
            <tr>
                <td class="left">Tip</td>
                <td class="right">{{ $sym }}{{ number_format($tip, 2) }}</td>
            </tr>
        @endif
    </table>

    <hr class="solid">

    <table>
        <tr>
            <td class="left bold big">TOTAL</td>
            <td class="right bold big">{{ $sym }}{{ number_format($grand, 2) }}</td>
        </tr>
        @if($paid > 0)
            <tr>
                <td class="left">Paid</td>
                <td class="right">{{ $sym }}{{ number_format($paid, 2) }}</td>
            </tr>
        @endif
        @if($due > 0)
            <tr>
                <td class="left bold">Due</td>
                <td class="right bold">{{ $sym }}{{ number_format($due, 2) }}</td>
            </tr>
        @endif
    </table>

    @php
        $payments = [];
        if (method_exists($order, 'payments') && $order->relationLoaded('payments')) {
            $payments = $order->payments;
        }
    @endphp
    @if(!empty($payments) && count($payments) > 0)
        <hr class="divider">
        <div class="sm bold">Payments</div>
        @foreach($payments as $p)
            <div class="sm">{{ strtoupper($p->method ?? '') }} — {{ $sym }}{{ number_format((float)($p->amount ?? 0), 2) }}@if(!empty($p->reference)) ({{ $p->reference }})@endif</div>
        @endforeach
    @endif

    <hr class="divider">

    <div class="center sm">
        <div>Thank you for your visit!</div>
        @if(isset($order->booking_id) && $order->booking_id)
            <div class="bold mt4">Charged to Room (Booking #{{ $order->booking_id }})</div>
        @endif
        <div class="xs mt4">Powered by PixelGo HMS</div>
    </div>

    <div class="no-print center mt8">
        <button onclick="window.print()" style="padding:6px 14px; font-size:13px;">Print</button>
    </div>
</body>
</html>
