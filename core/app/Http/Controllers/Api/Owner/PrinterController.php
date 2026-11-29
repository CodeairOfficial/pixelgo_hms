<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PrinterController extends Controller
{
    /**
     * shell_exec() may not exist at all when it is disabled in
     * php.ini (disable_functions): a call then fatals, so every
     * OS-detection path in this controller goes through this gate.
     */
    private function shellExecAvailable(): bool
    {
        if (!function_exists('shell_exec')) {
            return false;
        }
        $disabled = array_map('trim', explode(',', (string) ini_get('disable_functions')));
        return !in_array('shell_exec', $disabled, true);
    }

    /**
     * Detect available network printers
     */
    public function detectPrinters(Request $request)
    {
        // shell_exec() is disabled on some hosts (e.g. live shared
        // hosting): calling it there is a fatal Error, not an
        // Exception, so guard before any OS detection runs.
        if (!$this->shellExecAvailable()) {
            return response()->json([
                'success' => true,
                'printers' => [],
                'count' => 0,
                'message' => 'Server OS printer detection is unavailable on this server (shell_exec is disabled).',
            ]);
        }

        try {
            $printers = [];
            
            // Method 1: Try to detect system printers using system commands
            if (PHP_OS_FAMILY === 'Windows') {
                $printers = $this->detectWindowsPrinters();
            } elseif (PHP_OS_FAMILY === 'Linux') {
                $printers = $this->detectLinuxPrinters();
            } elseif (PHP_OS_FAMILY === 'Darwin') {
                $printers = $this->detectMacPrinters();
            }
            
            // Method 2: Network scanning for common printer ports
            $networkPrinters = $this->scanNetworkPrinters();
            $printers = array_merge($printers, $networkPrinters);
            
            // Remove duplicates and add fallback printers if none found
            $printers = $this->cleanupPrinterList($printers);
            
            return response()->json([
                'success' => true,
                'printers' => $printers,
                'count' => count($printers)
            ]);
            
        } catch (\Exception $e) {
            Log::error('Printer detection failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to detect printers',
                'printers' => $this->getFallbackPrinters()
            ], 500);
        }
    }
    
    /**
     * S3 audit fix: the app's "Test print" button only showed a snackbar
     * and never sent anything. This sends a real ESC/POS test receipt
     * over a raw TCP socket to the printer (port 9100 by default). No
     * shell_exec, so it works even where OS detection is unavailable.
     */
    public function testPrint(Request $request)
    {
        $request->validate([
            'ip'   => 'required|ip',
            'port' => 'nullable|integer|min:1|max:65535',
            'name' => 'nullable|string|max:255',
        ]);

        $ip   = $request->ip;
        $port = (int) ($request->port ?: 9100);
        $name = $request->name ?: $ip;

        $text = "\x1B@"
            . "\x1Ba\x01" . "PIXELGO HMS\n"
            . "TEST PRINT\n"
            . "\x1Ba\x00"
            . "Printer: {$name}\n"
            . "Address: {$ip}:{$port}\n"
            . now()->toDateTimeString() . "\n"
            . "\n\n\n"
            . "\x1D\x56\x00";

        $socket = @fsockopen($ip, $port, $errno, $errstr, 3);
        if (!$socket) {
            Log::warning("Printer test print failed for {$ip}:{$port} — {$errstr} ({$errno})");
            return responseError('error', ["Could not reach printer at {$ip}:{$port} ({$errstr})."]);
        }

        $written = @fwrite($socket, $text);
        @fclose($socket);

        if ($written === false || $written < strlen($text)) {
            return responseError('error', ["Test print to {$ip}:{$port} was interrupted."]);
        }

        return responseSuccess('success', ["Test print sent to {$name}."], [
            'bytes_sent' => $written,
            'ip' => $ip,
            'port' => $port,
        ]);
    }

    /**
     * Detect Windows printers
     */
    private function detectWindowsPrinters()
    {
        $printers = [];
        
        try {
            // Use PowerShell to get printer information
            $command = 'powershell "Get-Printer | Select-Object Name, DriverName, PortName, PrinterStatus | ConvertTo-Json"';
            $output = shell_exec($command);
            
            if ($output) {
                $printerData = json_decode($output, true);
                
                if (is_array($printerData)) {
                    // Handle single printer (not array)
                    if (!isset($printerData[0])) {
                        $printerData = [$printerData];
                    }
                    
                    foreach ($printerData as $printer) {
                        $printers[] = [
                            'id' => 'win_' . md5($printer['Name']),
                            'name' => $printer['Name'],
                            'driver' => $printer['DriverName'] ?? 'Unknown',
                            'port' => $printer['PortName'] ?? 'Unknown',
                            'status' => $this->mapPrinterStatus($printer['PrinterStatus'] ?? 0),
                            'type' => 'system'
                        ];
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning('Windows printer detection failed: ' . $e->getMessage());
        }
        
        return $printers;
    }
    
    /**
     * Detect Linux printers
     */
    private function detectLinuxPrinters()
    {
        $printers = [];
        
        try {
            // Use lpstat to get printer information
            $output = shell_exec('lpstat -p -d 2>/dev/null');
            
            if ($output) {
                $lines = explode("\n", trim($output));
                
                foreach ($lines as $line) {
                    if (preg_match('/printer (\S+)/', $line, $matches)) {
                        $printerName = $matches[1];
                        $status = strpos($line, 'disabled') === false ? 'available' : 'offline';
                        
                        $printers[] = [
                            'id' => 'linux_' . md5($printerName),
                            'name' => $printerName,
                            'status' => $status,
                            'type' => 'system'
                        ];
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning('Linux printer detection failed: ' . $e->getMessage());
        }
        
        return $printers;
    }
    
    /**
     * Detect Mac printers
     */
    private function detectMacPrinters()
    {
        $printers = [];
        
        try {
            // Use lpstat for Mac
            $output = shell_exec('lpstat -p 2>/dev/null');
            
            if ($output) {
                $lines = explode("\n", trim($output));
                
                foreach ($lines as $line) {
                    if (preg_match('/printer (\S+)/', $line, $matches)) {
                        $printerName = $matches[1];
                        $status = strpos($line, 'disabled') === false ? 'available' : 'offline';
                        
                        $printers[] = [
                            'id' => 'mac_' . md5($printerName),
                            'name' => $printerName,
                            'status' => $status,
                            'type' => 'system'
                        ];
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning('Mac printer detection failed: ' . $e->getMessage());
        }
        
        return $printers;
    }
    
    /**
     * Scan network for printers on common ports
     */
    private function scanNetworkPrinters()
    {
        $printers = [];
        $timeout = 1; // 1 second timeout
        
        // Get local network range
        $networkRange = $this->getLocalNetworkRange();
        
        if (!$networkRange) {
            return $printers;
        }
        
        // Common printer ports
        $printerPorts = [9100, 515, 631, 80, 443];
        
        // Scan first 10 IPs in the network range (to avoid long delays)
        for ($i = 1; $i <= 10; $i++) {
            $ip = $networkRange . $i;
            
            foreach ($printerPorts as $port) {
                $connection = @fsockopen($ip, $port, $errno, $errstr, $timeout);
                
                if ($connection) {
                    fclose($connection);
                    
                    // Try to get printer info via SNMP or HTTP
                    $printerInfo = $this->getPrinterInfo($ip, $port);
                    
                    $printers[] = [
                        'id' => 'net_' . md5($ip . '_' . $port),
                        'name' => $printerInfo['name'] ?? "Network Printer ({$ip}:{$port})",
                        'ip' => $ip,
                        'port' => $port,
                        'status' => 'available',
                        'type' => 'network'
                    ];
                    
                    break; // Found printer on this IP, move to next IP
                }
            }
        }
        
        return $printers;
    }
    
    /**
     * Get local network range
     */
    private function getLocalNetworkRange()
    {
        try {
            if (PHP_OS_FAMILY === 'Windows') {
                $output = shell_exec('ipconfig');
                if (preg_match('/IPv4 Address[^:]*: (192\.168\.\d+)\./i', $output, $matches)) {
                    return $matches[1] . '.';
                }
            } else {
                $output = shell_exec('ip route | grep -E "192\.168|10\.|172\."');
                if (preg_match('/(192\.168\.\d+)\./i', $output, $matches)) {
                    return $matches[1] . '.';
                }
            }
        } catch (\Exception $e) {
            Log::warning('Network range detection failed: ' . $e->getMessage());
        }
        
        return null;
    }
    
    /**
     * Get printer information from IP
     */
    private function getPrinterInfo($ip, $port)
    {
        $info = ['name' => null];
        
        try {
            // Try HTTP request for web-enabled printers
            if (in_array($port, [80, 443, 631])) {
                $protocol = $port === 443 ? 'https' : 'http';
                $context = stream_context_create([
                    'http' => [
                        'timeout' => 2,
                        'ignore_errors' => true
                    ]
                ]);
                
                $response = @file_get_contents("{$protocol}://{$ip}:{$port}/", false, $context);
                
                if ($response && preg_match('/<title>([^<]+)</i', $response, $matches)) {
                    $info['name'] = trim($matches[1]);
                }
            }
        } catch (\Exception $e) {
            // Ignore errors
        }
        
        return $info;
    }
    
    /**
     * Map printer status codes
     */
    private function mapPrinterStatus($status)
    {
        $statusMap = [
            0 => 'available',
            1 => 'offline',
            2 => 'error',
            3 => 'busy',
            4 => 'paper_jam',
            5 => 'out_of_paper',
            6 => 'manual_feed',
            7 => 'paper_problem'
        ];
        
        return $statusMap[$status] ?? 'unknown';
    }
    
    /**
     * Clean up printer list and remove duplicates
     */
    private function cleanupPrinterList($printers)
    {
        // Remove duplicates based on name
        $unique = [];
        $names = [];
        
        foreach ($printers as $printer) {
            $name = strtolower($printer['name']);
            if (!in_array($name, $names)) {
                $names[] = $name;
                $unique[] = $printer;
            }
        }
        
        // Add fallback printers if none found
        if (empty($unique)) {
            $unique = $this->getFallbackPrinters();
        }
        
        return $unique;
    }
    
    /**
     * Get fallback printers when detection fails
     */
    private function getFallbackPrinters()
    {
        return [
            [
                'id' => 'default',
                'name' => 'Default System Printer',
                'status' => 'available',
                'type' => 'system'
            ],
            [
                'id' => 'pdf',
                'name' => 'Microsoft Print to PDF',
                'status' => 'available',
                'type' => 'virtual'
            ]
        ];
    }
}
