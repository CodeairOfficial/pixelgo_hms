<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Alert - {{ $appName }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background-color: {{ $severity === 'CRITICAL' ? '#dc3545' : ($severity === 'WARNING' ? '#ffc107' : '#17a2b8') }};
            color: white;
            padding: 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header .subtitle {
            margin-top: 5px;
            opacity: 0.9;
        }
        .content {
            padding: 30px;
        }
        .alert-summary {
            background-color: #f8f9fa;
            border-left: 4px solid {{ $severity === 'CRITICAL' ? '#dc3545' : ($severity === 'WARNING' ? '#ffc107' : '#17a2b8') }};
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .alert-item {
            border: 1px solid #dee2e6;
            border-radius: 6px;
            margin-bottom: 15px;
            overflow: hidden;
        }
        .alert-header {
            background-color: #f8f9fa;
            padding: 12px 15px;
            border-bottom: 1px solid #dee2e6;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .severity-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .severity-critical {
            background-color: #dc3545;
            color: white;
        }
        .severity-warning {
            background-color: #ffc107;
            color: #212529;
        }
        .severity-info {
            background-color: #17a2b8;
            color: white;
        }
        .alert-body {
            padding: 15px;
        }
        .alert-message {
            margin-bottom: 10px;
        }
        .alert-meta {
            font-size: 14px;
            color: #6c757d;
            margin-top: 10px;
        }
        .system-info {
            background-color: #f8f9fa;
            border-radius: 6px;
            padding: 15px;
            margin-top: 25px;
            font-size: 14px;
        }
        .system-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
            margin-top: 10px;
        }
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .info-label {
            font-weight: 600;
            color: #495057;
        }
        .info-value {
            color: #212529;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #6c757d;
            font-size: 14px;
            border-top: 1px solid #dee2e6;
            background-color: #f8f9fa;
        }
        .action-button {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 15px;
            font-weight: 600;
        }
        .action-button:hover {
            background-color: #0056b3;
        }
        @media (max-width: 600px) {
            .content {
                padding: 15px;
            }
            .system-info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚨 Database Alert</h1>
            <div class="subtitle">
                {{ $severity }} Priority - {{ $appName }}
            </div>
        </div>
        
        <div class="content">
            <div class="alert-summary">
                <strong>Alert Summary:</strong> {{ count($alerts) }} database issue(s) detected at {{ $timestamp }}
            </div>

            @foreach($alerts as $alert)
            <div class="alert-item">
                <div class="alert-header">
                    <span>{{ $alert['title'] }}</span>
                    <span class="severity-badge severity-{{ strtolower($alert['severity']) }}">
                        {{ $alert['severity'] }}
                    </span>
                </div>
                <div class="alert-body">
                    <div class="alert-message">
                        {{ $alert['message'] }}
                    </div>
                    <div class="alert-meta">
                        <div><strong>Category:</strong> {{ $alert['category'] }}</div>
                        <div><strong>Database:</strong> {{ $alert['database'] }}</div>
                        <div><strong>Time:</strong> {{ \Carbon\Carbon::parse($alert['timestamp'])->format('Y-m-d H:i:s') }}</div>
                    </div>
                </div>
            </div>
            @endforeach

            <div class="system-info">
                <h3 style="margin-top: 0;">System Information</h3>
                <div class="system-info-grid">
                    <div class="info-item">
                        <span class="info-label">Environment:</span>
                        <span class="info-value">{{ $environment }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Database:</span>
                        <span class="info-value">{{ $database }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Alert Time:</span>
                        <span class="info-value">{{ $timestamp }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Total Alerts:</span>
                        <span class="info-value">{{ count($alerts) }}</span>
                    </div>
                </div>
                
                <div style="margin-top: 20px; text-align: center;">
                    <a href="{{ config('app.url') }}/admin/database/monitoring" class="action-button">
                        View Database Dashboard
                    </a>
                </div>
            </div>

            <div style="margin-top: 25px; padding: 15px; background-color: #e7f3ff; border-radius: 6px; border-left: 4px solid #007bff;">
                <h4 style="margin-top: 0; color: #0056b3;">Recommended Actions:</h4>
                <ul style="margin-bottom: 0;">
                    <li>Review the database monitoring dashboard for detailed metrics</li>
                    <li>Check server resource utilization (CPU, Memory, Disk)</li>
                    <li>Review slow query logs and optimize problematic queries</li>
                    <li>Verify database backups are running successfully</li>
                    <li>Check replication status if using read replicas</li>
                </ul>
            </div>
        </div>

        <div class="footer">
            <p>This is an automated alert from the {{ $appName }} Database Monitoring System.</p>
            <p>If you believe this alert was sent in error, please contact the system administrator.</p>
            <p style="font-size: 12px; margin-top: 10px;">
                Alert ID: {{ substr(md5($timestamp . json_encode($alerts)), 0, 12) }} | 
                Generated at: {{ now()->format('Y-m-d H:i:s T') }}
            </p>
        </div>
    </div>
</body>
</html>