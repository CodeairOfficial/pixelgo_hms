@php($cur = $general->cur_sym)
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill #{{ $order->id }}</title>
    <style>
        * { box-sizing: border-box; }
        html, body { height: 100%; }
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; color: #000; }
        .actions { margin: 8px; text-align: right; }
        .no-print { display: block; }

        /* 80mm thermal layout */
        .receipt { width: 80mm; margin: 0 auto; padding: 6mm 4mm; }
        .brand { text-align: center; margin-bottom: 2mm; }
        .brand h2 { margin: 0; font-size: 16px; }
        .brand p { margin: 1mm 0; font-size: 11px; color: #333; }
        .meta { margin: 2mm 0; font-size: 11px; line-height: 1.4; }
        .meta div { margin-bottom: 1mm; }

        .lines { width: 100%; margin-top: 2mm; border-top: 1px dashed #888; border-bottom: 1px dashed #888; padding: 2mm 0; }
        .line { display: flex; font-size: 11px; padding: 1mm 0; }
        .line .item { flex: 1; padding-right: 2mm; word-break: break-word; }
        .line .qty { width: 12mm; text-align: center; }
        .line .rate { width: 18mm; text-align: right; }
        .line .total { width: 20mm; text-align: right; }

        .totals { margin-top: 2mm; font-size: 12px; }
        .totals .row { display: flex; justify-content: space-between; padding: 1mm 0; }
        .totals .grand { font-weight: 700; border-top: 1px solid #000; padding-top: 2mm; }

        .greet { margin-top: 12mm; text-align: center; font-size: 11px; color: #222; }

        @page { size: 80mm auto; margin: 5mm; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="actions no-print">
        <button onclick="window.print()">Print</button>
    </div>

    <div class="receipt">
        <div class="brand">
            <h2>{{ $hotel->name ?? 'Hotel' }}</h2>
            @if($hotel)
                <p>{{ $hotel->hotel_address }}</p>
                @if($hotel->gstin)
                    <p>GSTIN: {{ $hotel->gstin }}</p>
                @endif
            @endif
        </div>
        <br/>
        <div class="meta">
            <div>Bill #: {{ $order->id }}</div>
            <div>Date: {{ $order->created_at->format('d M Y, h:i A') }}</div>
            @if($order->mode === 'dine_in' && $order->table)
                <div>Table: {{ $order->table->name }}</div>
            @endif
            @if($order->room_no_snapshot)
                <div>Room: {{ $order->room_no_snapshot }}</div>
            @endif
            @if($order->guest_name_snapshot)
                <div>Guest: {{ $order->guest_name_snapshot }}</div>
            @endif
            @if($order->payment_method)
                <div>Payment: {{ ucfirst($order->payment_method) }}</div>
            @endif
        </div>

        <div class="lines">
            @foreach($order->items as $line)
                <div class="line">
                    <div class="item">
                        {{ $line->item->name ?? 'Item' }}
                        @if($line->variant)
                            - {{ $line->variant->name }}
                        @endif
                    </div>
                    <div class="qty">{{ $line->qty }}</div>
                    <div class="rate">{{ $cur }}{{ number_format($line->price, 2) }}</div>
                    <div class="total">{{ $cur }}{{ number_format($line->total, 2) }}</div>
                </div>
            @endforeach
        </div>

        <div class="totals">
            <div class="row"><span>Subtotal</span><span>{{ $cur }}{{ number_format($order->subtotal, 2) }}</span></div>
            @if($order->tax_total > 0)
                <div class="row"><span>Tax</span><span>{{ $cur }}{{ number_format($order->tax_total, 2) }}</span></div>
            @endif
            @if($order->discount_total > 0)
                <div class="row"><span>Discount</span><span>-{{ $cur }}{{ number_format($order->discount_total, 2) }}</span></div>
            @endif
            <div class="row grand"><span>Total</span><span>{{ $cur }}{{ number_format($order->grand_total, 2) }}</span></div>
        </div>

        <div class="greet">Thank you for dining with us!</div>
    </div>
</body>
</html>