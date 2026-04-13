<!DOCTYPE html>
<html>
<head>
    <title>Consolidated Financial Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #333; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .outlet-section { margin-bottom: 30px; border-bottom: 1px solid #ddd; padding-bottom: 10px; }
        .outlet-header { font-size: 14px; font-weight: bold; background: #f4f4f4; padding: 8px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { padding: 8px; border: 1px solid #ddd; text-align: left; }
        th { background: #eee; }
        .text-right { text-align: right; }
        .grand-total { font-size: 16px; font-weight: bold; text-align: right; padding: 15px; background: #e0f7fa; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Consolidated Financial Report</h2>
        <p>{{ $owner->business_name ?? 'Vendor Report' }}</p>
        <p>Period: {{ $from ? \Carbon\Carbon::parse($from)->format('d M Y') : 'Start' }} to {{ $to ? \Carbon\Carbon::parse($to)->format('d M Y') : 'Present' }}</p>
    </div>

    @forelse($reportData as $data)
        <div class="outlet-section">
            <div class="outlet-header">
                Outlet: {{ $data['outlet_name'] }} <br>
                <small style="font-weight: normal;">Business Name: {{ $data['business_name'] }} | GST: {{ $data['gst'] }}</small>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Revenue Source</th>
                        <th class="text-right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Hotel (Rooms)</td>
                        <td class="text-right">{{ showAmount($data['hotel_revenue']) }}</td>
                    </tr>
                    <tr>
                        <td>Restaurant</td>
                        <td class="text-right">{{ showAmount($data['restaurant_revenue']) }}</td>
                    </tr>
                    <tr>
                        <td>Bar</td>
                        <td class="text-right">{{ showAmount($data['bar_revenue']) }}</td>
                    </tr>
                    <tr>
                        <td>Banquet (Events)</td>
                        <td class="text-right">{{ showAmount($data['banquet_revenue']) }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; text-align: right;">Sub Total:</td>
                        <td class="text-right" style="font-weight: bold;">{{ showAmount($data['sub_total']) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    @empty
        <p class="text-center">No revenue data found for the selected period.</p>
    @endforelse

    <div class="grand-total">
        Grand Consolidated Vendor Total Aggregate Revenue: {{ showAmount($grandTotal) }}
    </div>
</body>
</html>